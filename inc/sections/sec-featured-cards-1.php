<?php
/**
 * Section Featured Cards 1
 */
function sec_featured_cards_1(): string {
    $sliderHtml = mod_slider_featured_cards_1();

    return <<<HTML
    <section class="fp-sec-featured-cards-1 pt-8 pb-8 md-pt-20 md-pb-20">
        <header class="pb-6 md-pb-14">
            <div class="fp-container">
                <div class="fp-subtitle-1 pb-4">ACCOUNTABILITY &amp; MOMENTUM</div>
                <div class="fp-heading fp-heading-3 sm-fp-heading-4">Stay Sharp. Keep Moving.</div>
            </div>
        </header>
        {$sliderHtml}
    </section>
    HTML;
}