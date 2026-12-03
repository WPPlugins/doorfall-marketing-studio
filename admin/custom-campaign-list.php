<?php
/**
 * DoorFall Marketing Studio
 * Custom All Campaigns page — preview version.
 */

if (!defined('ABSPATH')) {
    exit;
}

function dfms_render_custom_campaign_list() {

    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('Access denied.', 'doorfall-marketing-studio'));
    }

    $allowed_statuses = array(
        'all', 'publish', 'draft', 'pending', 'future', 'private'
    );

    $status = isset($_GET['dfms_status']) && // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        is_string($_GET['dfms_status']) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        ? sanitize_key(wp_unslash($_GET['dfms_status'])) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        : 'all';

    if (!in_array($status, $allowed_statuses, true)) {
        $status = 'all';
    }

    $search = isset($_GET['s']) && is_string($_GET['s']) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        ? sanitize_text_field(wp_unslash($_GET['s'])) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        : '';

    $page = isset($_GET['paged']) && is_string($_GET['paged']) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        ? max(1, absint(wp_unslash($_GET['paged']))) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display or navigation; no state change.
        : 1;

    $query = new WP_Query(array(
        'post_type'      => 'dfms_campaign',
        'post_status'    => $status === 'all'
            ? array('publish', 'draft', 'pending', 'future', 'private')
            : $status,
        'posts_per_page' => 15,
        'paged'          => $page,
        's'              => $search,
        'orderby'        => 'modified',
        'order'          => 'DESC',
    ));

    $counts = wp_count_posts('dfms_campaign');

    $published = (int) ($counts->publish ?? 0);
    $drafts = (int) ($counts->draft ?? 0);
    $total = $published + $drafts
        + (int) ($counts->pending ?? 0)
        + (int) ($counts->future ?? 0)
        + (int) ($counts->private ?? 0);

    $base = admin_url('admin.php?page=dfms-campaigns-preview');

    ?>
    <div class="wrap dfms-campaign-list">

        <header class="dfms-studio-hero">

            <p class="dfms-list-eyebrow">
                DOORFALL MARKETING STUDIO
            </p>

            <div class="dfms-edition-heading">
    <h1>All Campaigns</h1>
    <?php dfms_render_header_edition(); ?>
</div>

            <p>
                Manage, edit, and monitor your marketing campaigns.
            </p>

        </header>

        <div class="dfms-list-toolbar">

            <div class="dfms-list-statistics">
                <span><strong><?php echo esc_html($total); ?></strong> Total</span>
                <span><strong><?php echo esc_html($published); ?></strong> Published</span>
                <span><strong><?php echo esc_html($drafts); ?></strong> Drafts</span>
            </div>

            <a
                class="button button-primary"
                href="<?php echo esc_url(
                    admin_url('admin.php?page=dfms-custom-builder&create=1')
                ); ?>"
            >
                + New Campaign
            </a>

        </div>

        <section class="dfms-list-card">

            <div class="dfms-list-card-header">

                <form method="get" action="<?php echo esc_url(admin_url('admin.php')); ?>">

                    <input type="hidden"
                           name="page"
                           value="dfms-campaigns-preview">

                    <select name="dfms_status"
                            aria-label="Filter campaign status">

                        <?php foreach (array(
                            'all' => 'All Statuses',
                            'publish' => 'Published',
                            'draft' => 'Draft',
                            'pending' => 'Pending',
                            'future' => 'Scheduled',
                            'private' => 'Private',
                        ) as $key => $label) : ?>

                            <option
                                value="<?php echo esc_attr($key); ?>"
                                <?php selected($status, $key); ?>
                            >
                                <?php echo esc_html($label); ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <input
                        type="search"
                        name="s"
                        value="<?php echo esc_attr($search); ?>"
                        placeholder="Search campaigns..."
                        aria-label="Search campaigns"
                    >

                    <button type="submit" class="button">
                        Search / Filter
                    </button>

                </form>

            </div>

            <div class="dfms-list-table-wrap">

                <table class="widefat dfms-list-table">

                    <thead>
                        <tr>
                            <th>Campaign</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Campaign Check</th>
                            <th>Last Updated</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!$query->have_posts()) : ?>

                        <tr>
                            <td colspan="6">
                                No campaigns found.
                            </td>
                        </tr>

                    <?php else : ?>

                        <?php foreach ($query->posts as $campaign) : ?>

                            <?php
                            if (!current_user_can('edit_post', $campaign->ID)) {
                                continue;
                            }

                            $type = get_post_meta(
                                $campaign->ID,
                                '_dfms_campaign_type',
                                true
                            );

                            $type_labels = array(
                                'popup' => 'Popup',
                                'announcement_bar' => 'Announcement Bar',
                                'countdown_timer' => 'Countdown Timer',
                            );

                            $warnings = dfms_get_campaign_warnings(
                                $campaign->ID
                            );

                            $edit_url = add_query_arg(
                                array(
                                    'page' => 'dfms-custom-builder',
                                    'campaign_id' => $campaign->ID,
                                ),
                                admin_url('admin.php')
                            );
                            ?>

                            <tr>

                                <td>
                                    <strong>
                                        <?php echo esc_html(
                                            $campaign->post_title
                                                ?: '(Untitled campaign)'
                                        ); ?>
                                    </strong>
                                </td>

                                <td>
                                    <?php echo esc_html(
                                        $type_labels[$type] ?? 'Not set'
                                    ); ?>
                                </td>

                                <td>
                                    <span class="dfms-list-status">
                                        <?php echo esc_html(
                                            ucfirst($campaign->post_status)
                                        ); ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if (empty($warnings)) : ?>

                                        <span class="dfms-list-ready">
                                            &#10003; Ready
                                        </span>

                                    <?php else : ?>

                                        <span class="dfms-list-warning"
                                              title="<?php echo esc_attr(
                                                  implode('; ', $warnings)
                                              ); ?>">
                                            &#9888;
                                            <?php echo esc_html(
                                                count($warnings)
                                            ); ?>
                                            <?php echo count($warnings) === 1
                                                ? 'warning'
                                                : 'warnings'; ?>
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php echo esc_html(
                                        get_the_modified_date(
                                            get_option('date_format'),
                                            $campaign
                                        )
                                    ); ?>
                                </td>

                                <td>
                                    <a href="<?php echo esc_url($edit_url); ?>">
                                        Open Builder
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <?php
            $total_pages = (int) $query->max_num_pages;

            if ($total_pages > 1) {
                echo '<div class="dfms-list-pagination">';

                echo wp_kses_post(paginate_links(array(
                    'base' => add_query_arg(
                        array(
                            'page' => 'dfms-campaigns-preview',
                            'dfms_status' => $status,
                            's' => $search,
                            'paged' => '%#%',
                        ),
                        admin_url('admin.php')
                    ),
                    'format' => '',
                    'current' => $page,
                    'total' => $total_pages,
                    'prev_text' => '&laquo; Previous',
                    'next_text' => 'Next &raquo;',
                )));

                echo '</div>';
            }
            ?>

        </section>

    </div>
    <?php
}
