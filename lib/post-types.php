<?php
/**
 * Template post types
 */

function flip180_post_types() {
    register_post_type('podcasts', array(
        'labels' => array(
            'name'               => _x('Podcasts', 'item', 'flip180'),
            'singular_name'      => _x('Podcast', 'item', 'flip180'),
            'menu_name'          => _x('Podcasts', 'admin menu', 'flip180'),
            'name_admin_bar'     => _x('Podcast', 'add new on admin bar', 'flip180'),
            'add_new'            => _x('Add New Podcast', 'Podcast', 'flip180'),
            'add_new_item'       => __('Add New Podcast', 'flip180'),
            'new_item'           => __('New Podcast', 'flip180'),
            'edit_item'          => __('Edit Podcast', 'flip180'),
            'view_item'          => __('View Podcast', 'flip180'),
            'all_items'          => __('All Podcasts', 'flip180'),
            'search_items'       => __('Search Podcast', 'flip180'),
            'parent_item_colon'  => __('Parent Podcast:', 'flip180'),
            'not_found'          => __('No Podcast found.', 'flip180'),
            'not_found_in_trash' => __('No Podcast found in Trash.', 'flip180'),
        ),
        'public' => true,
        'show_ui' => true,
        'show_in_rest' => true,
        'rest_base' => 'podcast',
        'rest_controller_class' => 'WP_REST_Posts_Controller',
        'has_archive' => false,
        'rewrite' => array(
            'slug' => 'podcast',
            'with_front' => false,
        ),
        'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'comments', 'page-attributes'),
        'capability_type' => 'post',
        'map_meta_cap' => true,
        'taxonomies' => array('post_tag', 'type', 'podcast_category'),
    ));
    
    // register_post_type('videos', array(
    //     'labels' => array(
    //         'name'               => _x('Videos', 'item', 'flip180'),
    //         'singular_name'      => _x('Video', 'item', 'flip180'),
    //         'menu_name'          => _x('Videos', 'admin menu', 'flip180'),
    //         'name_admin_bar'     => _x('Video', 'add new on admin bar', 'flip180'),
    //         'add_new'            => _x('Add New Video', 'Video', 'flip180'),
    //         'add_new_item'       => __('Add New Video', 'flip180'),
    //         'new_item'           => __('New Video', 'flip180'),
    //         'edit_item'          => __('Edit Video', 'flip180'),
    //         'view_item'          => __('View Video', 'flip180'),
    //         'all_items'          => __('All Videos', 'flip180'),
    //         'search_items'       => __('Search Videos', 'flip180'),
    //         'parent_item_colon'  => __('Parent Video:', 'flip180'),
    //         'not_found'          => __('No Videos found.', 'flip180'),
    //         'not_found_in_trash' => __('No Videos found in Trash.', 'flip180'),
    //     ),
    //     'public' => true,
    //     'show_ui' => true,
    //     'show_in_rest' => true,
    //     'rest_base' => 'videos',
    //     'rest_controller_class' => 'WP_REST_Posts_Controller',
    //     'has_archive' => false,
    //     'rewrite' => array(
    //         'slug' => 'videos',
    //         'with_front' => false,
    //     ),
    //     'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'comments', 'page-attributes'),
    //     'capability_type' => 'post',
    //     'map_meta_cap' => true,
    //     'taxonomies' => array('post_tag', 'type', 'video_category'),
    // ));    
}
add_action( 'init','flip180_post_types', 0 );