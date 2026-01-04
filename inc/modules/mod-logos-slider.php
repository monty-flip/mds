<?php
/**
 * Module: Logos Slider
 */
function mod_logos_slider() {
    $logos = [
        ['class' => '',  'src' => '/wp-content/themes/mds/assets/images/logos/logo-southern-company.svg'],
        ['class' => '',  'src' => '/wp-content/themes/mds/assets/images/logos/logo-ubs-greyscale.svg'],
        ['class' => '', 'src' => '/wp-content/themes/mds/assets/images/logos/logo-cnn.svg'],
        ['class' => '', 'src' => '/wp-content/themes/mds/assets/images/logos/logo-inc.svg'],
        ['class' => '',  'src' => '/wp-content/themes/mds/assets/images/logos/logo-wsj.svg'],
        ['class' => '',  'src' => '/wp-content/themes/mds/assets/images/logos/logo-cnbc.svg'],
        ['class' => '',  'src' => '/wp-content/themes/mds/assets/images/logos/logo-essence.svg'],
        ['class' => '',  'src' => '/wp-content/themes/mds/assets/images/logos/logo-hln.svg'],
        ['class' => '',  'src' => '/wp-content/themes/mds/assets/images/logos/logo-n.svg'],
        ['class' => '',  'src' => '/wp-content/themes/mds/assets/images/logos/logo-p-and-g.svg'],
    ];

    ob_start();
    ?>
    <div class="fp-mod-logos-slider">
        <div class="fp-scroll-gallery">
            <div class="fp-scroll-container flex align-items-center align-items-center md-justify-content-center gap-x-16">
                <?php foreach ($logos as $logo): ?>
                    <img class="gallery-item <?= esc_attr($logo['class']) ?>" src="<?= esc_url($logo['src']) ?>" alt="">
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}