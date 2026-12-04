(function () {
    'use strict';

    var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* Sticky header */
    var header = document.querySelector('.site-header');
    if (header) {
        var onScroll = function () {
            header.classList.toggle('is-scrolled', window.scrollY > 12);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    /* Mobile nav */
    var toggle = document.querySelector('.nav-toggle');
    var nav = document.querySelector('.nav');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                nav.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    /* Booking widget tabs */
    var bookingWidget = document.querySelector('.booking-widget');
    if (bookingWidget) {
        var tabs = bookingWidget.querySelectorAll('[data-booking-tab]');
        var panels = bookingWidget.querySelectorAll('[data-booking-panel]');

        function activateBookingTab(name) {
            tabs.forEach(function (tab) {
                var on = tab.getAttribute('data-booking-tab') === name;
                tab.classList.toggle('is-active', on);
                tab.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            panels.forEach(function (panel) {
                var on = panel.getAttribute('data-booking-panel') === name;
                panel.classList.toggle('is-active', on);
                if (on) {
                    panel.removeAttribute('hidden');
                } else {
                    panel.setAttribute('hidden', '');
                }
            });
        }

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                activateBookingTab(tab.getAttribute('data-booking-tab'));
            });
        });

        var initial = bookingWidget.getAttribute('data-initial-tab') || 'tours';
        if (window.location.hash === '#train-booking') {
            initial = 'train';
        }
        activateBookingTab(initial);

        document.querySelectorAll('[data-booking-nav="train"]').forEach(function (link) {
            link.addEventListener('click', function () {
                if (link.getAttribute('href') && link.getAttribute('href').indexOf('#booking') !== -1) {
                    sessionStorage.setItem('bookingTab', 'train');
                }
            });
        });

        var stored = sessionStorage.getItem('bookingTab');
        if (stored === 'train' && window.location.hash === '#booking') {
            activateBookingTab('train');
            sessionStorage.removeItem('bookingTab');
        }
    }

    if (prefersReducedMotion) {
        document.querySelectorAll('.reveal, .reveal-stagger > *').forEach(function (el) {
            el.classList.add('is-visible');
        });
        return;
    }

    /* Scroll reveal */
    var revealEls = document.querySelectorAll('.reveal');
    var staggerParents = document.querySelectorAll('.reveal-stagger');

    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) {
                        return;
                    }
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                });
            },
            { rootMargin: '0px 0px -8% 0px', threshold: 0.08 }
        );
        revealEls.forEach(function (el) {
            io.observe(el);
        });

        staggerParents.forEach(function (parent) {
            var children = parent.children;
            for (var i = 0; i < children.length; i++) {
                children[i].classList.add('reveal');
                children[i].style.setProperty('--reveal-delay', i * 0.07 + 's');
            }
        });

        var staggerIo = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) {
                        return;
                    }
                    var kids = entry.target.children;
                    for (var j = 0; j < kids.length; j++) {
                        kids[j].classList.add('is-visible');
                    }
                    staggerIo.unobserve(entry.target);
                });
            },
            { rootMargin: '0px 0px -6% 0px', threshold: 0.05 }
        );
        staggerParents.forEach(function (p) {
            staggerIo.observe(p);
        });
    } else {
        revealEls.forEach(function (el) {
            el.classList.add('is-visible');
        });
    }

    /* Animated counters */
    document.querySelectorAll('[data-count]').forEach(function (el) {
        var target = parseInt(el.getAttribute('data-count'), 10);
        if (isNaN(target)) {
            return;
        }
        var suffix = el.getAttribute('data-suffix') || '';
        var ran = false;

        var counterIo = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting || ran) {
                        return;
                    }
                    ran = true;
                    var start = performance.now();
                    var duration = 1400;

                    function tick(now) {
                        var t = Math.min((now - start) / duration, 1);
                        var eased = 1 - Math.pow(1 - t, 3);
                        el.textContent = Math.round(target * eased).toLocaleString('en-IN') + suffix;
                        if (t < 1) {
                            requestAnimationFrame(tick);
                        }
                    }
                    requestAnimationFrame(tick);
                    counterIo.unobserve(el);
                });
            },
            { threshold: 0.4 }
        );
        counterIo.observe(el);
    });
})();