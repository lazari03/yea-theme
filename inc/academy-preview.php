<?php
/**
 * Admin-only Academy preview: returns the signed-in Academy markup for a view
 * (?yac=courses, calendar, profile, ...) as the current administrator, so the
 * theme can be styled against the real plugin output. Read-only.
 *
 * @package YEA_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'yea/v1',
			'/academy-preview',
			array(
				'methods'             => 'GET',
				'permission_callback' => static function () {
					return current_user_can( 'manage_options' );
				},
				'args'                => array(
					'yac'    => array( 'type' => 'string', 'default' => '' ),
					'params' => array( 'type' => 'object', 'default' => array() ),
				),
				'callback'            => static function ( $request ) {
					$view = sanitize_key( (string) $request['yac'] );
					$_GET = array();
					if ( '' !== $view ) {
						$_GET['yac'] = $view;
					}
					foreach ( (array) $request['params'] as $key => $value ) {
						$_GET[ sanitize_key( $key ) ] = sanitize_text_field( (string) $value );
					}
					$_REQUEST = $_GET;
					$page     = get_page_by_path( 'academy' );
					if ( $page ) {
						$GLOBALS['post'] = $page; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
						setup_postdata( $page );
					}
					$html = do_shortcode( '[yea_academy_portal]' );
					wp_reset_postdata();
					$response = new WP_REST_Response(
						array(
							'view' => $view,
							'html' => $html,
						)
					);
					$response->header( 'Cache-Control', 'no-store, private' );
					return $response;
				},
			)
		);
	}
);
