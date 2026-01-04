<?php
/**
 * Template part for displaying posts
 * @package mds
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<div class="entry-content pt-28 pt-44">
		<div class="fp-container">
			<div class="fp-inner sm-limit-row-800 limit-row-center pb-16 md-pb-20">
				<header class="fp-header text-center pb-6 md-pb-16">
					<div class="fp-title-2 fweight-500 uppercase pb-2">Podcast</div>
					<div class="fp-heading fp-heading-4 sm-fp-heading-4">Where creative minds <br><i class="fweight-400">meets each other</i></div>
				</header>

				<?php echo mod_loop_podcasts(); ?>
			</div>
		</div>
		<?php echo sec_cta_1(); ?>
	</div><!-- .entry-content -->
</article><!-- #post-<?php the_ID(); ?> -->
