<?php
/**
 * Module Form Request Demo
 */
function mds_form_request_demo() {
    $output = '';
    
    $output .= '<form class="fp-form" action="https://forms.zohopublic.com/melissadawn693959609/form/VSHomePageStarttheConversation/formperma/lqn9eZxpsDzWVLYD2BGAPuRPSW8JWnoEjpGVW2_t1l4/htmlRecords/submit" name="form"
        method="POST"
        onSubmit="javascript:document.charset="UTF-8"; return zf_ValidateAndSubmit();"
        accept-charset="UTF-8" enctype="multipart/form-data" id="form">
        <input type="hidden" name="zf_referrer_name" value=""><!-- To Track referrals , place the referrer name within the " " in the above hidden input field -->
        <input type="hidden" name="zf_redirect_url" value=""><!-- To redirect to a specific page after record submission , place the respective url within the " " in the above hidden input field -->
        <input type="hidden" name="zc_gad" value=""><!-- If GCLID is enabled in Zoho CRM Integration, click details of AdWords Ads will be pushed to Zoho CRM -->
        
        <div class="fp-field-row"><input type="text" maxlength="255" name="Name_First" fieldType=7 placeholder="First Name" required/></div>
        <div class="fp-field-row"><input type="text" maxlength="255" name="Name_Last" fieldType=7 placeholder="Last Name"/></div>
        <div class="fp-field-row"><input type="email" name="Email" checktype="c5" value="" maxlength="255" fieldType=9 placeholder="Email" required/></div>
        <div class="fp-submit-row"><button class="zf-submitColor">Submit</button></div>

        </form>';

    return $output;
}