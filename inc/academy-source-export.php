<?php
/**
 * TEMPORARY, admin-only: read the yea-academy plugin's own files so the code
 * can be moved into GitHub (the deploy FTP account only reaches the theme).
 * Read-only, limited to the plugin folder. Remove once the plugin is in Git.
 *
 * GET yea/v1/academy-source            -> file list (path, size, sha1)
 * GET yea/v1/academy-source?path=x&offset=0 -> base64 chunk of one file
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
			'/academy-source',
			array(
				'methods'             => 'GET',
				'permission_callback' => static function () {
					return current_user_can( 'manage_options' );
				},
				'args'                => array(
					'path'   => array( 'type' => 'string', 'default' => '' ),
					'offset' => array( 'type' => 'integer', 'default' => 0, 'minimum' => 0 ),
				),
				'callback'            => 'yea_academy_source_export',
			)
		);
	}
);

/**
 * Lists or reads files of the yea-academy plugin.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function yea_academy_source_export( $request ) {
	$root = realpath( WP_PLUGIN_DIR . '/yea-academy' );
	if ( ! $root || ! is_dir( $root ) ) {
		return new WP_Error( 'yea_no_plugin', 'yea-academy plugin folder not found.', array( 'status' => 404 ) );
	}

	$path = (string) $request['path'];
	if ( '' === $path ) {
		$files    = array();
		$iterator = new RecursiveIteratorIterator(
			new RecursiveDirectoryIterator( $root, FilesystemIterator::SKIP_DOTS )
		);
		foreach ( $iterator as $file ) {
			if ( ! $file->isFile() ) {
				continue;
			}
			$files[] = array(
				'path' => ltrim( str_replace( '\\', '/', substr( $file->getPathname(), strlen( $root ) ) ), '/' ),
				'size' => $file->getSize(),
				'sha1' => sha1_file( $file->getPathname() ),
			);
		}
		usort(
			$files,
			static function ( $a, $b ) {
				return strcmp( $a['path'], $b['path'] );
			}
		);
		$response = new WP_REST_Response( array( 'files' => $files ) );
	} else {
		$full = realpath( $root . '/' . $path );
		if ( ! $full || 0 !== strpos( $full, $root . DIRECTORY_SEPARATOR ) || ! is_file( $full ) ) {
			return new WP_Error( 'yea_bad_path', 'File not in the plugin folder.', array( 'status' => 400 ) );
		}
		$chunk  = 48 * 1024;
		$offset = (int) $request['offset'];
		$size   = filesize( $full );
		$data   = (string) file_get_contents( $full, false, null, $offset, $chunk ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$next   = $offset + strlen( $data );
		$response = new WP_REST_Response(
			array(
				'path'   => $path,
				'size'   => $size,
				'offset' => $offset,
				'next'   => $next < $size ? $next : null,
				'data'   => base64_encode( $data ), // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
			)
		);
	}
	$response->header( 'Cache-Control', 'no-store, private' );
	return $response;
}
