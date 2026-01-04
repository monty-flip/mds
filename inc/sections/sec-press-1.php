<?php
/**
 * Section Press 1
 */
function sec_press_1() {
   $output = '';

    $output .= '<section class="fp-sec-press-1 pt-12 md-pt-20">
        <div class="fp-container">
            <div class="fp-inner sm-limit-row-700 limit-row-center">
                <header class="fp-press-header pb-4 text-center">
                    <div class="fp-title-2 fweight-500 uppercase">Featured In:</div>
                </header>
                <ul class="fp-logo-list flex align-items-center justify-content-center gap-x-8">
                    <li><img src="/wp-content/themes/mds/assets/images/logos/logo-inc.svg" alt=""></li>
                    <li><img src="/wp-content/themes/mds/assets/images/logos/logo-cnn.svg" alt=""></li>
                    <li><img src="/wp-content/themes/mds/assets/images/logos/logo-wsj.svg" alt=""></li>
                    <li><img src="/wp-content/themes/mds/assets/images/logos/logo-cnbc.svg" alt=""></li>
                    <li><img src="/wp-content/themes/mds/assets/images/logos/logo-essence.svg" alt=""></li>
                    <li><img src="/wp-content/themes/mds/assets/images/logos/logo-hln.svg" alt=""></li>
                </ul>
            </div>
        </div>
    </section>';
    
    return $output;
}