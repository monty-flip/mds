<?php
/**
 * Module Form Newsletter
 */
function mod_form_newsletter() {
    $output = '';
    
    $output .= '<form class="fp-form" action="https://forms.zohopublic.com/melissadawn693959609/form/CSuiteNewsletterO/formperma/0Swa6Zy3xtD8DJmbC4UeXmLQCn9uiwYVZXJu_2ZLev8/htmlRecords/submit" name="form" method="POST" onsubmit="javascript:document.charset=" utf-8";="" return="" zf_validateandsubmit();"="" accept-charset="UTF-8" enctype="multipart/form-data" id="form"><input type="hidden" name="zf_referrer_name" value=""><!-- To Track referrals , place the referrer name within the " " in the above hidden input field -->
        <input type="hidden" name="zf_redirect_url" value="https://www.melissadawnsimkins.com/thank-you"><!-- To redirect to a specific page after record submission , place the respective url within the " " in the above hidden input field -->
        <input type="hidden" name="zc_gad" value=""><!-- If GCLID is enabled in Zoho CRM Integration, click details of AdWords Ads will be pushed to Zoho CRM -->

        <div class="fp-field-row">
            <input type="text" maxlength="255" name="Name_First" fieldtype="7" placeholder="First Name" required="">
        </div>

        <div class="fp-field-row">
            <input type="text" maxlength="255" name="Name_Last" fieldtype="7" placeholder="Last Name" required="">
        </div>

        <div class="fp-field-row">
            <input type="text" name="SingleLine" checktype="c1" value="" maxlength="255" fieldtype="1" placeholder="Company" required="">
        </div>

        <div class="fp-field-row">
            <input fieldtype="9" type="text" maxlength="255" name="Email" checktype="c5" value="" placeholder="Email" required="">
        </div>

        <div class="fp-field-row">
            <select class="zf-form-sBox" name="Dropdown" checktype="c1">
                <option selected="true" value="Subscribe to the newsletter">Subscribe to the newsletter</option>
                <option value="Sign up for early access to the podcast">Sign up for early access to the podcast</option>
            </select>
        </div>

        <div class="fp-field-row fp-form-row-contact">
            <button class="fp-btn fp-btn-filled-1">Subscribe</button>
        </div>

        </form>';
    return $output;
}