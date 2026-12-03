<?php

/* Styles
=============================================================== */

function nm_child_theme_styles() {
	// Enqueue child theme styles

	//Get the theme data
	$the_theme     = wp_get_theme();
	$theme_version = $the_theme->get( 'Version' );

	// Register Theme main style.
	wp_register_style( 'savoy-digid-styles', get_stylesheet_directory_uri() . '/dist/main.css', array(), $theme_version );

	// Add styles inline.
	//wp_add_inline_style( 'hotel-inside-theme-styles', hi_get_font_face_styles() );

	// Enqueue theme stylesheet.
	wp_enqueue_style( 'savoy-digid-styles' );

	wp_register_script(
		'savoy-digid-scripts',
		get_stylesheet_directory_uri() . '/dist/main.js',
		array(),
		$theme_version,
		true
	);

	wp_enqueue_script( 'savoy-digid-scripts' );

	wp_enqueue_style( 'nm-child-theme', get_stylesheet_directory_uri() . '/style.css', array(), $theme_version );

}
add_action( 'wp_enqueue_scripts', 'nm_child_theme_styles', 1000 );// Note: Use priority "1000" to include the stylesheet after the parent theme stylesheets


/*add_action('woocommerce_payment_complete','my_custom_function');

function my_custom_function( $order_id ) {
	$order = new WC_Order( $order_id );
}*/

add_filter( 'woocommerce_checkout_fields', 'digid_remove_checkout_fields' );

function digid_remove_checkout_fields( $fields ) {

	unset($fields['billing']['billing_state']);

return $fields;

}

//add_action( 'woocommerce_payment_complete', 'my_change_status_function' );

/*function my_change_status_function( $order_id ) {

	$order = wc_get_order( $order_id );
	$order->update_status( 'completed' );

}


/**
 * Remove Order Notes - WooCommerce Checkout
 */
add_filter( 'woocommerce_enable_order_notes_field', '__return_false', 9999 );


/**
 * Contact Form 7 reCAPTCHA v3: load only on pages that contain a form.
 * CF7 enqueues it on every page (wp_enqueue_scripts, priority 20).
 * Matches CF7's own shortcodes/block and Savoy's WPBakery element [nm_contact_form_7].
 */
function digid_limit_recaptcha_to_forms() {
	if ( is_singular() ) {
		$post = get_post();
		if ( $post && (
			preg_match( '/\[(contact-form-7|contact-form|nm_contact_form_7)[\s\]]/', $post->post_content ) ||
			has_block( 'contact-form-7/contact-form-selector', $post )
		) ) {
			return;
		}
	}

	wp_dequeue_script( 'wpcf7-recaptcha' );
	wp_dequeue_script( 'google-recaptcha' );
}
add_action( 'wp_enqueue_scripts', 'digid_limit_recaptcha_to_forms', 21 );


/**
 * Disable WordPress emoji script on the front end.
 * Removes the wpEmojiSettingsSupports sessionStorage entry flagged by Cookiebot;
 * modern browsers render emoji natively.
 */
function digid_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'embed_head', 'print_emoji_detection_script' );
	remove_action( 'enqueue_embed_scripts', 'wp_enqueue_emoji_styles' );
	add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'digid_disable_emojis' );
