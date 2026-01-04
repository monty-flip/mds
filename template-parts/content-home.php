<?php
/**
 * Template part for displaying Home page
 * @package mds
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="entry-content">

        <?php echo sec_hero_home(); ?>
        <?php echo sec_whats_new(); ?>
        <?php echo sec_quote_1(); ?>
        <?php echo sec_personal_brand_overview(); ?>
        <?php echo sec_logos_1(); ?>
        <?php echo sec_featured_blog(); ?>
        <?php echo sec_cta_1(); ?>
        <?php echo sec_about_me(); ?>
        <?php echo sec_case_studies(); ?>
        <?php echo sec_video_1(); ?>
        <?php echo sec_upcoming_event(); ?>
        <?php echo sec_resources(); ?>
        <?php echo sec_brand_portfolio(); ?>

	</div><!-- .entry-content -->

</article><!-- #post-<?php the_ID(); ?> -->
