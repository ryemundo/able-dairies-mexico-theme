<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Able_Dairies_Mexico
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Carlito:ital,wght@0,400;0,700;1,400;1,700&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?> 
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'able-dairies-mexico' ); ?></a>

	<header id="masthead" class="site-header">
		<div class="site-branding">
			<a href="<?=get_home_url()?>">
				<img class="header-logo" src="<?=get_theme_file_uri()?>/img/able_dairies_mexico_logo.svg">
			</a>
		</div>
		<nav id="site-navigation" class="main-navigation">
				<a href="<?=get_home_url()?>/about-us"><div>About us</div></a>
				<a href="<?=get_home_url()?>/our-products"><div>Our products</div></a>
				<a href="<?=get_home_url()?>/private-label"><div>Private label</div></a>
				<a href="<?=get_home_url()?>/quality-assurance"><div>Quality assurance</div></a>
				<a href="<?=get_home_url()?>/blog"><div>Blog</div></a>
				<a href="<?=get_home_url()?>/contact"><div>Contact</div></a>
		</nav><!-- #site-navigation -->
		<div id="boton-hamburguesa">
			<div></div>
			<div></div>
			<div></div>
		</div><!-- #boton-hamburguesa -->
	</header><!-- #masthead -->
	<!-- CODIGO SCRIPT PARA EL MENÚ DE DE SERVICIOS Y EL BOTON HAMBURGUESA -->
	<script>
		const botonHamburguesa = document.getElementById("boton-hamburguesa");
		const siteNavigation = document.getElementById("site-navigation");

		botonHamburguesa.addEventListener("click", () => {
			siteNavigation.classList.toggle("active");
			botonHamburguesa.classList.toggle("active");
		})
	</script>
