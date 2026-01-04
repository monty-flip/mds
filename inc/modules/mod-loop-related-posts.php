<?php
/**
 * Module Loop Related Posts
 */
function mod_loop_related_posts() {
    $output = '';

    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => 2,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'post_status'    => 'publish',
        'post__not_in'   => array(get_the_ID()), // Exclude current post if on single post page
        'tax_query'      => array(
            'relation' => 'AND', // Good practice to specify, even with one condition
            array(
                'taxonomy' => 'type',
                'field'    => 'term_id',
                'terms'    => 13,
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
        '<div class="fp-mod-featured-blog fp-mod-related-posts fp-small-wrap pb-12">
            <div class="fp-container">
                <header class="fp-header">
                    <div class="fp-title-2 fweight-500 uppercase">Other Articles You May Like One Book</div>
                </header>
            </div>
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