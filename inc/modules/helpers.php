<?php
/**
 * Render Podcasts Loop
 */
function fp_render_podcasts_loop( $query_args = array(), $options = array() ) {

    $default_query_args = array(
        'post_type'      => 'podcasts',
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'post_status'    => 'publish',
    );

    $default_options = array(
        'wrapper_class'      => 'fp-mod-latest-podcasts pt-10 pb-10 md-pt-0 md-pb-0',
        'show_header'        => false,
        'header_title'       => '',
        'header_link_url'    => '',
        'header_link_label'  => '',
    );

    $query_args = wp_parse_args( $query_args, $default_query_args );
    $options    = wp_parse_args( $options, $default_options );

    $qry = new WP_Query( $query_args );

    $output  = '<div class="' . esc_attr( $options['wrapper_class'] ) . '">';

        if ( $options['show_header'] && $options['header_title'] ) {
            $output .= '
            <header class="fp-header flex align-items-center pb-4">
                <div class="fp-title-1 fweight-500">' . esc_html( $options['header_title'] ) . '</div>';

                if ( $options['header_link_url'] && $options['header_link_label'] ) {
                    $output .= '<a href="' . esc_url( $options['header_link_url'] ) . '" class="fp-title-2 fweight-600 underline ml-auto fp-hover-underline-1">'
                                . esc_html( $options['header_link_label'] ) .
                               '</a>';
                }

            $output .= '</header>';
        }

        if ( $qry->have_posts() ) {
            $output .= '<div class="fp-loop-podcasts fp-loop-podcasts-1 fp-item-hover-2">';

            while ( $qry->have_posts() ) : $qry->the_post();

                $featured_img = get_the_post_thumbnail_url( get_the_ID(), 'full' );
                $img_alt      = get_the_title();

                $podcast_episode = get_the_terms( get_the_ID(), 'podcast_episode' );
                $episode_title   = '';
                if ( $podcast_episode && ! is_wp_error( $podcast_episode ) ) {
                    $episode_title = $podcast_episode[0]->name;
                }

                $post_title    = get_the_title();
                $external_link = get_field( 'external_link' );

                $output .= '<div class="item flex align-items-center gap-x-5 relative">';

                    if ( $external_link ) {
                        $output .= '<a href="' . esc_url( $external_link ) . '" class="fp-link-block" target="_blank"></a>';
                    }

                    $output .= '<div class="fp-mask fp-mask-filled-1">';
                        if ( $featured_img ) {
                            $output .= '<img src="' . esc_url( $featured_img ) . '" alt="' . esc_attr( $img_alt ) . '">';
                        }
                    $output .= '</div>';

                    $output .= '
                    <div class="fp-content flex-1">
                        <div class="fp-episode-title fweight-500 uppercase pb-1">' . esc_html( $episode_title ) . '</div>
                        <div class="fp-heading fp-heading-9 sm-fp-heading-9 leading-tight">' . esc_html( $post_title ) . '</div>
                    </div>
                    <div class="fp-btn-play"></div>
                </div>';

            endwhile;

            wp_reset_postdata();

            $output .= '</div>';
        }

    $output .= '</div>';

    return $output;
}