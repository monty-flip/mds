<?php
/**
 * Module Featured Video
 */
function mod_featured_video() {
    $output = '';

    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'post_status'    => 'publish',
        'meta_query'     => array(
            array(
                'key'     => 'featured_video',
                'value'   => '1',
                'compare' => '='
            )
        )
    );

    $qry = new WP_Query( $args );

    if ( $qry->have_posts() ) {
        $output .=
        '<div class="fp-mod-featured-video pb-10">
            <div class="fp-inner fp-container-left">
                <div class="fp-title-2 fweight-500 uppercase pb-4">Most Popular/Featured</div>
                <div class="fp-scroll-gallery">
                    <div class="fp-scroll-container">';
                            $output .= '<ul class="fp-card-set fp-loop-videos-1 fp-loop-videos-2 fp-item-hover-1" role="list">';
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
                                                <a class="fp-link-block" href="' . $link . '"></a>
                                                <div class="fp-mask fp-mask-filled-1">';
                                                    if ( $featured_img ) {
                                                        $output .= '<img src="' . esc_url( $featured_img ) . '" alt="' . esc_attr( $img_alt ) . '"><div class="fp-overlay"></div>';
                                                    }
                                                $output .= '</div>

                                            <div class="fp-meta relative sm-limit-row-600 pt-2">
                                                <div class="fp-heading fp-heading-7 sm-fp-heading-9 fweight-300 pb-2">' . esc_html( $post_title ) . '</div>                      
                                                <div class="fp-excerpt fp-text-xs">' . esc_html( $excerpt ) . '</div>                      
                                            </div>
                                        </li>';
                                endwhile;
                                wp_reset_postdata();
                            $output .= '</ul>';
                    $output .= '</div>
                </div>
            </div>
        </div>';
    }
    
    return $output;
}