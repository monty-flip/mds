<?php
/**
 * Template part for displaying Collaborate page
 * @package mds
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="entry-content">
        <?php echo sec_hero_collaborate(); ?>
        <?php echo sec_case_studies(); ?>
        <?php echo sec_speaking_clients(); ?>
	</div><!-- .entry-content -->

</article><!-- #post-<?php the_ID(); ?> -->