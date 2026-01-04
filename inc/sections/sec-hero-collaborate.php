<?php
/**
 * Section Hero Collaborate
 */
function sec_hero_collaborate() {
    $brands_items = [
        [
            'logo' => '/wp-content/themes/mds/assets/images/logos/she-suite-brand-leadership.svg',
            'title' => 'Enterprise solutions',
            'description' => 'We are a brand leadership consultancy shaping the future of profit through people to Fortune 100 companies and leading enterprises, with our premier offering of the Brand Leadership Institute.'
        ],
        [
            'logo' => '/wp-content/themes/mds/assets/images/logos/she-suite.svg',
            'title' => 'Next-Level Community',
            'description' => 'A safe space for leading women to level up together and share stories, secret strategies and life lessons on the road to building and growing a remarkable personal brand. Our community is growing and includes: The She-Suite Summit, She-Suite Community Podcast and much more.'
        ],
        [
            'logo' => '/wp-content/themes/mds/assets/images/logos/she-suite-podcast.svg',
            'title' => 'The She-Suite Podcast',
            'description' => 'A community for leading women to level up together through candid conversations, personal strategies and life lessons on the road to building a remarkable personal brand.'
        ],
        [
            'logo' => '/wp-content/themes/mds/assets/images/logos/mds-media.svg',
            'title' => 'MDS in the media',
            'description' => 'Melissa has been featured on CNN, CNBC, HLN, Inc.com, Huffington Post.com, Essence, Black Enterprise and more. Book her for an interview segment to entertain, educate and inspire your audience.'
        ],
        [
            'logo' => '/wp-content/themes/mds/assets/images/logos/brand-ambassador.svg',
            'title' => 'Brand Ambassador | <br>Content Sponsorship',
            'description' => 'Melissa has partnered with and endorsed Best Buy, J. Crew, Cover Girl, Pantene and more. Jump in and submit your brand to join her "Love List" of favorite finds and great brands shared with her community regularly.'
        ]
    ];

    $items_html = '';
    foreach ($brands_items as $brand) {
        $items_html .= <<<HTML
                        <div class="item">
                            <div class="fp-logo"><img src="{$brand['logo']}" alt=""></div>
                            <div class="fp-heading fp-heading-6 sm-fp-heading-9 leading-tight pb-4">{$brand['title']}</div>
                            <div class="fp-text fp-text-xxs">{$brand['description']}</div>
                        </div>
    HTML;
    }

    return <<<HTML
        <section class="fp-sec-hero-collaborate pt-24 pb-10 md-pb-16">
            <div class="fp-container">
                <div class="fp-inner">
                    <header class="fp-header">
                        <div class="fp-headline fp-heading"><div class="fp-part-1">Find <i>the best</i></div><div class="fp-part-2">way to <i>collaborate</i></div></div>
                        <div class="fp-text fp-text-xs fweight-500 leading-snug md-ml-auto pt-5 md-pt-0">Everything I create is designed to inspire you to live the life you dream. I look forward to working with you through any one of my brand platforms.</div>
                    </header>
                    <div class="fp-grid-brands pt-10 md-pt-16">
                        {$items_html}
                    </div>
                </div>
            </div>
        </section>
    HTML;
}