<?php
/**
 * Section Whats New
 */
function sec_whats_new() { ?>
    <section class="fp-sec-whats-new pt-10 md-pt-16">
        <div class="fp-container">
            <div class="fp-inner md-flex md-gap-x-20">
                <div class="fp-col fp-col-content md-flex md-w-6 md-pt-6">
                    <header class="fp-header-1">
                        <div class="fp-subtitle-1 pb-4">Whats New</div>
                        <div class="fp-heading fp-heading-4 sm-fp-heading-4 fweight-300 sm-limit-row-550">It’s time <i class="fweight-400">to do your best work and live</i> your best life</div>
                    </header>
                    <?php echo mod_latest_podcasts(); ?>
                </div>
                <div class="fp-col md-w-6">
                    <?php echo mod_featured_book(); ?>
                </div>
            </div>
        </div>
    </section>
<?php } 