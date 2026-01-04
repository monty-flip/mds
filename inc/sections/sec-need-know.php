<?php
/**
 * Section Need Know
 */
function sec_need_know(): string {
    return <<<HTML
    <section class="fp-sec-need-know pt-4 pb-12 md-pt-12 md-pb-24">
        <div class="fp-container">
            <div class="fp-inner sm-limit-row-800 limit-row-center">
                
                <div class="fp-heading fp-heading-3 sm-fp-heading-4 pb-8 md-pb-10 text-center sm-max-limit-row-300 limit-row-center">
                    What You Need to Know
                </div>
                
                <div class="fp-need-know-items">

                    <div class="item item-1 md-flex align-items-center pb-6 md-pb-0">
                        <div class="fp-label-wrapper md-flex align-items-center">
                            <div class="fp-label">Too athlete-focused?</div>
                            <div class="fp-triangle-right"></div>
                        </div>
                        <div class="fp-text fp-text-xl fweight-500 md-max-text-center">
                            No. This isn’t about sport. It is about performance.
                            You don’t need to play a sport to lead like a champion.
                        </div>
                    </div>

                    <div class="item item-2 md-flex align-items-center pb-6 md-pb-0">
                        <div class="fp-label-wrapper md-flex align-items-center">
                            <div class="fp-label">Where’s the ROI?</div>
                            <div class="fp-triangle-right"></div>
                        </div>
                        <div class="fp-text fp-text-xl fweight-500 md-max-text-center">
                            We don’t just promise growth. We measure it.
                            Every leader benchmarked across the Core 4 Performance Index.
                        </div>
                    </div>

                    <div class="item item-3 md-flex align-items-center">
                        <div class="fp-label-wrapper md-flex align-items-center">
                            <div class="fp-label">Will execs engage?</div>
                            <div class="fp-triangle-right"></div>
                        </div>
                        <div class="fp-text fp-text-xl fweight-500 md-max-text-center">
                            Built for companies who want real growth and ROI, not just theory.
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    HTML;
}