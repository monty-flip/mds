<?php
/**
 * Section: Meet Melissa
 */
function sec_meet_melissa() {
    ob_start();
    ?>
    <section class="fp-sec-meet-melissa pb-10 md-pb-20">
        <div class="fp-container">
            <div class="fp-inner md-flex md-gap-x-10 md-align-items-center">
                <div class="fp-col md-w-5 pb-8 md-pb-0">
                    <div class="fp-mask block-to-see">
                        <img src="/wp-content/themes/mds/assets/images/melissa-1.jpg" alt="Melissa Dawn Simkins">
                    </div>
                </div>
                <div class="fp-col md-w-7">
                    <div class="fp-heading-4 sm-fp-heading-4 fweight-500 pb-3">
                        Meet Melissa Dawn Simkins
                    </div>
                    <div class="fp-title fp-text fp-text-xl fweight-500 pb-5">
                        CEO of Velvet Suite® & Founder of the Athleadership™ Movement
                    </div>
                    <div class="fp-text">
                        <p>Melissa Dawn Simkins is the CEO of Velvet Suite®, an award-winning ed-tech leadership innovation firm, and the visionary behind Athleadership™—a transformative methodology designed to reimagine leadership development through the lens of elite athletic discipline, identity, and performance.</p>
                        <p>An athlete and Fortune 500 brand strategist, Melissa found her voice early—winning her first speech contest at age 10—and has since dedicated her life to building resilient, purpose-driven leaders. When life’s toughest moments tested her, it was the Athleadership™ mindset—rooted in resilience, and pressure-tested identity—that became her personal playbook and professional calling to align purpose with performance.</p>
                        <p>Through Velvet Suite®, she equips executives, pro-athletes, and emerging leaders with the tools to lead with character, capacity, and cultural relevance. Her work is not a personal brand—it’s a scalable, strategic framework for conditioning leadership excellence in a world defined by change.</p>
                        <p>Executive, author, keynote speaker, and former host on CNN International, Melissa’s rallying cry is simple:</p>
                        <div class="fweight-600">Lead whole. Live well. Win big.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}