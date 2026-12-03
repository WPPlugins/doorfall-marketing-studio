<?php
/**
 * DoorFall Marketing Studio - Module Toggle Handler.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_ajax_dfms_toggle_module', 'dfms_ajax_toggle_module');

function dfms_ajax_toggle_module() {

    if (!current_user_can('manage_options')) {
        wp_send_json_error(
            array('message' => 'Permission denied.'),
            403
        );
    }

    if (!isset($_POST['nonce']) || !is_string($_POST['nonce'])) {
        wp_send_json_error(array('message' => 'Security verification failed.'), 403);
    }

    if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'dfms_toggle_module')) {
        wp_send_json_error(
            array('message' => 'Security verification failed.'),
            403
        );
    }

    $module_id = isset($_POST['module'])
        && is_string($_POST['module'])
        ? sanitize_key(wp_unslash($_POST['module']))
        : '';

    $requested_state = isset($_POST['enabled'])
        && is_string($_POST['enabled'])
        && in_array(wp_unslash($_POST['enabled']), array('0', '1'), true) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Strict allowlist validation.
        ? sanitize_text_field(wp_unslash($_POST['enabled']))
        : '';

    $module = DFMS_Modules::get($module_id);

    if (!$module || !in_array($requested_state, array('0', '1'), true)) {
        wp_send_json_error(
            array('message' => 'Invalid module or setting.'),
            400
        );
    }

    if (!DFMS_Modules::is_available($module_id)) {
        wp_send_json_error(
            array('message' => 'This module requires Pro.'),
            403
        );
    }

    $settings = get_option('dfms_enabled_modules', array());

    if (!is_array($settings)) {
        $settings = array();
    }

    $settings[$module_id] = ($requested_state === '1');

    update_option(
        'dfms_enabled_modules',
        $settings,
        false
    );

    wp_send_json_success(array(
        'module'  => $module_id,
        'enabled' => DFMS_Modules::is_enabled($module_id),
        'message' => 'Module setting saved.',
    ));
}
