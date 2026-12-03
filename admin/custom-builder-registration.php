<?php
/**
 * DoorFall Marketing Studio
 * Campaign builder registration.
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once DFMS_PATH . 'admin/campaign-design-settings.php';
require_once DFMS_PATH . 'admin/custom-builder-save.php';
require_once DFMS_PATH . 'admin/custom-builder-create.php';
require_once DFMS_PATH . 'admin/custom-builder-routing.php';
require_once DFMS_PATH . 'admin/custom-campaign-builder.php';
require_once DFMS_PATH . 'admin/custom-builder-picker.php';

/**
 * Register the new builder without replacing the existing editor.
 */
add_action('admin_menu', function () {

    add_submenu_page(
        'doorfall-marketing-studio',
        'Campaign Builder',
        'Campaign Builder',
        'edit_posts',
        'dfms-custom-builder',
        'dfms_custom_builder_preview_page',
        1
    );

}, 30);

/**
 * Display an existing campaign in the read-only builder.
 */
function dfms_custom_builder_preview_page() {

    if (!current_user_can('edit_posts')) {
        wp_die(
            esc_html__('Access denied.', 'doorfall-marketing-studio')
        );
    }

    $campaign_id = 0;

    if (
        isset($_GET['campaign_id']) && // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        is_scalar($_GET['campaign_id']) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
    ) {
        $campaign_id = absint(
            wp_unslash($_GET['campaign_id']) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        );
    }

    // DFMS_CLEAN_BUILDER_ENTRY_V1
    // Open a clean campaign editor unless a specific
    // existing campaign has been requested.

    dfms_render_custom_campaign_builder($campaign_id);
}

/**
 * Load styles only for the new builder page.
 */
add_action('admin_enqueue_scripts', function ($hook) {

    if (
        $hook !==
        'marketing-studio_page_dfms-custom-builder'
    ) {
        return;
    }

    wp_enqueue_style(
        'dfms-custom-campaign-builder',
        DFMS_URL . 'assets/css/custom-campaign-builder.css',
        array(),
        filemtime(
            DFMS_PATH . 'assets/css/custom-campaign-builder.css'
        )
    );

    // Load the original live preview styles and controller.
    wp_enqueue_style(
        'dfms-campaign-preview',
        DFMS_URL . 'assets/css/campaign-preview.css',
        array(),
        filemtime(DFMS_PATH . 'assets/css/campaign-preview.css')
    );

    wp_enqueue_script(
        'dfms-campaign-preview',
        DFMS_URL . 'assets/js/campaign-preview.js',
        array(),
        filemtime(DFMS_PATH . 'assets/js/campaign-preview.js'),
        true
    );

    // Inline publishing validation for the custom builder.
    wp_enqueue_script(
        'dfms-custom-builder-validation',
        DFMS_URL . 'assets/js/custom-builder-validation.js',
        array(),
        filemtime(
            DFMS_PATH . 'assets/js/custom-builder-validation.js'
        ),
        true
    );

    // Universal Design Settings live preview.
    wp_enqueue_script(
        'dfms-custom-builder-design-preview',
        DFMS_URL . 'assets/js/custom-builder-design-preview.js',
        array('dfms-campaign-preview'),
        filemtime(
            DFMS_PATH . 'assets/js/custom-builder-design-preview.js'
        ),
        true
    );

    wp_localize_script(
        'dfms-campaign-preview',
        'dfmsPreviewConfig',
        array(
            'timezone' => wp_timezone_string(),
        )
    );
});


// DFMS_BRANDED_ADMIN_MENU_V1
// Branding applies only to DoorFall Marketing Studio.
add_action('admin_enqueue_scripts', function () {

    wp_enqueue_style(
        'dfms-studio-admin-menu',
        DFMS_URL . 'assets/css/studio-admin-menu.css',
        array(),
        filemtime(
            DFMS_PATH . 'assets/css/studio-admin-menu.css'
        )
    );

});


// DFMS_SHARED_HEADER_V1
add_action('admin_enqueue_scripts', function ($hook) {

    if (!in_array($hook, array(
        'toplevel_page_doorfall-marketing-studio',
        'marketing-studio_page_dfms-custom-builder'
    ), true)) {
        return;
    }

    wp_enqueue_style(
        'dfms-studio-shared-header',
        DFMS_URL . 'assets/css/studio-shared-header.css',
        array(),
        filemtime(
            DFMS_PATH . 'assets/css/studio-shared-header.css'
        )
    );

}, 100);

// DFMS_CAMPAIGN_LIST_V1
// Preview-only custom campaign management page.
require_once DFMS_PATH . 'admin/custom-campaign-list.php';

add_action('admin_menu', function () {

    add_submenu_page(
        'doorfall-marketing-studio',
        'All Campaigns',
        'All Campaigns',
        'manage_options',
        'dfms-campaigns-preview',
        'dfms_render_custom_campaign_list'
    );

}, 40);

add_action('admin_enqueue_scripts', function ($hook) {

    if ($hook !== 'marketing-studio_page_dfms-campaigns-preview') {
        return;
    }

    wp_enqueue_style(
        'dfms-custom-campaign-list',
        DFMS_URL . 'assets/css/custom-campaign-list.css',
        array(),
        filemtime(DFMS_PATH . 'assets/css/custom-campaign-list.css')
    );

});


// Remove the duplicate native campaign menu.
add_action('admin_menu', function () {

    remove_submenu_page(
        'doorfall-marketing-studio',
        'edit.php?post_type=dfms_campaign'
    );

}, 998);
