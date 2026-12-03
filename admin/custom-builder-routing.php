<?php
/**
 * DoorFall Marketing Studio
 * Custom Campaign Builder Routing
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Return the custom builder URL.
 */
function dfms_builder_url($campaign_id = 0) {

    $args = array(
        'page' => 'dfms-custom-builder',
    );

    if ($campaign_id > 0) {
        $args['campaign_id'] = absint($campaign_id);
    } else {
        $args['create'] = '1';
    }

    return add_query_arg(
        $args,
        admin_url('admin.php')
    );
}

/**
 * Replace standard WordPress campaign editing links.
 */
add_filter('get_edit_post_link', function (
    $link,
    $post_id,
    $context
) {

    if (get_post_type($post_id) !== 'dfms_campaign') {
        return $link;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return $link;
    }

    return dfms_builder_url($post_id);

}, 20, 3);

/**
 * Redirect the standard Create Campaign screen.
 */
add_action('load-post-new.php', function () {

    $screen = get_current_screen();

    if (
        !$screen ||
        $screen->post_type !== 'dfms_campaign'
    ) {
        return;
    }

    $post_type = get_post_type_object('dfms_campaign');

    if (
        !$post_type ||
        !current_user_can($post_type->cap->create_posts)
    ) {
        return;
    }

    wp_safe_redirect(dfms_builder_url());
    exit;

});

/**
 * Redirect standard Edit Campaign requests.
 *
 * Only DoorFall campaigns are affected.
 */
add_action('load-post.php', function () {

    if (
        !isset($_GET['post']) || // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        !is_scalar($_GET['post']) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
    ) {
        return;
    }

    $post_id = absint(wp_unslash($_GET['post'])); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.

    if (get_post_type($post_id) !== 'dfms_campaign') {
        return;
    }

    $action = 'edit';

    if (
        isset($_GET['action']) && // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        is_scalar($_GET['action']) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
    ) {
        $action = sanitize_key(
            wp_unslash($_GET['action']) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        );
    }

    // Do not intercept trash, delete or other actions.
    if ($action !== 'edit') {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    wp_safe_redirect(dfms_builder_url($post_id));
    exit;

});
