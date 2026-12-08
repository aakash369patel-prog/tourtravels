(function () {
    'use strict';

    var root = document.querySelector('[data-trip-wizard]');
    if (!root) {
        return;
    }

    var quoteUrl = root.getAttribute('data-quote-url');
    var csrf = document.querySelector('meta[name="csrf-token"]');
    var stopsHost = root.querySelector('[data-wizard-stops]');
    var tpl = document.getElementById('wizard-stop-row-template');
    var step = 1;
    var lastQuote = null;

    function panel(n) {
        return root.querySelector('[data-wizard-panel="' + n + '"]');
    }

    function setStep(n) {
        step = n;
        [1, 2, 3].forEach(function (i) {
            var p = panel(i);
            if (p) {
                p.hidden = i !== step;
            }
            var ind = document.querySelector('[data-step-indicator="' + i + '"]');
            if (ind) {
                ind.classList.toggle('is-active', i === step);
            }
        });
    }

    function addStopRow() {
        if (!tpl || !stopsHost) {
            return;
        }
        stopsHost.appendChild(tpl.content.cloneNode(true));
        var rows = stopsHost.querySelectorAll('[data-stop-row]');
        var row = rows[rows.length - 1];
        var sel = row.querySelector('[data-stop-dest]');
        var nights = row.querySelector('[data-stop-nights]');
        if (sel && nights) {
            sel.addEventListener('change', function () {
                var opt = sel.options[sel.selectedIndex];
                if (opt && opt.getAttribute('data-default-nights')) {
                    nights.value = opt.getAttribute('data-default-nights');
                }
            });
        }
        if (rows.length === 1) {
            var removeBtn = row.querySelector('[data-remove-stop]');
            if (removeBtn) {
                removeBtn.hidden = true;
            }
        }
    }

    function collectStops() {
        var stops = [];
        if (!stopsHost) {
            return stops;
        }
        stopsHost.querySelectorAll('[data-stop-row]').forEach(function (row) {
            var dest = row.querySelector('[data-stop-dest]');
            var nights = row.querySelector('[data-stop-nights]');
            if (dest && dest.value) {
                stops.push({
                    destination_id: parseInt(dest.value, 10),
                    nights: parseInt(nights.value, 10) || 1,
                });
            }
        });
        return stops;
    }

    function hotelStar() {
        var checked = root.querySelector('[data-hotel-star]:checked');
        return checked ? parseInt(checked.value, 10) : 4;
    }

    function travelers() {
        var el = root.querySelector('[data-travelers-count]');
        return el ? parseInt(el.value, 10) || 2 : 2;
    }

    function syncHiddenForm() {
        if (!lastQuote || !lastQuote.valid) {
            return;
        }
        var starH = root.querySelector('[data-hotel-star-hidden]');
        var travH = root.querySelector('[data-travelers-hidden]');
        var fareH = root.querySelector('[data-quoted-fare-hidden]');
        var dateH = root.querySelector('[data-travel-date-hidden]');
        var dateEl = root.querySelector('[data-travel-date]');
        var container = document.getElementById('wizard-stops-hidden-container');
        var submitBtn = root.querySelector('[data-wizard-submit]');

        if (starH) {
            starH.value = String(hotelStar());
        }
        if (travH) {
            travH.value = String(travelers());
        }
        if (fareH) {
            fareH.value = String(lastQuote.estimated_total);
        }
        if (dateH && dateEl) {
            dateH.value = dateEl.value;
        }
        if (container) {
            container.innerHTML = '';
            collectStops().forEach(function (stop, idx) {
                var idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'wizard_stops[' + idx + '][destination_id]';
                idInput.value = stop.destination_id;
                container.appendChild(idInput);
                var nightsInput = document.createElement('input');
                nightsInput.type = 'hidden';
                nightsInput.name = 'wizard_stops[' + idx + '][nights]';
                nightsInput.value = stop.nights;
                container.appendChild(nightsInput);
            });
        }
        if (submitBtn) {
            submitBtn.disabled = false;
        }
    }

    function runQuote() {
        var stops = collectStops();
        if (stops.length < 1) {
            alert('Add at least one destination.');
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
                stops: stops,
                hotel_star: hotelStar(),
                travelers_count: travelers(),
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
                lastQuote = data;
                var totalEl = root.querySelector('[data-quote-total]');
                var linesEl = root.querySelector('[data-quote-lines]');
                var noteEl = root.querySelector('[data-quote-note]');
                if (totalEl) {
                    totalEl.textContent = data.formatted_total;
                }
                if (linesEl) {
                    linesEl.innerHTML = '';
                    (data.line_items || []).forEach(function (line) {
                        var li = document.createElement('li');
                        li.textContent = line.destination + ' · ' + line.nights + ' night(s) · ₹' + Math.round(line.subtotal).toLocaleString('en-IN');
                        linesEl.appendChild(li);
                    });
                    if (data.extras_amount > 0) {
                        var extras = document.createElement('li');
                        extras.textContent = 'Extras & local transport (est. ' + data.extras_percent + '%) · ₹' + Math.round(data.extras_amount).toLocaleString('en-IN');
                        linesEl.appendChild(extras);
                    }
                }
                if (noteEl) {
                    noteEl.textContent = data.message + '. Final price may vary; our team will confirm hotels and cabs.';
                }
                syncHiddenForm();
                setStep(3);
            })
            .catch(function (err) {
                alert(err.message || 'Could not calculate estimate');
            });
    }

    var addBtn = root.querySelector('[data-add-stop]');
    if (addBtn) {
        addBtn.addEventListener('click', addStopRow);
    }

    if (stopsHost) {
        stopsHost.addEventListener('click', function (e) {
            if (e.target.matches('[data-remove-stop]')) {
                var row = e.target.closest('[data-stop-row]');
                if (row) {
                    row.remove();
                }
                var rows = stopsHost.querySelectorAll('[data-stop-row]');
                if (rows.length === 1) {
                    var rb = rows[0].querySelector('[data-remove-stop]');
                    if (rb) {
                        rb.hidden = true;
                    }
                }
            }
        });
    }

    root.querySelectorAll('[data-wizard-next]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (step === 1 && collectStops().length < 1) {
                alert('Pick at least one destination.');
                return;
            }
            setStep(Math.min(3, step + 1));
        });
    });

    root.querySelectorAll('[data-wizard-prev]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            setStep(Math.max(1, step - 1));
        });
    });

    var quoteBtn = root.querySelector('[data-wizard-quote]');
    if (quoteBtn) {
        quoteBtn.addEventListener('click', runQuote);
    }

    addStopRow();
    setStep(1);
})();