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

    var adultsInput = root.querySelector('[data-calc-adults]');
    var childrenInput = root.querySelector('[data-calc-children]');
    var totalEl = root.querySelector('[data-calc-total]');
    var breakdownEl = root.querySelector('[data-calc-breakdown]');
    var travelersHidden = document.querySelector('[data-travelers-total]');
    var messageField = document.querySelector('[data-enquiry-message]');
    var enquiryForm = document.querySelector('[data-enquiry-form]');
    var lastQuoteLine = '';

    function childUnitPrice() {
        return Math.round(adultPrice * (childPercent / 100));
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

    function compute() {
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

        var total = Math.round(base + addonTotal);

        if (totalEl) {
            totalEl.textContent = '₹' + total.toLocaleString('en-IN');
        }

        var parts = [];
        if (perCouple) {
            parts.push(adults + ' adult(s), ' + children + ' child(ren) — ' + priceUnit);
        } else {
            parts.push(adults + ' adult(s) @ ₹' + adultPrice.toLocaleString('en-IN'));
            if (children > 0) {
                parts.push(children + ' child(ren) @ ₹' + childUnitPrice().toLocaleString('en-IN'));
            }
        }
        if (addonNotes.length) {
            parts.push('Add-ons: ' + addonNotes.join(', '));
        }
        if (breakdownEl) {
            breakdownEl.textContent = parts.join(' · ');
        }

        lastQuoteLine = '[Estimated quote: ₹' + total.toLocaleString('en-IN') + ' — ' + parts.join('; ') + ']';
    }

    root.querySelectorAll('input').forEach(function (input) {
        input.addEventListener('input', compute);
        input.addEventListener('change', compute);
    });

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

    compute();
})();