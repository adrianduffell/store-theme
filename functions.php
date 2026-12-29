<?php
/**
 * Store Theme functions.
 *
 * @package store-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Load the child stylesheet after Purple's styles.
 */
function store_theme_enqueue_styles() {
	wp_enqueue_style(
		'store-theme-style',
		get_stylesheet_uri(),
		array( 'purple-style' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'store_theme_enqueue_styles', 20 );

/**
 * Display catalogue images with portrait, 2:3 ratio.
 *
 * @param array $parsed_block Parsed block data.
 * @return array
 */
function store_theme_product_image_aspect_ratio( $parsed_block ) {
	if ( 'woocommerce/product-image' !== $parsed_block['blockName'] ) {
		return $parsed_block;
	}

	$parsed_block['attrs']['style']['dimensions']['aspectRatio'] = '2/3';
	$parsed_block['attrs']['scale']                            = 'cover';

	return $parsed_block;
}
add_filter( 'render_block_data', 'store_theme_product_image_aspect_ratio' );
