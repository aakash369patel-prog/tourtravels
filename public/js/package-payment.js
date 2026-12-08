(function () {
    'use strict';

    var payRoot = document.querySelector('[data-package-payment]');
    var calcRoot = document.querySelector('[data-package-calculator]');
    if (!payRoot || !calcRoot) {
        return;
    }

    var payBtn = payRoot.querySelector('[data-pay-advance-btn]');
    var advanceEl = payRoot.querySelector('[data-calc-advance]');
    var orderUrl = payRoot.getAttribute('data-order-url');
    var verifyUrl = payRoot.getAttribute('data-verify-url');
    var csrf = document.querySelector('meta[name="csrf-token"]');

    function getCalculation() {
        var adultPrice = parseFloat(calcRoot.getAttribute('data-adult-price') || '0', 10);
        var childPercent = parseFloat(calcRoot.getAttribute('data-child-percent') || '70', 10);
        var perCouple = calcRoot.getAttribute('data-per-couple') === '1';
        var adults = parseInt(calcRoot.querySelector('[data-calc-adults]').value, 10) || 1;
        var children = parseInt(calcRoot.querySelector('[data-calc-children]').value, 10) || 0;
        var travelers = adults + children;
        var childPrice = Math.round(adultPrice * (childPercent / 100));
        var base = 0;

        if (perCouple) {
            base = adultPrice * Math.max(1, Math.ceil(adults / 2)) + childPrice * children;
        } else {
            base = adultPrice * adults + childPrice * children;
        }

        var addons = [];
        calcRoot.querySelectorAll('[data-addon]:checked').forEach(function (el) {
            var price = parseFloat(el.getAttribute('data-addon-price') || '0', 10);
            var billing = el.getAttribute('data-addon-billing') || 'per_person';
            var slug = el.getAttribute('data-addon-slug');
            if (slug) {
                addons.push(slug);
            }
            base += billing === 'per_booking' ? price : price * travelers;
        });

        var estimated = Math.round(base);
        var advance = parseFloat(calcRoot.getAttribute('data-fixed-advance') || '0', 10);
        if (!advance || advance <= 0) {
            var pct = parseFloat(calcRoot.getAttribute('data-advance-percent') || '30', 10);
            advance = Math.max(100, Math.round(estimated * (pct / 100)));
        }
        advance = Math.min(advance, estimated);

        return { adults: adults, children: children, addons: addons, estimated: estimated, advance: advance };
    }

    function refreshAdvance() {
        var calc = getCalculation();
        if (advanceEl) {
            advanceEl.textContent = '₹' + calc.advance.toLocaleString('en-IN') + ' (est. total ₹' + calc.estimated.toLocaleString('en-IN') + ')';
        }
        if (payBtn) {
            payBtn.disabled = calc.advance < 1;
        }
    }

    calcRoot.querySelectorAll('input').forEach(function (input) {
        input.addEventListener('input', refreshAdvance);
        input.addEventListener('change', refreshAdvance);
    });
    refreshAdvance();

    if (!payBtn) {
        return;
    }

    payBtn.addEventListener('click', function () {
        var calc = getCalculation();
        payBtn.disabled = true;

        fetch(orderUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf ? csrf.getAttribute('content') : '',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({
                adults: calc.adults,
                children: calc.children,
                addons: calc.addons,
            }),
            credentials: 'same-origin',
        })
            .then(function (res) {
                return res.json().then(function (data) {
                    if (!res.ok) {
                        throw new Error(data.message || 'Could not start payment');
                    }
                    return data;
                });
            })
            .then(function (data) {
                if (typeof window.Razorpay === 'undefined') {
                    throw new Error('Payment script not loaded');
                }

                var options = {
                    key: data.key,
                    amount: data.amount,
                    currency: data.currency,
                    name: data.name,
                    description: data.description,
                    order_id: data.order_id,
                    prefill: data.prefill || {},
                    handler: function (response) {
                        var form = document.createElement('form');
                        form.method = 'POST';
                        form.action = verifyUrl;
                        var fields = {
                            _token: csrf ? csrf.getAttribute('content') : '',
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_signature: response.razorpay_signature,
                            receipt_number: data.receipt_number,
                        };
                        Object.keys(fields).forEach(function (key) {
                            var input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = key;
                            input.value = fields[key];
                            form.appendChild(input);
                        });
                        document.body.appendChild(form);
                        form.submit();
                    },
                    modal: {
                        ondismiss: function () {
                            payBtn.disabled = false;
                        },
                    },
                };

                var rzp = new window.Razorpay(options);
                rzp.open();
                payBtn.disabled = false;
            })
            .catch(function (err) {
                alert(err.message || 'Payment failed to start');
                payBtn.disabled = false;
            });
    });
})();