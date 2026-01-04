<?php
/**
 * The template for displaying all single posts
 * @package mds
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php
		while ( have_posts() ) :
			the_post();

			$terms = get_the_terms( get_the_ID(), 'type' );

			if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
				$term = $terms[0]->slug;

				if ( locate_template( "template-parts/content-type-{$term}.php" ) ) {
					get_template_part( 'template-parts/content-type', $term );
				} else {
					get_template_part( 'template-parts/content', get_post_type() );
				}
			} else {
				get_template_part( 'template-parts/content', get_post_type() );
			}

		endwhile;
		?>

	</main><!-- #main -->

<?php
// get_sidebar();
get_footer();
