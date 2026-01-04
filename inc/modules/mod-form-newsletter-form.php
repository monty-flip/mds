<?php
/**
 * Module Form Newsletter Footer
 */
function mod_form_newsletter_footer() {
    $output = '';
    
    $output .= '<form class="fp-form fp-form-newsletter-footer" action="https://forms.zohopublic.com/melissadawn693959609/form/VSHomePageStarttheConversation/formperma/lqn9eZxpsDzWVLYD2BGAPuRPSW8JWnoEjpGVW2_t1l4/htmlRecords/submit" name="form"
        method="POST"
        onSubmit="javascript:document.charset="UTF-8"; return zf_ValidateAndSubmit();"
        accept-charset="UTF-8" enctype="multipart/form-data" id="form">
        <input type="hidden" name="zf_referrer_name" value=""><!-- To Track referrals , place the referrer name within the " " in the above hidden input field -->
        <input type="hidden" name="zf_redirect_url" value=""><!-- To redirect to a specific page after record submission , place the respective url within the " " in the above hidden input field -->
        <input type="hidden" name="zc_gad" value=""><!-- If GCLID is enabled in Zoho CRM Integration, click details of AdWords Ads will be pushed to Zoho CRM -->
        
        <div class="fp-input-wrapper flex">
            <div class="fp-field-row"><input type="email" name="Email" checktype="c5" value="" maxlength="255" fieldType=9 placeholder="Email" required/></div>
            <div class="fp-submit-row"><button class="primary fp-btn-submit"><svg xmlns="http://www.w3.org/2000/svg" width="28.319" height="11.872" viewBox="0 0 28.319 11.872"><path id="Path_11195" data-name="Path 11195" d="M21.952,20.572a.5.5,0,1,0-.656.754l5.014,4.358L.494,26A.5.5,0,0,0,.5,27H.506l25.987-.317-4.182,4.811a.5.5,0,0,0,.755.656l5.253-6.042Z" transform="translate(0 -20.449)" fill="#fff"/></svg></button></div>
        </div>
    </form>';

    return $output;
}