<?php
/**
 * Template part for displaying book posts
 * @package mds
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<?php
	$title = get_the_title();
	$text = get_the_content();
	$featured_img = get_the_post_thumbnail_url( get_the_ID(), 'large' );
	?>

	<div class="entry-content pt-28 pt-44 pb-20">
		<section class="fp-sec-hero-single-book pb-12 md-pb-20">
			<div class="fp-container">
				<div class="fp-inner sm-limit-row-1100 limit-row-center md-flex md-gap-x-10">
					<div class="fp-col md-w-5 pb-8 md-pb-0">
						<div class="fp-heading fp-heading-2 sm-fp-heading-2 pb-2"><?php echo $title; ?></div>
						<div class="fp-text"><?php echo $text; ?></div>
					</div>
					<div class="fp-col md-w-7">
						<div class="fp-mask"><img src="<?php echo $featured_img; ?>" alt=""></div>
					</div>
				</div>
			</div>
		</section>

		<section class="fp-sec-why-brand-me">
			<div class="fp-container">
				<div class="fp-inner sm-limit-row-1100 limit-row-center md-flex md-gap-x-16 md-align-items-center">
					<div class="fp-col md-w-5 pb-8 md-pb-0">
						<div class="fp-mask fp-mask-filled-1"><img src="/wp-content/themes/mds/assets/images/melissa-brand-me-book.png" alt=""></div>
					</div>
					<div class="fp-col md-w-7">
						<div class="fp-heading fp-heading-5 sm-fp-heading-6 pb-4">Why Brand Me is the best choice?</div>
						<div class="fp-text">
							<p>Melissa Dawn Simkins, regarded as The First Lady of Personal Branding and a pioneer in the personal branding movement, shares the exact playbook that transformed her life. From rejection, loss, and disappointment to a launching pad of influence and fulfillment, Simkins reveals her step-by-step approach to crafting a brand that truly reflects your authentic self.</p>
							<p>Discover the secrets behind personal branding that corporations pay millions to unlock. With Brand Me, you’ll learn how to:</p>
						</div>
						<div class="fp-text-2 pb-8 spacing-left-1">
							<div class="pb-3"><b>Stand Out:</b> Elevate your value and captivate your audience.</div>
							<div class="pb-3"><b>Build Authentic Influence:</b> Harness your unique story and turn challenges into strengths.</div>
							<div><b>Achieve Your Dreams:</b> Create a life aligned with your purpose and vision.</div>
						</div>
						<div class="fp-cta-book-row flex">
							<a href="#" class="fp-btn fp-btn-filled-1 fp-btn-smaller-1">Read sample</a>
							<div class="ml-auto"><?php echo comp_share(); ?></div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<section class="fp-sec-flipbook pt-12 pb-12 md-pt-20 md-pb-20">
			<div class="fp-container">
				<div class="fp-inner text-center">
					<div class="fp-heading fp-heading-4 sm-fp-heading-4 pb-8">Flipbook</div>
					<div>Flipbook Embed</div>
				</div>
			</div>
		</section>

		<section class="fp-sec-about-melissa-2 pt-12 pb-12 md-pt-20 md-pb-20">
			<div class="fp-container">
				<div class="fp-inner text-center sm-limit-row-600 limit-row-center">
					<div class="fp-heading fp-heading-4 sm-fp-heading-4 pb-8">About Melissa Dawn Simkins</div>
					<div class="fp-text">
						<p>Melissa Dawn Simkins is a trailblazer in the personal branding movement, known for her groundbreaking work with the world's most influential companies, celebrities, professional athletes, and high-growth start-ups. With a career spanning years of academic and professional expertise in branding, Simkins has helped shape iconic brands that resonate with millions.</p>
						<p>Now, she brings those same strategies to Brand Me to help you elevate your personal value and live the life you deserve.</p>
					</div>
				</div>
			</div>
		</section>
	</div><!-- .entry-content -->

	<?php echo sec_cta_1(); ?>

</article><!-- #post-<?php the_ID(); ?> -->