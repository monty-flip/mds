<?php
/**
 * Section Upcoming Event
 */
function sec_upcoming_event() {
    $output = '';

    $today = date('Ymd');

   $args = array(
        'post_type'      => 'post',
        'posts_per_page' => 1,
        'post_status'    => 'publish',
        'tax_query'      => array(
            array(
                'taxonomy' => 'type',
                'field'    => 'term_id',
                'terms'    => 14,
            ),
        ),
        'meta_key'       => 'date',
        'orderby'        => 'meta_value',
        'order'          => 'ASC',
        'meta_query'     => array(
            array(
                'key'     => 'date',
                'value'   => $today,
                'compare' => '>=',
                'type'    => 'DATE',
            ),
        ),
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
            $excerpt = get_the_excerpt();
            $link = get_permalink();

            $date = get_field('date');
            $location = get_field('location');

            $output .=
            '<section class="fp-sec-upcoming-event fp-small-wrap pb-16 md-pb-24">
                <div class="fp-inner relative flex flex-col">
                    <div class="fp-mask fp-mask-filled-1">';
                        if ( $featured_img ) {
                            $output .= '<img src="' . esc_url( $featured_img ) . '" alt="">';
                            $output .= '<div class="fp-overlay"></div>';
                        }
                    $output .= '</div>
                    <div class="fp-content relative sm-limit-row-800">
                        <header class="fp-header">
                            <div class="fp-subtitle-1 c-white pb-2">Upcoming Event</div>
                            <div class="fp-heading fp-heading-4 sm-fp-heading-4 pb-4">' . $post_title . '</div>
                            <div class="fp-text fp-text-xs sm-limit-row-450">' . $excerpt . '</div>
                        </header>
                        <div class="fp-info-event flex flex-col md-flex-row md-gap-x-10 pt-4 md-pt-14">
                            <div><a href="' . $link . '" class="fp-btn fp-btn-filled-2 fp-btn-smaller-1">Learn more</a></div>
                            <div class="fp-date fp-title-2 pt-3 md-pt-0">
                                <div class="fweight-500 uppercase">Date</div>
                                <div class="fp-date">' . $date . '</div>
                            </div>
                            <div class="fp-location fp-title-2 sm-limit-row-200">
                                <div class="fweight-500 uppercase">Location</div>
                                <div class="fp-date">' . $location . '</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>';

        endwhile;
        wp_reset_postdata();
    }

    return $output;
}