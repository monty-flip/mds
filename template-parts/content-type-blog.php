<?php
/**
 * Template part for displaying posts
 * @package mds
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<?php
	$intro_text = get_field('intro_text');
	?>


	<div class="entry-content pt-28 pt-44 pb-20">
		<header class="fp-header-blog-single pb-6">
			<div class="fp-container">
				<div class="fp-heading fp-heading-4 sm-fp-heading-4 pb-4 sm-limit-row-700"><?php echo get_the_title(); ?></div>
				<div class="fp-date-wrapper fp-text fp-text-xxxs fweight-400 flex gap-x-1 pb-4">
					<div class="fp-date"><?php echo get_the_date('m/d/Y'); ?></div>
					<div class="fp-sep">|</div>
					<div class="fp-reading-time"><?php echo mds_get_reading_time(); ?></div>
				</div>
				<div class="fp-share-wapper pb-10">
					<?php echo comp_share(); ?>
				</div>
			</div>
			<?php if (has_post_thumbnail()) : ?>
			<div class="fp-mask fp-mask-filled-1 fp-mask-header">
				<?php the_post_thumbnail('full', array('alt' => get_the_title())); ?>
			</div>
			<?php endif; ?>
		</header>
		
		<div class="fp-content-inner pt-8">
			<div class="fp-container">
				<div class="fp-inner sm-limit-row-600 limit-row-center">
					<?php if ( $intro_text ) { ?>
						<div class="fp-intro-text fp-heading fp-heading-7 sm-fp-heading-9 pb-8"><?php echo $intro_text; ?></div>
					<?php } ?>
					<div class="fp-text"><?php echo get_the_content(); ?></div>
				</div>
			</div>
		</div>
	</div><!-- .entry-content -->

	<?php echo mod_loop_related_posts(); ?>
	<?php echo sec_cta_1(); ?>

</article><!-- #post-<?php the_ID(); ?> -->