<?php
/**
 * Section People 1
 */
function sec_people_1() {
    $output = '';

    $people1 = [
        [
            'photo' => '/wp-content/themes/mds/assets/images/people/andrea-anderson.jpg',
            'name' => 'Andrea Anderson',
            'title' => 'Director of Customer Experience',
            'company' => ''
        ]
    ]

    $people2 = [
        [
            'photo' => '/wp-content/themes/mds/assets/images/people/andrea-anderson.jpg',
            'name' => 'Andrea Anderson',
            'title' => ' Director, Customer Experience',
            'company' => ''
        ],
        [
            'photo' => '/wp-content/themes/mds/assets/images/people/jenni-peterson.jpg',
            'name' => 'Jenni Peterson',
            'title' => 'Executive Administrator',
            'company' => ''
        ],
        [
            'photo' => '/wp-content/themes/mds/assets/images/people/placeholder.jpg',
            'name' => 'Tristan Harvey',
            'title' => 'Brand Strategist',
            'company' => ''
        ],
        [
            'photo' => '/wp-content/themes/mds/assets/images/people/petal-natram.jpg',
            'name' => 'Petal Natram',
            'title' => 'Customer Experience Administrator',
            'company' => ''
        ],        
        [
            'photo' => '/wp-content/themes/mds/assets/images/people/ali-jafri.png',
            'name' => 'Ali Jafri',
            'title' => 'Technical Project Manager ',
            'company' => ''
        ],
        [
            'photo' => '/wp-content/themes/mds/assets/images/people/vee-banionis.jpg',
            'name' => 'Celeste Epos',
            'title' => 'Marketing Administrator',
            'company' => ''
        ],        
        [
            'photo' => '/wp-content/themes/mds/assets/images/people/celeste-epos.png',
            'name' => 'Celeste Epos',
            'title' => 'Marketing Administrator',
            'company' => ''
        ],        
        [
            'photo' => '/wp-content/themes/mds/assets/images/people/placeholder.jpg',
            'name' => 'Brandon Gwinup',
            'title' => 'IT Manager',
            'company' => ''
        ],        
        [
            'photo' => '/wp-content/themes/mds/assets/images/people/bharat-gunani.jpg',
            'name' => 'Bharat Gunani',
            'title' => 'Ed Tech',
            'company' => ''
        ],
        [
            'photo' => '/wp-content/themes/mds/assets/images/people/martin-crosby.jpg',
            'name' => 'Martin Crosby',
            'title' => 'Music Producer',
            'company' => ''
        ],
        [
            'photo' => '/wp-content/themes/mds/assets/images/people/kairav.png',
            'name' => 'Kairav Thakar',
            'title' => '',
            'company' => ''
        ],
    ];

    $output .= '<section class="fp-sec-people-1 pt-8 pb-8 md-pt-20 md-pb-20">
        <div class="fp-container">
            <div class="fp-inner">
                <header class="sm-limit-row-700 limit-row-center pb-8 md-pb-12 text-center">
                    <div class="fp-subtitle-1 pb-4">THE PEOPLE BEHIND THE MOVEMENT</div>
                    <div class="fp-heading fp-heading-4 sm-fp-heading-4 pb-4">The leaders shaping what’s next from the inside out.</div>
                    <div class="fp-text fp-text-xl leading-snug fweight-500 pb-3">Velvet Suite is powered by a world-class alliance of innovators, operators, and advisors who bring expertise from the C-suite, elite sports, enterprise strategy, and creative industries.</div>
                    <div class="fp-text fp-text-xl leading-snug fweight-500 pb-6">Our model combines a lean internal core team with a trusted network of partners — ensuring agility, excellence, and scale as we grow. This blended team is shaping what’s next in leadership from the inside out.</div>
                    <div class="fp-heading fp-heading-4 sm-fp-heading-4 pb-4">Core Team</div>
                </header>

                <div class="fp-grid-people-1 swiper pb-6">
                    <div class="swiper-wrapper">';
                    foreach ($people1 as $person1) {
                        $output .= '
                            <div class="item swiper-slide">
                                <div class="fp-mask fp-mask-filled-1">
                                    <img class="object-top" src="' . htmlspecialchars($person1['photo']) . '" alt="' . htmlspecialchars($person1['name']) . '" />
                                    <div class="fp-overlay-1"></div>
                                </div>
                                <div class="fp-meta">
                                    <div class="fp-name fp-title-3">' . htmlspecialchars($person1['name']) . '</div>
                                    <div class="fp-company leading-snug"><em>' . htmlspecialchars($person1['title']) . '' . htmlspecialchars($person1['company']) . '</em></div>
                                </div>
                            </div>';
                    }
                $output .= '</div></div>

                <div class="fp-heading fp-heading-4 sm-fp-heading-4 pb-4">Athleadership Alliance</div>

                <div class="fp-text fp-text-xl leading-snug fweight-500 pb-6">Our alliance partners are extend the Velvet Suite team who are collaborators and co-builders of the Arena experience and this movement.  with deep expertise in:</div>

                <div class="fp-grid-people-1 swiper">
                    <div class="swiper-wrapper">';
                    foreach ($people2 as $person) {
                        $output .= '
                            <div class="item swiper-slide">
                                <div class="fp-mask fp-mask-filled-1">
                                    <img class="object-top" src="' . htmlspecialchars($person2['photo']) . '" alt="' . htmlspecialchars($person2['name']) . '" />
                                    <div class="fp-overlay-1"></div>
                                </div>
                                <div class="fp-meta">
                                    <div class="fp-name fp-title-3">' . htmlspecialchars($person2['name']) . '</div>
                                    <div class="fp-company leading-snug"><em>' . htmlspecialchars($person2['title']) . '' . htmlspecialchars($person2['company']) . '</em></div>
                                </div>
                            </div>';
                    }
                $output .= '</div></div>

            </div>
        </div>
    </section>';

    return $output;
}