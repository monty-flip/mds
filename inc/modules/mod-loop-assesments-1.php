<?php
/**
 * Module Loop Assesments 1
 */
function mod_loop_assesments_1() {
    $output = '';

    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'post_status'    => 'publish',
        'cat'            => '17',
        'tax_query'      => array(
            array(
                'taxonomy' => 'type',
                'field'    => 'term_id',
                'terms'    => 15,
            )
        ),
    );

    $qry = new WP_Query( $args );

    if ( $qry->have_posts() ) {
        $output .=

        '<div class="fp-loop-assesments-1 fp-loop-style-1 fp-item-hover-2">';

            while ( $qry->have_posts() ) : $qry->the_post();

                $categories = get_the_category();
                $category_name = '';
                
                if ( ! empty( $categories ) ) {
                    $category_name = $categories[0]->name;
                    $category_id = $categories[0]->term_id;
                }
                
                $post_title = get_the_title();
                $link = get_permalink();

            $output .= '<div class="item md-flex md-align-items-center">
                            <div class="fp-meta sm-limit-row-400">
                                <div class="fp-title-3 uppercase">' . $category_name . '</div>
                                <div class="fp-heading fp-heading-8 sm-fp-heading-9">' . $post_title . '</div>
                            </div>
                            <div class="fp-cta-resources flex flex-col align-items-center md-ml-auto">
                                <a href="#" class="fp-btn fp-btn-filled-1 fp-btn-smaller-1">Take a quiz</a>
                                <a href="' . $link . '" class="fp-link fp-title-2 underline pt-2 fp-hover-underline-1">Learn more</a>
                            </div>
                        </div>';
            endwhile;
            wp_reset_postdata();
        $output .= '</div>';
    }
    
    return $output;
}