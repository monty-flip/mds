<?php
/**
 * Section Personal Brand Overview
 */
function sec_personal_brand_overview(): string {
    $items = [
        [
            'title' => 'Career',
            'text' => 'MDS Global Executive, <br>Business & Brand Builder',
            'link' => '/biography',
        ],
        [
            'title' => 'Calling',
            'text' => 'Live and Lead Well - Purpose-Powered Content Creator',
            'link' => '/lead-well-iq',
        ],
        [
            'title' => 'Confidant',
            'text' => 'Coach to the Most Influential<br>5% Leader',
            'link' => '/collaborate',
        ],
        [
            'title' => 'Connector',
            'text' => 'Bridging people and ideas together through conversations to change the world (podcast, keynotes, newsletter)',
            'link' => '/podcast',
        ]
    ];

    $items_html = '';
    foreach ($items as $item) {
        $items_html .= sprintf(
            '<div class="item">
                <div class="fp-title fp-heading fp-heading-6 sm-fp-heading-6 fweight-300 pb-3">%s</div>
                <div class="fp-text fp-text-sm leading-snug">%s</div>
                <a href="%s" class="fp-link fp-title-2 fweight-600 ml-auto pt-6 fp-hover-underline-1">Read more</a>
            </div>',
            htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'),
            $item['text'],
            htmlspecialchars($item['link'], ENT_QUOTES, 'UTF-8'),
        );
    }

    return <<<HTML
    <section class="fp-sec-personal-brand-overview relative block-to-see-3">
        <div class="fp-mask"></div>
        <div class="fp-overlay"></div>
        <div class="fp-container">
            <div class="fp-inner flex align-items-center">
                <div class="fp-col md-w-6 fp-content relative md-ml-auto">
                     <div class="fp-grid-info-1 fp-loop-info-1">
                        {$items_html}
                    </div>
                </div>
            </div>
        </div>
    </section>
    HTML;
}