(function () {
    'use strict';

    var stationsUrl = document.body.getAttribute('data-stations-url');
    if (!stationsUrl) {
        return;
    }

    var debounceTimers = {};

    function debounce(key, fn, ms) {
        if (debounceTimers[key]) {
            clearTimeout(debounceTimers[key]);
        }
        debounceTimers[key] = setTimeout(fn, ms);
    }

    function closeAllLists(except) {
        document.querySelectorAll('.station-suggest').forEach(function (list) {
            if (list !== except) {
                list.remove();
            }
        });
    }

    function pickStation(input, item) {
        var role = input.getAttribute('data-station-role');
        var codeInput = document.querySelector('[data-station-code="' + role + '"]');
        var display =
            item.label || (item.name && item.code ? item.name + ' (' + item.code + ')' : item.name || '');
        input.value = display;
        if (codeInput) {
            codeInput.value = item.code || '';
        }
        closeAllLists();
    }

    function renderSuggestions(input, stations, emptyMessage) {
        closeAllLists();
        var list = document.createElement('ul');
        list.className = 'station-suggest';
        list.setAttribute('role', 'listbox');

        if (!stations.length) {
            if (emptyMessage) {
                var empty = document.createElement('li');
                empty.className = 'station-suggest__empty';
                empty.setAttribute('role', 'presentation');
                empty.textContent = emptyMessage;
                list.appendChild(empty);
            } else {
                return;
            }
        } else {
            stations.forEach(function (station) {
                var li = document.createElement('li');
                li.setAttribute('role', 'option');
                li.tabIndex = 0;
                var name = station.name || station.label || '';
                var code = station.code || '';
                var meta = document.createElement('span');
                meta.className = 'station-suggest__meta';
                meta.textContent = station.state ? station.state : '';
                li.innerHTML =
                    '<span class="station-suggest__name"></span><span class="station-suggest__code"></span>';
                li.querySelector('.station-suggest__name').textContent = name;
                li.querySelector('.station-suggest__code').textContent = code;
                if (meta.textContent) {
                    li.appendChild(meta);
                }
                li.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    pickStation(input, station);
                });
                li.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        pickStation(input, station);
                    }
                });
                list.appendChild(li);
            });
        }

        var field = input.closest('.train-station-field');
        if (field) {
            field.appendChild(list);
        }
    }

    function fetchStations(input, query) {
        debounce(input, function () {
            fetch(stationsUrl + '?q=' + encodeURIComponent(query), {
                headers: { Accept: 'application/json' },
            })
                .then(function (res) {
                    if (!res.ok) {
                        return res.json().then(function (json) {
                            throw new Error((json && json.message) || 'Station lookup failed');
                        });
                    }
                    return res.json();
                })
                .then(function (json) {
                    var stations = json.data || [];
                    renderSuggestions(
                        input,
                        stations,
                        stations.length ? '' : 'No stations found. Try another city or code.'
                    );
                })
                .catch(function () {
                    renderSuggestions(input, [], 'Unable to load stations. Try again.');
                });
        }, 280);
    }

    document.querySelectorAll('[data-station-input]').forEach(function (input) {
        input.addEventListener('input', function () {
            var role = input.getAttribute('data-station-role');
            var codeInput = document.querySelector('[data-station-code="' + role + '"]');
            if (codeInput) {
                codeInput.value = '';
            }
            var q = input.value.trim();
            if (q.length < 2) {
                closeAllLists();
                return;
            }
            fetchStations(input, q);
        });

        input.addEventListener('blur', function () {
            setTimeout(function () {
                closeAllLists();
            }, 180);
        });
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.train-station-field')) {
            closeAllLists();
        }
    });

    document.querySelectorAll('[data-train-swap]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            var form = btn.closest('[data-train-search-form]');
            if (!form) {
                return;
            }
            var fromInput = form.querySelector('[data-station-role="from"]');
            var toInput = form.querySelector('[data-station-role="to"]');
            var fromCode = form.querySelector('[data-station-code="from"]');
            var toCode = form.querySelector('[data-station-code="to"]');
            if (!fromInput || !toInput) {
                return;
            }
            var tmpLabel = fromInput.value;
            fromInput.value = toInput.value;
            toInput.value = tmpLabel;
            if (fromCode && toCode) {
                var tmpCode = fromCode.value;
                fromCode.value = toCode.value;
                toCode.value = tmpCode;
            }
        });
    });

    document.querySelectorAll('[data-train-search-form]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            var fromCode = form.querySelector('[data-station-code="from"]');
            var toCode = form.querySelector('[data-station-code="to"]');
            if (fromCode && toCode && fromCode.value && toCode.value) {
                return;
            }
            var fromInput = form.querySelector('[data-station-role="from"]');
            var toInput = form.querySelector('[data-station-role="to"]');
            if (fromInput && toInput) {
                if (!fromCode || !fromCode.value || !toCode || !toCode.value) {
                    e.preventDefault();
                    window.alert('Please pick stations from the suggestion list so we can load IRCTC station codes.');
                }
            }
        });
    });
})();