<?php
/**
 * Module Loop Podcasts
 */
function mod_loop_podcasts() {
    return fp_render_podcasts_loop(
        array(
            'posts_per_page' => -1,
        )
    );
}