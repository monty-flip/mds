<?php
/**
 * Template part for displaying Book page
 * @package mds
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="entry-content">
        <?php echo sec_hero_book_parent(); ?>
	</div><!-- .entry-content -->

</article><!-- #post-<?php the_ID(); ?> -->