<?php

if (!defined('ABSPATH')) {
    exit;
}

// DFMS_FRONTEND_DESIGN_V1
// Universal campaign design settings.
require_once dirname(__DIR__) .
    '/admin/campaign-design-settings.php';

/**
 * DoorFall Marketing Studio frontend campaign renderer.
 */


final class DFMS_Frontend {

    /**
     * Retrieve published Popup campaigns.
     *
     * Popups remain hidden until their frontend display
     * and trigger functionality has been implemented.
     */
    public static function get_popups() {

        if (!DFMS_Modules::is_enabled('popups')) {
            return array();
        }

        return get_posts(array(
            'post_type'      => 'dfms_campaign',
            'post_status'    => 'publish',
            'posts_per_page' => 10,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'meta_query'     => array(
                array(
                    'key'     => '_dfms_campaign_type',
                    'value'   => 'popup',
                    'compare' => '=',
                ),
            ),
        ));
    }

    /**
     * Render published Popup campaigns.
     *
     * Popups are hidden initially and will be shown by
     * JavaScript once the frontend trigger system is ready.
     */
    public static function render_popups() {

        if (is_admin() || is_feed()) {
            return;
        }

        $campaigns = self::get_popups();

        if (empty($campaigns)) {
            return;
        }

        foreach ($campaigns as $campaign) {

            $id = $campaign->ID;

            // Shared design settings for this campaign.
            $design = dfms_get_campaign_design($id);

            $headline = get_post_meta($id, '_dfms_headline', true);
            $description = get_post_meta($id, '_dfms_description', true);
            $button_text = get_post_meta($id, '_dfms_button_text', true);
            $button_url = get_post_meta($id, '_dfms_button_url', true);
            $color = sanitize_hex_color(
                get_post_meta($id, '_dfms_accent_color', true)
            );

            if (!$color) {
                $color = '#635bff';
            }

            if (!$headline && !$description) {
                continue;
            }

            // DFMS_POPUP_TRIGGER_DATA_V1
            $trigger = get_post_meta(
                $id,
                '_dfms_popup_trigger',
                true
            );

            if (!in_array(
                $trigger,
                array('page_load', 'delay', 'exit_intent'),
                true
            )) {
                $trigger = 'page_load';
            }

            $delay = absint(
                get_post_meta($id, '_dfms_popup_delay', true)
            );

            if ($delay < 1 || $delay > 120) {
                $delay = 5;
            }

            // DFMS_POPUP_FREQUENCY_DATA_V1
            $frequency = get_post_meta(
                $id,
                '_dfms_popup_frequency',
                true
            );

            if (!in_array(
                $frequency,
                array('every_load', 'session', 'day', 'week'),
                true
            )) {
                $frequency = 'session';
            }

            ?>
            <div
                class="dfms-popup-overlay"
                data-dfms-popup="<?php echo esc_attr($id); ?>"
                data-dfms-trigger="<?php echo esc_attr($trigger); ?>"
                data-dfms-delay="<?php echo esc_attr($delay); ?>"
                data-dfms-frequency="<?php echo esc_attr($frequency); ?>"
                hidden
            >
                <div
                    class="dfms-popup-modal"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="dfms-popup-title-<?php echo esc_attr($id); ?>"
                    style="--dfms-popup-accent: <?php echo esc_attr($color); ?>; --dfms-design-background: <?php echo esc_attr($design["background"]); ?>; --dfms-design-text: <?php echo esc_attr($design["text"]); ?>; --dfms-design-button-background: <?php echo esc_attr($design["button_background"]); ?>; --dfms-design-button-text: <?php echo esc_attr($design["button_text"]); ?>;"
                >
                    <button
                        type="button"
                        class="dfms-popup-close"
                        aria-label="<?php esc_attr_e('Close popup', 'doorfall-marketing-studio'); ?>"
                    >&times;</button>

                    <div class="dfms-popup-content">

                        <?php if ($headline) : ?>
                            <h2
                                class="dfms-popup-title"
                                id="dfms-popup-title-<?php echo esc_attr($id); ?>"
                            >
                                <?php echo esc_html($headline); ?>
                            </h2>
                        <?php endif; ?>

                        <?php if ($description) : ?>
                            <p class="dfms-popup-description">
                                <?php echo esc_html($description); ?>
                            </p>
                        <?php endif; ?>

                        <?php if ($button_text && $button_url) : ?>
                            <a
                                class="dfms-popup-button"
                                href="<?php echo esc_url($button_url, array('http', 'https')); ?>"
                            >
                                <?php echo esc_html($button_text); ?>
                            </a>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
            <?php
        }
    }

    /**
     * Retrieve published Announcement Bar campaigns.
     */
    public static function get_announcement_bars() {

        if (!DFMS_Modules::is_enabled('announcement_bars')) {
            return array();
        }

        return get_posts(array(
            'post_type'      => 'dfms_campaign',
            'post_status'    => 'publish',
            'posts_per_page' => 10,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'meta_query'     => array(
                array(
                    'key'     => '_dfms_campaign_type',
                    'value'   => 'announcement_bar',
                    'compare' => '=',
                ),
            ),
        ));
    }

    /**
     * Return only Announcement Bars eligible for this page.
     *
     * Shared by the asset loader and frontend renderer.
     */
    public static function get_visible_announcement_bars() {

        if (is_admin() || is_feed()) {
            return array();
        }

        $campaigns = self::get_announcement_bars();
        $visible = array();

        foreach ($campaigns as $campaign) {

            $location = get_post_meta(
                $campaign->ID,
                '_dfms_bar_location',
                true
            );

            if ($location === 'homepage' && !is_front_page()) {
                continue;
            }

            $headline = get_post_meta(
                $campaign->ID,
                '_dfms_headline',
                true
            );

            $description = get_post_meta(
                $campaign->ID,
                '_dfms_description',
                true
            );

            if (!$headline && !$description) {
                continue;
            }

            $visible[] = $campaign;
        }

        return $visible;
    }

    /**
     * Render Announcement Bars.
     */
    public static function render_announcement_bars() {

        if (is_admin() || is_feed()) {
            return;
        }

        $campaigns = self::get_visible_announcement_bars();

        if (empty($campaigns)) {
            return;
        }

        foreach ($campaigns as $campaign) {

            $id = $campaign->ID;

            // Shared design settings for this campaign.
            $design = dfms_get_campaign_design($id);

            // DFMS_BAR_LOCATION_V1
            // Restrict homepage-only announcements to the site's
            // front page, including installations with a static homepage.
            $location = get_post_meta(
                $id,
                '_dfms_bar_location',
                true
            );

            if (!in_array($location, array('all', 'homepage'), true)) {
                $location = 'all';
            }

            if ($location === 'homepage' && !is_front_page()) {
                continue;
            }

            $headline = get_post_meta($id, '_dfms_headline', true);
            $description = get_post_meta($id, '_dfms_description', true);
            $button_text = get_post_meta($id, '_dfms_button_text', true);
            $button_url = get_post_meta($id, '_dfms_button_url', true);
            $color = get_post_meta($id, '_dfms_accent_color', true);

            // DFMS_BAR_POSITION_V1
            $position = get_post_meta($id, '_dfms_bar_position', true);
            $close = get_post_meta($id, '_dfms_bar_close', true);

            // DFMS_BAR_DISMISSAL_V1
            $dismissal = get_post_meta(
                $id,
                '_dfms_bar_dismissal',
                true
            );

            $dismissal = in_array(
                $dismissal,
                array('session', 'always'),
                true
            ) ? $dismissal : 'session';

            $position = in_array(
                $position,
                array('top', 'bottom'),
                true
            ) ? $position : 'top';

            $close = in_array(
                $close,
                array('yes', 'no'),
                true
            ) ? $close : 'yes';

            $color = sanitize_hex_color($color);

            if (!$color) {
                $color = '#635bff';
            }

            if (!$headline && !$description) {
                continue;
            }

            ?>
            <div
                class="dfms-announcement-bar dfms-announcement-<?php echo esc_attr($position); ?>"
                data-dfms-campaign="<?php echo esc_attr($id); ?>"
                data-dfms-dismissal="<?php echo esc_attr($dismissal); ?>"
                style="--dfms-accent: <?php echo esc_attr($color); ?>; --dfms-design-background: <?php echo esc_attr($design["background"]); ?>; --dfms-design-text: <?php echo esc_attr($design["text"]); ?>; --dfms-design-button-background: <?php echo esc_attr($design["button_background"]); ?>; --dfms-design-button-text: <?php echo esc_attr($design["button_text"]); ?>;"
                role="region"
                aria-label="<?php esc_attr_e('Announcement', 'doorfall-marketing-studio'); ?>"
            >
                <div class="dfms-announcement-inner">

                    <div class="dfms-announcement-content">

                        <?php if ($headline) : ?>
                            <strong class="dfms-announcement-title">
                                <?php echo esc_html($headline); ?>
                            </strong>
                        <?php endif; ?>

                        <?php if ($description) : ?>
                            <span class="dfms-announcement-description">
                                <?php echo esc_html($description); ?>
                            </span>
                        <?php endif; ?>

                    </div>

                    <?php if ($button_text && $button_url) : ?>
                        <a
                            class="dfms-announcement-button"
                            href="<?php echo esc_url($button_url, array('http', 'https')); ?>"
                        >
                            <?php echo esc_html($button_text); ?>
                        </a>
                    <?php endif; ?>

                </div>

                <?php if ($close === 'yes') : ?>
                    <button
                        type="button"
                        class="dfms-announcement-close"
                        aria-label="<?php esc_attr_e('Close announcement', 'doorfall-marketing-studio'); ?>"
                        
                    >
                        &times;
                    </button>
                <?php endif; ?>

            </div>
            <?php
        }
    }
}
