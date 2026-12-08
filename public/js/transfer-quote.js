(function () {
    'use strict';

    var root = document.querySelector('[data-transfer-quote]');
    if (!root) {
        return;
    }

    var quoteUrl = root.getAttribute('data-quote-url');
    var csrf = document.querySelector('meta[name="csrf-token"]');
    var routeSelect = root.querySelector('[data-transfer-route]');
    var tripSelect = root.querySelector('[data-transfer-trip]');
    var amountEl = root.querySelector('[data-transfer-amount]');
    var msgEl = root.querySelector('[data-transfer-quote-msg]');
    var submitBtn = root.querySelector('[data-transfer-submit]');
    var routeIdInput = root.querySelector('[data-transfer-route-id]');
    var vehicleHidden = root.querySelector('[data-transfer-vehicle-hidden]');
    var tripHidden = root.querySelector('[data-transfer-trip-hidden]');
    var quotedHidden = root.querySelector('[data-transfer-quoted-fare]');
    var paxHidden = root.querySelector('[data-transfer-pax]');
    var paxInput = root.querySelector('[data-transfer-pax-input]');

    function selectedVehicle() {
        var checked = root.querySelector('[data-transfer-vehicle]:checked');
        return checked ? checked.value : '';
    }

    function refreshQuote() {
        var routeId = routeSelect ? routeSelect.value : '';
        var vehicle = selectedVehicle();
        var trip = tripSelect ? tripSelect.value : 'one_way';

        if (tripHidden) {
            tripHidden.value = trip;
        }
        if (vehicleHidden) {
            vehicleHidden.value = vehicle;
        }
        if (routeIdInput) {
            routeIdInput.value = routeId;
        }

        if (!routeId || !vehicle) {
            if (amountEl) {
                amountEl.textContent = '₹—';
            }
            if (msgEl) {
                msgEl.textContent = 'Select route and vehicle for a quote.';
            }
            if (submitBtn) {
                submitBtn.disabled = true;
            }
            return;
        }

        fetch(quoteUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf ? csrf.getAttribute('content') : '',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({
                transfer_route_id: parseInt(routeId, 10),
                vehicle_type: vehicle,
                trip_type: trip,
            }),
            credentials: 'same-origin',
        })
            .then(function (res) {
                return res.json().then(function (data) {
                    if (!res.ok) {
                        throw new Error(data.message || 'Quote failed');
                    }
                    return data;
                });
            })
            .then(function (data) {
                if (amountEl) {
                    amountEl.textContent = data.formatted_amount;
                }
                if (msgEl) {
                    msgEl.textContent = data.message;
                }
                if (quotedHidden) {
                    quotedHidden.value = data.amount;
                }
                if (submitBtn) {
                    submitBtn.disabled = false;
                }
            })
            .catch(function (err) {
                if (amountEl) {
                    amountEl.textContent = '₹—';
                }
                if (msgEl) {
                    msgEl.textContent = err.message || 'Could not get quote';
                }
                if (quotedHidden) {
                    quotedHidden.value = '';
                }
                if (submitBtn) {
                    submitBtn.disabled = true;
                }
            });
    }

    if (routeSelect) {
        routeSelect.addEventListener('change', refreshQuote);
    }
    if (tripSelect) {
        tripSelect.addEventListener('change', refreshQuote);
    }
    root.querySelectorAll('[data-transfer-vehicle]').forEach(function (el) {
        el.addEventListener('change', refreshQuote);
    });
    if (paxInput && paxHidden) {
        paxInput.addEventListener('input', function () {
            paxHidden.value = paxInput.value;
        });
    }

    document.querySelectorAll('[data-pick-route]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = btn.getAttribute('data-pick-route');
            if (routeSelect && id) {
                routeSelect.value = id;
                routeSelect.dispatchEvent(new Event('change'));
                root.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    refreshQuote();
})();