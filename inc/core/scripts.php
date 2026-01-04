<?php
/**
 * Scripts
 *
 * @package mds
 */

/**
 * Frontend scripts
 */
function mds_enqueue_scripts() {
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );
    wp_dequeue_style( 'wc-block-style' );
    wp_deregister_script( 'wp-embed' );
	wp_deregister_script( 'jquery' );
    wp_enqueue_script( 'jquery', includes_url( '/js/jquery/jquery.min.js' ), array(), null, true );

    // wp_enqueue_style( 'first-fold', get_stylesheet_directory_uri() . '/assets/dist/styles/first-fold.css', array(), _S_VERSION );
    wp_enqueue_style( 'swiper', get_template_directory_uri() . '/assets/dist/styles/swiper-bundle.min.css', array(),  _S_VERSION );
    wp_enqueue_script( 'swiper', get_template_directory_uri() . '/assets/dist/scripts/swiper-bundle.min.js', array(), _S_VERSION, true );
    wp_enqueue_script( 'gsap', get_template_directory_uri() . '/assets/dist/scripts/gsap.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'scroll-trigger', get_template_directory_uri() . '/assets/dist/scripts/ScrollTrigger.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'lenis', get_template_directory_uri() . '/assets/dist/scripts/lenis.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'site', get_template_directory_uri() . '/assets/dist/scripts/site.min.js', array('jquery'), _S_VERSION, true );
    // wp_enqueue_script( 'modal-video', get_template_directory_uri() . '/assets/dist/scripts/modal-video.js', array(), _S_VERSION, true );

}
add_action( 'wp_enqueue_scripts', 'mds_enqueue_scripts' );

function mds_video_modal_style() {
    wp_enqueue_style( 'flip180media-video-modal-style', get_template_directory_uri() . '/assets/dist/styles/modal-video.min.css', array( 'js_composer_front' ), '1.0' );
}
add_action( 'wp_enqueue_scripts', 'mds_video_modal_style' );