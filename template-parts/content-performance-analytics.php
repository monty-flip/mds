<?php
/**
 * Template part for displaying Performance Analytics page
 * @package mds
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="entry-content">

        <?php echo sec_hero_performance_analytics(); ?>
        <?php echo sec_real_results(); ?>
        <?php echo sec_what_we_do(); ?>
        <?php // echo sec_quote_1(); ?>
        <?php echo sec_baseline_1(); ?>
        <?php echo sec_quote_2(); ?>
        <?php echo sec_core_overview(); ?>
        <?php echo sec_analytics_rhythm(); ?>
        <?php echo sec_featured_cards_1(); ?>
        <?php echo sec_impact_action(); ?>
        <?php echo sec_cta_4(); ?>

	</div><!-- .entry-content -->

</article><!-- #post-<?php the_ID(); ?> -->
