<?php
/**
 * Template part for displaying posts
 * @package mds
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<div class="entry-content pt-28 pt-44 pb-20">
		<div class="fp-container">
			<div class="fp-inner">
				<div class="fp-heading fp-heading-5 sm-fp-heading-5"><?php echo get_the_title(); ?></div>
				<div class="fp-text"><?php echo get_the_content(); ?></div>
			</div>
		</div>
	</div><!-- .entry-content -->
</article><!-- #post-<?php the_ID(); ?> -->
