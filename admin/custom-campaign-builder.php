<?php
/**
 * DoorFall Marketing Studio
 * Custom Campaign Builder
 *
 * Fixed-layout editor foundation.
 *
 * This component is not activated yet.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Render the custom campaign builder.
 *
 * Existing campaign information is displayed read-only
 * until the new secure saving system is implemented.
 */
function dfms_render_custom_campaign_builder($campaign_id = 0) {

    if (!current_user_can('edit_posts')) {
        wp_die(
            esc_html__('You do not have permission to edit campaigns.', 'doorfall-marketing-studio')
        );
    }

    $campaign = null;

    if ($campaign_id) {
        $campaign = get_post(absint($campaign_id));

        if (
            !$campaign ||
            $campaign->post_type !== 'dfms_campaign' ||
            !current_user_can('edit_post', $campaign->ID)
        ) {
            wp_die(
                esc_html__('Campaign not found or access denied.', 'doorfall-marketing-studio')
            );
        }
    }

    // DFMS_UNIFIED_BUILDER_V1
    // Display all editor controls before the first save.
    if (!$campaign) {

        $post_type = get_post_type_object('dfms_campaign');

        if (
            !$post_type ||
            !current_user_can($post_type->cap->create_posts)
        ) {
            wp_die('You cannot create campaigns.');
        }

        $campaign = (object) array(
            'ID'          => 0,
            'post_type'   => 'dfms_campaign',
            'post_title'  => '',
            'post_status' => 'draft',
        );
    }

    $title = $campaign->post_title;
    $status = $campaign ? $campaign->post_status : 'draft';

    ?>

    <div class="wrap dfms-builder">

        <?php if ($campaign) : ?>
            <!-- DFMS_BUILDER_FORM_V1 -->
            <form
                method="post"
                action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
                id="dfms-builder-form"
                data-save-url="<?php echo esc_url(
                    admin_url('admin-ajax.php')
                ); ?>"
            >
                <input type="hidden" name="action"
                       value="dfms_builder_save">
                <input type="hidden" name="campaign_id"
                       value="<?php echo esc_attr($campaign->ID); ?>">
        <?php endif; ?>

        <?php if (
            $campaign &&
            isset($_GET['saved']) && // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
            $_GET['saved'] === '1' // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        ) : ?>
            <div class="notice notice-success is-dismissible">
                <p>Campaign saved successfully.</p>
            </div>
        <?php endif; ?>

        <?php if (
            $campaign &&
            $campaign->post_status === 'draft' &&
            isset($_GET['unpublished']) && // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
            $_GET['unpublished'] === '1' // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        ) : ?>
            <div class="notice notice-success is-dismissible">
                <p>Campaign unpublished. Existing saved settings and records are preserved.</p>
            </div>
        <?php endif; ?>

        <div class="dfms-builder-header dfms-studio-hero">

            <div>
                <div class="dfms-edition-heading">
    <h1>Campaign Builder</h1>
    <?php dfms_render_header_edition(); ?>
</div>

                <!-- DFMS_BUILDER_NAV_V1 -->
                <nav class="dfms-builder-navigation"
                     aria-label="Campaign navigation">

                    <a href="<?php echo esc_url(
                        admin_url('admin.php?page=dfms-campaigns-preview')
                    ); ?>">
                        All Campaigns
                    </a>

                    <a href="<?php echo esc_url(
                        admin_url('admin.php?page=dfms-custom-builder&create=1')
                    ); ?>">
                        New Campaign
                    </a>

                    <a href="<?php echo esc_url(
                        admin_url('admin.php?page=doorfall-marketing-studio')
                    ); ?>">
                        Marketing Studio
                    </a>

                </nav>
            </div>

            <div class="dfms-builder-actions">

                <?php if ($campaign) : ?>
                    <!-- DFMS_HEADER_CHECK_V1 -->
                    <button
                        type="button"
                        id="dfms-header-campaign-check"
                        class="dfms-header-check"
                        aria-label="Go to Campaign Check"
                        aria-controls="dfms-campaign-check-panel"
                    >
                        <span
                            class="dfms-header-check-dot"
                            aria-hidden="true"
                        ></span>
                        <span id="dfms-header-check-label">
                            Checking campaign…
                        </span>
                    </button>
                <?php endif; ?>

                <!-- DFMS_CAMPAIGN_UNPUBLISH_V1 -->

                <span class="dfms-builder-status">
                    <?php
                    echo esc_html(
                        $campaign
                            ? (
                                $campaign->post_status === 'publish'
                                    ? 'Published'
                                    : ucfirst($campaign->post_status)
                            )
                            : 'New Campaign'
                    );
                    ?>
                </span>

                <?php if ($campaign) : ?>

                    <?php
                    // DFMS_STATUS_AWARE_BUTTONS_V1
                    $is_published = $campaign->post_status === 'publish';
                    $campaign_type_object = get_post_type_object('dfms_campaign');
                    $can_publish = $campaign_type_object &&
                        current_user_can(
                            $campaign_type_object->cap->publish_posts
                        );
                    ?>

                    <?php if (!$is_published) : ?>
                        <button
                            type="submit"
                            name="dfms_builder_status"
                            value="draft"
                            class="button"
                            formnovalidate
                        >
                            Save Draft
                        </button>
                    <?php elseif ($can_publish) : ?>
                        <button
                            type="submit"
                            name="dfms_builder_status"
                            value="unpublish"
                            class="button"
                            formnovalidate
                        >
                            Unpublish
                        </button>
                    <?php endif; ?>

                    <?php if ($can_publish) : ?>
                        <button
                            type="submit"
                            name="dfms_builder_status"
                            value="publish"
                            class="button button-primary"
                        >
                            <?php echo $is_published ? 'Update' : 'Publish'; ?>
                        </button>
                    <?php endif; ?>

                <?php else : ?>

                    <button type="button" class="button" disabled>
                        Save Draft
                    </button>

                    <button type="button"
                            class="button button-primary" disabled>
                        Publish / Update
                    </button>

                <?php endif; ?>
            </div>

        </div>

        <!-- DFMS_AJAX_BUILDER_INTERFACE_V1 -->

        <div id="dfms-ajax-save-notice"
             class="notice"
             role="status"
             aria-live="polite"
             style="display:none; margin:12px 0;">
            <p></p>
        </div>

        <!-- Unified Campaign Name -->
        <div class="dfms-builder-name">

            <label for="dfms-builder-title">
                <strong>Campaign Name</strong>
            </label>

            <input
                type="text"
                id="dfms-builder-title"
                name="dfms_builder_title"
                value="<?php echo esc_attr($title); ?>"
                class="large-text"
                maxlength="200"
                placeholder="Enter campaign name"
                required
            >

        </div>

        <div class="dfms-builder-layout">

            <div class="dfms-builder-left">

                <section class="dfms-builder-panel">
                    <h2>Campaign Settings</h2>

                    <div class="dfms-builder-panel-content">

                        <?php if ($campaign) : ?>

                            <?php
                            // DFMS_BUILDER_SETTINGS_V1
                            // Reuse the existing campaign settings renderer.
                            // DFMS_HIDE_LEGACY_ACCENT_V1
                            // Capture the reusable legacy settings markup,
                            // then omit only the duplicate Accent Color field.
                            ob_start();
                            dfms_render_campaign_settings($campaign);
                            $settings_html = ob_get_clean();

                            $settings_html = preg_replace(
                                '~<p>\s*<label\s+for="dfms_campaign_accent_color".*?</p>~s',
                                '',
                                $settings_html,
                                1
                            );

                            echo $settings_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

                            // DFMS_BUILDER_MODULE_HOOKS_V1
                            // Additional campaign settings supplied by modules.
                            do_action(
                                'dfms_builder_module_settings',
                                $campaign
                            );
                            
                            ?>

                        <?php else : ?>

                            <p>Create a campaign to configure its settings.</p>

                        <?php endif; ?>

                    </div>
                </section>

                <section class="dfms-builder-panel">
                    <h2>Design Settings</h2>

                    <div class="dfms-builder-panel-content">

                        <?php if ($campaign) : ?>

                            <?php
                            // DFMS_BUILDER_DESIGN_V1
                            dfms_render_campaign_design_settings(
                                $campaign->ID
                            );

                            // Module-specific appearance controls.
                            do_action(
                                'dfms_builder_module_design',
                                $campaign
                            );
                            ?>

                        <?php else : ?>

                            <p>Create a campaign to configure its design.</p>

                        <?php endif; ?>

                    </div>
                </section>

                <section
                    id="dfms-campaign-check-panel"
                    class="dfms-builder-panel"
                >
                    <h2>Campaign Check</h2>

                    <div class="dfms-builder-panel-content">

                        <?php if ($campaign) : ?>

                            <?php
                            // DFMS_BUILDER_CHECK_V1
                            // Reuse the existing campaign validation.
                            dfms_render_campaign_validation($campaign);

                            // Module-specific validation information.
                            do_action(
                                'dfms_builder_module_check',
                                $campaign
                            );
                            ?>

                        <?php else : ?>

                            <p>Create a campaign to check its settings.</p>

                        <?php endif; ?>

                    </div>
                </section>

            </div>

            <div class="dfms-builder-right">

                <section class="dfms-builder-panel dfms-builder-preview">
                    <h2>Live Campaign Preview</h2>

                    <div class="dfms-builder-panel-content">

                        <?php if ($campaign) : ?>

                            <?php
                            // DFMS_BUILDER_PREVIEW_V1
                            // Reuse the existing live campaign preview.
                            dfms_render_campaign_preview($campaign);

                            // Module-specific live previews.
                            do_action(
                                'dfms_builder_module_preview',
                                $campaign
                            );
                            ?>

                        <?php else : ?>

                            <p>Select an existing campaign to see its preview.</p>

                        <?php endif; ?>

                    </div>
                </section>

            </div>

        </div>

        <?php if ($campaign) : ?>
            </form>
        <?php endif; ?>

    </div>

    <?php
}
