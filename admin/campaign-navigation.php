<?php
/**
 * DoorFall Marketing Studio campaign navigation.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add a return link to the WordPress admin toolbar
 * on campaign management screens.
 */
add_action('admin_bar_menu', function ($admin_bar) {

    if (!is_admin() || !current_user_can('manage_options')) {
        return;
    }

    $screen = get_current_screen();

    if (!$screen || $screen->post_type !== 'dfms_campaign') {
        return;
    }

    $admin_bar->add_node(array(
        'id'    => 'dfms-back-to-studio',
        'title' => '← Back to Marketing Studio',
        'href'  => admin_url(
            'admin.php?page=doorfall-marketing-studio'
        ),
        'meta'  => array(
            'title' => 'Return to DoorFall Marketing Studio',
        ),
    ));

}, 100);
