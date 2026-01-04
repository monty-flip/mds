<?php
/**
 * Module Loop Videos 2
 */
function mod_loop_videos_2() {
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
        '<div class="fp-mod-loop-videos-2 pb-12">
            <div class="fp-container">';
                $output .= '<ul class="fp-card-set fp-loop-videos-3 fp-item-hover-1" role="list">';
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
                        
                        $output .= '<li class="item gallery-item" role="listitem">
                            <div class="fp-mask fp-mask-filled-1">';
                                if ( $featured_img ) {
                                    $output .= '<a href="' . esc_url( $link ) . '"><img src="' . esc_url( $featured_img ) . '" alt=""></a>';
                                }
                            $output .= '</div>
                            <div class="fp-meta relative sm-limit-row-600 pt-2">
                                <div class="fp-heading fp-heading-7 sm-fp-heading-9 fweight-300 pb-2"><a href="' . $link . '">' . esc_html( $post_title ) . '</a></div>                      
                                <div class="fp-excerpt fp-text-xs">' . esc_html( $excerpt ) . '</div>                      
                            </div>
                        </li>';
                    endwhile;
                    wp_reset_postdata();
                $output .= '</ul>';
            $output .= '</div>';
        $output .= '</div>';
    }
    
    return $output;
}