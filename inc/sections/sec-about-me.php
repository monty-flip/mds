<?php
/**
 * Section About Me
 */
function sec_about_me(): string {
    return <<<HTML
    <section class="fp-sec-about-me pt-10 pb-10 md-pt-14 md-pb-10">
        <div class="fp-container">
            <div class="fp-inner md-flex md-gap-x-4">
                <div class="fp-col fp-col-first md-w-6 md-flex md-pt-6">
                    <header class="fp-header">
                        <div class="fp-heading fp-heading-4 sm-fp-heading-4 fweight-300 pb-3">About me</div>
                        <div class="fp-text sm-limit-row-600">
                            <p>Melissa Dawn Simkins is a global branding expert and transformation coach, trusted by Fortune 100 companies and influencers like Shania Twain and Carmelo Anthony. Featured on CNN and Inc.com, her proven system helps leaders define success with purpose.</p>
                            <p>Melissa’s inspiring journey and dynamic speaking empower audiences to elevate their lives and careers.</p>
                        </div>
                    </header>
                    <div class="fp-about-profile flex flex-col md-flex-row md-gap-x-4 pt-4 md-pt-0">
                        <div class="fp-col fp-col-1 md-w-6 flex flex-col pb-6">
                            <div class="fp-heading fp-heading-4 sm-fp-heading-6">Biography</div>
                            <div class="fp-text fp-text-xs fweight-400">Learn more about my lifetime events and experiences—explore the milestones and key moments that have shaped my journey.</div>
                        </div>
                        <div class="fp-col fp-col-2 md-w-6 flex flex-col">
                            <div class="fp-heading fp-heading-4 sm-fp-heading-6">Achievments</div>
                            <div class="fp-text fp-text-xs fweight-400">Learn more about my achievements and career—discover the key accomplishments and milestones that have defined my professional path and personal growth.</div>
                        </div>
                    </div>
                </div>
                <div class="fp-col fp-col-second md-w-6 pt-6 md-pt-0">
                    <div class="fp-mask fp-mask-filled-1"><img src="/wp-content/themes/mds/assets/images/about-me.jpg" alt=""></div>
                </div>
            </div>
        </div>
    </section>
    HTML;
}