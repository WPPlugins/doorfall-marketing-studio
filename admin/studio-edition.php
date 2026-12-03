<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * DFMS_SHARED_EDITION_V1
 * Optional external links for administrators.
 */
function dfms_render_header_edition() {

    ?>
    <span class="dfms-header-edition">


            <a class="dfms-header-demo"
               href="<?php echo esc_url('https://boxmarked.com/demo/marketing-studio/'); ?>"
               target="_blank"
               rel="noopener noreferrer">
                Live Demo
                <span class="dashicons dashicons-external" aria-hidden="true"></span>
            </a>

            <a class="dfms-header-upgrade"
               href="<?php echo esc_url('https://boxmarked.com/items/doorfall-marketing-studio-pro-wordpress-woocommerce-marketing-plugin/1011'); ?>"
               target="_blank"
               rel="noopener noreferrer">
                Upgrade to Pro
                <span class="dashicons dashicons-external"></span>
            </a>


    </span>
    <?php
}
