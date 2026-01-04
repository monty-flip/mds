<?php
/**
 * Section Video 1
 */
function sec_video_1(): string {
    ob_start();
    ?>
    <section class="fp-sec-video-1 pt-12 pb-12 md-pt-20 md-pb-20 fp-container-left">
        <div class="fp-inner md-flex md-align-items-center md-gap-x-10">
            <div class="fp-col fp-col-1 pb-6 md-pb-0">
                <div class="fp-subtitle-1 pb-2">Video</div>
                <div class="fp-heading fp-heading-3 sm-fp-heading-4 pb-2">Title</div>
                <div class="fp-text fp-text-xs pb-4 sm-limit-row-300">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas est nisl, convallis eu venenatis id, elementum in ipsum. Quisque molestie nulla vel congue cursus. Morbi gravida in diam eget suscipit.</div>
                <a href="/video" class="fp-btn fp-btn-filled-1 fp-btn-smaller-1">Learn more</a>
            </div>
            <div class="fp-col fp-col-2 md-w-10">
                <?php echo mod_loop_videos(); ?>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}