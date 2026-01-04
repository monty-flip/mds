<?php
/**
 * Custom template tags for this theme
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package mds
 */

if ( ! function_exists( 'mds_posted_on' ) ) :
	/**
	 * Prints HTML with meta information for the current post-date/time.
	 */
	function mds_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		$posted_on = sprintf(
			/* translators: %s: post date. */
			esc_html_x( 'Posted on %s', 'post date', 'mds' ),
			'<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_string . '</a>'
		);

		echo '<span class="posted-on">' . $posted_on . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}
endif;

if ( ! function_exists( 'mds_posted_by' ) ) :
	/**
	 * Prints HTML with meta information for the current author.
	 */
	function mds_posted_by() {
		$byline = sprintf(
			/* translators: %s: post author. */
			esc_html_x( 'by %s', 'post author', 'mds' ),
			'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
		);

		echo '<span class="byline"> ' . $byline . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}
endif;

if ( ! function_exists( 'mds_entry_footer' ) ) :
	/**
	 * Prints HTML with meta information for the categories, tags and comments.
	 */
	function mds_entry_footer() {
		// Hide category and tag text for pages.
		if ( 'post' === get_post_type() ) {
			/* translators: used between list items, there is a space after the comma */
			$categories_list = get_the_category_list( esc_html__( ', ', 'mds' ) );
			if ( $categories_list ) {
				/* translators: 1: list of categories. */
				printf( '<span class="cat-links">' . esc_html__( 'Posted in %1$s', 'mds' ) . '</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}

			/* translators: used between list items, there is a space after the comma */
			$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'mds' ) );
			if ( $tags_list ) {
				/* translators: 1: list of tags. */
				printf( '<span class="tags-links">' . esc_html__( 'Tagged %1$s', 'mds' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}

		if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
			echo '<span class="comments-link">';
			comments_popup_link(
				sprintf(
					wp_kses(
						/* translators: %s: post title */
						__( 'Leave a Comment<span class="screen-reader-text"> on %s</span>', 'mds' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					wp_kses_post( get_the_title() )
				)
			);
			echo '</span>';
		}

		edit_post_link(
			sprintf(
				wp_kses(
					/* translators: %s: Name of current post. Only visible to screen readers */
					__( 'Edit <span class="screen-reader-text">%s</span>', 'mds' ),
					array(
						'span' => array(
							'class' => array(),
						),
					)
				),
				wp_kses_post( get_the_title() )
			),
			'<span class="edit-link">',
			'</span>'
		);
	}
endif;

if ( ! function_exists( 'mds_post_thumbnail' ) ) :
	/**
	 * Displays an optional post thumbnail.
	 *
	 * Wraps the post thumbnail in an anchor element on index views, or a div
	 * element when on single views.
	 */
	function mds_post_thumbnail() {
		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}

		if ( is_singular() ) :
			?>

			<div class="post-thumbnail">
				<?php the_post_thumbnail(); ?>
			</div><!-- .post-thumbnail -->

		<?php else : ?>

			<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php
					the_post_thumbnail(
						'post-thumbnail',
						array(
							'alt' => the_title_attribute(
								array(
									'echo' => false,
								)
							),
						)
					);
				?>
			</a>

			<?php
		endif; // End is_singular().
	}
endif;

if ( ! function_exists( 'wp_body_open' ) ) :
	/**
	 * Shim for sites older than 5.2.
	 *
	 * @link https://core.trac.wordpress.org/ticket/12563
	 */
	function wp_body_open() {
		do_action( 'wp_body_open' );
	}
endif;

/**
 * Logo
 */
function mds_logo() {
	echo '<a href="/"><img src="/wp-content/themes/mds/assets/images/logos/logo-mds-2.svg" alt="Melissa Dawn Simkins logo"/></a>';
}

/**
 * Logo Inverted
 */
function mds_logo_inverted() {
	echo '<a href="/"><img src="/wp-content/themes/mds/assets/images/logos/logo-mds-inverted.svg" alt="Melissa Dawn Simkins logo"/></a>';
}

/**
 * Mobile Headertru
 */
function mds_mobile_header() {
	echo '<div id="mob-line" class="mob-line"></div>';
	echo '<header id="mobhead" class="site-mob-header';
	echo '">';
	do_action( 'abb_start' );
	get_template_part( 'template-parts/header/mob-header', '1' );
	do_action( 'mds_mobile_header_end' );
	echo '</header><!-- .site-mob-header -->';
	do_action( 'mds_mobile_header_after' );
}

/**
 * Modals
 */
function mds_modals() {
	$modal_class = 'modal-wrap inactive';
?>
<div id="modal" class="<?php echo esc_attr( $modal_class ); ?>">
	<span class="fp-overlay fp-overlay-modal"></span>
	<div class="fp-content">
		<div class="content-custom content-block"></div>
		<div class="content-block content-newsletter">
			<div class="fp-row pt-6">
				<header class="fp-header text-center pb-6">
					<div class="fp-heading fp-heading-4">Subscribe to Our Newsletter</div>
				</header>
				<div class="fp-form-wrapper">
					<?php echo mod_form_newsletter(); ?>
				</div>
			</div>

			<a href="#" class="close tl-x-wrap ux360-x-outer"><svg xmlns="http://www.w3.org/2000/svg" width="20.664" height="19.988" viewBox="0 0 20.664 19.988"><g id="Group_14200" data-name="Group 14200" transform="translate(-350.586 -127.461)"><path id="Line_1162" data-name="Line 1162" d="M18.164,18.739a1.246,1.246,0,0,1-.867-.35L-.867.9A1.25,1.25,0,0,1-.9-.867,1.25,1.25,0,0,1,.867-.9L19.031,16.589a1.25,1.25,0,0,1-.867,2.15Z" transform="translate(351.836 128.711)" fill="#000"/><path id="Line_1163" data-name="Line 1163" d="M0,18.739a1.246,1.246,0,0,1-.9-.383,1.25,1.25,0,0,1,.033-1.767L17.3-.9a1.25,1.25,0,0,1,1.767.033A1.25,1.25,0,0,1,19.031.9L.867,18.39A1.246,1.246,0,0,1,0,18.739Z" transform="translate(351.836 128.711)" fill="#000"/></g></svg></a>
		</div>
	</div>
</div>
<?php
}