/**
 * DoorFall Marketing Studio
 * Public Countdown Timer
 * Publisher: DoorFall
 */

(function () {
    'use strict';

    function initializeCountdowns() {

        const banners = Array.from(
            document.querySelectorAll(
                '.dfms-countdown-banner[data-dfms-countdown]'
            )
        );

        if (!banners.length) {
            return;
        }

        const timers = banners.map(function (banner) {

            const deadline = Number(
                banner.dataset.deadline
            ) * 1000;

            if (!Number.isFinite(deadline) || deadline <= 0) {
                banner.hidden = true;
                return null;
            }

            return {
                banner: banner,
                deadline: deadline,
                action: banner.dataset.expiry || 'hide',
                content: banner.querySelector(
                    '.dfms-countdown-content'
                ),
                message: banner.querySelector(
                    '.dfms-countdown-expired'
                ),
                units: {
                    days: banner.querySelector('[data-unit="days"]'),
                    hours: banner.querySelector('[data-unit="hours"]'),
                    minutes: banner.querySelector('[data-unit="minutes"]'),
                    seconds: banner.querySelector('[data-unit="seconds"]')
                },
                finished: false
            };

        }).filter(Boolean);

        function setUnit(element, value) {

            if (!element) {
                return;
            }

            const formatted = String(value).padStart(2, '0');

            if (element.textContent !== formatted) {
                element.textContent = formatted;
            }
        }

        function updateTimer(timer, now) {

            if (timer.finished) {
                return false;
            }

            let remaining = Math.max(
                0,
                Math.ceil((timer.deadline - now) / 1000)
            );

            const days = Math.floor(remaining / 86400);
            remaining %= 86400;

            const hours = Math.floor(remaining / 3600);
            remaining %= 3600;

            const minutes = Math.floor(remaining / 60);
            const seconds = remaining % 60;

            setUnit(timer.units.days, days);
            setUnit(timer.units.hours, hours);
            setUnit(timer.units.minutes, minutes);
            setUnit(timer.units.seconds, seconds);

            if (now < timer.deadline) {
                return true;
            }

            timer.finished = true;

            switch (timer.action) {

                case 'hide':

                    timer.banner.hidden = true;
                    break;

                case 'message':

                    if (timer.content) {
                        timer.content.hidden = true;
                    }

                    if (timer.message) {
                        timer.message.hidden = false;
                    }

                    break;

                case 'keep':

                    // Retain campaign content with a zero countdown.
                    break;

                default:

                    timer.banner.hidden = true;
                    break;
            }

            return false;
        }

        let interval = null;

        function updateAll() {

            const now = Date.now();
            let running = false;

            timers.forEach(function (timer) {

                if (updateTimer(timer, now)) {
                    running = true;
                }
            });

            if (!running && interval !== null) {
                window.clearInterval(interval);
                interval = null;
            }

            return running;
        }

        if (updateAll()) {

            interval = window.setInterval(
                updateAll,
                1000
            );

            // Refresh immediately when returning to the page.
            document.addEventListener(
                'visibilitychange',
                function () {
                    if (!document.hidden) {
                        updateAll();
                    }
                }
            );
        }
    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initializeCountdowns
        );

    } else {

        initializeCountdowns();
    }

})();
