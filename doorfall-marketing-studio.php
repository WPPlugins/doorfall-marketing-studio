<?php
/**
 * Plugin Name: DoorFall Marketing Studio
 * Description: Free WordPress and WooCommerce marketing studio with Popups, Announcement Bars and Countdown Timers.
 * Version: 1.0.2
 * Requires at least: 6.7
 * Requires PHP: 8.0
 * Author: DoorFall
 * Text Domain: doorfall-marketing-studio
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if (!defined('ABSPATH')) {
    exit;
}

define('DFMS_VERSION', '1.0.2');
define('DFMS_PATH', plugin_dir_path(__FILE__));
define('DFMS_URL', plugin_dir_url(__FILE__));

add_action('admin_menu', function () {
    add_menu_page(
        'DoorFall Marketing Studio',
        'Marketing Studio',
        'manage_options',
        'doorfall-marketing-studio',
        'dfms_render_dashboard',
        'dashicons-megaphone',
        30
    );
});


add_action('admin_enqueue_scripts', function ($hook) {
    if ($hook !== 'toplevel_page_doorfall-marketing-studio') {
        return;
    }

    wp_enqueue_style(
        'dfms-admin-dashboard',
        DFMS_URL . 'assets/css/admin-dashboard.css',
        array(),
        DFMS_VERSION
    );
});

require_once DFMS_PATH . 'includes/class-dfms-modules.php';
require_once DFMS_PATH . 'includes/class-dfms-campaigns.php';
require_once DFMS_PATH . 'admin/campaign-editor.php';
require_once DFMS_PATH . 'admin/campaign-navigation.php';



add_action('admin_enqueue_scripts', function ($hook) {
    if ($hook !== 'toplevel_page_doorfall-marketing-studio') {
        return;
    }

    wp_enqueue_script(
        'dfms-module-toggle',
        DFMS_URL . 'assets/js/module-toggle.js',
        array(),
        filemtime(DFMS_PATH . 'assets/js/module-toggle.js'),
        true
    );

    wp_localize_script(
        'dfms-module-toggle',
        'dfmsToggle',
        array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('dfms_toggle_module'),
        )
    );
});

require_once DFMS_PATH . 'admin/module-toggle.php';
require_once DFMS_PATH . 'admin/studio-edition.php';
require_once DFMS_PATH . 'admin/dashboard.php';
require_once DFMS_PATH . 'admin/studio-navigation.php';

/**
 * DFMS_HELP_CENTER_V1
 * Built-in Help & Documentation.
 */
if (is_admin()) {
    require_once DFMS_PATH . 'admin/help-center.php';
}


/**
 * DFMS_FRONTEND_BOOTSTRAP_V1
 *
 * Public-facing campaign integration.
 */
require_once DFMS_PATH . 'includes/class-dfms-frontend.php';

/**
 * DFMS_PUBLIC_COUNTDOWN_V1
 * Public Countdown Timer integration.
 */
require_once DFMS_PATH . 'includes/class-dfms-countdown.php';


/**
 * Load campaign styles when an Announcement Bar is available.
 */
add_action('wp_enqueue_scripts', function () {

    // DFMS_POPUP_BOOTSTRAP_V1
    $bars = DFMS_Frontend::get_visible_announcement_bars();
    $popups = DFMS_Frontend::get_popups();

    if (empty($bars) && empty($popups)) {
        return;
    }

    // Shared frontend stylesheet.
    wp_enqueue_style(
        'dfms-frontend',
        DFMS_URL . 'assets/css/frontend.css',
        array(),
        filemtime(DFMS_PATH . 'assets/css/frontend.css')
    );

    // Announcement Bar JavaScript.
    if (!empty($bars)) {
        wp_enqueue_script(
            'dfms-announcement-dismissal',
            DFMS_URL . 'assets/js/announcement-bar.js',
            array(),
            filemtime(DFMS_PATH . 'assets/js/announcement-bar.js'),
            true
        );
    }

    // Popup JavaScript.
    if (!empty($popups)) {
        wp_enqueue_script(
            'dfms-popup',
            DFMS_URL . 'assets/js/popup.js',
            array(),
            filemtime(DFMS_PATH . 'assets/js/popup.js'),
            true
        );
    }

});

/**
 * Display Announcement Bars immediately after the opening body tag.
 *
 * WordPress themes supporting wp_body_open() will render
 * the bars before the main website content.
 */
add_action(
    'wp_body_open',
    array('DFMS_Frontend', 'render_announcement_bars'),
    5
);

/**
 * Render Popup markup in the website footer.
 *
 * Popup markup remains hidden until the JavaScript
 * controller opens the first eligible campaign.
 */
add_action(
    'wp_footer',
    array('DFMS_Frontend', 'render_popups'),
    20
);


/**
 * Campaign validation warnings in WordPress Admin.
 */
require_once DFMS_PATH . 'admin/campaign-validation.php';

/**
 * Custom campaign builder.
 * Existing campaign editor remains active.
 */
if (is_admin()) {
    require_once DFMS_PATH . 'admin/custom-builder-registration.php';
}

/**
 * Administrator-only frontend design preview.
 */



/**
 * Shared edition heading styles.
 */
add_action('admin_enqueue_scripts', function () {

    $page = isset($_GET['page']) && is_string($_GET['page']) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        ? sanitize_key(wp_unslash($_GET['page'])) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        : '';

    if (
        $page !== 'doorfall-marketing-studio' &&
        strpos($page, 'dfms-') !== 0
    ) {
        return;
    }

    wp_enqueue_style(
        'dfms-studio-shared-header',
        DFMS_URL . 'assets/css/studio-shared-header.css',
        array(),
        filemtime(DFMS_PATH . 'assets/css/studio-shared-header.css')
    );

}, 99);

