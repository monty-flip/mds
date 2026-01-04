<?php
/**
 * Module Brand Family
 */
function mod_brand_family() {
    $output = '';

    // Brand family data array
    $brandFamily = [
        [
            'logo' => '/wp-content/themes/mds/assets/images/logos/logo-brand-leadership-institute.png',
            'alt' => 'The She-Suite Brand Leadership Institute',
            'title' => 'The She-Suite Brand Leadership Institute',
            'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus quis enim non libero pretium fermentum. Nunc molestie arcu quis risus iaculis, ornare tempus elit faucibus. Pellentesque nunc mauris, semper id convallis et, viverra sit amet odio. Sed euismod nec odio nec dictum. Proin et commodo est, sed condimentum neque.',
            'url' => '#'
        ],
        [
            'logo' => '/wp-content/themes/mds/assets/images/logos/logo-the-she-suite-2.png',
            'alt' => 'The She-Suite',
            'title' => 'The She-Suite',
            'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus quis enim non libero pretium fermentum. Nunc molestie arcu quis risus iaculis, ornare tempus elit faucibus. Pellentesque nunc mauris, semper id convallis et, viverra sit amet odio. Sed euismod nec odio nec dictum. Proin et commodo est, sed condimentum neque.',
            'url' => '#'
        ],
        [
            'logo' => '/wp-content/themes/mds/assets/images/logos/logo-the-she-suite-podcast.png',
            'alt' => 'The She-Suite Podcast',
            'title' => 'The She-Suite Podcast',
            'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus quis enim non libero pretium fermentum. Nunc molestie arcu quis risus iaculis, ornare tempus elit faucibus. Pellentesque nunc mauris, semper id convallis et, viverra sit amet odio. Sed euismod nec odio nec dictum. Proin et commodo est, sed condimentum neque.',
            'url' => '#'
        ],
        [
            'logo' => '/wp-content/themes/mds/assets/images/logos/logo-velvet-suite.png',
            'alt' => 'Brand 4',
            'title' => 'Brand Name 4',
            'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus quis enim non libero pretium fermentum. Nunc molestie arcu quis risus iaculis, ornare tempus elit faucibus. Pellentesque nunc mauris, semper id convallis et, viverra sit amet odio. Sed euismod nec odio nec dictum. Proin et commodo est, sed condimentum neque.',
            'url' => '#'
        ],
        [
            'logo' => '/wp-content/themes/mds/assets/images/logos/brand-5-logo.png',
            'alt' => 'Brand 5',
            'title' => 'Brand Name 5',
            'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus quis enim non libero pretium fermentum. Nunc molestie arcu quis risus iaculis, ornare tempus elit faucibus. Pellentesque nunc mauris, semper id convallis et, viverra sit amet odio. Sed euismod nec odio nec dictum. Proin et commodo est, sed condimentum neque.',
            'url' => '#'
        ],
        [
            'logo' => '/wp-content/themes/mds/assets/images/logos/brand-6-logo.png',
            'alt' => 'Brand 6',
            'title' => 'Brand Name 6',
            'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus quis enim non libero pretium fermentum. Nunc molestie arcu quis risus iaculis, ornare tempus elit faucibus. Pellentesque nunc mauris, semper id convallis et, viverra sit amet odio. Sed euismod nec odio nec dictum. Proin et commodo est, sed condimentum neque.',
            'url' => '#'
        ]
    ];

    $output .= '<div class="fp-mod-brand-family pt-12 md-pt-20">';
    $output .= '<div class="fp-container">';
    $output .= '<header class="fp-header text-center"><div class="fp-heading fp-heading-4 sm-fp-heading-4 pb-5 md-pb-10">Our brand family</div></header>';
    $output .= '<ul class="fp-card-set fp-loop-brand-family" role="list">';
    
    // Loop through brand family items
    foreach ($brandFamily as $brand) {
        $output .= '<li class="item" role="listitem">';
        $output .= '<div class="fp-logo"><div class="fp-mask">';
        $output .= '<img src="' . htmlspecialchars($brand['logo']) . '" alt="">';
        $output .= '</div></div>';
        $output .= '<div class="fp-heading fp-heading-7 sm-fp-heading-9 pt-6 pb-3 md-pt-10">' . htmlspecialchars($brand['title']) . '</div>';
        $output .= '<div class="fp-text fp-text-xs pb-6">' . htmlspecialchars($brand['description']) . '</div>';
        $output .= '<div><a class="fp-btn fp-btn-filled-1 fp-btn-smaller-1" href="' . htmlspecialchars($brand['url']) . '">Visit website</a></div>';
        $output .= '</li>';
    }
    
    $output .= '</ul>';
    $output .= '</div>';
    $output .= '</div>';
    
    return $output;
}