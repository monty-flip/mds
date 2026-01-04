<?php
/**
 * Component Brand Family
 */
function comp_share() {
    $output = '';

    $output .= '<div class="fp-comp-share"><div class="fp-btn-share-wrap">
        <a href="#" class="fp-btn fp-btn-share">Share <img src="/wp-content/themes/mds/assets/images/icons/icon-send.svg" alt=""></a>
        <div class="fp-share-popup" id="sharePopup" style="display: none;">
            <div class="fp-share-option" data-share-type="copy">
                <div class="fp-share-icon">
                <img src="/wp-content/themes/mds/assets/images/icons/icon-link.svg" alt="Copy link">
                </div>
                <div class="fp-share-text">Copy link</div>
            </div>
            
            <div class="fp-share-option" data-share-type="facebook">
                <div class="fp-share-icon">
                <img src="/wp-content/themes/mds/assets/images/icons/icon-facebook.svg" alt="Facebook">
                </div>
                <div class="fp-share-text">Share on Facebook</div>
            </div>
            
            <div class="fp-share-option" data-share-type="linkedin">
                <div class="fp-share-icon">
                <img src="/wp-content/themes/mds/assets/images/icons/icon-linkedin.svg" alt="LinkedIn">
                </div>
                <div class="fp-share-text">Share on Linkedin</div>
            </div>
            
            <div class="fp-share-option" data-share-type="twitter">
                <div class="fp-share-icon">
                <img src="/wp-content/themes/mds/assets/images/icons/icon-x.svg" alt="Twitter">
                </div>
                <div class="fp-share-text">Share on X</div>
            </div>
        </div>
    </div></div>';

    return $output;
}