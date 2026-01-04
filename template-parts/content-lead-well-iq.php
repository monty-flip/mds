<?php
/**
 * Template part for displaying Lead Well IQ page
 * @package mds
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="entry-content"> 
        <?php echo sec_hero_lead_well(); ?>
        <?php echo sec_tests(); ?>
        <?php echo sec_assesments(); ?>
        <?php echo sec_cta_2(); ?>
        <?php echo sec_community_members(); ?>
        <?php echo sec_case_studies(); ?>
	</div><!-- .entry-content -->

</article><!-- #post-<?php the_ID(); ?> -->