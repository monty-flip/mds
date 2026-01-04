<?php
/**
 * Module Loop Videos
 */
function mod_loop_videos() {
    $output = '';

    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'post_status'    => 'publish',
        'tax_query'      => array(
            array(
                'taxonomy' => 'type',
                'field'    => 'term_id',
                'terms'    => 12,
            )
        ),
    );

    $qry = new WP_Query( $args );

    if ( $qry->have_posts() ) {
        $output .=
        '<div class="fp-mod-loop-videos fp-scroll-gallery">
            <div class="fp-scroll-container">';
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
                        
                        $output .= '<li class="item gallery-item relative" role="listitem">
                            <a class="fp-link-block" href="' . esc_url( $link ) . '"></a>
                            <div class="fp-mask fp-mask-filled-1">';
                                if ( $featured_img ) {
                                    $output .= '<img src="' . esc_url( $featured_img ) . '" alt="">';
                                }
                            $output .= '</div>
                        </li>';
                    endwhile;
                    wp_reset_postdata();
                $output .= '</ul>';
            $output .= '</div>';
        $output .= '</div>';
    }
    
    return $output;
}