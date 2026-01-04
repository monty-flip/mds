<?php
/**
 * Mobile Menu 1
 *
 * @package mds
 */
?>
<?php
if ( has_nav_menu( 'menu-top' ) ) :
	echo '<nav class="mobile-navigation mobile-navigation-1">';
	wp_nav_menu( array(
		'theme_location' => 'menu-top',
		'container' => '',
		'menu_class'     => 'menu-mobile vertical-menu',
		'menu_id'     => 'menu-mobile',
	) );
	echo '</nav><!-- .mobile-navigation -->';
endif;
