<?php
/**
 * Section CTA 1
 */
function sec_cta_1(): string {
    return <<<HTML
    <section class="fp-sec-cta-1 pt-10 pb-10 md-pt-12 md-pb-12">
        <div class="fp-container">
            <div class="fp-inner">
                <div class="fp-cta-wrap-1 sm-limit-row-900 limit-row-center md-flex md-gap-x-12 md-align-items-center">
                    <div class="fp-mask"><img src="/wp-content/themes/mds/assets/images/melissa-dawn-simkins-newsletter.png" alt="Melissa Dawn Simkins newsleter"></div>
                    <div class="fp-col fp-col-1 flex align-items-center gap-x-4 pb-4 md-pb-0">
                        <div class="fp-content">
                            <div class="fp-heading fp-heading-7 sm-fp-heading-7 fweight-300 uppercase pb-1">Ready <i class="lowercase">to</i> Start <br>Your Email List?</div>
                            <div class="fp-subtitle-1 fweight-500 uppercase">Join My Free 5-Day Mini Course</div>
                        </div>
                    </div>
                    <div class="fp-col fp-col-2 flex-1">
                        <div class="fp-text fp-text-xxxs fweight-500 pb-2 sm-limit-row-450">Join my FREE 5-day mini course and learn how to start, grow, and serve your email list with simple, actionable steps and tutorials.</div>
                        <div class="flex align-items-center gap-x-4">
                            <a href="#" class="fp-btn fp-btn-filled-1 fp-btn-smaller-1 modal-tr" data-type="content-newsletter">Subscribe newsletter</a>
                            <a href="/newsletter" class="fp-link fp-title-2 fweight-600 fp-hover-underline-1">Learn more</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    HTML;
}