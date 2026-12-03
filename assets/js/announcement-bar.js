/**
 * DoorFall Marketing Studio
 * Announcement Bar dismissal handling.
 */
(function () {
    'use strict';

    const bars = document.querySelectorAll(
        '.dfms-announcement-bar[data-dfms-campaign]'
    );

    bars.forEach(function (bar) {
        const campaignId = bar.dataset.dfmsCampaign;
        const dismissal = bar.dataset.dfmsDismissal;
        const storageKey = 'dfms_bar_dismissed_' + campaignId;

        if (!/^\d+$/.test(campaignId)) {
            return;
        }

        if (dismissal === 'session') {
            try {
                if (sessionStorage.getItem(storageKey) === '1') {
                    bar.remove();
                    return;
                }
            } catch (error) {
                // Storage may be unavailable in some browsers.
            }
        }

        const closeButton = bar.querySelector(
            '.dfms-announcement-close'
        );

        if (!closeButton) {
            return;
        }

        closeButton.addEventListener('click', function () {
            if (dismissal === 'session') {
                try {
                    sessionStorage.setItem(storageKey, '1');
                } catch (error) {
                    // Closing still works without storage.
                }
            }

            bar.remove();
        });
    });
})();
