<?php
/**
 * Section System Powers
 */
function sec_system_powers() {
    return '
    <section class="fp-sec-proven-perform fp-sec-proven-perform-3 fp-sec-system-powers fp-small-wrap relative pt-12 md-pt-20 pb-12">
        <div class="fp-mask fp-mask-filled-1"><img src="/wp-content/themes/mds/assets/images/bg-system-powers.jpg" alt=""><div class="fp-overlay-2"></div></div>
        <div class="fp-container relative">
            <div class="fp-inner">
                ' . get_system_powers_header() . '
                ' . get_system_powers_stats() . '
                <div class="fp-last-text fp-text-xl fweight-500 pt-3">
                    Built like a performance season. Backed by science. Powered by you.
                </div>
            </div>
        </div>
    </section>';
}

function get_system_powers_header() {
    return <<<HTML
    <header class="pb-8 md-pb-10">
        <div class="fp-subtitle-1 c-white pb-6">THE SYSTEM THAT POWERS IT ALL</div>
        <div class="fp-heading fp-heading-4 sm-fp-heading-4 fweight-500 pb-5 md-max-no-break">
            The 90-Day Way™ — <br>Your Season-by-Season <br>Strategy for Growth
        </div>
        <div class="fp-text fp-text-sm sm-limit-row-500">
            Leadership isn’t built in a day-it’s built-in rhythm. The 90-Day Way™ is our signature development cycle built for progress, accountability, and proof of what works.
        </div>
    </header>
    HTML;
}

function get_system_powers_stats() {
    $stats = [
        [
            'title' => 'Champion <br>Season Curriculum',
            'text' => 'Bite-sized coaching <br>videos + playbooks',
            'icon' => '<svg height=17.768 viewBox="0 0 42.246 17.768"width=42.246 xmlns=http://www.w3.org/2000/svg><g id=Group_15437 transform="translate(-93.042 -6472.313)"data-name="Group 15437"><g id=Group_14967 transform="translate(0 225.25)"data-name="Group 14967"><g id=star transform="translate(93.042 6252.986)"><path d=M14.085,7.408l-2.724,2.655L12,13.813a.437.437,0,0,1-.634.461L8,12.5l-3.367,1.77A.437.437,0,0,1,4,13.813l.643-3.75L1.919,7.408a.437.437,0,0,1,.243-.746l3.764-.547L7.61,2.7a.455.455,0,0,1,.784,0l1.683,3.412,3.764.547a.437.437,0,0,1,.243.746Z data-name="Path 11611"fill=#fff id=Path_11611 transform="translate(-1.787 -2.479)"/></g><g id=star-2 transform="translate(107.95 6247.064)"data-name=star><path d=M14.085,7.408l-2.724,2.655L12,13.813a.437.437,0,0,1-.634.461L8,12.5l-3.367,1.77A.437.437,0,0,1,4,13.813l.643-3.75L1.919,7.408a.437.437,0,0,1,.243-.746l3.764-.547L7.61,2.7a.455.455,0,0,1,.784,0l1.683,3.412,3.764.547a.437.437,0,0,1,.243.746Z data-name="Path 11611"fill=#fff id=Path_11611-2 transform="translate(-1.787 -2.48)"/></g><g id=star-3 transform="translate(122.858 6252.986)"data-name=star><path d=M14.085,7.408l-2.724,2.655L12,13.813a.437.437,0,0,1-.634.461L8,12.5l-3.367,1.77A.437.437,0,0,1,4,13.813l.643-3.75L1.919,7.408a.437.437,0,0,1,.243-.746l3.764-.547L7.61,2.7a.455.455,0,0,1,.784,0l1.683,3.412,3.764.547a.437.437,0,0,1,.243.746Z data-name="Path 11611"fill=#fff id=Path_11611-3 transform="translate(-1.787 -2.479)"/></g></g></g></svg>'
        ],
        [
            'title' => 'Playbook Sprints',
            'text' => 'Real-time application <br>and action',
            'icon' => '<svg height=27.832 viewBox="0 0 26.355 27.832"width=26.355 xmlns=http://www.w3.org/2000/svg><g id=action transform=translate(-0.5)><path d=M151.041,146.332a4.2,4.2,0,1,0,4.2,4.2A4.2,4.2,0,0,0,151.041,146.332Zm0,6.8a2.605,2.605,0,1,1,2.605-2.605A2.608,2.608,0,0,1,151.041,153.135Zm0,0 data-name="Path 11612"fill=#fff id=Path_11612 transform="translate(-137.989 -138.291)"/><path d=M24.028,21.561l2.064-2.012-2.462-.644A12.037,12.037,0,0,0,21.953,3.59a12.793,12.793,0,0,0-17.772,0,12.043,12.043,0,0,0,0,17.333,12.646,12.646,0,0,0,8.886,3.59,12.836,12.836,0,0,0,4.377-.761l.917,3.337,2.064-2.012,2.827,2.757,3.6-3.515ZM17.9,19.1l4.964,1.3-1.2,1.168,2.827,2.757-1.238,1.207-2.827-2.757-1.2,1.168Zm-.238-1.751-2.128-.557.447,1.626a7.057,7.057,0,0,1-2.91.623,6.876,6.876,0,0,1-6.952-6.781,6.876,6.876,0,0,1,6.952-6.781,6.876,6.876,0,0,1,6.953,6.781A6.7,6.7,0,0,1,17.658,17.345Zm-4.592,5.537A10.774,10.774,0,0,1,2.173,12.256,10.774,10.774,0,0,1,13.067,1.632,10.774,10.774,0,0,1,23.961,12.256a10.392,10.392,0,0,1-2.052,6.2l-2.388-.624a8.259,8.259,0,0,0,2.171-5.575,8.53,8.53,0,0,0-8.626-8.412,8.53,8.53,0,0,0-8.625,8.412,8.53,8.53,0,0,0,8.625,8.413,8.775,8.775,0,0,0,3.348-.659l.592,2.152A11.072,11.072,0,0,1,13.067,22.881Zm0,0 data-name="Path 11613"fill=#fff id=Path_11613 transform=translate(0) /></g></svg>'
        ],
        [
            'title' => 'Pulse Conditioning™',
            'text' => 'Mindset + momentum tracking',
            'icon' => '<svg height=28.27 viewBox="0 0 32.309 28.27"width=32.309 xmlns=http://www.w3.org/2000/svg><path d=M16.154,36.27h-.048a1.01,1.01,0,0,1-.936-.781l-5-21.682L8.058,24.352a1.01,1.01,0,0,1-.99.812H1.01a1.01,1.01,0,1,1,0-2.019H6.24L9.107,8.811A1.01,1.01,0,0,1,10.082,8a1.042,1.042,0,0,1,1,.782l5.25,22.755,4.924-14.77a1.048,1.048,0,0,1,.979-.69,1.012,1.012,0,0,1,.95.732l1.809,6.336H31.3a1.01,1.01,0,1,1,0,2.019H24.232a1.011,1.011,0,0,1-.971-.732L22.138,20.5,17.112,35.58A1.009,1.009,0,0,1,16.154,36.27Z fill=#fff id=Pulse transform="translate(0 -8)"/></svg>'
        ],
        [
            'title' => 'Core 4TM Tracking',
            'text' => 'Real-time tracking in <br>real life',
            'icon' => '<svg height=22.232 id=layout viewBox="0 0 22.232 22.232"width=22.232 xmlns=http://www.w3.org/2000/svg><g data-name="Group 14968"id=Group_14968><path d=M7.816,13.548H2.605A2.608,2.608,0,0,0,0,16.153v3.474a2.608,2.608,0,0,0,2.605,2.605H7.816a2.608,2.608,0,0,0,2.605-2.605V16.153A2.608,2.608,0,0,0,7.816,13.548Zm.868,6.079a.869.869,0,0,1-.868.868H2.605a.869.869,0,0,1-.868-.868V16.153a.869.869,0,0,1,.868-.868H7.816a.869.869,0,0,1,.868.868ZM19.627,0H14.416a2.608,2.608,0,0,0-2.605,2.605V6.079a2.608,2.608,0,0,0,2.605,2.605h5.211a2.608,2.608,0,0,0,2.605-2.605V2.605A2.608,2.608,0,0,0,19.627,0ZM20.5,6.079a.869.869,0,0,1-.868.868H14.416a.869.869,0,0,1-.868-.868V2.605a.869.869,0,0,1,.868-.868h5.211a.869.869,0,0,1,.868.868Zm-.868,3.995H14.416a2.608,2.608,0,0,0-2.605,2.605v6.947a2.608,2.608,0,0,0,2.605,2.605h5.211a2.608,2.608,0,0,0,2.605-2.605V12.679A2.608,2.608,0,0,0,19.627,10.074Zm.868,9.553a.869.869,0,0,1-.868.868H14.416a.869.869,0,0,1-.868-.868V12.679a.869.869,0,0,1,.868-.868h5.211a.869.869,0,0,1,.868.868ZM7.816,0H2.605A2.608,2.608,0,0,0,0,2.605V9.553a2.608,2.608,0,0,0,2.605,2.605H7.816a2.608,2.608,0,0,0,2.605-2.605V2.605A2.608,2.608,0,0,0,7.816,0Zm.868,9.553a.869.869,0,0,1-.868.868H2.605a.869.869,0,0,1-.868-.868V2.605a.869.869,0,0,1,.868-.868H7.816a.869.869,0,0,1,.868.868Z data-name="Path 11614"fill=#fff id=Path_11614 /></g></svg>'
        ],
    ];

    ob_start();
    ?>
    <div class="fp-block-stats fp-block-stats-3 md-flex md-gap-x-4 relative block-to-see-2">
        <?php foreach ($stats as $stat): ?>
            <div class="item">
                <?php if (!empty($stat['icon'])): ?>
                    <div class="fp-icon pb-4"><?= $stat['icon']; ?></div>
                <?php endif; ?>
                <div class="fp-bottom">
                    <div class="fp-title-2 leading-snug pb-3"><?= $stat['title']; ?></div>
                    <div class="fp-text leading-tight"><?= $stat['text']; ?></div>                   
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
}