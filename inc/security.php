<?php
/**
 * Security hardening: hide user accounts from anonymous visitors.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remove the core REST user endpoints for visitors who are not logged in,
 * so /wp-json/wp/v2/users no longer lists usernames. Logged-in editors keep
 * them, because the block editor uses them.
 */
function yea_hide_rest_users_from_visitors( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'yea_hide_rest_users_from_visitors' );

/**
 * Stop ?author=N lookups, which redirect to /author/<username>/ and reveal it.
 */
function yea_block_author_enumeration() {
	if ( is_admin() || is_user_logged_in() || ! isset( $_GET['author'] ) ) {
		return;
	}
	wp_safe_redirect( home_url( '/' ), 301 );
	exit;
}
add_action( 'init', 'yea_block_author_enumeration', 1 );
