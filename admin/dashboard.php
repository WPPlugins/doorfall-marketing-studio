<?php
/**
 * DoorFall Marketing Studio - Unified Dashboard.
 *
 * @package DoorFallMarketingStudio
 */

if (!defined('ABSPATH')) {
    exit;
}

function dfms_render_dashboard() {
    if (!current_user_can('manage_options')) {
        return;
    }

    // Real campaign counts from WordPress.
    $campaign_counts = wp_count_posts('dfms_campaign');

    $total_campaigns = 0;
    $active_campaigns = 0;

    if ($campaign_counts) {
        $total_campaigns =
            (int) $campaign_counts->publish +
            (int) $campaign_counts->draft +
            (int) $campaign_counts->pending +
            (int) $campaign_counts->future +
            (int) $campaign_counts->private;

        $active_campaigns = (int) $campaign_counts->publish;
    }

    $tools = array(
        array(
            'name' => 'Popups',
            'description' => 'Create attractive popups to engage visitors.',
            'icon' => 'welcome-widgets-menus',
            'pro' => false,
        ),
        array(
            'name' => 'Announcement Bars',
            'description' => 'Highlight promotions and important messages.',
            'icon' => 'megaphone',
            'pro' => false,
        ),
        array(
            'name' => 'Countdown Timers',
            'description' => 'Build urgency with beautiful countdown campaigns.',
            'icon' => 'clock',
            'pro' => false,
        ),
    );
    ?>

    <div class="wrap dfms-dashboard">

        <div class="dfms-hero dfms-studio-hero">

            

            <div>
                <p style="margin:0 0 10px;opacity:.8;">
                    YOUR MARKETING WORKSPACE
                </p>

                <div class="dfms-edition-heading">
    <h1>DoorFall Marketing Studio</h1>
    <?php dfms_render_header_edition(); ?>
</div>

                <p style="max-width:650px;font-size:15px;line-height:1.7;">
                    Create engaging campaigns, attract visitors,
                    and manage your marketing promotions
                    from one beautiful workspace.
                </p>

                <div class="dfms-hero-actions">
                    <a class="dfms-primary-button"
                       href="<?php echo esc_url(admin_url('admin.php?page=dfms-custom-builder&create=1')); ?>">
                        <span class="dashicons dashicons-plus-alt2"></span>
                        Create Campaign
                    </a>

                    <a class="dfms-secondary-button"
                       href="<?php echo esc_url(admin_url('admin.php?page=dfms-campaigns-preview')); ?>">
                        View Campaigns
                    </a>
                </div>
            </div>
        </div>

        <div class="dfms-stats">

            <div class="dfms-panel">
                <span class="dfms-stat-value"><?php echo esc_html(number_format_i18n($total_campaigns)); ?></span>
                <div class="dfms-stat-label">Total Campaigns</div>
            </div>

            <div class="dfms-panel">
                <span class="dfms-stat-value"><?php echo esc_html(number_format_i18n($active_campaigns)); ?></span>
                <div class="dfms-stat-label">Published Campaigns</div>
            </div>

        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;margin:28px 0 20px;gap:15px;flex-wrap:wrap;">
            <div>
                <h2 style="margin:0;font-size:23px;font-weight:750;">
                    Marketing Tools
                </h2>
                <p style="color:#68758a;margin:8px 0 0;">
                    Choose a marketing tool to create your next campaign.
                </p>
            </div>

            <span class="dfms-pro-badge">
                FREE EDITION
            </span>
        </div>

        <div class="dfms-tools">

            <?php
            $module_ids = array(
                'popups',
                'announcement_bars',
                'countdown_timers',

            );

            foreach ($tools as $index => $tool) :

                $module_id = $module_ids[$index];

                $implemented_modules = apply_filters(
                    'dfms_dashboard_implemented_modules',
                    array(
                        'popups',
                        'announcement_bars',
                        'countdown_timers',

                    )
                );

                if (!in_array(
                    $module_id,
                    $implemented_modules,
                    true
                )) {
                    continue;
                }

                $enabled = DFMS_Modules::is_enabled($module_id);
            ?>

                <div class="dfms-tool-card" data-dfms-module="<?php echo esc_attr($module_id); ?>">

                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">

                        <span class="dashicons dashicons-<?php echo esc_attr($tool['icon']); ?>"
                              style="font-size:28px;width:28px;height:28px;color:#635bff;">
                        </span>

                        <?php if ($tool['pro']) : ?>
                            <span class="dfms-pro-badge">PRO</span>
                        <?php else : ?>
                            <span style="color:#16825d;font-size:12px;font-weight:700;">
                                FREE
                            </span>
                        <?php endif; ?>

                    </div>

                    <h3 style="font-size:17px;margin:0 0 10px;">
                        <?php echo esc_html($tool['name']); ?>
                    </h3>

                    <p style="color:#68758a;line-height:1.6;min-height:48px;">
                        <?php echo esc_html($tool['description']); ?>
                    </p>

                    <div class="dfms-module-status">

                        <span class="dfms-status <?php echo $enabled ? 'dfms-status-enabled' : 'dfms-status-disabled'; ?>" data-dfms-status>
                            <?php echo $enabled ? '● Enabled' : '● Disabled'; ?>
                        </span>

                        <label class="dfms-switch" title="Enable or disable module">
                            <input
                                type="checkbox"
                                class="dfms-module-checkbox"
                                data-module="<?php echo esc_attr($module_id); ?>"
                                <?php checked($enabled); ?>
                                <?php disabled(!DFMS_Modules::is_available($module_id)); ?>
                            >
                            <span class="dfms-switch-slider"></span>
                        </label>

                    </div>

                    <div class="dfms-toggle-feedback" aria-live="polite"></div>

                </div>

            <?php endforeach; ?>

        </div>

        <div style="margin-top:28px;color:#8b95a7;font-size:12px;">
            DoorFall Marketing Studio
            <?php echo esc_html(DFMS_VERSION); ?>
        </div>

    </div>

    <?php
}
