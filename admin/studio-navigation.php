<?php
/**
 * DoorFall Marketing Studio navigation.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register explicit dashboard and campaign creation links.
 */
add_action('admin_menu', function () {

    add_submenu_page(
        'doorfall-marketing-studio',
        'Marketing Studio Dashboard',
        'Dashboard',
        'manage_options',
        'doorfall-marketing-studio',
        'dfms_render_dashboard',
        0
    );
    // DFMS_SINGLE_BUILDER_MENU_V1
    // Campaign creation belongs inside Campaign Builder.

}, 20);

/**
 * Keep the Studio dashboard selected when viewing it.
 */
add_filter('submenu_file', function ($submenu_file, $parent_file) {

    if ($parent_file !== 'doorfall-marketing-studio') {
        return $submenu_file;
    }

    if (isset($_GET['page']) && is_string($_GET['page']) && // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        sanitize_key(wp_unslash($_GET['page'])) === 'doorfall-marketing-studio') { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        return 'doorfall-marketing-studio';
    }

    return $submenu_file;

}, 20, 2);
