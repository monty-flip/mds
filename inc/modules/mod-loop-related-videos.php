<?php
/**
 * Module Loop Related Videos
 */
function mod_loop_related_videos() {
    $output = '';

    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => 3,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'post_status'    => 'publish',
        'post__not_in'   => array(get_the_ID()), // Exclude current post if on single post page
        'tax_query'      => array(
            'relation' => 'AND', // Good practice to specify, even with one condition
            array(
                'taxonomy' => 'type',
                'field'    => 'term_id',
                'terms'    => 12,
                'operator' => 'IN', // Explicitly define operator (default, but clear)
            )
        ),
        'no_found_rows'  => true, // Performance boost if you don't need pagination
        'update_post_meta_cache' => false, // Performance boost if not using meta
        'update_post_term_cache' => false, // Performance boost if not using terms in loop
    );

    $qry = new WP_Query( $args );

    if ( $qry->have_posts() ) {
        $output .=
        '<div class="fp-mod-related-videos pb-12">
            <div class="fp-container">
                <header class="fp-header md-flex md-align-items-center pb-6">
                    <div class="fp-heading fp-heading-4 sm-fp-heading-4 pb-6 md-pb-0">You may also like</div>
                    <div class="md-ml-auto"><a href="' .  get_permalink(11) . '" class="fp-btn fp-btn-filled-1 fp-btn-smaller-1">Learn more</a></div>
            </div>
            <div class="fp-inner">';
                $output .= '<div class="fp-mod-loop-videos fp-scroll-gallery">';
                    $output .= '<div class="fp-scroll-container">';
                        $output .= '<ul class="fp-card-set fp-loop-videos-1 fp-item-hover-1" role="list">';
                            while ( $qry->have_posts() ) : $qry->the_post();
                        
                                $featured_img = get_the_post_thumbnail_url( get_the_ID(), 'large' );
                                $img_alt = get_the_title();
                                
                                $categories = get_the_category();
                                $category_name = '';
                                
                                if ( ! empty( $categories ) ) {
                                    $category_name = $categories[0]->name;
                                }
                                
                                $post_title = get_the_title();
                                $excerpt = get_the_excerpt();
                                $link = get_permalink();
                                $video_link = get_field('video_link');
                                
                                $output .= '<li class="item gallery-item relative" role="listitem">
                                    <a class="fp-link-block" href="' . esc_url( $link ) . '"></a>
                                    <div class="fp-mask fp-mask-filled-1">';
                                        if ( $featured_img ) {
                                            $output .= '<img src="' . esc_url( $featured_img ) . '" alt="">';
                                        }
                                    $output .= '</div>';

                                    if ( $video_link ) {
                                        $output .= '<a href="' . $video_link . '" data-src="' . $video_link . '" class="fp-video-trigger media-tr" data-type="frame" data-format="video">
                                            <span class="fp-link-text x2fp-text-xxs c-white fweight-600">Watch video</span>
                                            <span class="fp-oval"><svg fill="#fff" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="64px" height="64px" viewBox="0 0 163.861 163.861" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"/><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"/><g id="SVGRepo_iconCarrier"> <g> <path d="M34.857,3.613C20.084-4.861,8.107,2.081,8.107,19.106v125.637c0,17.042,11.977,23.975,26.75,15.509L144.67,97.275 c14.778-8.477,14.778-22.211,0-30.686L34.857,3.613z"/> </g> </g></svg></span>
                                        </a>';
                                    }

                                $output .= '</li>';
                            endwhile;
                            wp_reset_postdata();
                        $output .= '</ul>';
                $output .= '</div>';
            $output .= '</div>';
        $output .= '</div>
        </div>';
    }
    return $output;
}
