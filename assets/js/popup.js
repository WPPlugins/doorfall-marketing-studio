/**
 * DoorFall Marketing Studio
 * Popup Controller v1.0
 */
(function () {
    'use strict';

    function initializePopups() {

        const popups = Array.from(
            document.querySelectorAll(
                '.dfms-popup-overlay[data-dfms-popup]'
            )
        );

        if (!popups.length) {
            return;
        }

        let activePopup = null;
        let previousFocus = null;
        let previousOverflow = '';

        function closePopup() {

            if (!activePopup) {
                return;
            }

            activePopup.hidden = true;
            activePopup = null;

            document.body.style.overflow = previousOverflow;

            document.removeEventListener('keydown', handleKeydown);

            if (
                previousFocus &&
                previousFocus.isConnected &&
                typeof previousFocus.focus === 'function'
            ) {
                previousFocus.focus();
            }

            previousFocus = null;
        }

        function handleKeydown(event) {

            if (!activePopup) {
                return;
            }

            if (event.key === 'Escape') {
                event.preventDefault();
                closePopup();
                return;
            }

            if (event.key !== 'Tab') {
                return;
            }

            const focusable = Array.from(
                activePopup.querySelectorAll(
                    'a[href], button:not([disabled]), ' +
                    'input:not([disabled]), ' +
                    'select:not([disabled]), ' +
                    'textarea:not([disabled]), ' +
                    '[tabindex]:not([tabindex="-1"])'
                )
            ).filter(function (element) {
                return element.getClientRects().length > 0;
            });

            if (!focusable.length) {
                event.preventDefault();
                activePopup.querySelector(
                    '.dfms-popup-modal'
                )?.focus();
                return;
            }

            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (
                event.shiftKey &&
                (document.activeElement === first ||
                 !activePopup.contains(document.activeElement))
            ) {
                event.preventDefault();
                last.focus();
            } else if (
                !event.shiftKey &&
                (document.activeElement === last ||
                 !activePopup.contains(document.activeElement))
            ) {
                event.preventDefault();
                first.focus();
            }
        }


        // DFMS_POPUP_FREQUENCY_V1
        // Store frequency separately for each Popup campaign.

        function getFrequencySettings(popup) {
            const campaignId = popup.dataset.dfmsPopup;
            const frequency = popup.dataset.dfmsFrequency || 'session';

            if (!/^\d+$/.test(campaignId)) {
                return null;
            }

            return {
                campaignId: campaignId,
                frequency: frequency,
                key: 'dfms_popup_seen_' + campaignId
            };
        }

        function canShowPopup(popup) {
            const settings = getFrequencySettings(popup);

            if (!settings) {
                return false;
            }

            if (settings.frequency === 'every_load') {
                return true;
            }

            try {
                if (settings.frequency === 'session') {
                    return sessionStorage.getItem(settings.key) !== '1';
                }

                const timestamp = Number(
                    localStorage.getItem(settings.key)
                );

                if (!Number.isFinite(timestamp) || timestamp <= 0) {
                    return true;
                }

                const elapsed = Date.now() - timestamp;

                if (elapsed < 0) {
                    return true;
                }

                if (settings.frequency === 'day') {
                    return elapsed >= 24 * 60 * 60 * 1000;
                }

                if (settings.frequency === 'week') {
                    return elapsed >= 7 * 24 * 60 * 60 * 1000;
                }

                return true;

            } catch (error) {
                // Browsers may disable storage.
                // Continue displaying the Popup without persistence.
                return true;
            }
        }

        function recordPopupShown(popup) {
            const settings = getFrequencySettings(popup);

            if (!settings || settings.frequency === 'every_load') {
                return;
            }

            try {
                if (settings.frequency === 'session') {
                    sessionStorage.setItem(settings.key, '1');
                } else {
                    localStorage.setItem(
                        settings.key,
                        String(Date.now())
                    );
                }
            } catch (error) {
                // Popup still works when storage is unavailable.
            }
        }

        function openPopup(popup) {

            if (activePopup || !popup || !canShowPopup(popup)) {
                return false;
            }

            previousFocus = document.activeElement;
            previousOverflow = document.body.style.overflow;

            activePopup = popup;
            popup.hidden = false;

            // Record only successful Popup displays.
            recordPopupShown(popup);

            document.body.style.overflow = 'hidden';

            const closeButton = popup.querySelector(
                '.dfms-popup-close'
            );

            if (closeButton) {
                closeButton.focus();
            }

            document.addEventListener('keydown', handleKeydown);

            return true;
        }

        popups.forEach(function (popup) {

            const closeButton = popup.querySelector(
                '.dfms-popup-close'
            );

            if (closeButton) {
                closeButton.addEventListener('click', closePopup);
            }

            popup.addEventListener('click', function (event) {
                if (event.target === popup) {
                    closePopup();
                }
            });

        });

        // DFMS_POPUP_SELECTION_V1
        // Select the newest campaign eligible under its frequency rules.
        // Only one Popup is scheduled per page load.

        const popup = popups.find(function (candidate) {
            return canShowPopup(candidate);
        });

        if (!popup) {
            return;
        }

        const trigger = popup.dataset.dfmsTrigger || 'page_load';

        const rawDelay = Number(popup.dataset.dfmsDelay);
        const delay = (
            Number.isInteger(rawDelay) &&
            rawDelay >= 1 &&
            rawDelay <= 120
        ) ? rawDelay : 5;

        if (trigger === 'delay') {

            // Display after the configured number of seconds.
            window.setTimeout(function () {
                openPopup(popup);
            }, delay * 1000);

        } else if (trigger === 'exit_intent') {

            // Desktop exit intent: mouse moves toward browser chrome.
            // Do not substitute an immediate Popup on touch devices.
            const supportsHover = window.matchMedia(
                '(hover: hover) and (pointer: fine)'
            ).matches;

            if (supportsHover) {
                let exitIntentActivated = false;

                function handleExitIntent(event) {

                    if (exitIntentActivated) {
                        return;
                    }

                    if (
                        event.clientY <= 10 &&
                        event.movementY < 0
                    ) {
                        exitIntentActivated = true;

                        document.removeEventListener(
                            'mouseout',
                            handleExitIntent
                        );

                        openPopup(popup);
                    }
                }

                document.addEventListener(
                    'mouseout',
                    handleExitIntent
                );
            }

        } else {

            // Default: open immediately after initialization.
            openPopup(popup);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initializePopups
        );
    } else {
        initializePopups();
    }

})();
