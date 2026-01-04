<?php
/**
 * Section Case Studies
 */
function sec_case_studies(): string {
    $case_studies = [
        [
            'image' => '/wp-content/themes/mds/assets/images/troy-ellis.jpg',
            'author' => 'Troy Ellis',
            'position' => 'Former, SVP Conversion, Coca-Cola Refreshments',
            'heading' => 'Personal Branding Success at Coca-Cola',
            'text' => 'Insightful, magnetic and relevant are a few words to describe Melissa\'s keynote speech at our national meeting. I highly recommend Velvet Suite to other leading Fortune 500 companies looking to drive growth through developing culture of high performing leadership.',
            'company_logo' => '/wp-content/themes/mds/assets/images/logos/logo-coca-cola.png',
            'btn_text' => 'Learn more',
            'btn_link' => '#'
        ],
        [
            'image' => '/wp-content/themes/mds/assets/images/troy-ellis.jpg',
            'author' => 'Jane Smith',
            'position' => 'CEO, Tech Innovations Inc',
            'heading' => 'Digital Transformation Leadership',
            'text' => 'Working with Melissa transformed our leadership team. Her insights on personal branding and executive presence helped us navigate a crucial period of growth and digital transformation.',
            'company_logo' => '/wp-content/themes/mds/assets/images/logos/logo-tech-innovations.png',
            'btn_text' => 'View Case Study',
            'btn_link' => '/case-study-tech'
        ],
        [
            'image' => '/wp-content/themes/mds/assets/images/troy-ellis.jpg',
            'author' => 'Michael Johnson',
            'position' => 'VP Marketing, Global Retail Corp',
            'heading' => 'Building Authentic Leadership',
            'text' => 'Melissa\'s approach to personal branding is refreshingly authentic. Her strategies helped our entire executive team develop a stronger presence and more effective communication style.',
            'company_logo' => '/wp-content/themes/mds/assets/images/logos/logo-retail.png',
            'btn_text' => 'Read Story',
            'btn_link' => '/case-study-retail'
        ]
    ];

    $items_html = '';
    foreach ($case_studies as $study) {
        $items_html .= sprintf(
            '<div class="item flex align-items-center gap-x-3"
                 data-heading="%s"
                 data-text="%s"
                 data-author="%s"
                 data-position="%s"
                 data-company-logo="%s"
                 data-btn-text="%s"
                 data-btn-link="%s">
                <div class="fp-mask fp-mask-filled-1"><img src="%s" alt="%s"></div>
                <div class="fp-meta flex-1">
                    <div class="fp-author fp-text fp-text-sm fweight-600 uppercase">%s</div>
                    <div class="fp-position fp-text fp-text-xxs fweight-400">%s</div>
                </div>
            </div>',
            esc_attr($study['heading']),
            esc_attr($study['text']),
            esc_attr($study['author']),
            esc_attr($study['position']),
            esc_attr($study['company_logo']),
            esc_attr($study['btn_text']),
            esc_attr($study['btn_link']),
            esc_url($study['image']),
            esc_attr($study['author']),
            esc_html($study['author']),
            esc_html($study['position'])
        );
    }

    return <<<HTML
    <section class="fp-sec-case-studies pt-16 pb-16 md-pt-24 md-pb-24">
        <div class="fp-container">
            <div class="fp-inner">
                <div class="fp-subtitle-1 pb-2">Case Studies</div>
                <div class="fp-heading fp-heading-1 sm-fp-heading-1 pb-6">Success stories</div>
                <div class="fp-grid md-flex md-gap-x-24">
                    <div class="fp-col md-w-5">
                        <div class="fp-loop-case-studies sm-limit-row-500">
                            {$items_html}
                        </div>
                    </div>

                    <div class="fp-col md-w-7 pt-8 md-pt-0">
                        <div class="fp-item-content">
                            <div class="sm-limit-row-525">
                                <div class="fp-heading fp-heading-6 sm-fp-heading-7 pb-3"></div>
                                <div class="fp-text fp-text-lg pb-5"></div>
                                <div class="fp-meta flex-1 pb-10">
                                    <div class="fp-author fp-text fp-text-sm fweight-600 uppercase"></div>
                                    <div class="fp-position fp-text fp-text-xxs fweight-400"></div>
                                </div>
                                <div class="fp-cta-wrap-2 flex align-items-center">
                                    <div class="fp-company-1"><img src="" alt=""></div>
                                    <div class="ml-auto"><a href="#" class="fp-btn fp-btn-filled-1 fp-btn-smaller-1">Learn more</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    HTML;
}