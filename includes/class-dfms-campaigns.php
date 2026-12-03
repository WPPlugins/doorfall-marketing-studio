<?php
/**
 * DoorFall Marketing Studio campaign management.
 *
 * @package DoorFallMarketingStudio
 */

if (!defined('ABSPATH')) {
    exit;
}

final class DFMS_Campaigns {

    /**
     * Register campaign post type.
     */
    public static function register() {

        register_post_type('dfms_campaign', array(
            'labels' => array(
                'name'          => 'Campaigns',
                'singular_name' => 'Campaign',
                'add_new'       => 'Create Campaign',
                'add_new_item'  => 'Create New Campaign',
                'edit_item'     => 'Edit Campaign',
                'all_items'     => 'All Campaigns',
                'menu_name'     => 'Campaigns',
            ),

            'public'              => false,
            'publicly_queryable'  => false,
            'show_ui'             => true,
            'show_in_menu'        => 'doorfall-marketing-studio',
            'show_in_rest'        => false,
            'exclude_from_search' => true,

            'supports' => array(
                'title',
                'revisions',
            ),

            'capability_type' => 'post',
            'map_meta_cap'    => true,

            'has_archive' => false,
            'rewrite'     => false,
        ));
    }
}

add_action(
    'init',
    array('DFMS_Campaigns', 'register')
);
