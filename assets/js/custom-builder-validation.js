/**
 * DoorFall Marketing Studio
 * DFMS_INLINE_VALIDATION_V1
 *
 * Keep normal publishing errors inside the Campaign Builder.
 * Server-side validation remains authoritative.
 */

(function () {
    'use strict';

    // DFMS_MODULE_LIVE_VALIDATION_V1
    const moduleValidators = new Map();

    window.DFMSCampaignValidation = {
        register: function (type, validator) {

            if (
                typeof type !== 'string' ||
                typeof validator !== 'function'
            ) {
                return;
            }

            moduleValidators.set(type, validator);

            document.dispatchEvent(
                new Event('dfms:validation-refresh')
            );
        }
    };

    function initialize() {
        const form = document.getElementById('dfms-builder-form');

        if (!form) {
            return;
        }

        const panels = Array.from(
            document.querySelectorAll('.dfms-builder-panel')
        );

        const checkPanel = panels.find(function (panel) {
            const heading = panel.querySelector(':scope > h2');
            return heading &&
                heading.textContent.trim() === 'Campaign Check';
        });

        if (!checkPanel) {
            return;
        }

        // DFMS_HEADER_CHECK_V1
        const headerIndicator = document.getElementById(
            'dfms-header-campaign-check'
        );

        const headerLabel = document.getElementById(
            'dfms-header-check-label'
        );

        function updateHeaderCheck(warnings) {
            if (!headerIndicator || !headerLabel) {
                return;
            }

            const count = warnings.length;
            const ready = count === 0;

            // DFMS_PUBLISHED_HEADER_STATUS_V1
            const savedStatus = form.querySelector(
                '.dfms-builder-status'
            );

            const published = savedStatus &&
                savedStatus.textContent.trim() === 'Published';

            headerLabel.textContent = ready
                ? (published ? 'Published' : 'Ready to publish')
                : count + (
                    count === 1
                        ? ' setting to complete'
                        : ' settings to complete'
                );

            headerIndicator.classList.toggle(
                'dfms-header-check-ready',
                ready
            );

            headerIndicator.setAttribute(
                'aria-label',
                ready
                    ? (
                        published
                            ? 'Campaign published. Go to Campaign Check'
                            : 'Campaign complete. Go to Campaign Check'
                    )
                    : count + ' warnings. Go to Campaign Check'
            );
        }

        if (headerIndicator) {
            headerIndicator.addEventListener(
                'click',
                function () {
                    checkPanel.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            );
        }

        const content = checkPanel.querySelector(
            '.dfms-builder-panel-content'
        );

        if (!content) {
            return;
        }

        const savedCheck = content.querySelector(
            '.dfms-campaign-check'
        );

        const notice = document.createElement('div');
        notice.className = 'dfms-builder-validation-notice';
        notice.setAttribute('role', 'alert');
        notice.setAttribute('aria-live', 'assertive');
        notice.hidden = true;

        content.prepend(notice);

        function value(name) {
            const field = form.elements.namedItem(name);

            if (!field || !('value' in field)) {
                return '';
            }

            return String(field.value).trim();
        }

        function validURL(url) {
            try {
                const parsed = new URL(url);
                return parsed.protocol === 'http:' ||
                    parsed.protocol === 'https:';
            } catch (error) {
                return false;
            }
        }

        function getWarnings() {
            const warnings = [];

            const type = value('dfms_campaign_type');
            const title = value('dfms_builder_title');
            const headline = value('dfms_campaign_headline');
            const description = value('dfms_campaign_description');
            const buttonText = value('dfms_campaign_button_text');
            const buttonURL = value('dfms_campaign_button_url');

            // DFMS_DYNAMIC_LIVE_TYPES_V1
            // The server-generated selector is the source
            // of available campaign types.
            const typeSelect = document.getElementById(
                'dfms_campaign_type'
            );

            const validType = typeSelect &&
                Array.from(typeSelect.options).some(
                    option =>
                        option.value === type &&
                        option.value !== '' &&
                        !option.disabled
                );

            if (!validType) {
                warnings.push('Select an available campaign type.');
            }

            if (!title) {
                warnings.push('Campaign title is missing.');
            }

            if (!headline) {
                warnings.push('Headline is missing.');
            }

            if (!description) {
                warnings.push('Description is missing.');
            }

            if (type === 'popup') {
                if (!buttonText) {
                    warnings.push('Button Text is missing.');
                }
                if (!buttonURL) {
                    warnings.push('Button URL is missing.');
                }
            } else {
                if (buttonText && !buttonURL) {
                    warnings.push('Button URL is missing.');
                }
                if (buttonURL && !buttonText) {
                    warnings.push('Button Text is missing.');
                }
            }

            if (
                buttonURL &&
                !validURL(buttonURL)
            ) {
                warnings.push('Button URL is invalid.');
            }

            if (
                type === 'countdown_timer' &&
                !value('dfms_campaign_end_date')
            ) {
                warnings.push('Countdown End Date is missing.');
            }

            const validator = moduleValidators.get(type);

            if (validator) {
                try {
                    const moduleWarnings = validator(form);

                    if (!Array.isArray(moduleWarnings)) {
                        throw new Error('Invalid validation response');
                    }

                    moduleWarnings.forEach(function (warning) {
                        if (
                            typeof warning === 'string' &&
                            warning.trim()
                        ) {
                            warnings.push(warning);
                        }
                    });

                } catch (error) {
                    warnings.push(
                        'Campaign module validation is unavailable.'
                    );
                }
            }

            return Array.from(new Set(warnings));
        }

        function showWarnings(warnings) {
            updateHeaderCheck(warnings);
            notice.replaceChildren();

            // DFMS_CONTINUOUS_VALIDATION_V1
            // Always reflect the current form values.
            if (savedCheck) {
                savedCheck.hidden = true;
            }

            if (warnings.length === 0) {
                notice.classList.add('dfms-validation-success');
                notice.textContent =
                    '✓ All required campaign settings are complete.';
                notice.hidden = false;
                return;
            }

            notice.classList.remove('dfms-validation-success');

            const heading = document.createElement('strong');
            heading.textContent = attemptedPublish
                ? 'Campaign cannot be published yet'
                : 'Campaign Check — settings to complete';

            const explanation = document.createElement('p');
            explanation.textContent =
                'Complete these settings before publishing:';

            const list = document.createElement('ul');

            warnings.forEach(function (message) {
                const item = document.createElement('li');
                item.textContent = message;
                list.appendChild(item);
            });

            notice.append(heading, explanation, list);
            notice.hidden = false;

            // Avoid contradictory saved-state messages.
            if (savedCheck) {
                savedCheck.hidden = true;
            }
        }

        // DFMS_AJAX_BUILDER_INTERFACE_V1

        let saving = false;

        const saveNotice = document.getElementById(
            'dfms-ajax-save-notice'
        );

        function showSaveNotice(message, type) {

            if (!saveNotice) return;

            saveNotice.className = 'notice notice-' + type;

            saveNotice.querySelector('p').textContent =
                message;

            saveNotice.style.display = 'block';
        }

        function updateStatusActions(data) {

            const actions = form.querySelector(
                '.dfms-builder-actions'
            );

            if (!actions) return;

            const status = actions.querySelector(
                '.dfms-builder-status'
            );

            if (status) {
                status.textContent = data.status_label;
            }

            actions.querySelectorAll(
                '[name="dfms_builder_status"]'
            ).forEach(function (button) {
                button.remove();
            });

            const published = data.status === 'publish';

            function addButton(label, value, primary) {

                const button = document.createElement(
                    'button'
                );

                button.type = 'submit';
                button.name = 'dfms_builder_status';
                button.value = value;
                button.textContent = label;

                button.className = primary
                    ? 'button button-primary'
                    : 'button';

                if (!primary) {
                    button.formNoValidate = true;
                }

                actions.appendChild(button);
            }

            if (!published) {
                addButton('Save Draft', 'draft', false);
            } else if (data.can_publish) {
                addButton('Unpublish', 'unpublish', false);
            }

            if (data.can_publish) {
                addButton(
                    published ? 'Update' : 'Publish',
                    'publish',
                    true
                );
            }
        }

        async function saveInBackground(event, operation) {

            if (
                !form.dataset.saveUrl ||
                typeof window.fetch !== 'function'
            ) {
                return;
            }

            event.preventDefault();

            if (saving) return;

            saving = true;

            const data = new FormData(form);

            data.set('action', 'dfms_builder_save');
            data.set('dfms_builder_status', operation);

            const buttons = Array.from(
                form.querySelectorAll(
                    '[name="dfms_builder_status"]'
                )
            );

            const originalStates = buttons.map(
                function (button) {
                    return {
                        button: button,
                        text: button.textContent,
                        disabled: button.disabled
                    };
                }
            );

            buttons.forEach(function (button) {
                button.disabled = true;
            });

            if (event.submitter) {
                event.submitter.textContent =
                    operation === 'unpublish'
                        ? 'Unpublishing…'
                        : 'Saving…';
            }

            form.setAttribute('aria-busy', 'true');

            showSaveNotice(
                operation === 'unpublish'
                    ? 'Unpublishing campaign…'
                    : 'Saving campaign…',
                'info'
            );

            try {

                const response = await fetch(
                    form.dataset.saveUrl,
                    {
                        method: 'POST',
                        credentials: 'same-origin',
                        body: data,
                        cache: 'no-store'
                    }
                );

                let result;

                try {
                    result = await response.json();
                } catch (error) {
                    throw new Error(
                        'The server returned an unexpected response. ' +
                        'Check the campaign status before retrying.'
                    );
                }

                if (
                    !response.ok ||
                    !result.success ||
                    !result.data
                ) {

                    const details = result.data || {};

                    if (
                        Array.isArray(details.warnings) &&
                        details.warnings.length
                    ) {
                        attemptedPublish = true;
                        showWarnings(details.warnings);
                    }

                    throw new Error(
                        details.message ||
                        'Unable to confirm campaign saving.'
                    );
                }

                const saved = result.data;

                // Synchronize the editor with the persisted campaign.
                const savedCampaignId = Number(saved.campaign_id);
                const campaignIdField = form.querySelector(
                    'input[name="campaign_id"]'
                );

                if (
                    !campaignIdField ||
                    !Number.isSafeInteger(savedCampaignId) ||
                    savedCampaignId <= 0
                ) {
                    throw new Error(
                        'Unable to confirm the saved campaign ID. ' +
                        'Reopen the campaign from All Campaigns.'
                    );
                }

                campaignIdField.value = String(savedCampaignId);

                // Preserve the saved campaign when refreshing the editor.
                const editorUrl = new URL(window.location.href);

                editorUrl.searchParams.set(
                    'campaign_id',
                    String(savedCampaignId)
                );

                editorUrl.searchParams.delete('saved');
                editorUrl.searchParams.delete('unpublished');

                window.history.replaceState(
                    window.history.state,
                    '',
                    editorUrl.toString()
                );

                updateStatusActions(saved);

                attemptedPublish = false;

                // Refresh header after successful saving.
                showWarnings(getWarnings());

                showSaveNotice(
                    saved.message ||
                    'Campaign saved successfully.',
                    'success'
                );

                document.dispatchEvent(
                    new CustomEvent(
                        'dfms:campaign-saved',
                        { detail: saved }
                    )
                );

            } catch (error) {

                showSaveNotice(
                    error.message ||
                    'Unable to confirm campaign saving.',
                    'error'
                );

            } finally {

                saving = false;

                form.removeAttribute('aria-busy');

                originalStates.forEach(function (state) {

                    if (state.button.isConnected) {
                        state.button.textContent = state.text;
                        state.button.disabled = state.disabled;
                    }
                });
            }
        }

        let attemptedPublish = false;

        // Check the campaign immediately on page load.
        showWarnings(getWarnings());

        form.addEventListener('submit', function (event) {
            const button = event.submitter;

            const requestedStatus = button &&
                button.name === 'dfms_builder_status'
                    ? button.value
                    : 'publish';

            // DFMS_CAMPAIGN_UNPUBLISH_V1

            if (requestedStatus === 'unpublish') {

                if (!window.confirm(
                    'Unpublish this campaign? ' +
                    'It will stop appearing on your website. ' +
                    'Existing saved settings and records will be preserved. ' +
                    'Unsaved changes will not be saved.'
                )) {
                    event.preventDefault();
                    return;
                }

                saveInBackground(event, requestedStatus);

                return;
            }

            // Save Draft remains available.
            if (requestedStatus === 'draft') {
                saveInBackground(event, requestedStatus);
                return;
            }

            attemptedPublish = true;

            const warnings = getWarnings();

            if (warnings.length === 0) {
                saveInBackground(event, requestedStatus);
                return;
            }

            event.preventDefault();

            showWarnings(warnings);

            checkPanel.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        });

        // Refresh warnings while correcting the form.
        function refreshWarnings() {
            showWarnings(getWarnings());
        }

        form.addEventListener('input', refreshWarnings);
        form.addEventListener('change', refreshWarnings);

        document.addEventListener(
            'dfms:validation-refresh',
            refreshWarnings
        );
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initialize
        );
    } else {
        initialize();
    }
})();
