<?php
/**
 * Template part for displaying video posts
 * @package mds
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<?php
	$video_link = get_field('video_link');
	?>

	<div class="entry-content pt-28 pt-44 pb-20">
		<header class="fp-header-blog-single pb-6">
			<div class="fp-container">
				<div class="fp-link-back-wrap pb-2"><a href="<?php echo get_permalink( 11 ); ?>" class="fp-link-back fp-title-2 fweight-500 uppercase flex align-items-center gap-x-2"><svg xmlns="http://www.w3.org/2000/svg" width="5.005" height="8.755" viewBox="0 0 5.005 8.755"><path id="Icon_ionic-ios-arrow-up" data-name="Icon ionic-ios-arrow-up" d="M10.566,12.759l3.31,3.313a.626.626,0,0,0,.884-.886l-3.751-3.753a.624.624,0,0,0-.863-.018L6.37,15.183a.626.626,0,0,0,.884.886Z" transform="translate(-11.251 14.943) rotate(-90)"/></svg> Back to Video List</a></div>
				<div class="fp-heading fp-heading-4 sm-fp-heading-4 pb-4 sm-limit-row-700"><?php echo get_the_title(); ?></div>
				<div class="fp-date-wrapper fp-text fp-text-xxxs fweight-400 flex gap-x-1 pb-4">
					<div class="fp-date"><?php echo get_the_date('m/d/Y'); ?></div>
					<div class="fp-sep">|</div>
					<div class="fp-reading-time"><?php echo mds_get_reading_time(); ?></div>
				</div>
				<div class="fp-share-wapper pb-10">
					<?php echo comp_share(); ?>
				</div>

				<?php if ( $video_link ) { ?>
					<div class="fp-video-wrap">
						<video controls>
							<source src="<?php echo $video_link; ?>" type="video/mp4">
						</video>
					</div>
				<?php } ?>
			</div>
		</header>
	</div><!-- .entry-content -->

	<?php echo mod_loop_related_videos(); ?>
	<?php echo sec_cta_1(); ?>

</article><!-- #post-<?php the_ID(); ?> -->