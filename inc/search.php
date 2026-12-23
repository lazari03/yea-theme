<?php
/**
 * Site search: one index per language for the header overlay (js/search.js)
 * and the /?s= results page.
 *
 * WordPress only searches stored content, so it cannot find translated text.
 * This index holds published pages and posts in the visitor's language, plus the
 * documents and guides of the YEA! Wiki. Authors, attachments and other post
 * types are never included.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const YEA_SEARCH_LANGS    = array( 'sq', 'en', 'de' );
const YEA_SEARCH_WIKI     = 'https://yea-codecademy.github.io/dev.yea.al/search.json';
const YEA_SEARCH_BODY_MAX = 2000;

function yea_search_lang() {
	return class_exists( 'YEA_JSON_Languages' ) ? YEA_JSON_Languages::lang() : 'sq';
}

function yea_search_t( $text, $lang ) {
	return class_exists( 'YEA_JSON_Languages' ) ? YEA_JSON_Languages::t( $text, array(), $lang ) : $text;
}

function yea_search_plain( $text ) {
	$text = html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return trim( preg_replace( '/\s+/u', ' ', $text ) );
}

/**
 * The visible text nodes of a post, split the way the translation catalogue keys them.
 */
function yea_search_text_nodes( $content ) {
	$html = preg_replace( array( '/<!--.*?-->/s', '~<(script|style|form|svg|textarea|noscript)\b.*?</\1>~is' ), ' ', (string) $content );
	$html = preg_replace( '~\[/?[a-z][\w-]*(?:\s[^\]]*)?\]~i', ' ', strip_shortcodes( $html ) );
	$nodes = array();
	foreach ( preg_split( '/<[^>]+>/', wptexturize( $html ) ) as $node ) {
		$node = yea_search_plain( $node );
		if ( preg_match( '/\p{L}/u', $node ) ) {
			$nodes[] = $node;
		}
	}
	return $nodes;
}

/**
 * Whether a published page or post belongs in the search.
 */
function yea_search_is_included( $post ) {
	$excluded = apply_filters( 'yea_search_excluded_slugs', array(
		'changemaker',                         // Placeholder text from the first site.
		'youthstart-jury-document-submission', // Internal form.
		'terms-and-agreement',                 // Replaced by terms-and-conditions.
		'yea-code-week-closed',
		'business-plan',                       // Only says that the old form is closed.
	) );
	return 'publish' === $post->post_status
		&& '' === $post->post_password
		&& (int) get_option( 'page_on_front' ) !== (int) $post->ID
		&& ! in_array( $post->post_name, $excluded, true )
		&& '1' !== (string) get_post_meta( $post->ID, '_yoast_wpseo_meta-robots-noindex', true );
}

/**
 * Words people use for the main pages that do not appear in the titles.
 * These pages also rank above old pages and reports with similar titles.
 */
function yea_search_keywords() {
	return apply_filters( 'yea_search_keywords', array(
		'hacktober-fest'               => 'hackathon hakathon AI KI challenge sfida',
		'awards'                       => 'awards competition konkurs konkursi Wettbewerb idea ide pitch',
		'register-to-yea-award-2025'   => 'register registration regjistrim regjistrimi anmelden Anmeldung team ekip',
		'upload-project'               => 'upload submit ngarko dorezo dorezim hochladen einreichen',
		'yea-after-school'             => 'afterschool tutoring lessons mesime kurse Nachhilfe',
		'yea-afterschool-registration' => 'afterschool register registration regjistrim regjistrimi anmelden Anmeldung',
		'yea-future-teacher'           => 'teacher tutor mesues Lehrer',
		'yea-tech'                     => 'coding programming programim Programmieren technology',
		'yea-code-week-2'              => 'codeweek coding programming programim Programmieren',
		'yea-scholarships'             => 'scholarship burse bursa Stipendium',
		'be-a-volunteer'               => 'volunteer volunteering vullnetar Freiwillige Ehrenamt',
		'opportunities'                => 'internship job jobs work praktike praktika pune Praktikum Arbeit',
		'ngo-partnerships'             => 'partner partnership partneritet bashkepunim Partnerschaft Kooperation',
		'cv-builder'                   => 'cv resume curriculum jeteshkrim Lebenslauf',
		'study-abroad'                 => 'university universitet Universitat UK studime Studium',
		'erasmusplus'                  => 'erasmus exchange exchanges shkembim shkembime Austausch',
		'learning-resources'           => 'templates materials modele materiale Vorlagen Materialien',
		'yea-certificate-validator'    => 'certificate verify certifikate certifikata verifiko Zertifikat prufen',
		'academy'                      => 'login account hyr hyrje llogari Konto anmelden courses kurse',
		'donate'                       => 'donate donation dhuro dhurim Spende spenden support',
		'contact-2'                    => 'contact email phone address kontakt telefon adresa Adresse',
		'team'                         => 'team staff stafi ekipi',
	) );
}

/**
 * Documents and guides from the wiki. Keeps the last good copy when GitHub is unreachable.
 */
function yea_search_wiki() {
	$cached = get_transient( 'yea_search_wiki' );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$response = wp_safe_remote_get( YEA_SEARCH_WIKI, array( 'timeout' => 5, 'limit_response_size' => 500000 ) );
	$data     = 200 === wp_remote_retrieve_response_code( $response ) ? json_decode( wp_remote_retrieve_body( $response ), true ) : null;
	if ( isset( $data['items'] ) && is_array( $data['items'] ) ) {
		update_option( 'yea_search_wiki_last', $data['items'], false );
		set_transient( 'yea_search_wiki', $data['items'], 6 * HOUR_IN_SECONDS );
		return $data['items'];
	}
	$last = get_option( 'yea_search_wiki_last', array() );
	$last = is_array( $last ) ? $last : array();
	set_transient( 'yea_search_wiki', $last, 10 * MINUTE_IN_SECONDS );
	return $last;
}

function yea_search_wiki_url( $url ) {
	$url = is_string( $url ) ? esc_url_raw( $url, array( 'https' ) ) : '';
	return preg_match( '~^https://(github\.com/YEA-Codecademy/|yea-codecademy\.github\.io/|dev\.yea\.al/)~', $url ) ? $url : '';
}

function yea_search_wiki_items( $lang ) {
	$items = array();
	foreach ( yea_search_wiki() as $row ) {
		$titles = array_filter( is_array( $row['title'] ?? null ) ? $row['title'] : array(), 'is_string' );
		$url    = yea_search_wiki_url( $row[ 'url_' . $lang ] ?? $row['url'] ?? '' );
		$title  = yea_search_plain( $titles[ $lang ] ?? $titles['en'] ?? '' );
		if ( '' === $url || '' === $title ) {
			continue;
		}
		$document = 'document' === ( $row['type'] ?? '' );
		$item     = array(
			'y' => $document ? 'doc' : 'wiki',
			't' => $title,
			'u' => $url,
			'k' => yea_search_plain( implode( ' ', array_diff( $titles, array( $title ) ) ) ),
			'q' => is_string( $row['keywords'] ?? null ) ? yea_search_plain( $row['keywords'] ) : '',
		);
		if ( $document ) {
			$item['m'] = array_map( 'yea_search_plain', array( $row['format'] ?? '', $row['lang'] ?? '', $row['size'] ?? '', $row['year'] ?? '' ) );
			$view      = yea_search_wiki_url( $row['view'] ?? '' );
			if ( $view ) {
				$item['v'] = $view;
			}
		}
		$items[] = $item;
	}
	return $items;
}

/**
 * Build the index of one language. Short keys keep the download small:
 * y type, t title, u URL, d date, x summary, b text, k title in the other languages,
 * q search words, w importance (1 in the menu, 2 main page), i post ID.
 */
function yea_search_build( $lang ) {
	$locations = get_nav_menu_locations();
	$in_menu   = array();
	foreach ( ! empty( $locations['primary'] ) ? ( wp_get_nav_menu_items( $locations['primary'] ) ?: array() ) : array() as $item ) {
		$in_menu[ (int) $item->object_id ] = true;
	}

	$keywords = yea_search_keywords();
	$items    = array();
	$seen     = array();
	$posts    = get_posts( array(
		'post_type'        => array( 'page', 'post' ),
		'post_status'      => 'publish',
		'numberposts'      => -1,
		'orderby'          => 'modified',
		'order'            => 'DESC',
		'suppress_filters' => true,
	) );
	// Pages first, so a page wins over a news post with the same text.
	usort( $posts, static function ( $a, $b ) { return strcmp( $a->post_type, $b->post_type ); } );
	foreach ( $posts as $post ) {
		if ( ! yea_search_is_included( $post ) ) {
			continue;
		}
		$source = yea_search_plain( wptexturize( $post->post_title ) );
		$raw    = trim( $post->post_title );
		$title  = yea_search_t( $source, $lang );
		if ( $title === $source ) {
			$title = yea_search_plain( yea_search_t( $raw, $lang ) );
		}
		$nodes = yea_search_text_nodes( $post->post_content );
		// Several old pages and posts were published twice. Keep the newest.
		$name = mb_strtolower( $title );
		$same = $name . '|' . mb_substr( implode( ' ', $nodes ), 0, 120 );
		if ( '' === $title || isset( $seen[ $post->post_type . ':' . $name ] ) || isset( $seen[ $same ] ) ) {
			continue;
		}
		$seen[ $post->post_type . ':' . $name ] = $seen[ $same ] = true;

		$nodes   = array_map( static function ( $node ) use ( $lang ) { return yea_search_t( $node, $lang ); }, $nodes );
		$summary = '';
		if ( '' !== $post->post_excerpt ) {
			$summary = yea_search_t( yea_search_plain( wptexturize( $post->post_excerpt ) ), $lang );
		}
		foreach ( '' === $summary ? $nodes : array() as $at => $node ) {
			if ( mb_strlen( $node ) > 60 ) {
				// Links and bold text split a sentence into several nodes.
				$summary = implode( ' ', array_slice( $nodes, $at, 6 ) );
				break;
			}
		}

		$others = array();
		foreach ( YEA_SEARCH_LANGS as $other ) {
			$others[] = yea_search_t( $source, $other );
		}
		$url  = get_permalink( $post );
		$item = array(
			'i' => (int) $post->ID,
			'y' => $post->post_type,
			't' => $title,
			'u' => class_exists( 'YEA_JSON_Languages' ) && YEA_JSON_Languages::active() ? YEA_JSON_Languages::url( $url, $lang ) : $url,
			'x' => wp_html_excerpt( $summary, 180, '…' ),
			'b' => mb_substr( implode( ' ', $nodes ), 0, YEA_SEARCH_BODY_MAX ),
			'k' => implode( ' ', array_diff( array_unique( array_merge( $others, array( $source ) ) ), array( $title ) ) ),
		);
		if ( 'post' === $post->post_type ) {
			$item['d'] = get_the_date( 'Y-m-d', $post );
		} elseif ( isset( $keywords[ $post->post_name ] ) ) {
			$item['w'] = 2;
			$item['q'] = $keywords[ $post->post_name ];
		} elseif ( isset( $in_menu[ $post->ID ] ) ) {
			$item['w'] = 1;
		}
		$items[] = $item;
	}
	return array_merge( $items, yea_search_wiki_items( $lang ) );
}

/**
 * The cached index. It is rebuilt when content, translations, the wiki or this file change.
 */
function yea_search_index( $lang ) {
	$lang    = in_array( $lang, YEA_SEARCH_LANGS, true ) ? $lang : 'sq';
	$uploads = wp_upload_dir( null, false );
	$stamps  = array( filemtime( __FILE__ ), get_option( 'yea_search_epoch', 0 ), md5( wp_json_encode( yea_search_wiki() ) ), get_option( 'yea_i18n_enabled', false ) );
	foreach ( YEA_SEARCH_LANGS as $code ) {
		$catalog  = $uploads['basedir'] . '/yea-i18n/' . $code . '.json';
		$stamps[] = is_file( $catalog ) ? filemtime( $catalog ) : 0;
	}
	$stamp  = md5( wp_json_encode( $stamps ) );
	$cached = get_transient( 'yea_search_' . $lang );
	if ( is_array( $cached ) && ( $cached['stamp'] ?? '' ) === $stamp ) {
		return $cached['items'];
	}
	$items = yea_search_build( $lang );
	set_transient( 'yea_search_' . $lang, array( 'stamp' => $stamp, 'items' => $items ), WEEK_IN_SECONDS );
	return $items;
}

function yea_search_touch( $post_id, $post = null ) {
	$post = $post instanceof WP_Post ? $post : get_post( $post_id );
	if ( $post && in_array( $post->post_type, array( 'page', 'post' ), true ) && ! wp_is_post_revision( $post ) ) {
		update_option( 'yea_search_epoch', microtime( true ), false );
	}
}
add_action( 'save_post', 'yea_search_touch', 10, 2 );
add_action( 'deleted_post', 'yea_search_touch', 10, 2 );
add_action( 'wp_update_nav_menu', static function () { update_option( 'yea_search_epoch', microtime( true ), false ); } );

add_action( 'rest_api_init', static function () {
	register_rest_route( 'yea/v1', '/search-index', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true', // Public, published content only.
		'args'                => array( 'lang' => array( 'type' => 'string', 'enum' => YEA_SEARCH_LANGS, 'default' => 'sq' ) ),
		'callback'            => static function ( $request ) {
			$items = array_map( static function ( $item ) { unset( $item['i'] ); return $item; }, yea_search_index( $request['lang'] ) );
			$response = rest_ensure_response( array( 'items' => $items ) );
			$response->header( 'Cache-Control', 'public, max-age=600, stale-while-revalidate=86400' );
			return $response;
		},
	) );
} );

/**
 * Lower case without accents, so "Shkoder" finds "Shkodër".
 */
function yea_search_fold( $text ) {
	return trim( preg_replace( '/[^\p{L}\p{N}]+/u', ' ', mb_strtolower( remove_accents( (string) $text ) ) ) );
}

/**
 * IDs of the pages and posts that match every word, best match first.
 */
function yea_search_post_ids( $query, $lang ) {
	$words = array_filter( explode( ' ', yea_search_fold( $query ) ), 'strlen' );
	$found = array();
	foreach ( $words ? yea_search_index( $lang ) : array() as $item ) {
		if ( empty( $item['i'] ) ) {
			continue;
		}
		$title = ' ' . yea_search_fold( $item['t'] );
		$other = ' ' . yea_search_fold( $item['k'] );
		$text  = ' ' . yea_search_fold( $item['x'] . ' ' . $item['b'] );
		$extra = ' ' . yea_search_fold( $item['q'] ?? '' );
		$score = ( 'page' === $item['y'] ? 5 : 0 ) + 20 * ( $item['w'] ?? 0 );
		foreach ( $words as $word ) {
			// Also match other endings: Stipendium and Stipendien, bursa and bursat.
			$stem = strlen( $word ) > 5 ? substr( $word, 0, -2 ) : $word;
			if ( str_contains( $extra, ' ' . $word ) ) { $score += 100; }
			elseif ( str_contains( $title, ' ' . $word ) ) { $score += 80; }
			elseif ( str_contains( $other, ' ' . $word ) ) { $score += 55; }
			elseif ( str_contains( $title . $other . $extra, ' ' . $stem ) ) { $score += 45; }
			elseif ( str_contains( $text, ' ' . $word ) ) { $score += 18; }
			elseif ( str_contains( $text, ' ' . $stem ) ) { $score += 10; }
			else { continue 2; }
		}
		$found[ $item['i'] ] = $score;
	}
	arsort( $found );
	return array_keys( $found );
}

/**
 * The /?s= page uses the same index: pages and posts only, in every language.
 */
function yea_search_results_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() || $query->is_feed() ) {
		return;
	}
	$ids = yea_search_post_ids( (string) $query->get( 's' ), yea_search_lang() );
	$query->set( 'post_type', array( 'page', 'post' ) );
	$query->set( 'post__in', $ids ?: array( 0 ) );
	$query->set( 'orderby', 'post__in' );
	$query->set( 'ignore_sticky_posts', true );
}
add_action( 'pre_get_posts', 'yea_search_results_query' );

// The index already decided what matches, so skip the LIKE clause.
add_filter( 'posts_search', static function ( $sql, $query ) {
	return ! is_admin() && $query->is_main_query() && $query->is_search() && ! $query->is_feed() ? '' : $sql;
}, 10, 2 );

/**
 * Header button. It is a normal link to the results page until js/search.js takes over.
 */
function yea_search_button() {
	return '<a class="yea-search-open" href="' . esc_url( home_url( '/?s=' ) ) . '" aria-label="' . esc_attr__( 'Search', 'yea-theme' ) . '">'
		. '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/></svg></a>';
}

add_action( 'wp_enqueue_scripts', static function () {
	wp_enqueue_script( 'yea-search', yea_asset_url( 'js/search.js' ), array(), yea_asset_version( 'js/search.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script( 'yea-search', 'yeaSearch', array(
		'index' => esc_url_raw( rest_url( 'yea/v1/search-index' ) ),
		'home'  => esc_url_raw( home_url( '/' ) ),
	) );
} );
