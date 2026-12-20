<?php
/**
 * Every website form into Notion.
 *
 * Contact Form 7 forms that already have their own Notion mapping (the "Add-on CF7
 * for Notion" tab, e.g. the YEA! Award registration) keep it. Every other CF7
 * form, and any WPForms form still live, is copied into one Notion database,
 * "Website form submissions" in YEA! HQ > Registrations Hub, with the common
 * fields pulled out (name, email, phone, school, message) and every field listed
 * in Details.
 *
 * The Notion key is the one already saved in the CF7-for-Notion add-on, or the
 * YEA_NOTION_TOKEN constant in wp-config.php. That integration must have access
 * to the database (in Notion: ••• > Connections).
 *
 * Settings > Forms to Notion shows the last result and can send a test entry.
 *
 * @package YEA_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const YEA_NOTION_FORMS_DEFAULT_DB = '43c1ed727340818bae62dc603f2d6ae8';

/**
 * Notion integration key.
 *
 * @return string
 */
function yea_notion_forms_key() {
	if ( defined( 'YEA_NOTION_TOKEN' ) && YEA_NOTION_TOKEN ) {
		return (string) YEA_NOTION_TOKEN;
	}
	if ( class_exists( 'WPC_WPCF7_NTN\\WPCF7_Notion_Service' ) ) {
		$key = \WPC_WPCF7_NTN\WPCF7_Notion_Service::get_instance()->get_api_key();
		if ( is_string( $key ) ) {
			return trim( preg_replace( '/^Bearer\s+/i', '', $key ) );
		}
	}
	return '';
}

/**
 * Target database ID.
 *
 * @return string
 */
function yea_notion_forms_db() {
	$id = preg_replace( '/[^a-f0-9]/i', '', (string) get_option( 'yea_notion_forms_db', YEA_NOTION_FORMS_DEFAULT_DB ) );
	return $id ? $id : YEA_NOTION_FORMS_DEFAULT_DB;
}

/**
 * Notion rich text, split into the API's 2,000-character pieces.
 *
 * @param string $text Text.
 * @return array
 */
function yea_notion_rich_text( $text ) {
	$text  = (string) $text;
	$parts = array();
	foreach ( mb_str_split( $text, 1900 ) as $i => $chunk ) {
		if ( $i >= 50 ) {
			break;
		}
		$parts[] = array( 'type' => 'text', 'text' => array( 'content' => $chunk ) );
	}
	return $parts;
}

/**
 * Friendly form name for the Form select, guessed from the form title.
 *
 * @param string $title Form title.
 * @return string
 */
function yea_notion_form_label( $title ) {
	$map = array(
		'contact'     => 'Contact',
		'kontakt'     => 'Contact',
		'volunt'      => 'Volunteer',
		'vullnet'     => 'Volunteer',
		'scholar'     => 'Scholarship',
		'bursa'       => 'Scholarship',
		'erasmus'     => 'Erasmus+',
		'code week'   => 'Code Week',
		'codeweek'    => 'Code Week',
		'hacktober'   => 'Code Week',
		'action'      => 'Action Days',
		'award'       => 'YEA! Award',
		'afterschool' => 'AfterSchool',
		'after school' => 'AfterSchool',
		'teacher'     => 'Future Teachers',
		'mesues'      => 'Future Teachers',
		'youthstart'  => 'YouthStart jury',
		'jury'        => 'YouthStart jury',
		'gew'         => 'GEW Summit',
		'summit'      => 'GEW Summit',
	);
	$lower = strtolower( remove_accents( (string) $title ) );
	foreach ( $map as $needle => $label ) {
		if ( false !== strpos( $lower, $needle ) ) {
			return $label;
		}
	}
	return mb_substr( trim( wp_strip_all_tags( (string) $title ) ), 0, 90 );
}

/**
 * Build and send one Notion page from a list of fields.
 *
 * @param string $form_title Form title.
 * @param array  $fields     List of array( 'key' => , 'label' => , 'value' => , 'type' => ).
 * @param string $page_url   Page the form was sent from.
 * @param string $source     'Website (CF7)' or 'WPForms import'.
 * @return true|WP_Error
 */
function yea_notion_forms_send( $form_title, $fields, $page_url, $source = 'Website (CF7)', $submitted = '' ) {
	$key = yea_notion_forms_key();
	if ( '' === $key ) {
		return new WP_Error( 'yea_notion_no_key', 'No Notion key saved.' );
	}

	$pick = static function ( $patterns, $types = array() ) use ( $fields ) {
		foreach ( $fields as $f ) {
			if ( '' === $f['value'] ) {
				continue;
			}
			if ( $types && in_array( $f['type'], $types, true ) ) {
				return $f['value'];
			}
			$hay = strtolower( remove_accents( $f['key'] . ' ' . $f['label'] ) );
			foreach ( $patterns as $p ) {
				if ( false !== strpos( $hay, $p ) ) {
					return $f['value'];
				}
			}
		}
		return '';
	};

	$first = $pick( array( 'first', 'emri' ) );
	$last  = $pick( array( 'last', 'mbiemri', 'surname' ) );
	$name  = trim( $pick( array( 'full-name', 'fullname', 'full name', 'your-name', 'emri dhe mbiemri', 'emri-mbiemri', 'team name', 'team-name' ) ) );
	if ( '' === $name ) {
		$name = trim( $first . ' ' . $last );
	}
	if ( '' === $name ) {
		$name = $pick( array( 'name', 'emer' ) );
	}
	$email   = $pick( array( 'email', 'e-mail' ), array( 'email' ) );
	$phone   = $pick( array( 'phone', 'tel', 'cel', 'numri', 'telefon' ), array( 'tel', 'phone' ) );
	$school  = $pick( array( 'school', 'shkoll', 'universit' ) );
	$message = $pick( array( 'message', 'mesazh', 'motivation', 'motivim', 'explain', 'pse ' ), array( 'textarea' ) );
	$files   = $pick( array(), array( 'file', 'file-upload' ) );

	$lines = array();
	foreach ( $fields as $f ) {
		if ( '' !== $f['value'] ) {
			$lines[] = $f['label'] . ': ' . $f['value'];
		}
	}

	$lang = '';
	if ( preg_match( '#^/(sq|en|de)(/|$)#', (string) wp_parse_url( $page_url, PHP_URL_PATH ), $m ) ) {
		$lang = $m[1];
	}

	$props = array(
		'Name'      => array( 'title' => yea_notion_rich_text( '' !== $name ? $name : ( '' !== $email ? $email : 'Website form' ) ) ),
		'Form'      => array( 'select' => array( 'name' => str_replace( ',', ' ', yea_notion_form_label( $form_title ) ) ) ),
		'Source'    => array( 'select' => array( 'name' => $source ) ),
		'Submitted' => array( 'date' => array( 'start' => $submitted ? $submitted : gmdate( 'c' ) ) ),
		'Details'   => array( 'rich_text' => yea_notion_rich_text( implode( "\n", $lines ) ) ),
	);
	if ( is_email( $email ) ) {
		$props['Email'] = array( 'email' => $email );
	}
	if ( '' !== $phone ) {
		$props['Phone'] = array( 'phone_number' => mb_substr( $phone, 0, 40 ) );
	}
	if ( '' !== $school ) {
		$props['School'] = array( 'rich_text' => yea_notion_rich_text( $school ) );
	}
	if ( '' !== $message ) {
		$props['Message'] = array( 'rich_text' => yea_notion_rich_text( $message ) );
	}
	if ( '' !== $files && preg_match( '#^https?://#', $files ) ) {
		$props['Files'] = array( 'url' => $files );
	}
	if ( $page_url && preg_match( '#^https?://#', $page_url ) ) {
		$props['Page'] = array( 'url' => esc_url_raw( $page_url ) );
	}
	if ( $lang ) {
		$props['Language'] = array( 'select' => array( 'name' => $lang ) );
	}

	$response = wp_remote_post(
		'https://api.notion.com/v1/pages',
		array(
			'timeout' => 8,
			'headers' => array(
				'Authorization'  => 'Bearer ' . $key,
				'Notion-Version' => '2022-06-28',
				'Content-Type'   => 'application/json',
			),
			'body'    => wp_json_encode(
				array(
					'parent'     => array( 'database_id' => yea_notion_forms_db() ),
					'properties' => $props,
				)
			),
		)
	);

	$status = is_wp_error( $response ) ? 0 : (int) wp_remote_retrieve_response_code( $response );
	if ( $status >= 200 && $status < 300 ) {
		update_option( 'yea_notion_forms_last', array( 'ok' => true, 'time' => time(), 'form' => $form_title ), false );
		return true;
	}
	$body  = is_wp_error( $response ) ? array() : json_decode( wp_remote_retrieve_body( $response ), true );
	$error = is_wp_error( $response ) ? $response->get_error_message() : sanitize_text_field( ( $body['code'] ?? 'error' ) . ': ' . ( $body['message'] ?? '' ) );
	update_option( 'yea_notion_forms_last', array( 'ok' => false, 'time' => time(), 'form' => $form_title, 'error' => $error ), false );
	return new WP_Error( 'yea_notion_failed', $error );
}

/**
 * Contact Form 7: copy each sent form, unless the form has its own Notion mapping.
 *
 * @param WPCF7_ContactForm $form Form.
 * @return void
 */
function yea_notion_forms_cf7( $form ) {
	if ( get_option( 'yea_notion_forms_off' ) || ! class_exists( 'WPCF7_Submission' ) ) {
		return;
	}
	$own = $form->prop( 'wpc_notion' );
	if ( ! empty( $own['enable_database'] ) && ! empty( $own['database_selected'] ) ) {
		return;
	}
	$submission = WPCF7_Submission::get_instance();
	if ( ! $submission ) {
		return;
	}
	$posted = $submission->get_posted_data();
	$tags   = array();
	foreach ( $form->scan_form_tags() as $tag ) {
		if ( $tag->name ) {
			$tags[ $tag->name ] = $tag->basetype;
		}
	}
	$fields = array();
	foreach ( $posted as $key => $value ) {
		if ( 0 === strpos( $key, '_' ) || 'g-recaptcha-response' === $key || 'registration-code' === $key ) {
			continue;
		}
		$value    = is_array( $value ) ? implode( ', ', array_map( 'strval', $value ) ) : (string) $value;
		$fields[] = array(
			'key'   => $key,
			'label' => ucfirst( str_replace( array( '-', '_' ), ' ', $key ) ),
			'value' => trim( $value ),
			'type'  => $tags[ $key ] ?? 'text',
		);
	}
	foreach ( (array) $submission->uploaded_files() as $key => $paths ) {
		$names    = array_map( 'wp_basename', (array) $paths );
		$fields[] = array( 'key' => $key, 'label' => ucfirst( str_replace( array( '-', '_' ), ' ', $key ) ) . ' (attached to the email)', 'value' => implode( ', ', $names ), 'type' => 'text' );
	}
	yea_notion_forms_send( $form->title(), $fields, (string) $submission->get_meta( 'url' ) );
}
add_action( 'wpcf7_mail_sent', 'yea_notion_forms_cf7', 20 );

/**
 * WPForms: same, while those forms are still live.
 *
 * @param array $fields    Processed fields.
 * @param array $entry     Raw entry.
 * @param array $form_data Form settings.
 * @return void
 */
function yea_notion_forms_wpforms( $fields, $entry, $form_data ) {
	if ( get_option( 'yea_notion_forms_off' ) ) {
		return;
	}
	$list = array();
	foreach ( (array) $fields as $field ) {
		$list[] = array(
			'key'   => (string) ( $field['name'] ?? '' ),
			'label' => (string) ( $field['name'] ?? '' ),
			'value' => trim( (string) ( $field['value'] ?? '' ) ),
			'type'  => (string) ( $field['type'] ?? 'text' ),
		);
	}
	$url = wp_get_referer();
	yea_notion_forms_send( (string) ( $form_data['settings']['form_title'] ?? 'WPForms' ), $list, $url ? $url : home_url( '/' ) );
}
add_action( 'wpforms_process_complete', 'yea_notion_forms_wpforms', 20, 3 );

/**
 * Copy stored WPForms entries into Notion, oldest first, a batch at a time.
 * Entries already copied are remembered, so running it again only sends new ones.
 *
 * @param int $batch Entries to send in this run.
 * @return array|WP_Error { sent, failed, skipped, remaining, total, errors }
 */
function yea_notion_forms_import_wpforms( $batch = 25 ) {
	if ( ! function_exists( 'wpforms' ) || ! wpforms()->get( 'entry' ) ) {
		return new WP_Error( 'yea_no_wpforms_entries', 'WPForms entries are not available (WPForms Pro with entries is required).' );
	}
	$handler = wpforms()->get( 'entry' );
	$done    = (array) get_option( 'yea_notion_forms_imported', array() );
	$total   = (int) $handler->get_entries( array( 'number' => -1 ), true );
	$entries = $handler->get_entries( array( 'number' => -1, 'order' => 'ASC', 'orderby' => 'entry_id' ) );
	$result  = array( 'sent' => 0, 'failed' => 0, 'skipped' => 0, 'remaining' => 0, 'total' => $total, 'errors' => array() );
	foreach ( (array) $entries as $entry ) {
		$id = (int) $entry->entry_id;
		if ( in_array( $id, $done, true ) ) {
			++$result['skipped'];
			continue;
		}
		if ( $result['sent'] + $result['failed'] >= $batch ) {
			++$result['remaining'];
			continue;
		}
		$list = array();
		foreach ( (array) json_decode( (string) $entry->fields, true ) as $field ) {
			$value = $field['value'] ?? '';
			if ( is_array( $value ) ) {
				$value = implode( ', ', array_filter( array_map( 'strval', $value ) ) );
			}
			$list[] = array(
				'key'   => (string) ( $field['name'] ?? '' ),
				'label' => (string) ( $field['name'] ?? '' ),
				'value' => trim( wp_strip_all_tags( (string) $value ) ),
				'type'  => (string) ( $field['type'] ?? 'text' ),
			);
		}
		$title = get_the_title( (int) $entry->form_id );
		$url   = '';
		$pages = get_posts( array( 'post_type' => 'page', 'posts_per_page' => 1, 's' => 'wpforms id="' . (int) $entry->form_id . '"', 'fields' => 'ids' ) );
		if ( $pages ) {
			$url = get_permalink( $pages[0] );
		}
		$date = $entry->date ? gmdate( 'c', strtotime( $entry->date . ' UTC' ) ) : '';
		$sent = yea_notion_forms_send( $title ? $title : 'WPForms', $list, $url, 'WPForms import', $date );
		if ( is_wp_error( $sent ) ) {
			++$result['failed'];
			$result['errors'][] = '#' . $id . ': ' . $sent->get_error_message();
			if ( count( $result['errors'] ) >= 3 ) {
				break; // A key or sharing problem fails every entry; stop early.
			}
			continue;
		}
		$done[] = $id;
		++$result['sent'];
	}
	update_option( 'yea_notion_forms_imported', $done, false );
	return $result;
}

/**
 * Admin-only REST routes: status, test entry and WPForms import.
 */
add_action(
	'rest_api_init',
	static function () {
		$admin = static function () {
			return current_user_can( 'manage_options' );
		};
		register_rest_route(
			'yea/v1',
			'/notion-forms/status',
			array(
				'methods'             => 'GET',
				'permission_callback' => $admin,
				'callback'            => static function () {
					return array(
						'enabled'  => ! get_option( 'yea_notion_forms_off' ),
						'database' => yea_notion_forms_db(),
						'has_key'  => '' !== yea_notion_forms_key(),
						'last'     => get_option( 'yea_notion_forms_last', array() ),
						'imported' => count( (array) get_option( 'yea_notion_forms_imported', array() ) ),
					);
				},
			)
		);
		register_rest_route(
			'yea/v1',
			'/notion-forms/test',
			array(
				'methods'             => 'POST',
				'permission_callback' => $admin,
				'callback'            => static function () {
					$r = yea_notion_forms_send(
						'Contact (test)',
						array(
							array( 'key' => 'your-name', 'label' => 'Name', 'value' => 'Test entry from yea.al', 'type' => 'text' ),
							array( 'key' => 'your-message', 'label' => 'Message', 'value' => 'If you can read this in Notion, website forms are connected.', 'type' => 'textarea' ),
						),
						home_url( '/' )
					);
					return is_wp_error( $r ) ? $r : array( 'ok' => true );
				},
			)
		);
		register_rest_route(
			'yea/v1',
			'/notion-forms/import-wpforms',
			array(
				'methods'             => 'POST',
				'permission_callback' => $admin,
				'args'                => array( 'batch' => array( 'type' => 'integer', 'default' => 25, 'minimum' => 1, 'maximum' => 100 ) ),
				'callback'            => static function ( $request ) {
					return yea_notion_forms_import_wpforms( (int) $request['batch'] );
				},
			)
		);
	}
);

/**
 * Settings > Forms to Notion.
 *
 * @return void
 */
function yea_notion_forms_menu() {
	add_options_page( __( 'Forms to Notion', 'yea-theme' ), __( 'Forms to Notion', 'yea-theme' ), 'manage_options', 'yea-notion-forms', 'yea_notion_forms_screen' );
}
add_action( 'admin_menu', 'yea_notion_forms_menu' );

/**
 * Settings screen.
 *
 * @return void
 */
function yea_notion_forms_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$notice = '';
	if ( isset( $_POST['yea_notion_forms_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['yea_notion_forms_nonce'] ) ), 'yea_notion_forms' ) ) {
		update_option( 'yea_notion_forms_db', sanitize_text_field( wp_unslash( $_POST['yea_notion_forms_db'] ?? '' ) ), false );
		update_option( 'yea_notion_forms_off', empty( $_POST['yea_notion_forms_on'] ) ? 1 : 0, false );
		if ( ! empty( $_POST['yea_notion_forms_import'] ) ) {
			$r      = yea_notion_forms_import_wpforms( 50 );
			$notice = is_wp_error( $r )
				? '<div class="notice notice-error"><p>' . esc_html( $r->get_error_message() ) . '</p></div>'
				: '<div class="notice notice-' . ( $r['failed'] ? 'warning' : 'success' ) . '"><p>' . esc_html( sprintf( 'WPForms import: %1$d sent, %2$d failed, %3$d left. %4$s', $r['sent'], $r['failed'], $r['remaining'], implode( ' ', $r['errors'] ) ) ) . '</p></div>';
		} elseif ( ! empty( $_POST['yea_notion_forms_test'] ) ) {
			$result = yea_notion_forms_send(
				'Contact (test)',
				array(
					array( 'key' => 'your-name', 'label' => 'Name', 'value' => 'Test entry from yea.al', 'type' => 'text' ),
					array( 'key' => 'your-message', 'label' => 'Message', 'value' => 'If you can read this in Notion, website forms are connected.', 'type' => 'textarea' ),
				),
				home_url( '/' )
			);
			$notice = is_wp_error( $result ) ? '<div class="notice notice-error"><p>' . esc_html( $result->get_error_message() ) . '</p></div>' : '<div class="notice notice-success"><p>' . esc_html__( 'Test entry sent. Check Notion.', 'yea-theme' ) . '</p></div>';
		} else {
			$notice = '<div class="notice notice-success"><p>' . esc_html__( 'Saved.', 'yea-theme' ) . '</p></div>';
		}
	}
	$last = get_option( 'yea_notion_forms_last', array() );
	$key  = yea_notion_forms_key();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Forms to Notion', 'yea-theme' ); ?></h1>
		<?php echo $notice; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above with esc_html. ?>
		<p><?php esc_html_e( 'Every Contact Form 7 form without its own Notion mapping, and every WPForms form, is copied into this Notion database.', 'yea-theme' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'yea_notion_forms', 'yea_notion_forms_nonce' ); ?>
			<table class="form-table" role="presentation">
				<tr><th scope="row"><?php esc_html_e( 'Send forms to Notion', 'yea-theme' ); ?></th><td><label><input type="checkbox" name="yea_notion_forms_on" value="1" <?php checked( ! get_option( 'yea_notion_forms_off' ) ); ?>> <?php esc_html_e( 'On', 'yea-theme' ); ?></label></td></tr>
				<tr><th scope="row"><label for="yea_notion_forms_db"><?php esc_html_e( 'Notion database ID', 'yea-theme' ); ?></label></th><td><input class="regular-text code" id="yea_notion_forms_db" name="yea_notion_forms_db" value="<?php echo esc_attr( yea_notion_forms_db() ); ?>"></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Notion key', 'yea-theme' ); ?></th><td><?php echo $key ? esc_html__( 'Found (from the CF7 for Notion add-on or wp-config).', 'yea-theme' ) : esc_html__( 'Missing. Save it in Contact > Notion, or define YEA_NOTION_TOKEN in wp-config.php.', 'yea-theme' ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Last result', 'yea-theme' ); ?></th><td>
					<?php
					if ( empty( $last ) ) {
						esc_html_e( 'Nothing sent yet.', 'yea-theme' );
					} else {
						echo esc_html( ( $last['ok'] ? 'OK' : 'Failed' ) . ' · ' . wp_date( 'j M Y H:i', (int) $last['time'] ) . ' · ' . ( $last['form'] ?? '' ) . ( empty( $last['error'] ) ? '' : ' · ' . $last['error'] ) );
					}
					?>
				</td></tr>
			</table>
			<p class="submit">
				<button class="button button-primary" type="submit"><?php esc_html_e( 'Save', 'yea-theme' ); ?></button>
				<button class="button" type="submit" name="yea_notion_forms_test" value="1"><?php esc_html_e( 'Save and send a test entry', 'yea-theme' ); ?></button>
				<button class="button" type="submit" name="yea_notion_forms_import" value="1"><?php esc_html_e( 'Copy saved WPForms entries to Notion (50 at a time)', 'yea-theme' ); ?></button>
			</p>
		</form>
	</div>
	<?php
}
