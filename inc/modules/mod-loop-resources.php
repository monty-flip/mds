<?php
/**
 * Module Loop Resources
 */
function mod_loop_resources() {
    $output = '';

    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => 4,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'post_status'    => 'publish',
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
        '<div class="fp-mod-loop-resources">
            <div class="fp-loop-resources-1 fp-loop-style-1">';
                while ( $qry->have_posts() ) : $qry->the_post();

                $featured_img = get_the_post_thumbnail_url( get_the_ID(), 'large' );
                $img_alt = get_the_title();
                
                $categories = get_the_category();
                $category_name = '';
                
                if ( ! empty( $categories ) ) {
                    $category_name = $categories[0]->name;
                    $category_id = $categories[0]->term_id;
                }
                
                $post_title = get_the_title();
                $excerpt = get_the_excerpt();

                $download_link = get_field('download_link');

                $button_text = 'Take a quiz';
                $button_link = '#';
                
                if ($category_id == 16) {
                    $button_text = 'Take a quiz';
                    $button_link = '#';
                    $link = '';
                } elseif ($category_id == 17) {
                    $button_text = 'Download';
                    $button_link = $download_link;
                    $link = '#';
                }

                $output .= '<div class="item md-flex md-align-items-center md-gap-x-6">

                    <div class="fp-mask fp-mask-filled-1">';
                        if ( $featured_img ) {
                            $output .= '<img src="' . esc_url( $featured_img ) . '" alt="">';
                        }
                    $output .= '</div>

                    <div class="fp-content flex-1">
                        <div class="fp-title-3 fweight-500 uppercase pb-1">' . $category_name . '</div>
                        <div class="fp-heading fp-heading-8 sm-fp-heading-9 leading-snug">' . $post_title . '</div>
                    </div>
                    <div class="fp-cta-resources flex flex-col align-items-center">
                        <a href="' . esc_url($button_link) . '" class="fp-btn fp-btn-filled-1 fp-btn-smaller-1">' . esc_html($button_text) . '</a>';
                        if ( $link ) {
                            $output .= '<a href="' . $link . '" class="fp-link fp-title-2 underline pt-2 fp-hover-underline-1">Learn more</a>';
                        }
                    $output .= '</div>
                </div>';

                endwhile;
                wp_reset_postdata();

             $output .= '</div>
        </div>';
    }
    
    return $output;
}