<?php
/**
 * Initialize the theme.
 *
 * @package Suede_Ampersand
 * @author  Brian Gardner
 * @license GNU General Public License v3
 * @link    https://bg.design/ampersand/
 */

/**
 * Get the current theme version.
 */
function suede_ampersand_version() {
	static $version;

	if ( ! $version ) {
		$version = wp_get_theme( get_stylesheet() )->get( 'Version' );
	}

	return $version;
}

/**
 * Initialize theme setup.
 */
function suede_ampersand_setup() {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'suede_ampersand_setup', 11 );

/**
 * Enqueue theme style sheet.
 */
function suede_ampersand_enqueue_style_sheet() {
	wp_enqueue_style(
		'suede-ampersand',
		get_stylesheet_uri(),
		[ 'suede' ],
		suede_ampersand_version()
	);
}
add_action( 'wp_enqueue_scripts', 'suede_ampersand_enqueue_style_sheet' );
