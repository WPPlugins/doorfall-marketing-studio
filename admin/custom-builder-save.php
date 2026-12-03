<?php
/**
 * DoorFall Marketing Studio
 * Custom Campaign Builder — Secure Save Handler
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action(
    'admin_post_dfms_builder_save',
    'dfms_handle_custom_builder_save'
);

// DFMS_AJAX_CAMPAIGN_SAVE_V1

add_action(
    'wp_ajax_dfms_builder_save',
    'dfms_handle_custom_builder_save'
);

/**
 * Return a structured campaign save response.
 */
function dfms_builder_ajax_success($post_id, $operation) {

    $campaign = get_post($post_id);

    if (
        !$campaign ||
        $campaign->post_type !== 'dfms_campaign'
    ) {
        wp_send_json_error(
            array(
                'message' => 'Unable to confirm campaign status.'
            ),
            500
        );
    }

    $post_type = get_post_type_object('dfms_campaign');

    $messages = array(
        'draft' => 'Draft saved successfully.',
        'publish' => 'Campaign published successfully.',
        'update' => 'Campaign updated successfully.',
        'unpublish' => 'Campaign unpublished successfully.',
    );

    wp_send_json_success(
        array(
            'campaign_id' => (int) $post_id,
            'status' => $campaign->post_status,
            'status_label' => $campaign->post_status === 'publish'
                ? 'Published'
                : ucfirst($campaign->post_status),
            'operation' => $operation,
            'can_publish' => $post_type &&
                current_user_can(
                    $post_type->cap->publish_posts
                ),
            'message' => $messages[$operation] ??
                'Campaign saved successfully.',
        )
    );
}

/**
 * Return save errors without reloading the editor.
 */
function dfms_builder_save_error(
    $message,
    $title = '',
    $args = array()
) {

    if (wp_doing_ajax()) {
        wp_send_json_error(
            array(
                'message' => html_entity_decode(
                    wp_strip_all_tags($message),
                    ENT_QUOTES,
                    'UTF-8'
                ),
            ),
            $args['response'] ?? 400
        );
    }

    wp_die(
        wp_kses_post($message),
        esc_html($title),
        array('response' => absint($args['response'] ?? 400))
    );
}

function dfms_handle_custom_builder_save() {

    // Verify the POST nonce before reading campaign input or making changes.
    if (!isset($_POST['dfms_campaign_nonce']) || !is_string($_POST['dfms_campaign_nonce'])) {
        dfms_builder_save_error('Security verification failed.', '', array('response' => 403));
    }

    if (!wp_verify_nonce(
        sanitize_text_field(wp_unslash($_POST['dfms_campaign_nonce'])),
        'dfms_save_campaign'
    )) {
        dfms_builder_save_error('Your session has expired. Refresh the editor and try again.', '', array('response' => 403));
    }

    // Validate the campaign ID as a non-negative integer.
    $post_id = filter_input(
        INPUT_POST,
        'campaign_id',
        FILTER_VALIDATE_INT,
        array(
            'options' => array(
                'min_range' => 0,
                'max_range' => PHP_INT_MAX,
            ),
            'flags' => FILTER_REQUIRE_SCALAR,
        )
    );

    if ($post_id === null || $post_id === false) {
        dfms_builder_save_error('Invalid campaign ID.');
    }

    // DFMS_UNIFIED_SAVE_V1
    $is_new = ($post_id === 0);

    if ($is_new) {

        $post_type = get_post_type_object('dfms_campaign');

        if (
            !$post_type ||
            !current_user_can($post_type->cap->create_posts)
        ) {
            dfms_builder_save_error('Campaign creation access denied.');
        }

    } else {

        $campaign = get_post($post_id);

        if (
            !$campaign ||
            $campaign->post_type !== 'dfms_campaign' ||
            !current_user_can('edit_post', $post_id)
        ) {
            dfms_builder_save_error('Campaign access denied.');
        }
    }

    $requested_status = '';

    if (
        isset($_POST['dfms_builder_status']) &&
        is_string($_POST['dfms_builder_status'])
    ) {
        $requested_status = sanitize_key(
            wp_unslash($_POST['dfms_builder_status'])
        );
    }

    if (
        !in_array(
            $requested_status,
            array('draft', 'publish', 'unpublish'),
            true
        )
    ) {
        dfms_builder_save_error('Invalid campaign status.');
    }

    $post_type = get_post_type_object('dfms_campaign');

    // Moving a published, scheduled or private campaign to draft is also
    // a publishing-status change, regardless of the submitted operation name.
    $requires_publish_permission = in_array($requested_status, array('publish', 'unpublish'), true);
    if (!$is_new && in_array($campaign->post_status, array('publish', 'future', 'private'), true)) {
        $requires_publish_permission = true;
    }

    if (!$post_type) {
        dfms_builder_save_error('Campaign post type unavailable.');
    }

    if ($requires_publish_permission && !current_user_can($post_type->cap->publish_posts)) {
        dfms_builder_save_error('You cannot change the publishing status.', '', array('response' => 403));
    }

    // DFMS_CAMPAIGN_UNPUBLISH_V1

    if ($requested_status === 'unpublish') {

        if (
            $is_new ||
            !isset($campaign) ||
            $campaign->post_status !== 'publish'
        ) {
            dfms_builder_save_error('Only published campaigns can be unpublished.');
        }

        $result = wp_update_post(
            array(
                'ID' => $post_id,
                'post_status' => 'draft',
            ),
            true,
            false
        );

        if (is_wp_error($result) || !$result) {
            dfms_builder_save_error('Unable to unpublish campaign.');
        }

        if (wp_doing_ajax()) {
            dfms_builder_ajax_success(
                $post_id,
                'unpublish'
            );
        }

        wp_safe_redirect(
            add_query_arg(
                array(
                    'page' => 'dfms-custom-builder',
                    'campaign_id' => $post_id,
                    'unpublished' => '1',
                ),
                admin_url('admin.php')
            )
        );

        exit;
    }

    if (
        !isset($_POST['dfms_builder_title']) ||
        !is_string($_POST['dfms_builder_title'])
    ) {
        dfms_builder_save_error('Missing campaign title.');
    }

    $title = sanitize_text_field(
        wp_unslash($_POST['dfms_builder_title'])
    );

    if (trim($title) === '') {
        dfms_builder_save_error('Campaign title cannot be empty.');
    }

    // Validate design values before updating the post.
    $design_fields = array(
        'background',
        'text',
        'button_background',
        'button_text',
    );

    $design = array();

    foreach ($design_fields as $key) {

        $field = 'dfms_design_' . $key;

        if (
            !isset($_POST[$field]) ||
            !is_string($_POST[$field])
        ) {
            dfms_builder_save_error('Missing design setting.');
        }

        $value = sanitize_hex_color(
            wp_unslash($_POST[$field])
        );

        if (!$value) {
            dfms_builder_save_error('Invalid design color.');
        }

        $design[$key] = $value;
    }


    // DFMS_PUBLISH_GUARD_V2
    // Reject incomplete Publish / Update requests before wp_update_post().
    if ($requested_status === 'publish') {

        $fields = array(
            'type'        => 'dfms_campaign_type',
            'headline'    => 'dfms_campaign_headline',
            'description' => 'dfms_campaign_description',
            'button_text' => 'dfms_campaign_button_text',
            'button_url'  => 'dfms_campaign_button_url',
            'end_date'    => 'dfms_campaign_end_date',
        );

        $overrides = array('title' => $title);

        foreach ($fields as $key => $field) {
            $overrides[$key] = (
                isset($_POST[$field]) &&
                is_string($_POST[$field])
            ) ? sanitize_text_field(
                wp_unslash($_POST[$field])
            ) : '';
        }

        $warnings = dfms_get_campaign_warnings(
            $post_id,
            $overrides
        );

        // DFMS_DYNAMIC_PUBLISH_AUTH_V1
        // The campaign registry provides module authorization.
        // Campaign Check already validates the selected type.
        $type = sanitize_key($overrides['type']);

        if (!DFMS_Modules::is_type_enabled($type)) {

            $authorization_warning =
                'Selected campaign module is unavailable.';

            if (!in_array(
                $authorization_warning,
                $warnings,
                true
            )) {
                $warnings[] = $authorization_warning;
            }
        }

        if ($warnings) {

            if (wp_doing_ajax()) {
                wp_send_json_error(
                    array(
                        'message' => 'Campaign cannot be published yet.',
                        'warnings' => array_values($warnings),
                    ),
                    400
                );
            }

            $items = '';

            foreach ($warnings as $warning) {
                $items .= '<li>' . esc_html($warning) . '</li>';
            }

            dfms_builder_save_error(
                wp_kses_post(
                    '<h2>Campaign cannot be published</h2>' .
                    '<p>Complete these settings first:</p>' .
                    '<ul style="list-style:disc;padding-left:24px;">' .
                    $items . '</ul>'
                ),
                'DoorFall Campaign Check',
                array('response' => 400)
            );
        }
    }

    /*
     * Compatibility bridge:
     *
     * Existing frontend rendering uses _dfms_accent_color.
     * The new Background Color replaces that editor field.
     *
     * Populate the legacy field before wp_update_post()
     * invokes the existing save_post_dfms_campaign handlers.
     */
    $_POST['dfms_campaign_accent_color'] =
        $design['background'];

    /*
     * Existing DoorFall save handlers remain responsible
     * for campaign type, content, popup, announcement,
     * countdown, and expiry settings.
     */
    if ($is_new) {

        $result = wp_insert_post(
            array(
                'post_type'   => 'dfms_campaign',
                'post_title'  => $title,
                'post_status' => $requested_status,
            ),
            true
        );

    } else {

        $result = wp_update_post(
            array(
                'ID'          => $post_id,
                'post_title'  => $title,
                'post_status' => $requested_status,
            ),
            true
        );
    }

    if (is_wp_error($result) || !$result) {
        dfms_builder_save_error(
            is_wp_error($result)
                ? esc_html($result->get_error_message())
                : 'Unable to save campaign.'
        );
    }

    $post_id = (int) $result;

    $operation = $requested_status;

    if (
        $requested_status === 'publish' &&
        !$is_new &&
        isset($campaign) &&
        $campaign->post_status === 'publish'
    ) {
        $operation = 'update';
    }

    // Store the new universal design settings.
    foreach ($design as $key => $value) {
        update_post_meta(
            $post_id,
            '_dfms_design_' . $key,
            $value
        );
    }

    // DFMS_UNIFIED_MODULE_SAVE_V1
    // Save registered module settings after the campaign
    // and universal settings have been stored successfully.

    $saved_type = sanitize_key(
        (string) get_post_meta(
            $post_id,
            '_dfms_campaign_type',
            true
        )
    );

    if (DFMS_Modules::is_type_enabled($saved_type)) {
        do_action(
            'dfms_save_campaign_module',
            $post_id,
            $saved_type,
            $requested_status
        );
    }

    if (wp_doing_ajax()) {
        dfms_builder_ajax_success(
            $post_id,
            $operation
        );
    }

    $redirect = add_query_arg(
        array(
            'page'        => 'dfms-custom-builder',
            'campaign_id' => $post_id,
            'saved'       => '1',
        ),
        admin_url('admin.php')
    );

    wp_safe_redirect($redirect);
    exit;
}
