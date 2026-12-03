<?php
/**
 * DoorFall Marketing Studio
 * Create campaigns through the custom builder.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action(
    'admin_post_dfms_builder_create',
    'dfms_handle_custom_builder_create'
);

function dfms_handle_custom_builder_create() {

    $post_type = get_post_type_object('dfms_campaign');

    if (
        !$post_type ||
        !current_user_can($post_type->cap->create_posts)
    ) {
        wp_die('You do not have permission to create campaigns.');
    }

    if (!isset($_POST['dfms_builder_create_nonce']) || !is_string($_POST['dfms_builder_create_nonce'])) {
        wp_die('Security verification failed.', '', array('response' => 403));
    }

    check_admin_referer('dfms_builder_create', 'dfms_builder_create_nonce');

    if (
        !isset($_POST['dfms_new_campaign_title']) ||
        !is_string($_POST['dfms_new_campaign_title'])
    ) {
        wp_die('Missing campaign title.');
    }

    $title = sanitize_text_field(
        wp_unslash($_POST['dfms_new_campaign_title'])
    );

    if (trim($title) === '') {
        wp_die('Campaign title cannot be empty.');
    }

    $id = wp_insert_post(
        array(
            'post_type'   => 'dfms_campaign',
            'post_status' => 'draft',
            'post_title'  => $title,
        ),
        true
    );

    if (is_wp_error($id) || !$id) {
        wp_die('Unable to create campaign.');
    }

    $url = add_query_arg(
        array(
            'page'        => 'dfms-custom-builder',
            'campaign_id' => $id,
            'created'     => '1',
        ),
        admin_url('admin.php')
    );

    wp_safe_redirect($url);
    exit;
}
