<?php
/**
 * Section Tests
 */
function sec_tests() {
    $output = '';

    $output .= '<section class="fp-sec-tests pt-6 pb-6 md-pt-12 md-pb-12">
        <div class="fp-container">
            <div class="fp-inner md-flex md-gap-x-16">
                <div class="fp-col md-w-4">
                    <header class="fp-header">
                        <div class="fp-heading fp-heading-4 sm-fp-heading-4 pb-5 md-pb-7">Find the inner<br>passion at work..</div>
                        <div class="fp-title-1 fweight-500">Take a test and learn….</div>
                    </header>
                </div>

                <div class="fp-col md-w-8 pt-6 md-pt-0">';
                    $output .= mod_loop_tests_1();
                $output .= '</div>
            </div>
        </div>
    </section>';

    return $output;
}