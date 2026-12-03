/**
 * DoorFall Marketing Studio
 * Universal Design Settings — Live Preview
 *
 * Runs only in the new Campaign Builder.
 */

(function () {
    'use strict';

    function initializeDesignPreview() {

        const builder = document.querySelector('.dfms-builder');

        if (!builder) {
            return;
        }

        const campaign = builder.querySelector(
            '[data-dfms-preview-campaign]'
        );

        if (!campaign) {
            return;
        }

        const fields = {
            background: document.getElementById(
                'dfms_design_background'
            ),
            text: document.getElementById(
                'dfms_design_text'
            ),
            button_background: document.getElementById(
                'dfms_design_button_background'
            ),
            button_text: document.getElementById(
                'dfms_design_button_text'
            )
        };

        function validColor(value) {
            return /^#[0-9a-fA-F]{6}$/.test(value);
        }

        function updateDesignPreview() {

            const colors = {};

            Object.keys(fields).forEach(function (key) {

                const field = fields[key];

                if (!field || !validColor(field.value)) {
                    return;
                }

                colors[key] = field.value;

                // Keep the hex code displayed beside each color picker
                // synchronized with the selected value.
                const container = field.closest(
                    '.dfms-design-color-control'
                );

                const code = container
                    ? container.querySelector('code')
                    : null;

                if (code) {
                    code.textContent = field.value.toUpperCase();
                }
            });

            if (colors.background) {
                campaign.style.setProperty(
                    '--dfms-preview-accent',
                    colors.background
                );

                campaign.style.setProperty(
                    '--dfms-design-background',
                    colors.background
                );
            }

            if (colors.text) {
                campaign.style.setProperty(
                    '--dfms-design-text',
                    colors.text
                );
            }

            if (colors.button_background) {
                campaign.style.setProperty(
                    '--dfms-design-button-background',
                    colors.button_background
                );
            }

            if (colors.button_text) {
                campaign.style.setProperty(
                    '--dfms-design-button-text',
                    colors.button_text
                );
            }
        }

        Object.values(fields).forEach(function (field) {

            if (!field) {
                return;
            }

            field.addEventListener(
                'input',
                updateDesignPreview
            );

            field.addEventListener(
                'change',
                updateDesignPreview
            );
        });

        updateDesignPreview();


    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initializeDesignPreview
        );
    } else {
        initializeDesignPreview();
    }

})();
