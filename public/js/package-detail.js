(function () {
    'use strict';

    var root = document.querySelector('[data-package-calculator]');
    if (!root) {
        return;
    }

    var adultPrice = parseFloat(root.getAttribute('data-adult-price') || '0', 10);
    var childPercent = parseFloat(root.getAttribute('data-child-percent') || '70', 10);
    var perCouple = root.getAttribute('data-per-couple') === '1';
    var priceUnit = root.getAttribute('data-price-unit') || 'per person';
    var couponsEnabled = root.getAttribute('data-coupons-enabled') === '1';
    var couponValidateUrl = root.getAttribute('data-coupon-validate-url') || '';
    var csrf = document.querySelector('meta[name="csrf-token"]');

    var adultsInput = root.querySelector('[data-calc-adults]');
    var childrenInput = root.querySelector('[data-calc-children]');
    var totalEl = root.querySelector('[data-calc-total]');
    var discountEl = root.querySelector('[data-calc-discount]');
    var breakdownEl = root.querySelector('[data-calc-breakdown]');
    var travelersHidden = document.querySelector('[data-travelers-total]');
    var messageField = document.querySelector('[data-enquiry-message]');
    var enquiryForm = document.querySelector('[data-enquiry-form]');
    var couponInput = root.querySelector('[data-coupon-code-input]');
    var couponApplyBtn = root.querySelector('[data-coupon-apply-btn]');
    var couponMessage = root.querySelector('[data-coupon-message]');
    var couponHiddens = document.querySelectorAll('[data-coupon-code-hidden]');

    var lastQuoteLine = '';
    var appliedCoupon = null;

    function childUnitPrice() {
        return Math.round(adultPrice * (childPercent / 100));
    }

    function addonSlugs() {
        var slugs = [];
        root.querySelectorAll('[data-addon]:checked').forEach(function (el) {
            var slug = el.getAttribute('data-addon-slug');
            if (slug) {
                slugs.push(slug);
            }
        });
        return slugs;
    }

    function selectedAddons() {
        var items = [];
        root.querySelectorAll('[data-addon]:checked').forEach(function (el) {
            items.push({
                label: el.getAttribute('data-addon-label') || 'Add-on',
                price: parseFloat(el.getAttribute('data-addon-price') || '0', 10),
                billing: el.getAttribute('data-addon-billing') || 'per_person',
            });
        });

        return items;
    }

    function baseSubtotal() {
        var adults = Math.max(0, parseInt(adultsInput.value, 10) || 0);
        var children = Math.max(0, parseInt(childrenInput.value, 10) || 0);
        if (adults < 1 && children < 1) {
            adults = 2;
            adultsInput.value = '2';
        }

        var travelers = adults + children;
        if (travelersHidden) {
            travelersHidden.value = String(Math.max(1, travelers));
        }

        var base;
        if (perCouple) {
            var units = Math.max(1, Math.ceil(adults / 2));
            base = adultPrice * units + childUnitPrice() * children;
        } else {
            base = adultPrice * adults + childUnitPrice() * children;
        }

        var addonTotal = 0;
        var addonNotes = [];
        selectedAddons().forEach(function (addon) {
            var line = addon.price;
            if (addon.billing === 'per_booking') {
                addonTotal += line;
                addonNotes.push(addon.label);
            } else {
                addonTotal += line * travelers;
                addonNotes.push(addon.label + ' × ' + travelers);
            }
        });

        return {
            adults: adults,
            children: children,
            travelers: travelers,
            subtotal: Math.round(base + addonTotal),
            addonNotes: addonNotes,
        };
    }

    function syncCouponHiddens(code) {
        couponHiddens.forEach(function (el) {
            el.value = code || '';
        });
    }

    function showCouponMessage(text, isError) {
        if (!couponMessage) {
            return;
        }
        if (!text) {
            couponMessage.hidden = true;
            couponMessage.textContent = '';
            return;
        }
        couponMessage.hidden = false;
        couponMessage.textContent = text;
        couponMessage.style.color = isError ? '#b91c1c' : '#0d9488';
    }

    function resolveAdvance(estimated) {
        var advance = parseFloat(root.getAttribute('data-fixed-advance') || '0', 10);
        if (!advance || advance <= 0) {
            var pct = parseFloat(root.getAttribute('data-advance-percent') || '30', 10);
            advance = Math.max(100, Math.round(estimated * (pct / 100)));
        }
        return Math.min(advance, estimated);
    }

    function renderQuote(base, serverQuote) {
        var subtotal = base.subtotal;
        var discount = serverQuote ? serverQuote.coupon_discount : 0;
        var total = serverQuote ? serverQuote.estimated_total : subtotal;
        var advance = serverQuote ? serverQuote.advance_amount : resolveAdvance(total);

        if (totalEl) {
            totalEl.textContent = '₹' + Math.round(total).toLocaleString('en-IN');
        }

        if (discountEl) {
            if (discount > 0) {
                discountEl.hidden = false;
                discountEl.textContent = 'Promo savings: ₹' + Math.round(discount).toLocaleString('en-IN');
            } else {
                discountEl.hidden = true;
            }
        }

        var parts = [];
        if (perCouple) {
            parts.push(base.adults + ' adult(s), ' + base.children + ' child(ren) — ' + priceUnit);
        } else {
            parts.push(base.adults + ' adult(s) @ ₹' + adultPrice.toLocaleString('en-IN'));
            if (base.children > 0) {
                parts.push(base.children + ' child(ren) @ ₹' + childUnitPrice().toLocaleString('en-IN'));
            }
        }
        if (base.addonNotes.length) {
            parts.push('Add-ons: ' + base.addonNotes.join(', '));
        }
        if (breakdownEl) {
            breakdownEl.textContent = parts.join(' · ');
        }

        var quoteText = '[Estimated quote: ₹' + Math.round(total).toLocaleString('en-IN');
        if (discount > 0 && appliedCoupon) {
            quoteText += ', promo ' + appliedCoupon + ' −₹' + Math.round(discount).toLocaleString('en-IN');
        }
        quoteText += ' — ' + parts.join('; ') + ']';
        lastQuoteLine = quoteText;

        root.dataset.quoteEstimated = String(total);
        root.dataset.quoteAdvance = String(advance);

        document.dispatchEvent(new CustomEvent('package-quote-updated', {
            detail: {
                adults: base.adults,
                children: base.children,
                addons: addonSlugs(),
                coupon_code: appliedCoupon,
                estimated: total,
                advance: advance,
            },
        }));
    }

    function compute() {
        var base = baseSubtotal();
        if (appliedCoupon && couponsEnabled && couponValidateUrl) {
            fetch(couponValidateUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf ? csrf.getAttribute('content') : '',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    code: appliedCoupon,
                    adults: base.adults,
                    children: base.children,
                    addons: addonSlugs(),
                }),
                credentials: 'same-origin',
            })
                .then(function (res) {
                    return res.json().then(function (data) {
                        if (!res.ok) {
                            throw new Error(data.message || 'Coupon invalid');
                        }
                        return data;
                    });
                })
                .then(function (data) {
                    appliedCoupon = data.code;
                    syncCouponHiddens(appliedCoupon);
                    showCouponMessage(data.message, false);
                    renderQuote(base, data);
                })
                .catch(function (err) {
                    appliedCoupon = null;
                    syncCouponHiddens('');
                    showCouponMessage(err.message || 'Coupon removed', true);
                    renderQuote(base, null);
                });
        } else {
            renderQuote(base, null);
        }
    }

    function applyCoupon() {
        if (!couponsEnabled || !couponInput || !couponValidateUrl) {
            return;
        }
        var code = (couponInput.value || '').trim();
        if (!code) {
            appliedCoupon = null;
            syncCouponHiddens('');
            showCouponMessage('Enter a promo code.', true);
            compute();
            return;
        }
        appliedCoupon = code.toUpperCase();
        compute();
    }

    root.querySelectorAll('input').forEach(function (input) {
        if (input === couponInput) {
            return;
        }
        input.addEventListener('input', compute);
        input.addEventListener('change', compute);
    });

    if (couponApplyBtn) {
        couponApplyBtn.addEventListener('click', applyCoupon);
    }
    if (couponInput) {
        couponInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                applyCoupon();
            }
        });
    }

    var gallery = document.querySelector('[data-package-gallery]');
    if (gallery) {
        var mainImg = gallery.querySelector('[data-gallery-main]');
        gallery.querySelectorAll('[data-gallery-thumb]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var src = btn.getAttribute('data-gallery-src');
                if (mainImg && src) {
                    mainImg.src = src;
                }
                gallery.querySelectorAll('[data-gallery-thumb]').forEach(function (b) {
                    b.classList.toggle('is-active', b === btn);
                });
            });
        });
    }

    if (enquiryForm && messageField) {
        enquiryForm.addEventListener('submit', function () {
            if (! lastQuoteLine) {
                return;
            }
            var baseMessage = messageField.value.replace(/\n?\[Estimated quote:[^\]]*\]\s*/g, '').trim();
            messageField.value = baseMessage ? baseMessage + '\n' + lastQuoteLine : lastQuoteLine;
        });
    }

    window.PackageQuote = {
        getCalculation: function () {
            var base = baseSubtotal();
            return {
                adults: base.adults,
                children: base.children,
                addons: addonSlugs(),
                coupon_code: appliedCoupon,
                estimated: parseFloat(root.dataset.quoteEstimated || String(base.subtotal), 10),
                advance: parseFloat(root.dataset.quoteAdvance || String(resolveAdvance(base.subtotal)), 10),
            };
        },
    };

    var prefill = root.getAttribute('data-prefill-coupon');
    if (prefill && couponInput) {
        couponInput.value = prefill;
        appliedCoupon = prefill.toUpperCase();
    }

    compute();
})();