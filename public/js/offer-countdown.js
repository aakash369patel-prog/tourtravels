(function () {
    'use strict';

    function pad(n) {
        return n < 10 ? '0' + n : String(n);
    }

    function tick(el) {
        var ends = el.getAttribute('data-ends-at');
        var display = el.querySelector('[data-countdown-text]');
        if (!ends || !display) {
            return;
        }
        var endMs = Date.parse(ends);
        var diff = endMs - Date.now();
        if (diff <= 0) {
            display.textContent = 'Offer ended';
            return;
        }
        var totalSec = Math.floor(diff / 1000);
        var days = Math.floor(totalSec / 86400);
        var hrs = Math.floor((totalSec % 86400) / 3600);
        var mins = Math.floor((totalSec % 3600) / 60);
        var secs = totalSec % 60;
        if (days > 0) {
            display.textContent = days + 'd ' + pad(hrs) + 'h ' + pad(mins) + 'm';
        } else {
            display.textContent = pad(hrs) + ':' + pad(mins) + ':' + pad(secs);
        }
    }

    function init() {
        document.querySelectorAll('[data-offer-countdown]').forEach(function (el) {
            tick(el);
        });
    }

    init();
    setInterval(init, 1000);
})();