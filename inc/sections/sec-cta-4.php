<?php
/**
 * Section CTA 4
 */
function sec_cta_4(): string {
    $stats = [
        ['class' => 'stat-1', 'percent' => 100, 'text' => '100% of leaders define <br>their Mission, Vision, <br>and Purpose in 60 days'],
        ['class' => 'stat-2', 'percent' => 100, 'text' => '100% build a 90-day <br>plan aligned to real <br>work priorities'],
        ['class' => 'stat-3', 'percent' => 92,  'text' => '92% achieve shared alignment and deeper collaboration between manager and participant'],
        ['class' => 'stat-4', 'percent' => 90,  'text' => '90% report increased clarity, confidence, and momentum in leading through change'],
    ];

    $statsHtml = '';
    foreach ($stats as $stat) {
        $percent = max(0, min(100, (int) $stat['percent']));
        $text    = wp_kses($stat['text'], ['br' => []]);
        $class   = $stat['class'];

        $statsHtml .= <<<HTML
            <div class="stat-block {$class}">
                <div class="stat-circle"><span>{$percent}%</span></div>
                <div class="stat-text">{$text}</div>
            </div>
        HTML;
    }

    $subscribeBtn = (function () {
        ob_start();
        echo mds_subscribe_button_1('Start the Conversation', 'fp-btn-filled-3');
        return ob_get_clean();
    })();

    return <<<HTML
    <section class="fp-sec-cta-4 fp-small-wrap pt-20 pb-20 md-pt-32 md-pb-28">
        <div class="fp-container">
            <div class="fp-inner text-center">
                <div class="fp-heading fp-heading-4 sm-fp-heading-4 fp-title-gradient-1 pb-4 md-max-no-break">
                    Real Data. Real Growth. Real Leaders. <br>Let's Talk Results.
                </div>

                <div class="stats-wrapper">
                    {$statsHtml}
                </div>

                <div class="fp-text fp-text-sm pt-1 pb-6">
                    Core 4™ Analytics tracks tangible growth in Agility, Resilience, Alignment, and Wellbeing
                </div>

                {$subscribeBtn}
            </div>
        </div>
    </section>
    HTML;
}