<?php
/**
 * DoorFall Marketing Studio
 * Campaign Builder selection screen.
 */

if (!defined('ABSPATH')) {
    exit;
}

function dfms_render_builder_picker() {

    if (!current_user_can('edit_posts')) {
        wp_die('Access denied.');
    }

    $campaigns = get_posts(array(
        'post_type'      => 'dfms_campaign',
        'post_status'    => array(
            'publish', 'draft', 'pending', 'future', 'private'
        ),
        'posts_per_page' => 100,
        'orderby'        => 'modified',
        'order'          => 'DESC',
    ));

    ?>
    <div class="wrap dfms-builder">

        <div class="dfms-builder-header">
            <div>
                <div class="dfms-edition-heading">
    <h1>Campaign Builder</h1>
    <?php dfms_render_header_edition(); ?>
</div>
                <p>Select a campaign to continue editing.</p>
            </div>

            <a class="button button-primary"
               href="<?php echo esc_url(
                   add_query_arg(
                       array(
                           'page' => 'dfms-custom-builder',
                           'create' => '1'
                       ),
                       admin_url('admin.php')
                   )
               ); ?>">
                Create Campaign
            </a>
        </div>

        <section class="dfms-builder-panel">
            <h2>Your Campaigns</h2>

            <div class="dfms-builder-panel-content">

                <?php if (!$campaigns) : ?>

                    <p>No campaigns found. Create your first campaign.</p>

                <?php else : ?>

                    <table class="widefat striped">
                        <thead>
                            <tr>
                                <th>Campaign</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php foreach ($campaigns as $campaign) : ?>

                            <?php
                            if (!current_user_can(
                                'edit_post',
                                $campaign->ID
                            )) {
                                continue;
                            }

                            $url = add_query_arg(
                                array(
                                    'page' => 'dfms-custom-builder',
                                    'campaign_id' => $campaign->ID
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
                                        ucfirst($campaign->post_status)
                                    ); ?>
                                </td>

                                <td>
                                    <a href="<?php echo esc_url($url); ?>">
                                        Open Builder
                                    </a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                        </tbody>
                    </table>

                <?php endif; ?>

            </div>
        </section>

    </div>
    <?php
}
