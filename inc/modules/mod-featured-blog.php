<?php
/**
 * Module Featured Blog
 */
function mod_featured_blog() {
    $output = '';

    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => 2,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'post_status'    => 'publish',
        'tax_query'      => array(
            array(
                'taxonomy' => 'type',
                'field'    => 'term_id',
                'terms'    => 13,
            )
        ),
        'meta_query'     => array(
            array(
                'key'     => 'featured_blog',
                'value'   => '1',
                'compare' => '='
            )
        )
    );

    $qry = new WP_Query( $args );

    if ( $qry->have_posts() ) {
        $output .=
        '<div class="fp-mod-featured-blog fp-small-wrap">
            <div class="fp-inner">';
                $output .= '<ul class="fp-card-set fp-loop-list-blog-1 fp-item-hover-1" role="list">';
                    while ( $qry->have_posts() ) : $qry->the_post();
                        
                        $featured_img = get_the_post_thumbnail_url( get_the_ID(), 'large' );
                        $img_alt = get_the_title();
                        
                        $categories = get_the_category();
                        $category_name = '';
                        if ( ! empty( $categories ) ) {
                            $category_name = $categories[0]->name;
                        }
                        
                        $post_title = get_the_title();
                        $link = get_permalink();
                        
                        $output .= '<li class="item relative fp-item-hover-1" role="listitem">
                            <a href="' . $link . '" class="fp-link-block"></a>
                            <div class="fp-mask fp-mask-filled-1">';
                                if ( $featured_img ) {
                                    $output .= '<img src="' . esc_url( $featured_img ) . '" alt="">';
                                }
                                $output .= '<div class="fp-overlay"></div>';
                            $output .= '</div>
                            <div class="fp-meta relative">
                                <div class="fp-cat fp-title-3 fweight-500 uppercase pb-1">' . esc_html( $category_name ) . '</div>
                                <div class="fp-heading fp-heading-7 sm-fp-heading-9 fweight-300">' . esc_html( $post_title ) . '</div>                      
                            </div>
                        </li>';
                    endwhile;
                    wp_reset_postdata();
                $output .= '</ul>';
            $output .= '</div>
        </div>';
    }
    return $output;
}