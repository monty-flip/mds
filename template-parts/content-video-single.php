<?php
/**
 * Template part for displaying Video single page
 * @package mds
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="entry-content">
        <?php echo sec_hero_video(); ?>
        <?php echo mod_featured_video(); ?>
        <?php echo mod_loop_videos_2(); ?>
        <?php echo sec_cta_1(); ?>
	</div><!-- .entry-content -->

</article><!-- #post-<?php the_ID(); ?> -->