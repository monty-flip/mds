<?php
/**
 * Module Loop Featured Resources
 */
function mod_loop_featured_resources() {
    $output = '';

    $posts_array = array();

    $args_16 = array(
        'post_type'      => 'post',
        'posts_per_page' => 1,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'post_status'    => 'publish',
        'cat'            => 16,
        'tax_query'      => array(
            array(
                'taxonomy' => 'type',
                'field'    => 'term_id',
                'terms'    => 15,
            )
        ),
    );
    $query_16 = new WP_Query($args_16);
    if ($query_16->have_posts()) {
        while ($query_16->have_posts()) {
            $query_16->the_post();
            $posts_array[] = array(
                'ID' => get_the_ID(),
                'post' => get_post()
            );
        }
    }
    wp_reset_postdata();

    $args_17 = array(
        'post_type'      => 'post',
        'posts_per_page' => 1,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'post_status'    => 'publish',
        'cat'            => 17,
        'tax_query'      => array(
            array(
                'taxonomy' => 'type',
                'field'    => 'term_id',
                'terms'    => 15,
            )
        ),
    );
    $query_17 = new WP_Query($args_17);
    if ($query_17->have_posts()) {
        while ($query_17->have_posts()) {
            $query_17->the_post();
            $posts_array[] = array(
                'ID' => get_the_ID(),
                'post' => get_post()
            );
        }
    }
    wp_reset_postdata();

    if (!empty($posts_array)) {
        $output .= '<div class="fp-grid-quiz-assesments">';
        
        foreach ($posts_array as $item) {
            $post_id = $item['ID'];
            $post = $item['post'];
            setup_postdata($post);

            $featured_img = get_the_post_thumbnail_url($post_id, 'large');
            $img_alt = get_the_title($post_id);
            
            $categories = get_the_category($post_id);
            $category_name = '';
            $category_id = 0;
            
            if (!empty($categories)) {
                $category_name = $categories[0]->name;
                $category_id = $categories[0]->term_id;
            }
            
            $post_title = get_the_title($post_id);
            $excerpt = get_the_excerpt($post_id);
            $link = get_permalink($post_id);

            $button_text = 'Take a quiz';
            $button_link = '#';
            
            if ($category_id == 16) {
                $button_text = 'Take a quiz';
                $button_link = '##';
            } elseif ($category_id == 17) {
                $button_text = 'Download';
                $button_link = '##';
            }

            $output .= '<div class="item relative">
                <div class="fp-mask fp-mask-filled-1">';
                    if ($featured_img) {
                        $output .= '<img src="' . esc_url($featured_img) . '" alt="">';
                        $output .= '<div class="fp-overlay"></div>';
                    }
            $output .= '</div>
                <div class="fp-meta relative flex">
                    <div class="fp-col flex-1 sm-limit-row-400">
                        <div class="fp-title-3 fweight-500 uppercase pb-1">' . $category_name . '</div>
                        <div class="fp-heading fp-heading-7 sm-fp-heading-9">' . $post_title . '</div>
                    </div>
                    <div class="fp-col md-ml-auto">
                        <a href="' . esc_url($button_link) . '" class="fp-btn fp-btn-filled-2 fp-btn-smaller-1">' . esc_html($button_text) . '</a>
                    </div>
                </div>
            </div>';
        }
        
        wp_reset_postdata();
        $output .= '</div>';
    }
    
    return $output;
}