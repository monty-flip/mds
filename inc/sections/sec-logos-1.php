<?php
/**
 * Section Logos 1
 */
function sec_logos_1(): string {
    $logosSlider = mod_logos_slider();

    return <<<HTML
    <section class="fp-sec-logos-1 pt-7 pb-7">
        <div class="fp-container">
            <div class="fp-inner flex align-items-center gap-x-6">
                <div class="fp-title-3 fweight-500 uppercase flex">Seen In</div>
                <div class="fp-logos-wrap flex-1">{$logosSlider}</div>
            </div>
        </div>
    </section>
    HTML;
}