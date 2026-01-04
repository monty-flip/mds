<?php
/**
 * Section Logos 2
 */
function sec_logos_2(): string {
    $logosSlider = mod_logos_slider_2();

    return <<<HTML
    <section class="fp-sec-logos-1 pt-10 pb-10 md-pb-28">
        <div class="fp-container">
            <div class="fp-heading fp-title-4 pb-10 text-center">
                Building Winning Performance Where Leadership Matters Most.
            </div>
        </div>
        {$logosSlider}
    </section>
    HTML;
}