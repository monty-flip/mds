<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package mds
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function mds_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	if ( is_page(11) || is_page(9) ) {
		$classes[] = 'spacing-top-1';
	}

	if ( is_page(127) ) {
		$classes[] = 'spacing-top-2';
	}

	return $classes;
}
add_filter( 'body_class', 'mds_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function mds_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'mds_pingback_header' );

/**
 * Get critical css.
 */
function mds_critical_css() {
    $file_path = get_template_directory() . '/assets/dist/styles/first-fold.css';
    if ( file_exists( $file_path ) ) {
        $critical_css = file_get_contents( $file_path );
        echo '<style>' . $critical_css . '</style>';
    }
}
add_action( 'wp_head', 'mds_critical_css', 0 );

/**
 * Non critical css
 */
function mds_noscript_style() {
    $version = '1.1.8';
    $style_url = get_stylesheet_directory_uri() . '/assets/dist/styles/site.css?ver=' . $version;

    echo '<link rel="preload" as="style" href="' . $style_url . '" onload="this.onload=null;this.rel=\'stylesheet\'">';
    echo '<noscript><link rel="stylesheet" href="' . $style_url . '"></noscript>';
}
add_action( 'wp_head', 'mds_noscript_style', 10 );


define('PATH_IMG', get_stylesheet_directory_uri() . '/assets/images/');

/**
 * Subscribe Button 1
 */
function mds_subscribe_button_1($text = 'Start the Conversation', $styleClass = 'fp-btn-blurred-1') {
    return '<a href="#" class="fp-btn ' . htmlspecialchars($styleClass, ENT_QUOTES, 'UTF-8') . ' modal-tr" data-type="content-subscribe">'
         . htmlspecialchars($text, ENT_QUOTES, 'UTF-8') .
         '</a>';
}

function mds_fonts() {
	wp_enqueue_style( 'mds-fonts', 'https://use.typekit.net/pml8rrx.css' ); 
}
add_action( 'wp_enqueue_scripts', 'mds_fonts' );

function mds_get_reading_time($post_id = null, $wpm = 200) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $content = get_post_field('post_content', $post_id);
    $word_count = str_word_count(strip_tags($content));
    $minutes = ceil($word_count / $wpm);
    
    if ($minutes < 1) {
        return '< 1 min to read';
    }
    
    return $minutes . ' min to read';
}

function mds_custom_excerpt_length( $length ) {
    return 25;
}
add_filter( 'excerpt_length', 'mds_custom_excerpt_length' );

function mds_custom_excerpt_more( $more ) {
    return '';
}
add_filter( 'excerpt_more', 'mds_custom_excerpt_more' );