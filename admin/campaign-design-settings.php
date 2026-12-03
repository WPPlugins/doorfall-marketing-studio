<?php
/**
 * DoorFall Marketing Studio
 * Universal Campaign Design Settings
 *
 * Shared campaign design settings.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Return saved campaign colors with safe defaults.
 *
 * Existing Accent Color is used as the background fallback
 * so older campaigns retain their appearance.
 */
function dfms_get_campaign_design($post_id) {

    $legacy_color = sanitize_hex_color(
        get_post_meta($post_id, '_dfms_accent_color', true)
    );

    if (!$legacy_color) {
        $legacy_color = '#635bff';
    }

    $defaults = array(
        'background'        => $legacy_color,
        'text'              => '#ffffff',
        'button_background' => '#ffffff',
        'button_text'       => '#302a82',
    );

    $design = array();

    foreach ($defaults as $key => $fallback) {

        $saved = sanitize_hex_color(
            get_post_meta(
                $post_id,
                '_dfms_design_' . $key,
                true
            )
        );

        $design[$key] = $saved ?: $fallback;
    }

    return $design;
}

/**
 * Render shared color controls.
 */
function dfms_render_campaign_design_settings($post_id) {

    $design = dfms_get_campaign_design($post_id);

    $fields = array(
        'background' => 'Background Color',
        'text' => 'Text Color',
        'button_background' => 'Button Background',
        'button_text' => 'Button Text Color',
    );

    echo '<div class="dfms-design-color-grid">';

    foreach ($fields as $key => $label) {

        $field_id = 'dfms_design_' . $key;

        echo '<div class="dfms-design-color-field">';

        echo '<label for="' . esc_attr($field_id) . '">';
        echo esc_html($label);
        echo '</label>';

        echo '<div class="dfms-design-color-control">';

        echo '<input type="color"';
        echo ' id="' . esc_attr($field_id) . '"';
        echo ' name="' . esc_attr($field_id) . '"';
        echo ' value="' . esc_attr($design[$key]) . '"';
        echo '>';

        echo '<code>' . esc_html(strtoupper($design[$key])) . '</code>';

        echo '</div></div>';
    }

    echo '</div>';

    echo '<p class="description">';
    echo 'Shared color settings for compatible campaign modules.';
    echo '</p>';
}
