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
	<img class="hero-logo" src="<?= get_theme_file_uri() ?>/img/able_dairies_mexico_logo.svg">
	<h1>Ideally located in <span>Jalisco</span></br>the fresh milk oasis of <span>Mexico</span></h1>
	<p>Pristine Origins, Pure Ingredients, Responsible Manufacturing</br>merged ABLY to deliver All Day Dairy Convenience</p>
</div>
<div id="products-section">
	<div class="product-card">
		<img class="product-card-image" src="<?= get_theme_file_uri() ?>/img/home/product_image_2.jpg">
		<div class="product-card-content">
			<div>
				<h2>Condensed Milk</h2>
				<p>Sweetened Condensed Milk is a star ingredient and pantry essential, loved for its rich sweetness and its ability to transform any dessert into an irresistible treat.</p>
			</div>
			<a class="reset-links">
				<div class="button">
					<p>Learn more</p>
					<svg class="right-arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 79.965 60">
						<path d="M78.501,33.53c1.952-1.952,1.952-5.123,0-7.075L53.51,1.464c-1.952-1.952-5.123-1.952-7.075,0-1.952,1.952-1.952,5.123,0,7.075l16.462,16.462H4.998c-2.765,0-4.998,2.234-4.998,4.998s2.234,4.998,4.998,4.998h57.899l-16.462,16.462c-1.952,1.952-1.952,5.123,0,7.075,1.952,1.952,5.123,1.952,7.075,0l24.99-24.99v-.016Z" fill="currentColor" />
					</svg>
				</div>
			</a>
		</div>
	</div>
	<div class="product-card">
		<img class="product-card-image" src="<?= get_theme_file_uri() ?>/img/home/product_image_1.jpg">
		<div class="product-card-content">
			<div>
				<h2>Evaporated Milk</h2>
				<p>Evaporated Milk is a smooth, concentrated, and creamy dairy product, versatile enough to be the perfect ingredient for both sweet and savory recipes.</p>
			</div>
			<a href="<?=get_home_url()?>/our-products" class="reset-links">
				<div class="button">
					<p>Learn more</p>
					<svg class="right-arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 79.965 60">
						<path d="M78.501,33.53c1.952-1.952,1.952-5.123,0-7.075L53.51,1.464c-1.952-1.952-5.123-1.952-7.075,0-1.952,1.952-1.952,5.123,0,7.075l16.462,16.462H4.998c-2.765,0-4.998,2.234-4.998,4.998s2.234,4.998,4.998,4.998h57.899l-16.462,16.462c-1.952,1.952-1.952,5.123,0,7.075,1.952,1.952,5.123,1.952,7.075,0l24.99-24.99v-.016Z" fill="currentColor" />
					</svg>
				</div>
			</a>
		</div>
	</div>
</div>
<div id="our-brand-section">
	<h1>Our brand</h1>
	<img class="our-brand-able-farm-logo" src="<?= get_theme_file_uri() ?>/img/able_farm_logo.svg">
	<p>ABLE FARM is how we deliver on our promise to maximize consumer convienience while providing true value and quality through dairy products made with care at our modern manufacturing facilities. With a wide range of product sizes, we offer flexibility to meet the diverse needs of our customers.</p>
	<a href="<?=get_home_url()?>/our-products" class="reset-links">
		<div class="button">
			<p>Learn more</p>
			<svg class="right-arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 79.965 60">
				<path d="M78.501,33.53c1.952-1.952,1.952-5.123,0-7.075L53.51,1.464c-1.952-1.952-5.123-1.952-7.075,0-1.952,1.952-1.952,5.123,0,7.075l16.462,16.462H4.998c-2.765,0-4.998,2.234-4.998,4.998s2.234,4.998,4.998,4.998h57.899l-16.462,16.462c-1.952,1.952-1.952,5.123,0,7.075,1.952,1.952,5.123,1.952,7.075,0l24.99-24.99v-.016Z" fill="currentColor" />
			</svg>
		</div>
	</a>
</div>
<div id="private-brand-section">
	<div class="private-brand-section-main-info">
		<h1>Your private brand... responsibly made by ABLE</h1>
		<p>Benefit from the production capabilities of our modern manufacturing facilities.</p>
		<p>Bring your brand to life with confidence, knowing that your products are manufactured by a highly experienced workforce committed to the highest quality standards.</p>
	</div>
	<div class="private-brand-section-button">
		<p>You bring the brand, we deliver the product.</p>
		<div class="button">
			<p>Learn more</p>
			<svg class="right-arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 79.965 60">
				<path d="M78.501,33.53c1.952-1.952,1.952-5.123,0-7.075L53.51,1.464c-1.952-1.952-5.123-1.952-7.075,0-1.952,1.952-1.952,5.123,0,7.075l16.462,16.462H4.998c-2.765,0-4.998,2.234-4.998,4.998s2.234,4.998,4.998,4.998h57.899l-16.462,16.462c-1.952,1.952-1.952,5.123,0,7.075,1.952,1.952,5.123,1.952,7.075,0l24.99-24.99v-.016Z" fill="currentColor" />
			</svg>
		</div>
	</div>
</div>
<div id="contact-section">
	<img class="able-body-contact" src="<?= get_theme_file_uri() ?>/img/able_body.svg">
	<!-- Código PHP para hacer funcionar el formulario de contacto -->
	<?php
		//Declaración de variables
		$contact_name = "";
		$contact_mail = "";
		$contact_message = "";
		$contact_name_error = "none";
		$contact_mail_error = "none";
		$contact_message_error = "none";
		$contact_message_success = "none";
		$privacy_policy_error = "";
		$checked_1 = "";

		//Se revisa primero que las llaves existan, es decir que el formulario que se llena es el de contacto
		if (array_key_exists("contact_name_input", $_POST) && array_key_exists("contact_mail_input", $_POST) && array_key_exists("input_mensaje_contacto", $_POST)){
		
			//Se cambian los contenidos de las variables cuando se hace click en el botón de "Enviar"
			if ($_SERVER["REQUEST_METHOD"] == "POST"){
				$contact_name = $_POST["contact_name_input"];
				$contact_mail = $_POST["contact_mail_input"];
				$contact_message = $_POST["contact_mail_input"];

				//En caso de que no se marquen como aceptados los terminos y condiciones se muestra el mensaje de error"
				if (array_key_exists("check1", $_POST) === FALSE){
					echo "Checkbox is checked";
				}

				//Mantener con su "checked" los terminos y condiciones
				if (array_key_exists("check1", $_POST)){
					$checked_1 = "checked";
				}

				//Se sanitizan los contenidos de las variables para evitar codigo HTML
				$contact_name = filter_var($contact_name, FILTER_SANITIZE_SPECIAL_CHARS);
				$contact_message = filter_var($contact_message, FILTER_SANITIZE_SPECIAL_CHARS);
				$contact_mail = filter_var($contact_mail, FILTER_SANITIZE_SPECIAL_CHARS);
			
				//Se visualizan los mensajes de error en caso de que el campo esté vacío o el correo no sea válido
				if ($contact_name === ""){
					$contact_name_error = "block";
				}
				if (filter_var($contact_mail, FILTER_VALIDATE_EMAIL) === FALSE){
					$contact_mail_error = "block";
				}
				if ($contact_message === ""){
					$contact_message_error = "block";
				}

				//En caso de que todo sea correcto
				if ($contact_name !== "" && $contact_message !== "" && filter_var($contact_mail, FILTER_VALIDATE_EMAIL)){
					
					//Variables para el correo
					$subject = "Mensaje del formulario del sitio web de ABLEMEXICO.COM";
					$mailheader = "From: " . $contact_mail . "\r\n";
					$mailheader .= "MIME-Version: 1.0\r\n";
					$mailheader .= "Content-Type: text/html; charset=UTF-8\r\n";
					$recipient = "jperales@ablemexico.com";

					//Construir el mensaje
					$text = "<html><body>";
					$text .= "<p>Recibiste un mensaje de parte de <b>" . $contact_name . "</b> con el correo " . $contact_mail . " en el sitio web de ablemexico.com</p><br><br><h2>Contenido del mensaje:</h2><p>" . $contact_message . "</p>";
					$text .= "</body></html>";

					//Enviar el correo
					wp_mail($recipient, $subject, $text, $mailheader);

					//Mensaje de éxito
					$contact_message_success = "flex";
				}
			}
		}
	?>
	<div class="home-contact-form">
		<h1>Contact us</h1>
		<p>Let's star a conversation. Tell us about your business and dairy needs, and our team will work with you to find the right solution</h1>
		<form method="POST" id="form-contact-home">
			<div class="contact-form-element">
				<label for="input-name" class="bigger-label">Name</label>
				<input type="text" name="contact_name_input" id="input-name" value="<?=$contact_name?>"  placeholder="Your name">
				<div class="contact-error" style="display:<?=$contact_name_error?>">Please enter your name</div>
			</div><!-- .contact-form-element -->
 
			<div class="contact-form-element">
				<label for="input-correo-contacto" class="bigger-label">Email</label>
				<input type="email" name="contact_mail_input" id="contact-mail-input" value="<?=$contact_mail?>"  placeholder="example@domain.com">
				<div class="contact-error" style="display:<?=$contact_mail_error?>">Please enter a valid email</div>
			</div><!-- .contact-form-element -->

			<div class="contact-form-element">
				<label for="input-mensaje" class="bigger-label">Message</label>
				<textarea name="contact_message_input" id="input-mensaje" rows="10" placeholder="Please write your message"><?=$contact_message?></textarea>
				<div class="contact-error" style="display:<?=$contact_message_error?>">Please write a message</div>
			</div><!-- .contact-form-element -->
			
			<div class="contact-form-element">
				<div>
					<input type="checkbox" id="check-1" name="check1" value="Control de acceso" <?=$checked_1?>>
					<label for="check-1" id="check-label">I have read and agreed to ABLE DAIRIES MEXICO SAPI DE CV <a class="classic-link">Privacy policy</a> and confirm that the contact information provided is accurate.</label>
				</div>
			</div><!-- .contact-form-element -->

			<input type="submit" class="button" id="contact-button" value="Send message">

		</form><!-- .form-contacto -->
	</div>
	<img class="landscape-contact" src="<?= get_theme_file_uri() ?>/img/home/contact_landscape_1.png">
</div>
<div id="our-clients-section">
	<div class="text-our-clients">
		<h1>Our clients</h1>
		<p>Build on trust and collaboration, our partnerships help us deliver quality products around the world</p>
	</div>
	<div class="our-clients-logos-layout">
		<div class="client-logo">LOGO</div>
		<div class="client-logo">LOGO</div>
		<div class="client-logo">LOGO</div>
		<div class="client-logo">LOGO</div>
		<div class="client-logo">LOGO</div>
		<div class="client-logo">LOGO</div>
		<div class="client-logo">LOGO</div>
		<div class="client-logo">LOGO</div>
	</div>
</div>
<div id="manufacturing-partner-section">
	<p>Looking for a trusted manufacturing partner?</p>
	<a href="www.google.com" class="reset-links"><div class="button">Let's talk</div></a>
</div>
<?php
get_footer();
