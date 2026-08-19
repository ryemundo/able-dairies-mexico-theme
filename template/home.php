<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Able_Dairies_Mexico
 */
/* Template Name: Home */

get_header();
?>

	<div id="hero-image">
		<img class="hero-logo" src="<?=get_theme_file_uri()?>/img/able_dairies_mexico_logo.svg">
		<h1>Ideally located in Jalisco</br>the fresh milk oasis of Mexico</h1>
		<p>Pristine Origins, Pure Ingredients, Responsible Manufacturing</br>merged ABLY to deliver All Day Dairy Convenience</p>
	</div>
	<?php
get_footer();
