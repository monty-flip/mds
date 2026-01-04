<?php
/**
* Template taxonomies
*/
function flip180_taxonomies() {
    register_taxonomy('podcast_category', ['podcasts'], [
        'labels' => [
            'name'                       => _x('Categories', 'taxonomy general name', 'flip180'),
            'singular_name'              => _x('Category', 'taxonomy singular name', 'flip180'),
            'search_items'               => __('Search Categories', 'flip180'),
            'all_items'                  => __('All Categories', 'flip180'),
            'parent_item'                => __('Parent Category', 'flip180'),
            'parent_item_colon'          => __('Parent Category:', 'flip180'),
            'edit_item'                  => __('Edit Category', 'flip180'),
            'update_item'                => __('Update Category', 'flip180'),
            'add_new_item'               => __('Add New Category', 'flip180'),
            'new_item_name'              => __('New Category', 'flip180'),
            'menu_name'                  => __('Categories', 'flip180'),
        ],
        'hierarchical'        => true,
        'show_ui'             => true,
        'show_in_rest'        => true,
        'rest_base'           => 'podcast-categories',
        'rest_controller_class' => 'WP_REST_Terms_Controller',
        'query_var'           => true,
        'show_admin_column'   => true,
        'rewrite'             => ['slug' => 'podcast-categories', 'with_front' => false],
        'capabilities'        => [
            'manage_terms' => 'manage_categories',
            'edit_terms'   => 'manage_categories',
            'delete_terms' => 'manage_categories',
            'assign_terms' => 'edit_posts',
        ],
    ]);

    // register_taxonomy('video_category', ['videos'], [
    //     'labels' => [
    //         'name'                       => _x('Categories', 'taxonomy general name', 'flip180'),
    //         'singular_name'              => _x('Category', 'taxonomy singular name', 'flip180'),
    //         'search_items'               => __('Search Categories', 'flip180'),
    //         'all_items'                  => __('All Categories', 'flip180'),
    //         'parent_item'                => __('Parent Category', 'flip180'),
    //         'parent_item_colon'          => __('Parent Category:', 'flip180'),
    //         'edit_item'                  => __('Edit Category', 'flip180'),
    //         'update_item'                => __('Update Category', 'flip180'),
    //         'add_new_item'               => __('Add New Category', 'flip180'),
    //         'new_item_name'              => __('New Category', 'flip180'),
    //         'menu_name'                  => __('Categories', 'flip180'),
    //     ],
    //     'hierarchical'        => true,
    //     'show_ui'             => true,
    //     'show_in_rest'        => true,
    //     'rest_base'           => 'video-categories',
    //     'rest_controller_class' => 'WP_REST_Terms_Controller',
    //     'query_var'           => true,
    //     'show_admin_column'   => true,
    //     'rewrite'             => ['slug' => 'video-categories', 'with_front' => false],
    //     'capabilities'        => [
    //         'manage_terms' => 'manage_categories',
    //         'edit_terms'   => 'manage_categories',
    //         'delete_terms' => 'manage_categories',
    //         'assign_terms' => 'edit_posts',
    //     ],
    // ]);
    
    register_taxonomy('podcast_episode', ['podcasts'], [
        'labels' => [
            'name'                       => _x('Episodes', 'taxonomy general name', 'flip180'),
            'singular_name'              => _x('Episode', 'taxonomy singular name', 'flip180'),
            'search_items'               => __('Search Episodes', 'flip180'),
            'all_items'                  => __('All Episodes', 'flip180'),
            'parent_item'                => __('Parent Episode', 'flip180'),
            'parent_item_colon'          => __('Parent Episode:', 'flip180'),
            'edit_item'                  => __('Edit Category', 'flip180'),
            'update_item'                => __('Update Episode', 'flip180'),
            'add_new_item'               => __('Add New Episode', 'flip180'),
            'new_item_name'              => __('New Episode', 'flip180'),
            'menu_name'                  => __('Episodes', 'flip180'),
        ],
        'hierarchical'        => true,
        'show_ui'             => true,
        'show_in_rest'        => true,
        'rest_base'           => 'podcast-episodes',
        'rest_controller_class' => 'WP_REST_Terms_Controller',
        'query_var'           => true,
        'show_admin_column'   => true,
        'rewrite'             => ['slug' => 'podcast-episodes', 'with_front' => false],
        'capabilities'        => [
            'manage_terms' => 'manage_categories',
            'edit_terms'   => 'manage_categories',
            'delete_terms' => 'manage_categories',
            'assign_terms' => 'edit_posts',
        ],
    ]);

    register_taxonomy('type', ['post'], [
        'labels' => [
            'name'                       => _x('Types', 'taxonomy general name', 'flip180'),
            'singular_name'              => _x('Type', 'taxonomy singular name', 'flip180'),
            'search_items'               => __('Search Types', 'flip180'),
            'all_items'                  => __('All Types', 'flip180'),
            'parent_item'                => __('Parent Type', 'flip180'),
            'parent_item_colon'          => __('Parent Type:', 'flip180'),
            'edit_item'                  => __('Edit Type', 'flip180'),
            'update_item'                => __('Update Type', 'flip180'),
            'add_new_item'               => __('Add New Type', 'flip180'),
            'new_item_name'              => __('New Type Name', 'flip180'),
            'menu_name'                  => __('Types', 'flip180'),
        ],
        'hierarchical'        => true,
        'show_ui'             => true,
        'show_in_rest'        => true,
        'rest_base'           => 'types',
        'rest_controller_class' => 'WP_REST_Terms_Controller',
        'query_var'           => true,
        'show_admin_column'   => true,
        'rewrite'             => ['slug' => 'type', 'with_front' => false],
        'capabilities'        => [
            'manage_terms' => 'manage_categories',
            'edit_terms'   => 'manage_categories',
            'delete_terms' => 'manage_categories',
            'assign_terms' => 'edit_posts',
        ],
    ]);
}
add_action('init', 'flip180_taxonomies', 0);