<?php
/**
 * Template part for displaying Blog page
 * @package mds
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="entry-content">
        <div class="fp-container">
            <div class="fp-inner">
                <header class="fp-header pb-5 md-pb-8">
                    <div class="fp-title-3 uppercase pb-2">Blog</div>
                    <div class="fp-heading fp-heading-4 sm-fp-heading-4">It’s time to <i>do your best<br>work and live</i> your best life</div>
                </header>
                <?php echo mod_loop_posts(); ?>
            </div>
        </div>
        <?php echo sec_cta_1(); ?>
	</div><!-- .entry-content -->

</article><!-- #post-<?php the_ID(); ?> -->