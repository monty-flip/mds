<?php
/**
 * Module Latest Podcasts
 */
function mod_latest_podcasts() {
    return fp_render_podcasts_loop(
        array(
            'posts_per_page' => 2,
        ),
        array(
            'show_header'       => true,
            'header_title'      => 'Latest Podcasts',
            'header_link_url'   => '/podcast',
            'header_link_label' => 'View all',
        )
    );
}