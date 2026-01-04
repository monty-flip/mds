<?php
/**
 * Section Hero Lead Well
 */
function sec_hero_lead_well() {
    $output = '';
    
    $output .= '<section class="fp-sec-hero-lead-well pt-28 pb-12 md-pt-44 md-pb-20">
        <div class="fp-container">
            <div class="fp-inner">
                <header class="fp-header pb-8 md-pb-16">
                    <div class="fp-headline fp-heading">Lead Well IQ</div>
                </header>';

                $output .= mod_loop_featured_resources();
                
            $output .= '</div>
        </div>
    </section>';
    
    return $output;
}