<?php
/**
 * Module: Logos Slider 2
 */
function mod_logos_slider_2() {
    $logos = [
        ['class' => '',  'src' => '/wp-content/themes/mds/assets/images/logos/logo-p-and-g-greyscale.svg'],
        ['class' => '',  'src' => '/wp-content/themes/mds/assets/images/logos/logo-nfl-greyscale.svg'],
        ['class' => '', 'src' => '/wp-content/themes/mds/assets/images/logos/logo-elevance-health-greyscale.svg'],
        ['class' => '', 'src' => '/wp-content/themes/mds/assets/images/logos/logo-boston-greyscale.svg'],
        ['class' => '',  'src' => '/wp-content/themes/mds/assets/images/logos/logo-ubs-greyscale.svg'],
        ['class' => '',  'src' => '/wp-content/themes/mds/assets/images/logos/logo-nba-greyscale.svg'],
        ['class' => '',  'src' => '/wp-content/themes/mds/assets/images/logos/logo-shrm-greyscale.svg'],
        ['class' => '',  'src' => '/wp-content/themes/mds/assets/images/logos/logo-astrazeneca-greyscale.svg'],
        ['class' => '',  'src' => '/wp-content/themes/mds/assets/images/logos/logo-cornerstone-greyscale.svg'],
        ['class' => '',  'src' => '/wp-content/themes/mds/assets/images/logos/logo-bae-systems-greyscale.svg'],
        ['class' => '',  'src' => '/wp-content/themes/mds/assets/images/logos/logo-lmi-greyscale.svg'],
    ];

    ob_start();
    ?>
    <div class="fp-mod-logos-slider-2 flex align-items-center md-justify-content-center gap-x-16 swiper">
        <div class="swiper-wrapper align-items-center">
            <?php foreach ($logos as $logo): ?>
                <div class="logo-item swiper-slide">
                    <img class="<?= esc_attr($logo['class']) ?>" src="<?= esc_url($logo['src']) ?>" alt="">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}