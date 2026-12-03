document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const preview = document.querySelector('#dfms-live-preview');

    if (!preview) {
        return;
    }

    const fields = {
        type: document.querySelector('#dfms_campaign_type'),
        headline: document.querySelector('#dfms_campaign_headline'),
        description: document.querySelector('#dfms_campaign_description'),
        buttonText: document.querySelector('#dfms_campaign_button_text'),
        buttonUrl: document.querySelector('#dfms_campaign_button_url'),
        color: document.querySelector('#dfms_campaign_accent_color'),
        endDate: document.querySelector('#dfms_campaign_end_date')
    };

    const title = preview.querySelector('[data-dfms-preview-title]');
    const description = preview.querySelector('[data-dfms-preview-description]');
    const button = preview.querySelector('[data-dfms-preview-button]');
    const campaign = preview.querySelector('[data-dfms-preview-campaign]');
    const typeLabel = preview.querySelector('[data-dfms-preview-type]');

    if (!title || !description || !button || !campaign) {
        return;
    }


    // Countdown preview uses illustrative values until
    // campaign deadline controls are implemented.
    const countdown = document.createElement('div');
    countdown.className = 'dfms-preview-countdown';
    countdown.setAttribute('aria-label', 'Countdown design preview');

    const units = [
        ['--', 'Days'],
        ['--', 'Hours'],
        ['--', 'Minutes'],
        ['--', 'Seconds']
    ];

    units.forEach(function (unit) {
        const box = document.createElement('div');
        box.className = 'dfms-preview-countdown-unit';

        const number = document.createElement('span');
        number.className = 'dfms-preview-countdown-number';
        number.textContent = unit[0];

        const label = document.createElement('span');
        label.className = 'dfms-preview-countdown-label';
        label.textContent = unit[1];

        box.appendChild(number);
        box.appendChild(label);
        countdown.appendChild(box);
    });

    campaign.insertBefore(countdown, button);


    // Show countdown settings only for Countdown Timer campaigns.
    const countdownSettings = document.querySelector(
        '#dfms-countdown-settings'
    );

    function updateCountdownSettingsVisibility() {
        if (!countdownSettings || !fields.type) {
            return;
        }

        countdownSettings.hidden =
            fields.type.value !== 'countdown_timer';
    }


    // DFMS_REAL_COUNTDOWN_V1
    // Convert the site's local date/time to an absolute UTC timestamp.
    // This avoids using the browser's timezone for campaign deadlines.

    const siteTimezone = (
        typeof dfmsPreviewConfig !== 'undefined' &&
        dfmsPreviewConfig.timezone
    ) ? dfmsPreviewConfig.timezone : 'UTC';

    function parseSiteDeadline(value) {
        if (!/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/.test(value)) {
            return null;
        }

        const parts = value.match(/\d+/g).map(Number);

        const wallTime = Date.UTC(
            parts[0],
            parts[1] - 1,
            parts[2],
            parts[3],
            parts[4]
        );

        const checked = new Date(wallTime);

        if (
            checked.getUTCFullYear() !== parts[0] ||
            checked.getUTCMonth() !== parts[1] - 1 ||
            checked.getUTCDate() !== parts[2] ||
            checked.getUTCHours() !== parts[3] ||
            checked.getUTCMinutes() !== parts[4]
        ) {
            return null;
        }

        // WordPress may use a fixed UTC offset instead of a timezone name.
        const fixed = siteTimezone.match(/^([+-])(\d{2}):(\d{2})$/);

        if (fixed) {
            const minutes = (
                Number(fixed[2]) * 60 + Number(fixed[3])
            ) * (fixed[1] === '+' ? 1 : -1);

            return wallTime - minutes * 60000;
        }

        try {
            const formatter = new Intl.DateTimeFormat('en-GB', {
                timeZone: siteTimezone,
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hourCycle: 'h23'
            });

            function wallTimeAt(timestamp) {
                const values = {};

                formatter.formatToParts(new Date(timestamp))
                    .forEach(function (part) {
                        if (part.type !== 'literal') {
                            values[part.type] = Number(part.value);
                        }
                    });

                return Date.UTC(
                    values.year,
                    values.month - 1,
                    values.day,
                    values.hour,
                    values.minute,
                    values.second
                );
            }

            let guess = wallTime;

            // Resolve the offset for the actual selected date.
            // This also handles normal daylight-saving changes.
            for (let i = 0; i < 5; i++) {
                const difference = wallTime - wallTimeAt(guess);
                if (difference === 0) {
                    break;
                }
                guess += difference;
            }

            // A nonexistent local time during a DST transition is invalid.
            if (wallTimeAt(guess) !== wallTime) {
                return null;
            }

            return guess;
        } catch (error) {
            return null;
        }
    }

    const countdownNumbers = countdown.querySelectorAll(
        '.dfms-preview-countdown-number'
    );


    // DFMS_EXPIRATION_PREVIEW_V1
    const expiryActionField = document.querySelector(
        '#dfms_campaign_expiry_action'
    );

    const expiryMessageField = document.querySelector(
        '#dfms_campaign_expiry_message'
    );

    const expiredMessage = document.createElement('div');
    expiredMessage.className = 'dfms-preview-expired-message';
    expiredMessage.hidden = true;
    campaign.appendChild(expiredMessage);

    const hiddenNotice = document.createElement('div');
    hiddenNotice.className = 'dfms-preview-hidden-notice';
    hiddenNotice.textContent =
        'This campaign is hidden because its countdown has expired.';
    hiddenNotice.hidden = true;
    campaign.parentNode.appendChild(hiddenNotice);

    function applyExpirationState(expired) {
        const type = fields.type ? fields.type.value : 'popup';
        const action = expiryActionField
            ? expiryActionField.value
            : 'hide';

        const isExpiredCountdown =
            type === 'countdown_timer' && expired;

        const hide = isExpiredCountdown && action === 'hide';
        const showMessage =
            isExpiredCountdown && action === 'message';

        campaign.hidden = hide;
        hiddenNotice.hidden = !hide;

        expiredMessage.hidden = !showMessage;

        title.hidden = showMessage;
        description.hidden = showMessage;
        button.hidden = showMessage;
        countdown.hidden = showMessage;

        if (showMessage) {
            expiredMessage.textContent =
                expiryMessageField && expiryMessageField.value.trim()
                    ? expiryMessageField.value.trim()
                    : 'This offer has ended.';
        }
    }

    function updateCountdown() {
        const raw = fields.endDate ? fields.endDate.value : '';

        if (!raw) {
            countdownNumbers.forEach(function (number) {
                number.textContent = '--';
            });

            countdown.setAttribute(
                'aria-label',
                'Select a countdown end date'
            );

            applyExpirationState(false);
            return;
        }

        const deadline = parseSiteDeadline(raw);

        if (deadline === null) {
            countdownNumbers.forEach(function (number) {
                number.textContent = '--';
            });

            countdown.setAttribute(
                'aria-label',
                'Invalid countdown deadline'
            );

            applyExpirationState(false);
            return;
        }

        let remaining = Math.max(
            0,
            Math.ceil((deadline - Date.now()) / 1000)
        );

        const days = Math.floor(remaining / 86400);
        remaining %= 86400;

        const hours = Math.floor(remaining / 3600);
        remaining %= 3600;

        const minutes = Math.floor(remaining / 60);
        const seconds = remaining % 60;

        const values = [days, hours, minutes, seconds];

        countdownNumbers.forEach(function (number, index) {
            number.textContent = String(values[index]).padStart(2, '0');
        });

        const expired = deadline <= Date.now();

        countdown.setAttribute(
            'aria-label',
            expired
                ? 'Countdown finished'
                : days + ' days ' + hours + ' hours ' +
                  minutes + ' minutes ' + seconds + ' seconds remaining'
        );

        applyExpirationState(expired);
    }


    // Display the expired message field only when needed.
    const expiryAction = document.querySelector(
        '#dfms_campaign_expiry_action'
    );

    const expiryMessageSettings = document.querySelector(
        '#dfms-expiry-message-settings'
    );

    function updateExpiryMessageVisibility() {
        if (!expiryAction || !expiryMessageSettings) {
            return;
        }

        expiryMessageSettings.hidden =
            expiryAction.value !== 'message';
    }


    // Popup Settings visibility.
    const popupSettings = document.querySelector(
        '#dfms-popup-settings'
    );

    const popupTrigger = document.querySelector(
        '#dfms_campaign_popup_trigger'
    );

    const popupDelaySettings = document.querySelector(
        '#dfms-popup-delay-settings'
    );

    function updatePopupDelayVisibility() {
        if (!popupTrigger || !popupDelaySettings) {
            return;
        }

        popupDelaySettings.hidden = popupTrigger.value !== 'delay';
    }

    function updatePopupSettingsVisibility() {
        if (!popupSettings || !fields.type) {
            return;
        }

        popupSettings.hidden = fields.type.value !== 'popup';

        updatePopupDelayVisibility();
    }

    function updatePreview() {
        const type = fields.type ? fields.type.value : 'popup';

        const headline = fields.headline && fields.headline.value.trim()
            ? fields.headline.value.trim()
            : 'Special Offer!';

        const descriptionText =
            fields.description && fields.description.value.trim()
                ? fields.description.value.trim()
                : 'Discover our latest promotion.';

        const buttonText =
            fields.buttonText && fields.buttonText.value.trim()
                ? fields.buttonText.value.trim()
                : 'Shop Now';

        const color =
            fields.color && /^#[0-9a-fA-F]{6}$/.test(fields.color.value)
                ? fields.color.value
                : '#635bff';

        title.textContent = headline;
        description.textContent = descriptionText;
        button.textContent = buttonText;

        campaign.style.setProperty('--dfms-preview-accent', color);

        campaign.classList.remove(
            'dfms-preview-popup',
            'dfms-preview-announcement_bar',
            'dfms-preview-countdown_timer'
        );

        campaign.classList.add('dfms-preview-' + type);

        if (typeLabel) {
            const labels = {
                popup: 'Popup Preview',
                announcement_bar: 'Announcement Bar Preview',
                countdown_timer: 'Countdown Timer Preview'
            };

            typeLabel.textContent = labels[type] || 'Campaign Preview';
        }

        if (fields.buttonUrl) {
            button.dataset.url = fields.buttonUrl.value.trim();
        }

        updateCountdown();
    }

    Object.values(fields).forEach(function (field) {
        if (field) {
            field.addEventListener('input', updatePreview);
            field.addEventListener('change', updatePreview);
        }
    });

    // Refresh expiration preview when its settings change.
    [expiryActionField, expiryMessageField].forEach(function (field) {
        if (field) {
            field.addEventListener('change', updateCountdown);
            field.addEventListener('input', updateCountdown);
        }
    });

    updateCountdownSettingsVisibility();
    updateExpiryMessageVisibility();
    updatePopupSettingsVisibility();

    if (popupTrigger) {
        popupTrigger.addEventListener(
            'change',
            updatePopupDelayVisibility
        );
    }

    if (fields.type) {
        fields.type.addEventListener(
            'change',
            updatePopupSettingsVisibility
        );
    }

    if (expiryAction) {
        expiryAction.addEventListener(
            'change',
            updateExpiryMessageVisibility
        );
    }

    if (fields.type) {
        fields.type.addEventListener(
            'change',
            updateCountdownSettingsVisibility
        );
    }

    updatePreview();

    // Reveal the correctly initialized campaign design.
    preview.classList.add('dfms-preview-ready');

    // Keep the countdown ticking while the editor is open.
    window.setInterval(function () {
        if (fields.type && fields.type.value === 'countdown_timer') {
            updateCountdown();
        }
    }, 1000);
});
