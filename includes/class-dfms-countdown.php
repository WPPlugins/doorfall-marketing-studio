<?php
/**
 * DoorFall Marketing Studio
 * Public Countdown Timer campaigns.
 *
 * Publisher: DoorFall
 */

defined('ABSPATH') || exit;

final class DFMS_Countdown {

    private static $campaigns = null;

    public static function init() {
        add_action(
            'wp_enqueue_scripts',
            array(__CLASS__, 'enqueue')
        );

        add_action(
            'wp_body_open',
            array(__CLASS__, 'render'),
            10
        );
    }

    public static function get_campaigns() {

        if (self::$campaigns !== null) {
            return self::$campaigns;
        }

        self::$campaigns = array();

        if (
            is_admin() ||
            is_feed() ||
            !DFMS_Modules::is_enabled('countdown_timers')
        ) {
            return self::$campaigns;
        }

        $posts = get_posts(array(
            'post_type'      => 'dfms_campaign',
            'post_status'    => 'publish',
            'posts_per_page' => 10,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'meta_key'       => '_dfms_campaign_type',
            'meta_value'     => 'countdown_timer',
        ));

        foreach ($posts as $post) {

            $id = $post->ID;

            $raw = get_post_meta(
                $id,
                '_dfms_end_date',
                true
            );

            if (
                !is_string($raw) ||
                !preg_match(
                    '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/',
                    $raw
                )
            ) {
                continue;
            }

            $date = DateTimeImmutable::createFromFormat(
                '!Y-m-d\TH:i',
                $raw,
                wp_timezone()
            );

            if (
                !$date ||
                $date->format('Y-m-d\TH:i') !== $raw
            ) {
                continue;
            }

            $deadline = $date->getTimestamp();

            $action = get_post_meta(
                $id,
                '_dfms_expiry_action',
                true
            );

            if (!in_array(
                $action,
                array('hide', 'message', 'keep'),
                true
            )) {
                $action = 'hide';
            }

            $expired = $deadline <= time();

            if ($expired && $action === 'hide') {
                continue;
            }

            $message = get_post_meta(
                $id,
                '_dfms_expiry_message',
                true
            );

            self::$campaigns[] = array(
                'id'       => $id,
                'deadline' => $deadline,
                'action'   => $action,
                'expired'  => $expired,
                'message'  => $message ?: 'This offer has ended.',
                'headline' => get_post_meta(
                    $id, '_dfms_headline', true
                ),
                'description' => get_post_meta(
                    $id, '_dfms_description', true
                ),
                'button_text' => get_post_meta(
                    $id, '_dfms_button_text', true
                ),
                'button_url' => get_post_meta(
                    $id, '_dfms_button_url', true
                ),
                'design' => dfms_get_campaign_design($id),
            );
        }

        return self::$campaigns;
    }

    public static function enqueue() {

        if (!self::get_campaigns()) {
            return;
        }

        wp_enqueue_style(
            'dfms-countdown-public',
            DFMS_URL . 'assets/css/countdown-public.css',
            array(),
            filemtime(
                DFMS_PATH . 'assets/css/countdown-public.css'
            )
        );

        wp_enqueue_script(
            'dfms-countdown-public',
            DFMS_URL . 'assets/js/countdown-public.js',
            array(),
            filemtime(
                DFMS_PATH . 'assets/js/countdown-public.js'
            ),
            true
        );
    }

    public static function render() {

        foreach (self::get_campaigns() as $campaign) {

            $design = $campaign['design'];

            $style =
                '--dfms-cd-background:' . $design['background'] . ';' .
                '--dfms-cd-text:' . $design['text'] . ';' .
                '--dfms-cd-button-background:' . $design['button_background'] . ';' .
                '--dfms-cd-button-text:' . $design['button_text'] . ';';

            $show_message =
                $campaign['expired'] &&
                $campaign['action'] === 'message';

            ?>
            <section
                class="dfms-countdown-banner"
                data-dfms-countdown="<?php echo esc_attr($campaign['id']); ?>"
                data-deadline="<?php echo esc_attr($campaign['deadline']); ?>"
                data-expiry="<?php echo esc_attr($campaign['action']); ?>"
                style="<?php echo esc_attr($style); ?>"
                aria-label="Promotional countdown"
            >
                <div class="dfms-countdown-content"
                    <?php if ($show_message) echo 'hidden'; ?>>

                    <div class="dfms-countdown-copy">
                        <h2><?php echo esc_html($campaign['headline']); ?></h2>

                        <p><?php echo esc_html($campaign['description']); ?></p>
                    </div>

                    <div class="dfms-countdown-clock"
                         role="timer">

                        <?php foreach (
                            array('days', 'hours', 'minutes', 'seconds')
                            as $unit
                        ) : ?>

                            <div class="dfms-countdown-unit">
                                <strong data-unit="<?php echo esc_attr($unit); ?>">00</strong>
                                <span><?php echo esc_html(ucfirst($unit)); ?></span>
                            </div>

                        <?php endforeach; ?>

                    </div>

                    <?php if (
                        $campaign['button_text'] &&
                        $campaign['button_url']
                    ) : ?>

                        <a class="dfms-countdown-button"
                           href="<?php echo esc_url(
                               $campaign['button_url'],
                               array('http', 'https')
                           ); ?>">
                            <?php echo esc_html($campaign['button_text']); ?>
                        </a>

                    <?php endif; ?>

                </div>

                <div class="dfms-countdown-expired"
                    <?php if (!$show_message) echo 'hidden'; ?>>
                    <?php echo esc_html($campaign['message']); ?>
                </div>

            </section>
            <?php
        }
    }
}

DFMS_Countdown::init();
