<?php
/**
 * Section Assesments
 */
function sec_assesments() {
    $output = '';

    $output .= '<section class="fp-sec-assesments pt-12 pb-12">
        <div class="fp-container">
            <div class="fp-inner md-flex md-gap-x-16">
                <div class="fp-col md-w-4">
                    <header class="fp-header">
                        <div class="fp-heading fp-heading-4 sm-fp-heading-4 pb-4 md-pb-7">Assesments</div>
                        <div class="fp-title-1 fweight-500">Take what we give</div>
                    </header>
                </div>

                <div class="fp-col md-w-8 pt-6 md-pt-0">';
                    $output .= mod_loop_assesments_1();
                $output .= '</div>

            </div>
        </div>
    </section>';

    return $output;
}