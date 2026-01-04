<?php
/**
 * The template for displaying the footer
 * @package mds
 */
?>
	<footer id="colophon" class="site-footer">
		<div class="fp-inner flex flex-col md-flex-row md-w-12 md-align-items-center">
			<div class="fp-col md-w-4">
				<div class="fp-block-newsletter">
					<div class="fp-heading fp-heading-7 sm-fp-heading-9 pb-2">Don’t leave without staying in touch</div>
					<div class="fp-text fp-text-xs fweight-400 pb-4">Be the first to hear about current events, announcements and engaging courses. Subscribe our newsletter.</div>
					<form class="fp-form fp-form-newsletter-footer" action="https://forms.zohopublic.com/melissadawn693959609/form/VSHomePageStarttheConversation/formperma/lqn9eZxpsDzWVLYD2BGAPuRPSW8JWnoEjpGVW2_t1l4/htmlRecords/submit" name="form"
						method="POST"
						onSubmit="javascript:document.charset="UTF-8"; return zf_ValidateAndSubmit();"
						accept-charset="UTF-8" enctype="multipart/form-data" id="form">
						<input type="hidden" name="zf_referrer_name" value=""><!-- To Track referrals , place the referrer name within the " " in the above hidden input field -->
						<input type="hidden" name="zf_redirect_url" value=""><!-- To redirect to a specific page after record submission , place the respective url within the " " in the above hidden input field -->
						<input type="hidden" name="zc_gad" value=""><!-- If GCLID is enabled in Zoho CRM Integration, click details of AdWords Ads will be pushed to Zoho CRM -->
						
						<div class="fp-input-wrapper flex align-items-center">
							<div class="fp-field-row"><input type="email" name="Email" checktype="c5" value="" maxlength="255" fieldType=9 placeholder="Enter email" required/></div>
							<div class="fp-submit-row"><button class="primary fp-btn-submit">Subscribe</button></div>
						</div>
					</form>
				</div>
				<div class="fp-follow flex gap-x-3 pt-7 fweight-500">
					<div class="fp-title uppercase">Follow Melissa On:</div>
					<div class="fp-socials flex gap-x-3">
						<div>Instagram</div>
						<div>Linkedin</div>
						<div>Facebook</div>
					</div>
				</div>
			</div>

			<div class="fp-col md-w-4 pt-6 md-pt-0">
				<nav id="footer-navigation" class="footer-navigation">
				<?php
				// wp_nav_menu(
				// 	array(
				// 		'theme_location' => 'menu-footer',
				// 		'menu_id'        => 'menu-footer',
				// 	)
				// );
				?>
				</nav>
			</div>
			
		</div>
	</footer><!-- #colophon -->

	<footer class="fp-footer-legal">
		<div class="fp-footer-legal-copyright">Copyright &#169; <?php echo date("Y"); ?> Melissa Dawn Simkins. All rights reserved.</div>
	</footer>


</div><!-- #page -->

<?php do_action( 'mds_mobile_footer_start' ); ?>
<?php do_action( 'mds_mobile_footer_end' ); ?>
<?php do_action( 'mds_after_site' ); ?>

<?php wp_footer(); ?>


</body>
</html>
