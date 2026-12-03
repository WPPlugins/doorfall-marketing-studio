<?php
/**
 * DoorFall Marketing Studio campaign validation.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Find missing or incomplete campaign settings.
 */
function dfms_get_campaign_warnings($post_id, $overrides = array()) {

    // DFMS_SUBMITTED_VALIDATION_V2
    if (!is_array($overrides)) {
        $overrides = array();
    }


    $warnings = array();

    $type = get_post_meta(
        $post_id,
        '_dfms_campaign_type',
        true
    );

    $headline = trim((string) get_post_meta(
        $post_id,
        '_dfms_headline',
        true
    ));

    $description = trim((string) get_post_meta(
        $post_id,
        '_dfms_description',
        true
    ));

    $button_text = trim((string) get_post_meta(
        $post_id,
        '_dfms_button_text',
        true
    ));

    $button_url = trim((string) get_post_meta(
        $post_id,
        '_dfms_button_url',
        true
    ));

    // Validate submitted values when supplied.
    foreach (array(
        'type', 'headline', 'description',
        'button_text', 'button_url'
    ) as $key) {
        if (!array_key_exists($key, $overrides)) {
            continue;
        }

        $value = trim((string) $overrides[$key]);

        switch ($key) {
            case 'type': $type = $value; break;
            case 'headline': $headline = $value; break;
            case 'description': $description = $value; break;
            case 'button_text': $button_text = $value; break;
            case 'button_url': $button_url = $value; break;
        }
    }

    // DFMS_DYNAMIC_VALIDATION_V1
    // Recognize Free and registered Pro campaign types.
    $module_id = DFMS_Modules::module_for_type($type);

    if ($module_id === null) {
        $warnings[] = 'Select a valid campaign type.';
    } elseif (!DFMS_Modules::is_enabled($module_id)) {
        $warnings[] = 'Selected campaign module is unavailable.';
    }

    // DFMS_STRICT_VALIDATION_V1

    $post = get_post($post_id);

    $title = array_key_exists('title', $overrides)
        ? trim((string) $overrides['title'])
        : ($post ? trim((string) $post->post_title) : '');

    if ($title === '') {
        $warnings[] = 'Campaign title is missing.';
    }

    if ($headline === '') {
        $warnings[] = 'Headline is missing.';
    }

    if ($description === '') {
        $warnings[] = 'Description is missing.';
    }

    // Promotional Popups require a complete call-to-action.
    if ($type === 'popup') {

        if ($button_text === '') {
            $warnings[] = 'Button Text is missing.';
        }

        if ($button_url === '') {
            $warnings[] = 'Button URL is missing.';
        }

    } else {

        // Other campaign types can omit their button entirely.
        if ($button_text !== '' && $button_url === '') {
            $warnings[] = 'Button URL is missing.';
        }

        if ($button_url !== '' && $button_text === '') {
            $warnings[] = 'Button Text is missing.';
        }
    }

    if ($button_url !== '') {
        $scheme = strtolower((string) wp_parse_url(
            $button_url,
            PHP_URL_SCHEME
        ));

        if (
            !in_array($scheme, array('http', 'https'), true) ||
            !filter_var($button_url, FILTER_VALIDATE_URL)
        ) {
            $warnings[] = 'Button URL is invalid.';
        }
    }

    if ($type === 'countdown_timer') {

        $deadline = get_post_meta(
            $post_id,
            '_dfms_end_date',
            true
        );

        if (array_key_exists('end_date', $overrides)) {
            $deadline = trim((string) $overrides['end_date']);
        }

        if (!$deadline) {
            $warnings[] = 'Countdown End Date is missing.';
        }
    }

    // DFMS_MODULE_VALIDATION_HOOK_V1
    // Registered modules can add campaign-specific warnings.
    // The publisher receives the same warnings before saving.
    $module_id = DFMS_Modules::module_for_type($type);

    if (
        $module_id !== null &&
        DFMS_Modules::is_enabled($module_id)
    ) {
        $additional = apply_filters(
            'dfms_campaign_module_warnings',
            array(),
            $post_id,
            $overrides,
            $type
        );

        if (is_array($additional)) {
            foreach ($additional as $warning) {
                if (
                    is_string($warning) &&
                    trim($warning) !== ''
                ) {
                    $warnings[] = sanitize_text_field($warning);
                }
            }
        }
    }

    return array_values(array_unique($warnings));
}

/**
 * Add a status column to the Campaign listing.
 */
add_filter(
    'manage_dfms_campaign_posts_columns',
    function ($columns) {

        $columns['dfms_campaign_check'] = 'Campaign Check';

        return $columns;
    }
);

/**
 * Display campaign warnings.
 */
add_action(
    'manage_dfms_campaign_posts_custom_column',
    function ($column, $post_id) {

        if ($column !== 'dfms_campaign_check') {
            return;
        }

        $warnings = dfms_get_campaign_warnings($post_id);

        if (empty($warnings)) {

            echo '<span style="color:#16803c;font-weight:600;">';
            echo '&#10003; Ready';
            echo '</span>';

            return;
        }

        echo '<div style="color:#996300;font-weight:600;">';
        echo '&#9888; ';
        echo esc_html(
            count($warnings) === 1
                ? '1 warning'
                : count($warnings) . ' warnings'
        );
        echo '</div>';

        echo '<ul style="margin:5px 0 0 16px;list-style:disc;">';

        foreach ($warnings as $warning) {
            echo '<li>';
            echo esc_html($warning);
            echo '</li>';
        }

        echo '</ul>';

    },
    10,
    2
);

/**
 * DFMS_EDITOR_VALIDATION_V1
 * Campaign Check panel inside the WordPress campaign editor.
 */
add_action('add_meta_boxes_dfms_campaign', function () {

    add_meta_box(
        'dfms_campaign_validation',
        'Campaign Check',
        'dfms_render_campaign_validation',
        'dfms_campaign',
        'normal',
        'high'
    );

});

function dfms_render_campaign_validation($post) {

    $warnings = dfms_get_campaign_warnings($post->ID);

    echo '<div class="dfms-campaign-check" style="padding:12px;">';

    if (empty($warnings)) {

        echo '<p style="color:#16803c;font-weight:700;">';
        echo '&#10003; No missing required settings detected.';
        echo '</p>';

    } else {

        echo '<p style="color:#996300;font-weight:700;">';
        echo '&#9888; ';
        echo esc_html(
            sprintf(
                /* translators: %d: Number of campaign warnings. */
                _n(
                    '%d campaign warning',
                    '%d campaign warnings',
                    count($warnings),
                    'doorfall-marketing-studio'
                ),
                count($warnings)
            )
        );
        echo '</p>';

        echo '<ul style="list-style:disc;margin-left:20px;">';

        foreach ($warnings as $warning) {
            echo '<li style="margin-bottom:6px;">';
            echo esc_html($warning);
            echo '</li>';
        }

        echo '</ul>';
    }

    echo '<p class="description">';
    echo 'Complete the missing information and save the campaign ';
    echo 'to refresh this check.';
    echo '</p>';

    echo '</div>';
}
