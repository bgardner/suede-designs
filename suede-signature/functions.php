<?php
/**
 * Initialize the theme.
 *
 * @package Suede_Signature
 * @author  Brian Gardner
 * @license GNU General Public License v3
 * @link    https://bg.design/signature/
 */

/**
 * Get the current theme version.
 */
function suede_signature_version() {
	static $version;

	if ( ! $version ) {
		$version = wp_get_theme( get_stylesheet() )->get( 'Version' );
	}

	return $version;
}

/**
 * Initialize theme setup.
 */
function suede_signature_setup() {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'suede_signature_setup', 11 );

/**
 * Enqueue theme style sheet.
 */
function suede_signature_enqueue_style_sheet() {
	wp_enqueue_style(
		'suede-signature',
		get_stylesheet_uri(),
		[ 'suede' ],
		suede_signature_version()
	);
}
add_action( 'wp_enqueue_scripts', 'suede_signature_enqueue_style_sheet' );

/**
 * Get the posts page URL, or an empty string when no posts page is set.
 *
 * Keeps Insights out of the menu until it has somewhere to go.
 */
function suede_signature_insights_url() {
	$page_id = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_for_posts' ) : 0;

	return $page_id ? (string) get_permalink( $page_id ) : '';
}
