<?php
/**
 * Section CTA 3
 */
function sec_cta_3(): string {
    ob_start(); ?>
    <section class="fp-sec-cta-3 fp-small-wrap pt-16 pb-16 md-pt-24 md-pb-24">
        <div class="fp-container">
            <div class="fp-inner text-center">
                <div class="fp-heading fp-heading-3 sm-fp-heading-3 fp-title-gradient-1 pb-3 md-max-no-break">
                    Built From Within. <br>Conditioned to Win
                </div>
                <div class="fp-text fp-text-xl fweight-500 leading-snug pb-5">
                    High-performance leadership starts here.
                </div>
                <?php echo mds_subscribe_button_1('Start the Conversation', 'fp-btn-filled-3'); ?>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}