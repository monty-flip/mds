<?php
/**
 * Template part for displaying Philosophy page
 * @package mds
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="entry-content">

        <?php echo sec_hero_philosophy(); ?>
        <?php echo sec_quote_1(); ?>
        <?php echo sec_leadership_gap(); ?>
        <?php echo sec_what_we_do(); ?>
        <?php echo sec_purpose(); ?>
        <?php echo sec_core_values(); ?>
        <?php echo sec_cta_1(); ?>
        <?php echo sec_locker_room(); ?>
        <?php echo sec_compare_1(); ?>
        <?php echo sec_athletic_advantage(); ?>
        <?php echo sec_cta_2(); ?>

	</div><!-- .entry-content -->

</article><!-- #post-<?php the_ID(); ?> -->
