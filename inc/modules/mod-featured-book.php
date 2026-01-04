<?php
/**
 * Module Featured Book
 */
function mod_featured_book() {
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
                'terms'    => 18,
            )
        ),
    );

    $qry = new WP_Query( $args );

    if ( $qry->have_posts() ) {
        while ( $qry->have_posts() ) : $qry->the_post();

            $featured_img = get_the_post_thumbnail_url( get_the_ID(), 'large' );
            $title = get_the_title();
            $link = get_the_permalink();

            $output .= 
            '<div class="fp-mod-featured-book flex flex-col justify-content-end pt-10 pb-10 md-pt-0 md-pt-0">
                <div class="fp-overlay"></div>
                <div class="fp-mask fp-anim-move-up">';
                    if ( $featured_img ) {
                        $output .= '<img src="' . esc_url( $featured_img ) . '" alt="' . esc_attr( $img_alt ) . '">';
                    }
                $output .= '</div>
                <header class="fp-header pt-4 text-center">
                    <div class="fp-subtitle-1 pb-1 fp-anim-move-up">Book</div>
                    <div class="fp-heading fp-heading-6 sm-fp-heading-6 fweight-300 pb-5 fp-anim-move-up">' . $title . '</div>
                    <a href="' . $link . '" class="fp-btn fp-btn-filled-2 fp-btn-tight fp-anim-move-up">Learn more</a>
                </header>
            </div>';
        endwhile;
        wp_reset_postdata();
    }

    return $output;
}