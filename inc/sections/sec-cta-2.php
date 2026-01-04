<?php
/**
 * Section CTA 2
 */
function sec_cta_2(): string {
    ob_start(); ?>
    <section class="fp-sec-cta fp-sec-cta-2">
        <div class="fp-container">
            <div class="fp-inner text-center">
                <div class="fp-heading fp-heading-4 sm-fp-heading-4 c-white">Join community cta</div>            
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}