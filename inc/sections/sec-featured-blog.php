<?php
/**
 * Section Featured Blog
 */
function sec_featured_blog() {
    $output = '';

    $output .=
    '<section class="fp-sec-featured-blog pt-16 pb-8 md-pt-24">
        <div class="fp-container">
            <div class="fp-inner">
                <header class="fp-header text-center sm-limit-row-600 limit-row-center pb-6 md-pb-16">
                    <div class="fp-heading fp-heading-1 sm-fp-heading-1 fweight-300 pb-5">Motivation <i>Blog</i></div>
                    <div class="fp-text fp-text-sm pb-5 sm-limit-row-500 limit-row-center">Bridging people and ideas together through conversations to change the world (podcast, keynotes, newsletter)</div>
                    <a href="/blog" class="fp-btn fp-btn-outline-1 fp-btn-smaller-1"><svg class="fp-border" viewBox="0 0 300 80" preserveAspectRatio="none"><rect x="1" y="1" width="297" height="78" rx="36" ry="36"></rect></svg><span>View all from Blog</span></a>
                </header>
            </div>
        </div>';

        $output .= mod_featured_blog();

    $output .= '</section>';

    return $output;
}