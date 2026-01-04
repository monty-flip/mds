<?php
/**
 * Section Brand Portfolio
 */
function sec_brand_portfolio(): string {
    return <<<HTML
    <section class="fp-sec-brand-portfolio pb-10 md-pb-12">
        <div class="fp-container">
            <div class="fp-inner">

                <div class="fp-grid-brand-portfolio fp-loop-brand-portfolio-1">
                    <div class="item flex flex-col">
                        <div class="fp-logo flex justify-content-end"><img src="/wp-content/themes/mds/assets/images/logos/logo-the-she-suite.png" alt=""></div>
                        <div class="fp-content sm-limit-row-400">
                            <div class="fp-heading fp-heading-8 sm-fp-heading-9 pb-2">Women In Leadership</div>
                            <div class="fp-text fp-text-xs pb-3">The premiere personal brand leadership community for working women to learn, live and lead on the next level.</div>
                            <a href="#" class="fp-btn fp-btn-filled-1 fp-btn-smaller-1">Visit the She Suite</a>
                        </div>
                    </div>
                    <div class="item flex flex-col">
                        <div class="fp-logo flex justify-content-end"><img src="/wp-content/themes/mds/assets/images/logos/logo-the-she-suite.png" alt=""></div>
                        <div class="fp-content sm-limit-row-400">
                            <div class="fp-heading fp-heading-8 sm-fp-heading-9 pb-2">Enterprise Solutions</div>
                            <div class="fp-text fp-text-xs pb-3">E-Learning solutions at scale to engage next-level purpose and performance like none other.</div>
                            <a href="#" class="fp-btn fp-btn-filled-1 fp-btn-smaller-1">Visit the She Suite</a>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </section>
    HTML;
}