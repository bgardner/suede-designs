<?php
/**
 * Initialize the theme.
 *
 * @package Suede_Silhouette
 * @author  Brian Gardner
 * @license GNU General Public License v3
 * @link    https://bg.design/silhouette/
 */

/**
 * Get the current theme version.
 */
function suede_silhouette_version() {
	static $version;

	if ( ! $version ) {
		$version = wp_get_theme( get_stylesheet() )->get( 'Version' );
	}

	return $version;
}

/**
 * Initialize theme setup.
 */
function suede_silhouette_setup() {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'suede_silhouette_setup', 11 );

/**
 * Enqueue theme style sheet.
 */
function suede_silhouette_enqueue_style_sheet() {
	wp_enqueue_style(
		'suede-silhouette',
		get_stylesheet_uri(),
		[ 'suede' ],
		suede_silhouette_version()
	);
}
add_action( 'wp_enqueue_scripts', 'suede_silhouette_enqueue_style_sheet' );
