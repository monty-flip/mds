<?php
/**
 * Module Loop Posts
 */
function mod_loop_posts() {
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
                'terms'    => 13,
            )
        ),
    );

    $qry = new WP_Query( $args );

    if ( $qry->have_posts() ) {
        $output .=
        '<div class="fp-mod-loop-posts pb-12 md-pb-20">';
                $output .= '<ul class="fp-card-set fp-loop-posts-1 fp-item-hover-1" role="list">';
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
                        
                        $output .= '<li class="item" role="listitem">
                            <div class="fp-mask fp-mask-filled-1">';
                                if ( $featured_img ) {
                                    $output .= '<a href="' . esc_url( $link ) . '"><img src="' . esc_url( $featured_img ) . '" alt="' . esc_attr( $img_alt ) . '"></a>';
                                }
                            $output .= '</div>
                            <div class="fp-meta pt-4">
                                <div class="fp-heading fp-heading-8 sm-fp-heading-9 fweight-300 leading-snug pb-2"><a href="' . esc_url( $link ) . '">' . esc_html( $post_title ) . '</a></div>        
                                <div class="fp-text fp-text-xs">' . esc_html( $excerpt ) . '</div>              
                            </div>
                        </li>';
                    endwhile;
                    wp_reset_postdata();
                $output .= '</ul>';
            $output .= '</div>';
        }
    return $output;
}