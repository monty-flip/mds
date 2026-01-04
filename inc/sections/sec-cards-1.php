<?php
/**
 * Section Cards 1
 */
function sec_cards_1(): string {
    $cards = [
        [
            'image' => '/wp-content/themes/mds/assets/images/slider/slide-moving-1.jpg',
            'title' => 'Backed by two decades of enterprise success',
        ],
        [
            'image' => '/wp-content/themes/mds/assets/images/slider/slide-moving-2.jpg',
            'title' => '250,000+ M.V.P.s activated as leadership champions',
        ],
        [
            'image' => '/wp-content/themes/mds/assets/images/slider/slide-moving-3.jpg',
            'title' => '26 countries and countless leaders reached',
        ],
        [
            'image' => '/wp-content/themes/mds/assets/images/slider/slide-moving-4.jpg',
            'title' => 'Outpace industry and internal benchmarks',
        ],
        [
            'image' => '/wp-content/themes/mds/assets/images/slider/slide-moving-5.jpg',
            'title' => 'Grounded in neuroscience and performance psychology',
        ],
        [
            'image' => '/wp-content/themes/mds/assets/images/slider/slide-moving-6.jpg',
            'title' => 'Trusted by global brands and elite sports organizations',
        ],
    ];

    $cardsHtml = '';
    foreach ($cards as $card) {
        $image = htmlspecialchars($card['image'], ENT_QUOTES, 'UTF-8');
        $title = htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8');

        $cardsHtml .= <<<HTML
            <div class="item">
                <div class="fp-mask fp-mask-filled-1">
                    <img src="{$image}" alt=""/>
                </div>
                <div class="fp-title">{$title}</div>
            </div>
        HTML;
    }

    return <<<HTML
    <section class="fp-sec-cards-1 pb-10 md-pb-16">
        <div class="fp-container">
            <div class="fp-inner">
                <div class="fp-heading fp-heading-4 sm-fp-heading-4 text-center pb-8 md-pb-12 md-max-no-break">
                    We don’t offer training. <br>We offer transformation.
                </div>
                <div class="fp-block-cards-1">
                    {$cardsHtml}
                </div>
            </div>
        </div>
    </section>
    HTML;
}