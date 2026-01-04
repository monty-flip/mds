<?php
/**
 * Section Spotlight 1
 */
function sec_spotlight_1(): string {
    $sliderHtml = mod_slider_people_2();

    return <<<HTML
    <section class="fp-sec-spotlight-1 pt-8 md-pt-20">
        <div class="fp-inner">

            <header class="fp-header-spotlight text-center pb-8 md-pb-14">
                <div class="fp-container">
                    <div class="flex justify-content-center pb-4"><svg height=22.963 viewBox="0 0 60.298 22.963"width=60.298 xmlns=http://www.w3.org/2000/svg><g data-name="Group 15459"id=Group_15459 transform="translate(-649 -1609)"><path d=M8.27.508,6.4,4.294,2.225,4.9a.915.915,0,0,0-.506,1.561L4.741,9.41l-.715,4.16a.914.914,0,0,0,1.327.964L9.09,12.569l3.737,1.964a.915.915,0,0,0,1.327-.964l-.715-4.16,3.022-2.945A.915.915,0,0,0,15.956,4.9l-4.178-.609L9.911.508a.916.916,0,0,0-1.641,0Z data-name="Icon awesome-star"fill=#c1ad43 id=Icon_awesome-star transform="translate(647.559 1617.322)"/><path d=M8.27.508,6.4,4.294,2.225,4.9a.915.915,0,0,0-.506,1.561L4.741,9.41l-.715,4.16a.914.914,0,0,0,1.327.964L9.09,12.569l3.737,1.964a.915.915,0,0,0,1.327-.964l-.715-4.16,3.022-2.945A.915.915,0,0,0,15.956,4.9l-4.178-.609L9.911.508a.916.916,0,0,0-1.641,0Z data-name="Icon awesome-star"fill=#c1ad43 id=Icon_awesome-star-2 transform="translate(669.559 1609)"/><path d=M8.27.508,6.4,4.294,2.225,4.9a.915.915,0,0,0-.506,1.561L4.741,9.41l-.715,4.16a.914.914,0,0,0,1.327.964L9.09,12.569l3.737,1.964a.915.915,0,0,0,1.327-.964l-.715-4.16,3.022-2.945A.915.915,0,0,0,15.956,4.9l-4.178-.609L9.911.508a.916.916,0,0,0-1.641,0Z data-name="Icon awesome-star"fill=#c1ad43 id=Icon_awesome-star-3 transform="translate(692.559 1617.322)"/></g></svg></div>
                    <div class="fp-subtitle-1 fwei  ght-700 pb-5">ATHLEADERSHIP PRO SPOTLIGHT</div>
                    <div class="fp-heading fp-heading-4 sm-fp-heading-4 pb-5 md-max-no-break">
                        Meet the <span class="sm-max-break">champions leading <br>this movement</span>
                    </div>
                    <div class="fp-text fp-text-xl fweight-500 sm-limit-row-850 limit-row-center">
                        Our <i>Athleader Pros</i> are elite athletes, executives, and experts who embody what it means to lead from the inside out.
                        They’ve trained their leadership identity to drive impact. You will gain access to them and their playbook within the Athleadership Arena.
                    </div>
                </div>
            </header>

            {$sliderHtml}

        </div>
    </section>
    HTML;
}