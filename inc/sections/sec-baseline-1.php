<?php
/**
 * Section Baseline 1
 */
function sec_baseline_1(): string {
    ob_start(); ?>
    <section class="fp-sec-baseline-1 fp-small-wrap pt-16 pb-16">
        <div class="fp-inner md-flex md-align-items-center md-gap-x-16">
            <div class="fp-col md-w-6 custom-padding-left">
                <div class="fp-subtitle-1 pb-5">BASELINE TO BREAKTHROUGH</div>
                <div class="fp-heading fp-heading-4 sm-fp-heading-4 pb-6 md-max-no-break">
                    From Insight to <br>Impact-Made Visible
                </div>
                <div class="fp-text sm-limit-row-500 pb-1">
                    <p>Fewer than 1 in 5 leaders have identified their purpose—and even fewer have written it down.</p>
                    <p>Worse yet, most organizations fail to turn purpose into aligned, daily action—costing culture, clarity, and performance.</p>
                    <p>At Velvet Suite, we don’t leave purpose to chance—we condition it.</p>
                    <p>Inside the Athleadership Arena, every leader defines their M.V.P.—Mission, Vision, and Purpose—within 60 days, then activates it through a 90-day plan.</p>
                    <p>This isn’t theory. It’s transformation.</p>
                </div>
                <?php echo mds_subscribe_button_1('Start the Conversation', 'fp-btn-filled-1'); ?>
            </div>
            <div class="fp-col md-w-6 md-max-hide">
                <div class="fp-mask fp-mask-filled-1">
                    <img src="/wp-content/themes/mds/assets/images/baseline-to-breakthrough.jpg" alt="" />
                </div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}