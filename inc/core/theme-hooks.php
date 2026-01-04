<?php
/**
 * Theme hooks
 *
 * @package mds
 */

 /*
 * Disable admin bar
 */
add_filter( 'show_admin_bar', '__return_false' );

 /**
 * Above Start Site Hooks
 *
 * @see mds_mobile_footer()
 */
add_action( 'mds_start_site', 'mds_mobile_header', 12 );
add_action( 'mds_after_site', 'mds_mobile_menu', 10 );
// add_action( 'mds_after_site', 'mds_mobile_footer', 12 );

/**
 * End Site Hooks
 *
 * @see mds_modals()
 */
add_action( 'mds_after_site', 'mds_modals', 10 );
