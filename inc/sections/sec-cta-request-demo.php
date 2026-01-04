<?php
/**
 * Section CTA: Request Demo
 */
function sec_cta_request_demo() {
    ob_start();
    ?>
    <section class="fp-sec-cta-request-demo fp-small-wrap">
        <div class="fp-container">
            <div class="fp-inner">
                <?= get_cta_request_demo_content(); ?>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

function get_cta_request_demo_content() {
    ob_start();
    ?>
    <div class="fp-content sm-limit-row-700">
        <div class="fp-heading-3 sm-fp-heading-3 pb-5 fweight-500">
            Unlock Your Performance Edge
        </div>
        <div class="fp-text pb-6">
            If you want to lead at the speed of change, performance isn’t optional—it’s the standard.
            Athleadership™ drives measurable results—built to help your organization deliver when it matters most.
            Ready to elevate? Let's talk.
        </div>
        <?php echo mds_subscribe_button_1(); ?>
    </div>
    <?php
    return ob_get_clean();
}