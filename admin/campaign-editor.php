<?php
/**
 * DoorFall Marketing Studio - Campaign Editor.
 *
 * @package DoorFallMarketingStudio
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register campaign editor panels.
 */
add_action('add_meta_boxes_dfms_campaign', function ($post) {

    add_meta_box(
        'dfms_campaign_settings',
        'Campaign Settings',
        'dfms_render_campaign_settings',
        'dfms_campaign',
        'normal',
        'high'
    );

    add_meta_box(
        'dfms_campaign_preview',
        'Live Campaign Preview',
        'dfms_render_campaign_preview',
        'dfms_campaign',
        'normal',
        'default'
    );
});

/**
 * Campaign settings panel.
 */
function dfms_render_campaign_settings($post) {
    $saved_type = get_post_meta($post->ID, '_dfms_campaign_type', true);
    if (!$saved_type) {
        $saved_type = 'popup';
    }

    wp_nonce_field('dfms_save_campaign', 'dfms_campaign_nonce');

    $headline = get_post_meta($post->ID, '_dfms_headline', true);
    $description = get_post_meta($post->ID, '_dfms_description', true);
    $button_text = get_post_meta($post->ID, '_dfms_button_text', true);
    $button_url = get_post_meta($post->ID, '_dfms_button_url', true);
    $accent_color = get_post_meta($post->ID, '_dfms_accent_color', true);
    $end_date = get_post_meta($post->ID, '_dfms_end_date', true);

    $bar_position = get_post_meta($post->ID, '_dfms_bar_position', true);
    $bar_close = get_post_meta($post->ID, '_dfms_bar_close', true);
    $bar_dismissal = get_post_meta($post->ID, '_dfms_bar_dismissal', true);
    $bar_location = get_post_meta($post->ID, '_dfms_bar_location', true);

    if (!in_array($bar_position, array('top', 'bottom'), true)) {
        $bar_position = 'top';
    }

    if (!in_array($bar_close, array('yes', 'no'), true)) {
        $bar_close = 'yes';
    }

    if (!in_array(
        $bar_dismissal,
        array('session', 'always'),
        true
    )) {
        $bar_dismissal = 'session';
    }

    if (!in_array($bar_location, array('all', 'homepage'), true)) {
        $bar_location = 'all';
    }
    $popup_trigger = get_post_meta(
        $post->ID,
        '_dfms_popup_trigger',
        true
    );

    $popup_delay = get_post_meta(
        $post->ID,
        '_dfms_popup_delay',
        true
    );

    $popup_frequency = get_post_meta(
        $post->ID,
        '_dfms_popup_frequency',
        true
    );

    if (!in_array(
        $popup_frequency,
        array('every_load', 'session', 'day', 'week'),
        true
    )) {
        $popup_frequency = 'session';
    }

    if (!in_array(
        $popup_trigger,
        array('page_load', 'delay', 'exit_intent'),
        true
    )) {
        $popup_trigger = 'page_load';
    }

    if (
        !is_numeric($popup_delay) ||
        (int) $popup_delay < 1 ||
        (int) $popup_delay > 120
    ) {
        $popup_delay = 5;
    }

    $expiry_action = get_post_meta($post->ID, '_dfms_expiry_action', true);
    $expiry_message = get_post_meta($post->ID, '_dfms_expiry_message', true);

    if (!in_array(
        $expiry_action,
        array('hide', 'message', 'keep'),
        true
    )) {
        $expiry_action = 'hide';
    }

    if ($expiry_message === '') {
        $expiry_message = 'This offer has ended.';
    }

    if (!$accent_color) {
        $accent_color = '#635bff';
    }
    ?>
    <div class="dfms-editor-settings">
        <p>
            <strong>Campaign Type</strong>
        </p>

        <p>
            <select name="dfms_campaign_type"
                    id="dfms_campaign_type"
                    class="widefat">
                <?php
                // DFMS_DYNAMIC_CAMPAIGN_SELECTOR_V1
                $campaign_types = DFMS_Modules::campaign_types();

                foreach ($campaign_types as $type_key => $definition) {

                    $enabled = DFMS_Modules::is_type_enabled(
                        $type_key
                    );

                    // Keep the saved type visible even if
                    // its module is no longer authorized.
                    if (!$enabled && $saved_type !== $type_key) {
                        continue;
                    }

                    $label = $definition['label'];

                    if (!$enabled) {
                        $label .= ' (Unavailable)';
                    }
                    ?>

                    <option
                        value="<?php echo esc_attr($type_key); ?>"
                        <?php selected($saved_type, $type_key); ?>
                        <?php disabled(!$enabled); ?>
                    >
                        <?php echo esc_html($label); ?>
                    </option>

                <?php } ?>
            </select>
        </p>

        <p class="description">
            Select the marketing campaign you want to create.
        </p>

        <!-- Popup Settings -->
        <div
            id="dfms-popup-settings"
            class="dfms-popup-settings"
            <?php echo $saved_type !== 'popup' ? 'hidden' : ''; ?>
        >
            <hr>

            <h3>Popup Settings</h3>

            <p>
                <label for="dfms_campaign_popup_trigger">
                    <strong>Display Trigger</strong>
                </label>

                <select
                    id="dfms_campaign_popup_trigger"
                    name="dfms_campaign_popup_trigger"
                    class="widefat"
                >
                    <option value="page_load"
                        <?php selected($popup_trigger, 'page_load'); ?>>
                        On Page Load
                    </option>

                    <option value="delay"
                        <?php selected($popup_trigger, 'delay'); ?>>
                        Time Delay
                    </option>

                    <option value="exit_intent"
                        <?php selected($popup_trigger, 'exit_intent'); ?>>
                        Exit Intent (Desktop)
                    </option>
                </select>
            </p>

            <p
                id="dfms-popup-delay-settings"
                <?php echo $popup_trigger !== 'delay' ? 'hidden' : ''; ?>
            >
                <label for="dfms_campaign_popup_delay">
                    <strong>Delay (Seconds)</strong>
                </label>

                <input
                    type="number"
                    id="dfms_campaign_popup_delay"
                    name="dfms_campaign_popup_delay"
                    class="widefat"
                    min="1"
                    max="120"
                    step="1"
                    value="<?php echo esc_attr($popup_delay); ?>"
                >
            </p>

            <p>
                <label for="dfms_campaign_popup_frequency">
                    <strong>Display Frequency</strong>
                </label>

                <select
                    id="dfms_campaign_popup_frequency"
                    name="dfms_campaign_popup_frequency"
                    class="widefat"
                >
                    <option value="every_load"
                        <?php selected($popup_frequency, 'every_load'); ?>>
                        Every Page Load
                    </option>

                    <option value="session"
                        <?php selected($popup_frequency, 'session'); ?>>
                        Once per Browser Session (Recommended)
                    </option>

                    <option value="day"
                        <?php selected($popup_frequency, 'day'); ?>>
                        Once per 24 Hours
                    </option>

                    <option value="week"
                        <?php selected($popup_frequency, 'week'); ?>>
                        Once per 7 Days
                    </option>
                </select>
            </p>

            <p class="description">
                Exit Intent is designed for desktop mouse movement.
            </p>
        </div>

        <!-- Announcement Bar Settings -->
        <div
            id="dfms-announcement-settings"
            class="dfms-announcement-settings"
            <?php echo $saved_type !== 'announcement_bar' ? 'hidden' : ''; ?>
        >
            <hr>

            <h3>Announcement Bar Settings</h3>

            <p>
                <label for="dfms_campaign_bar_position">
                    <strong>Bar Position</strong>
                </label>

                <select
                    id="dfms_campaign_bar_position"
                    name="dfms_campaign_bar_position"
                    class="widefat"
                >
                    <option value="top"
                        <?php selected($bar_position, 'top'); ?>>
                        Top of Website
                    </option>

                    <option value="bottom"
                        <?php selected($bar_position, 'bottom'); ?>>
                        Bottom of Website
                    </option>
                </select>
            </p>

            <p>
                <label for="dfms_campaign_bar_close">
                    <strong>Close Button</strong>
                </label>

                <select
                    id="dfms_campaign_bar_close"
                    name="dfms_campaign_bar_close"
                    class="widefat"
                >
                    <option value="yes"
                        <?php selected($bar_close, 'yes'); ?>>
                        Enabled
                    </option>

                    <option value="no"
                        <?php selected($bar_close, 'no'); ?>>
                        Disabled
                    </option>
                </select>
            </p>

            <p>
                <label for="dfms_campaign_bar_dismissal">
                    <strong>Remember Dismissal</strong>
                </label>

                <select
                    id="dfms_campaign_bar_dismissal"
                    name="dfms_campaign_bar_dismissal"
                    class="widefat"
                >
                    <option value="session"
                        <?php selected($bar_dismissal, 'session'); ?>>
                        Until Browser Session Ends
                    </option>

                    <option value="always"
                        <?php selected($bar_dismissal, 'always'); ?>>
                        Until Next Page Load
                    </option>
                </select>
            </p>

            <p>
                <label for="dfms_campaign_bar_location">
                    <strong>Display Location</strong>
                </label>

                <select
                    id="dfms_campaign_bar_location"
                    name="dfms_campaign_bar_location"
                    class="widefat"
                >
                    <option value="all"
                        <?php selected($bar_location, 'all'); ?>>
                        Entire Website
                    </option>

                    <option value="homepage"
                        <?php selected($bar_location, 'homepage'); ?>>
                        Homepage Only
                    </option>
                </select>
            </p>

        </div>

        <div
            id="dfms-countdown-settings"
            class="dfms-countdown-settings"
            <?php echo $saved_type !== 'countdown_timer' ? 'hidden' : ''; ?>
        >
            <hr>

            <h3>Countdown Settings</h3>

            <p>
                <label for="dfms_campaign_end_date">
                    <strong>Countdown End Date</strong>
                </label>

                <input
                    type="datetime-local"
                    id="dfms_campaign_end_date"
                    name="dfms_campaign_end_date"
                    class="widefat"
                    value="<?php echo esc_attr($end_date); ?>"
                >
            </p>

            <p class="description">
                Select when the countdown should reach zero.
                Time is based on your WordPress site's timezone.
            </p>

            <p>
                <label for="dfms_campaign_expiry_action">
                    <strong>When Countdown Expires</strong>
                </label>

                <select
                    id="dfms_campaign_expiry_action"
                    name="dfms_campaign_expiry_action"
                    class="widefat"
                >
                    <option value="hide"
                        <?php selected($expiry_action, 'hide'); ?>>
                        Hide Campaign (Recommended)
                    </option>

                    <option value="message"
                        <?php selected($expiry_action, 'message'); ?>>
                        Show Expired Message
                    </option>

                    <option value="keep"
                        <?php selected($expiry_action, 'keep'); ?>>
                        Keep Showing
                    </option>
                </select>
            </p>

            <p id="dfms-expiry-message-settings"
               <?php echo $expiry_action !== 'message' ? 'hidden' : ''; ?>>

                <label for="dfms_campaign_expiry_message">
                    <strong>Expired Message</strong>
                </label>

                <input
                    type="text"
                    id="dfms_campaign_expiry_message"
                    name="dfms_campaign_expiry_message"
                    class="widefat"
                    value="<?php echo esc_attr($expiry_message); ?>"
                    maxlength="200"
                >
            </p>
        </div>

        <hr>

        <h3>Campaign Content</h3>

        <p>
            <label for="dfms_campaign_headline"><strong>Headline</strong></label>
            <input
                type="text"
                id="dfms_campaign_headline"
                name="dfms_campaign_headline"
                class="widefat"
                value="<?php echo esc_attr($headline); ?>"
                placeholder="Special Offer!"
            >
        </p>

        <p>
            <label for="dfms_campaign_description"><strong>Description</strong></label>
            <textarea
                id="dfms_campaign_description"
                name="dfms_campaign_description"
                class="widefat"
                rows="3"
                placeholder="Discover our latest promotion."
            ><?php echo esc_textarea($description); ?></textarea>
        </p>

        <p>
            <label for="dfms_campaign_button_text"><strong>Button Text</strong></label>
            <input
                type="text"
                id="dfms_campaign_button_text"
                name="dfms_campaign_button_text"
                class="widefat"
                value="<?php echo esc_attr($button_text); ?>"
                placeholder="Shop Now"
            >
        </p>

        <p>
            <label for="dfms_campaign_button_url"><strong>Button URL</strong></label>
            <input
                type="url"
                id="dfms_campaign_button_url"
                name="dfms_campaign_button_url"
                class="widefat"
                value="<?php echo esc_attr($button_url); ?>"
                placeholder="https://example.com/offer"
            >
        </p>

        <p>
            <label for="dfms_campaign_accent_color"><strong>Accent Color</strong></label>
            <input
                type="color"
                id="dfms_campaign_accent_color"
                name="dfms_campaign_accent_color"
                value="<?php echo esc_attr($accent_color); ?>"
            >
        </p>
    </div>
    <?php
}

/**
 * Campaign preview panel.
 */
function dfms_render_campaign_preview($post) {
    ?>
    <div id="dfms-live-preview" class="dfms-preview-workspace">

        <div class="dfms-preview-canvas">

            <div class="dfms-preview-campaign dfms-preview-popup"
                 data-dfms-preview-campaign>

                <h2 class="dfms-preview-title"
                    data-dfms-preview-title>
                    Special Offer!
                </h2>

                <div class="dfms-preview-description"
                     data-dfms-preview-description>
                    Discover our latest promotion.
                </div>

                <span class="dfms-preview-button"
                      data-dfms-preview-button>
                    Shop Now
                </span>

            </div>

        </div>

        <div class="dfms-preview-caption"
             data-dfms-preview-type>
            Popup Preview
        </div>

    </div>
    <?php
}


/**
 * Save campaign type securely.
 */
add_action('save_post_dfms_campaign', 'dfms_save_campaign_type', 10, 2);

function dfms_save_campaign_type($post_id, $post) {

    if (!isset($_POST['dfms_campaign_nonce']) || !is_string($_POST['dfms_campaign_nonce'])) {
        return;
    }

    if (!wp_verify_nonce(
        sanitize_text_field(wp_unslash($_POST['dfms_campaign_nonce'])),
        'dfms_save_campaign'
    )) {
        return;
    }

    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($post_id)) {
        return;
    }

    if (!($post instanceof WP_Post) || $post->post_type !== 'dfms_campaign' || (int) $post->ID !== (int) $post_id) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (!isset($_POST['dfms_campaign_type']) ||
        !is_string($_POST['dfms_campaign_type'])) {
        return;
    }

    $type = sanitize_key(wp_unslash($_POST['dfms_campaign_type']));

    // Resolve campaign authorization through the
    // shared module registry, including registered extension types.
    if (!DFMS_Modules::is_type_enabled($type)) {
        return;
    }

    update_post_meta(
        $post_id,
        '_dfms_campaign_type',
        $type
    );
}

/**
 * Save campaign content and design settings.
 */
add_action(
    'save_post_dfms_campaign',
    'dfms_save_campaign_content',
    20,
    2
);

function dfms_save_campaign_content($post_id, $post) {

    if (!isset($_POST['dfms_campaign_nonce']) || !is_string($_POST['dfms_campaign_nonce'])) {
        return;
    }

    if (!wp_verify_nonce(
        sanitize_text_field(wp_unslash($_POST['dfms_campaign_nonce'])),
        'dfms_save_campaign'
    )) {
        return;
    }

    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($post_id)) {
        return;
    }

    if (!($post instanceof WP_Post) || $post->post_type !== 'dfms_campaign' || (int) $post->ID !== (int) $post_id) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = array(
        'dfms_campaign_headline' => array(
            'meta' => '_dfms_headline',
            'sanitize' => 'sanitize_text_field',
        ),
        'dfms_campaign_description' => array(
            'meta' => '_dfms_description',
            'sanitize' => 'sanitize_textarea_field',
        ),
        'dfms_campaign_button_text' => array(
            'meta' => '_dfms_button_text',
            'sanitize' => 'sanitize_text_field',
        ),
        'dfms_campaign_button_url' => array(
            'meta' => '_dfms_button_url',
            'sanitize' => 'esc_url_raw',
        ),
        'dfms_campaign_accent_color' => array(
            'meta' => '_dfms_accent_color',
            'sanitize' => 'sanitize_hex_color',
        ),
    );

    foreach ($fields as $field => $config) {

        if (
            !isset($_POST[$field]) ||
            !is_string($_POST[$field])
        ) {
            continue;
        }

        switch ($config['sanitize']) {
            case 'sanitize_textarea_field':
                $value = sanitize_textarea_field(wp_unslash($_POST[$field]));
                break;
            case 'esc_url_raw':
                $value = esc_url_raw(wp_unslash($_POST[$field]));
                break;
            case 'sanitize_hex_color':
                $value = sanitize_hex_color(wp_unslash($_POST[$field]));
                break;
            case 'sanitize_text_field':
                $value = sanitize_text_field(wp_unslash($_POST[$field]));
                break;
            default:
                continue 2;
        }

        if ($field === 'dfms_campaign_button_url') {
            $protocol = wp_parse_url($value, PHP_URL_SCHEME);
            if ($value !== '' && !in_array(strtolower((string) $protocol), array('http', 'https'), true)) {
                continue;
            }
        }

        if ($field === 'dfms_campaign_accent_color' && !$value) {
            $value = '#635bff';
        }

        update_post_meta(
            $post_id,
            $config['meta'],
            $value
        );
    }
}

/**
 * Load live preview assets only on DoorFall campaign screens.
 */
add_action('admin_enqueue_scripts', function ($hook) {

    if (!in_array($hook, array('post.php', 'post-new.php'), true)) {
        return;
    }

    $screen = get_current_screen();

    if (!$screen || $screen->post_type !== 'dfms_campaign') {
        return;
    }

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

    wp_localize_script(
        'dfms-campaign-preview',
        'dfmsPreviewConfig',
        array(
            'timezone' => wp_timezone_string(),
        )
    );

});

/**
 * Save the countdown deadline in the WordPress site's timezone.
 */
add_action(
    'save_post_dfms_campaign',
    'dfms_save_campaign_deadline',
    30,
    2
);

function dfms_save_campaign_deadline($post_id, $post) {

    if (!isset($_POST['dfms_campaign_nonce']) || !is_string($_POST['dfms_campaign_nonce'])) {
        return;
    }

    if (!wp_verify_nonce(
        sanitize_text_field(wp_unslash($_POST['dfms_campaign_nonce'])),
        'dfms_save_campaign'
    )) {
        return;
    }

    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($post_id)) {
        return;
    }

    if (!($post instanceof WP_Post) || $post->post_type !== 'dfms_campaign' || (int) $post->ID !== (int) $post_id) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (
        !isset($_POST['dfms_campaign_end_date']) ||
        !is_string($_POST['dfms_campaign_end_date'])
    ) {
        return;
    }

    $raw = sanitize_text_field(
        wp_unslash($_POST['dfms_campaign_end_date'])
    );

    if ($raw === '') {
        delete_post_meta($post_id, '_dfms_end_date');
        return;
    }

    // HTML datetime-local format: YYYY-MM-DDTHH:MM
    if (!preg_match(
        '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/',
        $raw
    )) {
        return;
    }

    $timezone = wp_timezone();

    $date = DateTimeImmutable::createFromFormat(
        '!Y-m-d\TH:i',
        $raw,
        $timezone
    );

    $errors = DateTimeImmutable::getLastErrors();

    if (
        !$date ||
        (
            is_array($errors) &&
            ($errors['warning_count'] > 0 || $errors['error_count'] > 0)
        ) ||
        $date->format('Y-m-d\TH:i') !== $raw
    ) {
        return;
    }

    update_post_meta(
        $post_id,
        '_dfms_end_date',
        $raw
    );
}

/**
 * Save countdown expiration behavior and message.
 */
add_action(
    'save_post_dfms_campaign',
    'dfms_save_campaign_expiry',
    40,
    2
);

function dfms_save_campaign_expiry($post_id, $post) {

    if (!isset($_POST['dfms_campaign_nonce']) || !is_string($_POST['dfms_campaign_nonce'])) {
        return;
    }

    if (!wp_verify_nonce(
        sanitize_text_field(wp_unslash($_POST['dfms_campaign_nonce'])),
        'dfms_save_campaign'
    )) {
        return;
    }

    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($post_id)) {
        return;
    }

    if (!($post instanceof WP_Post) || $post->post_type !== 'dfms_campaign' || (int) $post->ID !== (int) $post_id) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (
        !isset($_POST['dfms_campaign_expiry_action']) ||
        !is_string($_POST['dfms_campaign_expiry_action'])
    ) {
        return;
    }

    $action = sanitize_key(
        wp_unslash($_POST['dfms_campaign_expiry_action'])
    );

    $allowed = array('hide', 'message', 'keep');

    if (!in_array($action, $allowed, true)) {
        return;
    }

    update_post_meta(
        $post_id,
        '_dfms_expiry_action',
        $action
    );

    if (
        isset($_POST['dfms_campaign_expiry_message']) &&
        is_string($_POST['dfms_campaign_expiry_message'])
    ) {
        $message = sanitize_text_field(
            wp_unslash($_POST['dfms_campaign_expiry_message'])
        );

        $message = mb_substr($message, 0, 200);

        update_post_meta(
            $post_id,
            '_dfms_expiry_message',
            $message
        );
    }
}

/**
 * Save Announcement Bar campaign settings.
 */
add_action(
    'save_post_dfms_campaign',
    'dfms_save_announcement_settings',
    50,
    2
);

function dfms_save_announcement_settings($post_id, $post) {

    if (!isset($_POST['dfms_campaign_nonce']) || !is_string($_POST['dfms_campaign_nonce'])) {
        return;
    }

    if (!wp_verify_nonce(
        sanitize_text_field(wp_unslash($_POST['dfms_campaign_nonce'])),
        'dfms_save_campaign'
    )) {
        return;
    }

    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($post_id)) {
        return;
    }

    if (!($post instanceof WP_Post) || $post->post_type !== 'dfms_campaign' || (int) $post->ID !== (int) $post_id) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = array(
        'dfms_campaign_bar_position' => array(
            'meta'    => '_dfms_bar_position',
            'allowed' => array('top', 'bottom'),
        ),
        'dfms_campaign_bar_close' => array(
            'meta'    => '_dfms_bar_close',
            'allowed' => array('yes', 'no'),
        ),
        'dfms_campaign_bar_dismissal' => array(
            'meta'    => '_dfms_bar_dismissal',
            'allowed' => array('session', 'always'),
        ),
        'dfms_campaign_bar_location' => array(
            'meta'    => '_dfms_bar_location',
            'allowed' => array('all', 'homepage'),
        ),
    );

    foreach ($fields as $field => $config) {

        if (
            !isset($_POST[$field]) ||
            !is_string($_POST[$field])
        ) {
            continue;
        }

        $value = sanitize_key(wp_unslash($_POST[$field]));

        if (!in_array($value, $config['allowed'], true)) {
            continue;
        }

        update_post_meta(
            $post_id,
            $config['meta'],
            $value
        );
    }
}

/**
 * Save DoorFall Popup trigger and delay settings.
 */
add_action(
    'save_post_dfms_campaign',
    'dfms_save_popup_settings',
    60,
    2
);

function dfms_save_popup_settings($post_id, $post) {

    if (!isset($_POST['dfms_campaign_nonce']) || !is_string($_POST['dfms_campaign_nonce'])) {
        return;
    }

    if (!wp_verify_nonce(
        sanitize_text_field(wp_unslash($_POST['dfms_campaign_nonce'])),
        'dfms_save_campaign'
    )) {
        return;
    }

    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($post_id)) {
        return;
    }

    if (!($post instanceof WP_Post) || $post->post_type !== 'dfms_campaign' || (int) $post->ID !== (int) $post_id) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (
        !isset($_POST['dfms_campaign_popup_trigger']) ||
        !is_string($_POST['dfms_campaign_popup_trigger'])
    ) {
        return;
    }

    $trigger = sanitize_key(
        wp_unslash($_POST['dfms_campaign_popup_trigger'])
    );

    $allowed = array(
        'page_load',
        'delay',
        'exit_intent',
    );

    if (!in_array($trigger, $allowed, true)) {
        return;
    }

    update_post_meta(
        $post_id,
        '_dfms_popup_trigger',
        $trigger
    );

    if (
        isset($_POST['dfms_campaign_popup_delay']) &&
        is_scalar($_POST['dfms_campaign_popup_delay'])
    ) {
        $raw_delay = sanitize_text_field(
            wp_unslash($_POST['dfms_campaign_popup_delay'])
        );

        $delay = filter_var(
            $raw_delay,
            FILTER_VALIDATE_INT,
            array(
                'options' => array(
                    'min_range' => 1,
                    'max_range' => 120,
                ),
            )
        );

        if ($delay !== false) {
            update_post_meta(
                $post_id,
                '_dfms_popup_delay',
                $delay
            );
        }
    }

    // Save Popup display frequency.
    if (
        isset($_POST['dfms_campaign_popup_frequency']) &&
        is_string($_POST['dfms_campaign_popup_frequency'])
    ) {
        $frequency = sanitize_key(
            wp_unslash($_POST['dfms_campaign_popup_frequency'])
        );

        $allowed_frequencies = array(
            'every_load',
            'session',
            'day',
            'week',
        );

        if (in_array($frequency, $allowed_frequencies, true)) {
            update_post_meta(
                $post_id,
                '_dfms_popup_frequency',
                $frequency
            );
        }
    }

}
