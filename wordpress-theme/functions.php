<?php
/**
 * DCG Landing theme functions.
 *
 * @package DCG
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'dcg_setup' ) ) {
	function dcg_setup() {
		add_theme_support( 'title-tag' );
		add_theme_support( 'html5', array( 'search-form', 'script', 'style' ) );
		add_theme_support( 'custom-logo' );
		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'dcg' ),
			)
		);
	}
}
add_action( 'after_setup_theme', 'dcg_setup' );

/**
 * Enqueue theme styles and scripts.
 */
function dcg_assets() {
	wp_enqueue_style(
		'dcg-fonts',
		'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Public+Sans:wght@400;500;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'dcg-style', get_stylesheet_uri(), array( 'dcg-fonts' ), '2.0.0' );
	wp_enqueue_script( 'dcg-main', get_template_directory_uri() . '/assets/js/main.js', array(), '2.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'dcg_assets' );

/**
 * Use the DCG favicon as the site icon on the front end.
 */
function dcg_favicon() {
	echo '<link rel="icon" type="image/png" href="' . esc_url( get_template_directory_uri() . '/assets/img/dcg-favicon.png' ) . '">' . "\n";
}
add_action( 'wp_head', 'dcg_favicon' );

/**
 * Centralized business details so content stays consistent and easy to update.
 *
 * @param string $key Which detail to return.
 * @return string
 */
function dcg_info( $key ) {
	$info = array(
		'name'    => 'Dioguardi Consultation Group, Inc.',
		'short'   => 'DCG',
		'phone'   => '(516) 555-1234',
		'tel'     => '+15165551234',
		'address' => '338 Jericho Tpke #266, Syosset, NY 11791',
		'contact' => 'https://dioguardi.net/contact_us/',
	);
	return isset( $info[ $key ] ) ? $info[ $key ] : '';
}
