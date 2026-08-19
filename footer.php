<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Able_Dairies_Mexico
 */

?>

	<footer id="colophon" class="site-footer">
		<div class="footer-content">
			<div class="footer-links">
				<div class="links-container">
					<div class="links-section">
						<h1>Company</h1>
						<a href="<?=get_home_url()?>/about-us">About us</a>
						<a>Careers</a>
					</div>
					<div class="links-section">
						<h1>Products</h1>
						<a href="<?=get_home_url()?>/our-products">Our products</a>
						<a href="<?=get_home_url()?>/private-label">Private label</a>
						<a href="<?=get_home_url()?>/quality-assurance">Quality assurance</a>
					</div>
				</div>
				<div class="links-container">
					<div class="links-section">
						<h1>Legal</h1>
						<a href="<?=get_home_url()?>/privacy-policy">Privacy policy</a>
					</div>
					<div class="links-section">
						<h1>Resources</h1>
						<a href="<?=get_home_url()?>/faqs">FAQs</a>
						<a href="<?=get_home_url()?>/help">Help</a>
						<a href="<?=get_home_url()?>/contact">Contact</a>
					</div>
				</div>
				<div class="links-container">
					<div class="links-section">
						<h1>Follow us</h1>
						<div class="social-logos">
							<a href="https://www.facebook.com/61574618894684/" target="_blank"><img src="<?=get_theme_file_uri()?>/img/facebook_logo.svg"></a>
							<a href="https://www.linkedin.com/company/ablemexico" target="_blank"><img src="<?=get_theme_file_uri()?>/img/linkedin_logo.svg"></a>
						</div>
					</div>
				</div>
			</div>
			<img class="adding-betterment" src="<?=get_theme_file_uri()?>/img/adding_betterment.png">
		</div>
		<div class="reserved-rights">
			<p>© 2026 ABLE DAIRIES DE MEXICO S.A.P.I. de C.V. All rights reserved.</p>
		</div>
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
