<?php
/**
 * Section Hero Book Parent
 */
function sec_hero_book_parent() {

    $output = '';

    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => 1,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'post_status'    => 'publish',
        'tax_query'      => array(
            array(
                'taxonomy' => 'type',
                'field'    => 'term_id',
                'terms'    => 18,
            )
        )
    );

    $qry = new WP_Query( $args );

    if ( $qry->have_posts() ) {

        while ( $qry->have_posts() ) : $qry->the_post();

            $featured_img = get_the_post_thumbnail_url( get_the_ID(), 'large' );
            
            $categories = get_the_category();
            $category_name = '';
            if ( ! empty( $categories ) ) {
                $category_name = $categories[0]->name;
            }
            
            $post_title = get_the_title();
            $link = get_permalink();

            $output .=
            '<section class="fp-sec-hero-book-parent pt-24 pb-12 md-pt-0">
                <div class="fp-container">
                    <div class="fp-inner md-flex md-align-items-center md-gap-x-16">
                        <div class="fp-col md-w-7 pb-6 md-pb-0">
                            <div class="fp-title-2 fweight-500 uppercase pb-3">Book</div>
                            <div class="fp-heading fp-heading-4 sm-fp-heading-4 sm-limit-row-550"><a href="' . $link . '">' . $post_title . '</a></div>
                        </div>

                        <div class="fp-col md-w-5">
                            <div class="fp-mask fp-mask-filled-1">';
                            if ( $featured_img ) {
                                    $output .= '<img src="' . esc_url( $featured_img ) . '" alt="">';
                                }
                            $output .= '</div>
                        </div>
                    </div>
                </div>
            </section>';
        endwhile;
        wp_reset_postdata();
    }
return $output;
} 