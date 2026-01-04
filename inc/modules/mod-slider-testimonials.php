<?php
/**
 * Module: Slider Testimonials
 */
function mod_slider_testimonials() {
    $people = [
        [
            'logo' => '/wp-content/themes/mds/assets/images/logos/logo-nfl-orig.png',
            'image' => '/wp-content/themes/mds/assets/images/people/troy-vincent-2.jpg',
            'text' => '“In both football and in business, success comes down to preparation, character, and consistency. The habits you build when no one’s watching determine the impact you’ll have when everyone is. Velvet Suite understands this foundational premise. They’ve equipped many players, coaches, and executives to lead with clarity, purpose, and conviction—on and off the field.”',
            'author' => 'Troy Vincent',
            'position' => 'Senior Vice President, Football Operations | National Football League'
        ],
        [
            'logo' => '/wp-content/themes/mds/assets/images/logos/logo-wm.svg',
            'image' => '/wp-content/themes/mds/assets/images/people/tanya-moore-2.jpg',
            'text' => '“What sets Velvet Suite apart is its outcomes-driven, performance-focused approach. This isn’t generic leadership training—it’s highly personalized, helping each leader uncover their ‘why,’ address what’s holding them back, and build the mindset to accelerate performance at every level—individual, team, and organization.”',
            'author' => 'Tanya Moore',
            'position' => 'Chief People Officer | West Munroe'
        ],
        [
            'logo' => '/wp-content/themes/mds/assets/images/logos/johnson-johnson.svg',
            'image' => '/wp-content/themes/mds/assets/images/people/jorge-mesquita.jpg',
            'text' => '“Melissa is extremely talented, a very strong leader and has the highest standards of professionalism as well as a deep personal integrity.”',
            'author' => 'Jorge Mesquita',
            'position' => 'Former Executive Vice President, Worldwide Chairman, Consumer | Johnson & Johnson'
        ],
        [
            'logo' => '/wp-content/themes/mds/assets/images/logos/us-soccer.png',
            'image' => '/wp-content/themes/mds/assets/images/people/oguchi-onyewu-2.jpg',
            'text' => '“I worked with Velvet Suite during one of the biggest moments of my career—the World Cup—and that experience shaped how I approached leadership, branding, and performance under pressure. Now, as an executive, I see firsthand how those same principles apply in the boardroom. Athleadership™ isn’t theory—it’s a proven approach to building the mindset, discipline, and resilience leaders need to perform at the highest level, no matter the arena.”',
            'author' => 'Oguchi Onyewu',
            'position' => 'Vice President of Sporting,  US Soccer (United States Soccer Federation) and 2x World Cup veteran'
        ],        
        [
            'logo' => '/wp-content/themes/mds/assets/images/logos/logo-therealreal.svg',
            'image' => '/wp-content/themes/mds/assets/images/people/wainwright-hs-1.jpg',
            'text' => '“Building a category taught me that leadership today isn’t about playing it safe—it’s about making decisions in uncertainty and driving impact that shapes industries. What Velvet Suite is doing with Athleadership™ feels less like another leadership program—and more like a movement to build the kind of leaders this moment demands.”',
            'author' => 'Julie Wainwright',
            'position' => 'Founder and past CEO, The RealReal | Author, Time to Get Real'
        ],
        [
            'logo' => '/wp-content/themes/mds/assets/images/logos/logo-flow-research-collective.svg',
            'image' => '/wp-content/themes/mds/assets/images/people/michael-mannino.jpg',
            'text' => '"The Core 4™ targets the leadership capacities that neuroscience proves are essential for sustained behavior change—agility, resilience, alignment, and wellbeing. It reflects the same mind-body connection we see in elite athletes: when leaders build both mental agility and physical resilience, they perform better under pressure. What makes Athleadership™ stand out is how it turns these human capacities into measurable, trackable leadership outcomes—in real time and in business terms."',
            'author' => 'Dr. Michael Mannino',
            'position' => 'Chief Science Officer Flow Research Collective and Co-Founder, Syneurgy | AI'
        ],
        [
            'logo' => '/wp-content/themes/mds/assets/images/logos/logo-lincoln.svg',
            'image' => '/wp-content/themes/mds/assets/images/people/allison-green-johnson-2.jpg',
            'text' => '“Velvet Suite is a catalyst for Lincoln Financial Group to drive innovative solutions to develop talent across our organization.”',
            'author' => 'Allison Green Johnson',
            'position' => 'SVP of People, Culture and Communications | Lincoln Financial Group'
        ]
    ];

    ob_start(); ?>
    <div class="fp-slider-people-2 swiper">
        <div class="swiper-wrapper">
            <?php foreach ($people as $index => $person): ?>
                <div class="item swiper-slide relative">
                    <div class="fp-logo-1">
                        <img src="<?= esc_url($person['logo']); ?>" class="fp-image-<?= $index + 1; ?>" alt="">
                    </div>
                    <div class="fp-mask fp-mask-filled-1">
                        <img src="<?= esc_url($person['image']); ?>" alt="">
                    </div>
                    <div class="fp-text fweight-400 leading-snug pb-6">
                        <?= esc_html($person['text']); ?>
                    </div>
                    <div class="fp-author-wrapper flex align-items-center gap-x-4">
                        <div class="fp-logo-2">
                            <img src="<?= esc_url($person['logo']); ?>" class="fp-image-<?= $index + 1; ?>" alt="">
                        </div>
                        <div>
                            <div class="fp-author fweight-600 pb-1"><?= esc_html($person['author']); ?></div>
                            <div class="fp-position"><?= esc_html($person['position']); ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}