<?php
/**
 * Section Resourcews
 */
function sec_resources(): string {
    $output = '';

    $output .= 
    '<section class="fp-sec-resources pb-8 md-pb-10">
        <div class="fp-container">
            <div class="fp-inner">
                <header class="fp-header">
                    <div class="fp-heading fp-heading-4 sm-fp-heading-4 pb-8">Other hepfull resources</div>
                    <div class="fp-tags"></div>
                </header>';
                $output .= mod_loop_resources();
            $output .= '</div>
        </div>
    </section>';

    return $output;
}