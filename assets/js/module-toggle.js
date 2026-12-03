document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    document.querySelectorAll('.dfms-module-checkbox').forEach(function (input) {
        input.addEventListener('change', async function () {
            const card = input.closest('[data-dfms-module]');
            const badge = card.querySelector('[data-dfms-status]');
            const feedback = card.querySelector('.dfms-toggle-feedback');

            const previous = !input.checked;
            const requested = input.checked;

            input.disabled = true;
            feedback.textContent = 'Saving...';

            try {
                const body = new URLSearchParams();
                body.set('action', 'dfms_toggle_module');
                body.set('nonce', dfmsToggle.nonce);
                body.set('module', input.dataset.module);
                body.set('enabled', requested ? '1' : '0');

                const response = await fetch(dfmsToggle.ajaxUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: body.toString()
                });

                const result = await response.json();

                if (!response.ok || !result.success ||
                    result.data.enabled !== requested) {
                    throw new Error(
                        result.data && result.data.message
                            ? result.data.message
                            : 'Unable to save setting.'
                    );
                }

                badge.textContent = requested ? '● Enabled' : '● Disabled';

                badge.classList.toggle('dfms-status-enabled', requested);
                badge.classList.toggle('dfms-status-disabled', !requested);

                feedback.textContent = 'Saved successfully.';

            } catch (error) {
                input.checked = previous;
                feedback.textContent = error.message || 'Save failed.';
            } finally {
                input.disabled = false;
            }
        });
    });
});
