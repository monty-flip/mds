<?php
/**
 * Section Hero About
 */
function sec_hero_about() {
    return <<<HTML
    <section class="fp-sec-hero-about">
        <div class="fp-container">
            <div class="fp-inner sm-limit-row-1000 limit-row-center">
                <div class="fp-heading uppercase text-center"><div class="fp-part-1">About</div> <div class="fp-part-2">Melissa</div></div>
                <div class="fp-mask"><img src="/wp-content/themes/mds/assets/images/melissa-111.png" alt="Melissa Dawn Simkins"></div>
                <a href="#" class="fp-btn fp-btn-outline-3 fp-btn-smaller-1" data-view="life" aria-pressed="true">Melissa's life</a>
                <a href="#" class="fp-btn fp-btn-outline-2 fp-btn-smaller-1" data-view="work" aria-pressed="false">Melissa's work</a>
            </div>
        </div>
    </section>
    HTML;
}