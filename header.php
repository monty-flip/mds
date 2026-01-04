<?php
/**
 * The header for our theme
 * @package mds
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<script src="https://unpkg.com/split-type"></script>

<div id="page" class="site">

	<?php do_action( 'mds_start_site'); ?>

	<header id="masthead" class="site-header">

		<div class="site-branding no-pinned"><?php mds_logo_inverted(); ?></div>
		<div class="site-branding pinned"><?php mds_logo(); ?></div>

		<div class="fp-right">
			<nav id="header-navigation" class="header-navigation">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'menu-top',
					'menu_id'        => 'menu-top',
				)
			);
			?>
			</nav>
			<div class="fp-btn-wrapper"><a class="fp-btn fp-btn-filled-1 fp-btn-smaller-1 modal-tr" href="#" data-type="content-newsletter">Newsletter</a></div>
		</div>
	
	</header><!-- #masthead -->
