<?php
/**
 * Plugin Name: YEA JSON Languages
 * Description: Persistent JSON translations for Albanian, English and German, with an offline translation editor.
 * Version: 0.4.0
 * Requires PHP: 8.1
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
final class YEA_JSON_Languages {
    const LANGS = array( 'sq' => 'Shqip', 'en' => 'English', 'de' => 'Deutsch' );
    private static $catalogs = array();
    public static function init() {
        add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
        add_filter( 'rest_post_dispatch', array( __CLASS__, 'rest_messages' ), 30, 3 );
        add_filter( 'wpcf7_contact_form_properties', array( __CLASS__, 'form_properties' ), 30, 2 );
        add_action( 'admin_menu', function () { add_options_page( 'YEA Languages', 'YEA Languages', 'manage_options', 'yea-languages', array( __CLASS__, 'admin' ) ); } );
        wp_clear_scheduled_hook( 'yea_i18n_tick' );
        add_action( 'save_post', function ( $id ) { if ( ! wp_is_post_revision( $id ) && 'publish' === get_post_status( $id ) ) { update_option( 'yea_i18n_rescan', true, false ); } } );
        add_filter( 'query_vars', function ( $vars ) { $vars[] = 'yea_lang'; return $vars; } );
        add_filter( 'request', array( __CLASS__, 'front_page' ) );
        add_filter( 'redirect_canonical', array( __CLASS__, 'canonical' ), 10, 2 );
        add_filter( 'rewrite_rules_array', array( __CLASS__, 'rules' ) );
        add_action( 'template_redirect', array( __CLASS__, 'start' ), 0 );
        add_filter( 'language_attributes', function ( $attrs ) { return self::active() ? 'lang="' . esc_attr( self::lang() ) . '"' : $attrs; } );
        add_action( 'wp_head', array( __CLASS__, 'head' ), 2 );
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'client' ), 1 );

    }
    public static function request_language() {
        if ( ! defined( 'REST_REQUEST' ) || ! REST_REQUEST ) { return self::lang(); }
        $lang = sanitize_key( $_SERVER['HTTP_X_YEA_LANGUAGE'] ?? '' );
        if ( isset( self::LANGS[ $lang ] ) ) { return $lang; }
        $path = wp_parse_url( wp_get_referer() ?: '', PHP_URL_PATH );
        if ( is_string( $path ) && preg_match( '~/(sq|en|de)(/|$)~', $path, $match ) ) { return $match[1]; }
        return self::lang();
    }
    public static function rest_messages( $response, $server, $request ) {
        if ( ! self::active() || ! preg_match( '~^/(contact-form-7/|yea/v1/award-delivery/)~', $request->get_route() ) || ! ( $response instanceof WP_REST_Response ) ) { return $response; }
        $data = $response->get_data(); $lang = self::request_language();
        if ( isset( $data['message'] ) && is_string( $data['message'] ) ) { $data['message'] = self::t( $data['message'], array(), $lang ); }
        foreach ( $data['invalid_fields'] ?? array() as $i => $field ) { if ( isset( $field['message'] ) ) { $data['invalid_fields'][ $i ]['message'] = self::t( $field['message'], array(), $lang ); } }
        $response->set_data( $data ); return $response;
    }
    public static function form_properties( $properties, $form ) {
        if ( ! self::active() || is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST && current_user_can( 'manage_options' ) ) ) { return $properties; }
        $lang = self::request_language();
        // Translate templates before mail-tags are replaced with personal information.
        foreach ( array( 'subject', 'body' ) as $field ) { if ( ! empty( $properties['mail_2'][ $field ] ) ) { $properties['mail_2'][ $field ] = 'body' === $field && ! empty( $properties['mail_2']['use_html'] ) ? self::fragment( $properties['mail_2'][ $field ], $lang ) : self::t( $properties['mail_2'][ $field ], array(), $lang ); } }
        foreach ( $properties['messages'] ?? array() as $key => $message ) { $properties['messages'][ $key ] = self::t( $message, array(), $lang ); }
        return $properties;
    }
    public static function lang() {
        $lang = get_query_var( 'yea_lang', '' );
        if ( ! is_string( $lang ) ) { return 'sq'; }
        return isset( self::LANGS[ $lang ] ) ? $lang : 'sq';
    }
    public static function active() { return (bool) get_option( 'yea_i18n_enabled', false ); }
    public static function front_page( $query ) {
        // A language query variable alone prevents WordPress from selecting the static front page.
        if ( self::active() && isset( $query['yea_lang'] ) && is_string( $query['yea_lang'] ) && isset( self::LANGS[ $query['yea_lang'] ] )
            && ! array_filter( array_diff_key( $query, array( 'yea_lang' => true ) ) )
            && 'page' === get_option( 'show_on_front' ) && get_option( 'page_on_front' ) ) {
            $query['page_id'] = (int) get_option( 'page_on_front' );
        }
        return $query;
    }
    public static function canonical( $redirect, $requested ) {
        if ( ! $redirect || ! self::active() || ! get_query_var( 'yea_lang' ) ) { return $redirect; }
        $target = self::url( remove_query_arg( 'yea_lang', $redirect ), self::lang() );
        return $target === $requested ? false : $target;
    }
    public static function rules( $rules ) {
        $localized = array( '^(sq|en|de)/?$' => 'index.php?yea_lang=$matches[1]' );
        foreach ( $rules as $pattern => $target ) {
            if ( preg_match( '/wp-json|sitemap|robots/', $pattern ) ) { continue; }
            $target = preg_replace_callback( '/\$matches\[(\d+)\]/', function ( $m ) { return '$matches[' . ( (int) $m[1] + 1 ) . ']'; }, $target );
            $localized[ '^(sq|en|de)/' . ltrim( $pattern, '^' ) ] = $target . '&yea_lang=$matches[1]';
        }
        return $localized + $rules;
    }
    private static function file( $lang ) {
        if ( ! isset( self::LANGS[ $lang ] ) ) { throw new InvalidArgumentException( 'Invalid language' ); }
        $upload = wp_upload_dir();
        if ( ! empty( $upload['error'] ) ) { throw new RuntimeException( 'Uploads directory unavailable' ); }
        $dir = $upload['basedir'] . '/yea-i18n';
        if ( ! wp_mkdir_p( $dir ) ) { throw new RuntimeException( 'Cannot create translation directory' ); }
        return $dir . '/' . $lang . '.json';
    }
    public static function catalog( $lang ) {
        if ( ! isset( self::$catalogs[ $lang ] ) ) {
            $file = self::file( $lang );
            $data = is_file( $file ) ? json_decode( file_get_contents( $file ), true ) : array();
            $bundled = json_decode( file_get_contents( __DIR__ . '/locales/' . $lang . '.json' ), true );
            self::$catalogs[ $lang ] = array_replace( is_array( $bundled ) ? $bundled : array(), is_array( $data ) ? $data : array() );
        }
        return self::$catalogs[ $lang ];
    }
    private static function merge( $lang, $entries ) {
        $file = self::file( $lang );
        $lock = fopen( $file . '.lock', 'c' );
        if ( ! $lock || ! flock( $lock, LOCK_EX ) ) { throw new RuntimeException( 'Cannot lock catalog' ); }
        try {
            $data = is_file( $file ) ? json_decode( file_get_contents( $file ), true ) : array();
            if ( ! is_array( $data ) ) { throw new RuntimeException( 'Invalid existing JSON catalog' ); }
            foreach ( $entries as $key => $value ) { if ( '' === trim( $value ) ) { unset( $data[ $key ] ); } else { $data[ $key ] = $value; } }
            $tmp = tempnam( dirname( $file ), 'catalog-' );
            if ( false === file_put_contents( $tmp, wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) ) || ! rename( $tmp, $file ) ) { throw new RuntimeException( 'Cannot save catalog' ); }
            unset( self::$catalogs[ $lang ] );
        } finally { flock( $lock, LOCK_UN ); fclose( $lock ); }
    }
    public static function key( $text ) { return hash( 'sha256', trim( preg_replace( '/\s+/u', ' ', $text ) ) ); }
    public static function t( $text, $vars = array(), $lang = null ) {
        $lang = $lang ?: self::lang();
        $catalog = self::catalog( $lang );
        $value = $catalog[ self::key( $text ) ] ?? $text;
        foreach ( $vars as $key => $replacement ) { $value = str_replace( '{{' . $key . '}}', (string) $replacement, $value ); }
        return $value;
    }
    public static function url( $url, $lang ) {
        if ( ! is_string( $url ) || '' === $url || ! preg_match( '~^(?:/|https?://)~i', $url ) ) { return $url; }
        $home = wp_parse_url( home_url( '/' ) );
        $parts = wp_parse_url( $url );
        if ( false === $parts || ( isset( $parts['host'] ) && strtolower( $parts['host'] ) !== strtolower( $home['host'] ) ) || preg_match( '~^(#|\?|[a-z][a-z0-9+.-]*:(?!//))~i', $url ) ) { return $url; }
        $base = rtrim( $home['path'] ?? '', '/' );
        $path = $parts['path'] ?? '/';
        if ( $base && strpos( $path, $base . '/' ) !== 0 ) { return $url; }
        $path = substr( $path, strlen( $base ) );
        if ( preg_match( '~/(wp-admin|wp-json|wp-content|wp-includes|wp-login\.php)(/|$)|\.[a-z0-9]{2,6}$~i', $path ) ) { return $url; }
        $path = preg_replace( '~^/(sq|en|de)(/|$)~', '/', $path );
        return home_url( '/' . $lang . '/' . ltrim( $path, '/' ) ) . ( isset( $parts['query'] ) ? '?' . $parts['query'] : '' ) . ( isset( $parts['fragment'] ) ? '#' . $parts['fragment'] : '' );
    }
    private static function dom( $html ) {
        if ( ! class_exists( 'DOMDocument' ) ) { throw new RuntimeException( 'PHP DOM extension is required' ); }
        $dom = new DOMDocument( '1.0', 'UTF-8' );
        $previous = libxml_use_internal_errors( true );
        $dom->loadHTML( '<?xml encoding="UTF-8">' . $html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING );
        libxml_clear_errors(); libxml_use_internal_errors( $previous );
        return $dom;
    }
    private static function nodes( $dom ) {
        $xpath = new DOMXPath( $dom );
        return $xpath->query( '//body//text()[normalize-space() and not(ancestor::script or ancestor::style or ancestor::textarea or ancestor::code or ancestor::pre or ancestor::svg or ancestor::*[@translate="no"] or ancestor::*[@id="wpadminbar"] or ancestor::*[contains(@class,"award-project-welcome") or contains(@class,"award-selected-files") or contains(@class,"award-receipt")])]' );
    }
    private static function sources( $html ) {
        $sources = array();
        $dom = self::dom( $html );
        foreach ( self::nodes( $dom ) as $node ) {
            $text = trim( preg_replace( '/\s+/u', ' ', $node->nodeValue ) );
            if ( preg_match( '/\p{L}/u', $text ) && strlen( $text ) <= 12000 ) { $sources[ self::key( $text ) ] = $text; }
        }
        foreach ( ( new DOMXPath( $dom ) )->query( '//*[@placeholder or @aria-label or @alt or @title or self::optgroup[@label]]' ) as $node ) {
            foreach ( array( 'placeholder', 'aria-label', 'alt', 'title', 'label' ) as $attr ) { $text = $node->getAttribute( $attr ); if ( $text ) { $sources[ self::key( $text ) ] = $text; } }
        }
        foreach ( ( new DOMXPath( $dom ) )->query( '//input[@type="submit" or @type="button" or @type="reset"][@value]' ) as $node ) { $text = $node->getAttribute( 'value' ); if ( $text ) { $sources[ self::key( $text ) ] = $text; } }
        return $sources;
    }
    private static function fragment( $html, $lang ) {
        $dom = self::dom( $html );
        foreach ( self::nodes( $dom ) as $node ) { $text = trim( preg_replace( '/\s+/u', ' ', $node->nodeValue ) ); $node->nodeValue = self::t( $text, array(), $lang ); }
        $body = $dom->getElementsByTagName( 'body' )->item( 0 ); $result = '';
        if ( $body ) { foreach ( $body->childNodes as $node ) { $result .= $dom->saveHTML( $node ); } }
        return $result;
    }
    // Match the text nodes that Gutenberg actually emits, including smart
    // punctuation and excerpts generated by WordPress for posts without one.
    public static function blog_sources( $post ) {
        $sources = array();
        foreach ( array( get_the_title( $post ), get_the_date( '', $post ) ) as $label ) {
            $sources += self::sources( '<p>' . $label . '</p>' );
        }
        $excerpt = get_the_excerpt( $post );
        $sources += self::sources( '<div>' . apply_filters( 'the_excerpt', $excerpt ) . '</div>' );
        foreach ( array( 'category', 'post_tag' ) as $taxonomy ) {
            $terms = get_the_terms( $post, $taxonomy );
            if ( ! is_array( $terms ) ) { continue; }
            foreach ( $terms as $term ) {
                $sources += self::sources( '<p>' . $term->name . '</p>' );
            }
        }
        return $sources;
    }
    // The Academy shortcode normally renders only the first page of cards.
    public static function course_sources( $course ) {
        if ( 'publish' !== $course->post_status || ! empty( $course->post_password ) ) { return array(); }
        $sources = self::sources( '<h2>' . $course->post_title . '</h2><p>' . $course->post_excerpt . '</p>' . $course->post_content );
        if ( ! shortcode_exists( 'yea_academy_portal' ) ) { return $sources; }

        // Only scan public course copy. Exclude account menus, forms and enrolment records.
        $original = $_GET;
        try {
            $_GET = array( 'yac' => 'details', 'course' => (string) $course->ID );
            $html = do_shortcode( '[yea_academy_portal]' );
        } finally {
            $_GET = $original;
        }
        if ( ! trim( $html ) ) { return $sources; }
        $dom = self::dom( $html );
        $xpath = new DOMXPath( $dom );
        foreach ( $xpath->query( '//form|//script|//nav|//*[@translate="no"]' ) as $node ) {
            $node->parentNode->removeChild( $node );
        }
        foreach ( $xpath->query( '//*[contains(concat(" ",normalize-space(@class)," ")," yac-detail-hero ") or contains(concat(" ",normalize-space(@class)," ")," yac-detail-text ")]' ) as $section ) {
            $sources += self::sources( $dom->saveHTML( $section ) );
        }
        return $sources;
    }
    public static function scan() {
        $sources = array();
        $previous_post = $GLOBALS['post'] ?? null;
        $ids = get_posts( array( 'post_type' => array( 'post', 'page' ), 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids' ) );
        foreach ( $ids as $id ) {
            $post = get_post( $id );
            $GLOBALS['post'] = $post; setup_postdata( $post );
            if ( 'post' === $post->post_type && empty( $post->post_password ) ) {
                $sources += self::blog_sources( $post );
            }
            $sources[ self::key( $post->post_title ) ] = $post->post_title;
            $sources += self::sources( apply_filters( 'the_content', $post->post_content ) );
            if ( $post->post_excerpt ) { $sources += self::sources( '<p>' . $post->post_excerpt . '</p>' ); }
        }
        $GLOBALS['post'] = $previous_post; if ( $previous_post ) { setup_postdata( $previous_post ); } else { wp_reset_postdata(); }
        foreach ( get_block_templates( array(), 'wp_template_part' ) as $part ) { $sources += self::sources( do_blocks( $part->content ) ); }
        foreach ( wp_get_nav_menus() as $menu ) { foreach ( wp_get_nav_menu_items( $menu->term_id ) ?: array() as $item ) { $sources[ self::key( $item->title ) ] = $item->title; } }
        foreach ( get_posts( array( 'post_type' => 'wpcf7_contact_form', 'post_status' => 'publish', 'numberposts' => -1 ) ) as $form_post ) {
            $messages = get_post_meta( $form_post->ID, '_messages', true );
            foreach ( is_array( $messages ) ? $messages : array() as $text ) { if ( is_string( $text ) ) { $sources[ self::key( $text ) ] = $text; } }
            $mail = get_post_meta( $form_post->ID, '_mail_2', true );
            foreach ( array( 'subject', 'body' ) as $field ) { if ( ! empty( $mail[ $field ] ) ) { if ( 'body' === $field && ! empty( $mail['use_html'] ) ) { $sources += self::sources( $mail[ $field ] ); } else { $sources[ self::key( $mail[ $field ] ) ] = $mail[ $field ]; } } }
        }
        $ui = json_decode( file_get_contents( __DIR__ . '/locales/source.json' ), true );
        foreach ( $ui as $text ) { $sources[ self::key( $text ) ] = $text; }
        if ( post_type_exists( 'yea_course' ) ) {
            $courses = get_posts( array( 'post_type' => 'yea_course', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'ID', 'order' => 'ASC' ) );
            foreach ( $courses as $course ) { $sources += self::course_sources( $course ); }
        }
        update_option( 'yea_i18n_sources', $sources, false );
        delete_option( 'yea_i18n_rescan' );
        return count( $sources );
    }
    // DB-IP Lite (CC BY 4.0), @ip-location-db/dbip-country 2.3.2026060120.
    // tests/build-country.py retains only AL, AT and DE as fixed-width hex ranges.
    public static function ip_language( $ip ) {
        $packed = is_string( $ip ) ? @inet_pton( $ip ) : false;
        if ( ! $packed ) { return 'en'; }
        if ( substr( $packed, 0, 12 ) === str_repeat( chr( 0 ), 10 ) . "\xff\xff" ) {
            $packed = substr( $packed, 12 );
        }
        $key = bin2hex( $packed );
        $width = strlen( $key );
        $size = 2 * $width + 3;
        $path = __DIR__ . ( 8 === $width ? '/country4.txt' : '/country6.txt' );
        if ( ! is_readable( $path ) ) { return 'en'; }
        $file = fopen( $path, 'rb' );
        if ( ! $file ) { return 'en'; }
        try {
            $low = 0;
            $high = intdiv( filesize( $path ), $size ) - 1;
            while ( $low <= $high ) {
                $mid = intdiv( $low + $high, 2 );
                if ( fseek( $file, $mid * $size ) ) { break; }
                $row = fread( $file, $size );
                if ( strlen( $row ) !== $size ) { break; }
                if ( strcmp( $key, substr( $row, 0, $width ) ) < 0 ) {
                    $high = $mid - 1;
                } elseif ( strcmp( $key, substr( $row, $width, $width ) ) > 0 ) {
                    $low = $mid + 1;
                } else {
                    $code = substr( $row, -3, 2 );
                    return isset( self::LANGS[ $code ] ) ? $code : 'en';
                }
            }
        } finally {
            fclose( $file );
        }
        return 'en';
    }

    public static function entry_url() {
        $uri = wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' );
        if ( ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true )
            || get_query_var( 'yea_lang' ) || isset( $_GET['yea_lang'] )
            || preg_match( '~^/(sq|de|en)(/|\?|$)~i', $uri )
            || is_404() || is_embed() || is_trackback() || is_customize_preview()
            || wp_is_json_request() || wp_doing_ajax() || isset( $_GET['_wpnonce'] )
            || isset( $_GET['rest_route'] ) || isset( $_GET['sitemap'] ) ) { return ''; }
        $lang = $_COOKIE['yea_language'] ?? '';
        if ( ! is_string( $lang ) || ! isset( self::LANGS[ $lang ] ) ) {
            $ip = is_callable( array( \Automattic\Jetpack\IP\Utils::class, 'get_ip' ) )
                ? \Automattic\Jetpack\IP\Utils::get_ip() : '';
            $lang = self::ip_language( $ip ?: ( $_SERVER['REMOTE_ADDR'] ?? '' ) );
        }
        $target = self::current_url( $lang );
        return $target === $uri ? '' : $target;
    }

    public static function start() {
        if ( ! self::active() || is_admin() || is_feed() || is_preview() || is_user_logged_in() && current_user_can( 'edit_posts' ) && isset( $_GET['elementor-preview'] ) ) { return; }
        $target = self::entry_url();
        if ( $target ) {
            nocache_headers();
            header( 'Cache-Control: private, no-store, max-age=0' );
            if ( wp_safe_redirect( $target, 302, 'YEA Languages' ) ) { exit; }
        }
        ob_start( array( __CLASS__, 'render' ) );
    }
    public static function render( $html ) {
        if ( stripos( $html, '<html' ) === false ) { return $html; }
        $dom = self::dom( $html ); $lang = self::lang();
        foreach ( self::nodes( $dom ) as $node ) {
            if ( $node->parentNode->nodeName === 'option' && ! $node->parentNode->hasAttribute( 'value' ) ) { $node->parentNode->setAttribute( 'value', $node->parentNode->textContent ); }
            $raw = $node->nodeValue; $text = trim( preg_replace( '/\s+/u', ' ', $raw ) );
            $node->nodeValue = preg_replace_callback( '/\S(?:.*\S)?/us', function () use ( $text, $lang ) { return self::t( $text, array(), $lang ); }, $raw, 1 );
        }
        $xpath = new DOMXPath( $dom );
        foreach ( $xpath->query( '//*[@placeholder or @aria-label or @alt or @title or self::optgroup[@label]]' ) as $node ) { foreach ( array( 'placeholder', 'aria-label', 'alt', 'title', 'label' ) as $attr ) { if ( $node->hasAttribute( $attr ) ) { $node->setAttribute( $attr, self::t( $node->getAttribute( $attr ), array(), $lang ) ); } } }
        foreach ( $xpath->query( '//a[@href and not(ancestor::*[@id="wpadminbar"])]' ) as $a ) { $a->setAttribute( 'href', self::url( $a->getAttribute( 'href' ), $lang ) ); }
        foreach ( $xpath->query( '//form[@method="get" or @method="GET"][@action]' ) as $form ) { $form->setAttribute( 'action', self::url( $form->getAttribute( 'action' ), $lang ) ); }
        foreach ( $xpath->query( '//title|//meta[@name="description" or @property="og:title" or @property="og:description"]' ) as $node ) { if ( $node->nodeName === 'title' ) { $title = self::t( $node->textContent );
            if ( $title === $node->textContent ) {
                $title = implode( '', array_map( static function ( $piece ) { return trim( $piece ) ? self::t( $piece ) : $piece; }, preg_split( '/( [–—|] )/u', $title, -1, PREG_SPLIT_DELIM_CAPTURE ) ) );
            }
            $node->textContent = $title; } else { $node->setAttribute( 'content', self::t( $node->getAttribute( 'content' ) ) ); } }
        foreach ( $xpath->query( '//link[@rel="canonical"]|//meta[@property="og:url"]' ) as $node ) { $attr = $node->nodeName === 'link' ? 'href' : 'content'; $node->setAttribute( $attr, self::url( $node->getAttribute( $attr ), $lang ) ); }
        foreach ( $xpath->query( '//*[@data-project-filter]' ) as $button ) { $button->setAttribute( 'data-project-filter-label', self::t( $button->getAttribute( 'data-project-filter' ) ) ); }
        foreach ( $xpath->query( '//*[@data-step-title]' ) as $step ) { $step->setAttribute( 'data-step-title', self::t( $step->getAttribute( 'data-step-title' ) ) ); }
        foreach ( $xpath->query( '//input[@type="submit" or @type="button" or @type="reset"][@value]' ) as $node ) { $node->setAttribute( 'value', self::t( $node->getAttribute( 'value' ) ) ); }
        $header = $xpath->query( '//header[@id="header"]|//header[.//nav]' )->item( 0 );
        if ( $header ) {
            $nav = $xpath->query( './/nav', $header )->item( 0 );
            $switcher = $dom->createElement( 'details' );
            $switcher->setAttribute( 'class', 'yea-language-switcher' );
            $switcher->setAttribute( 'translate', 'no' );
            $summary = $dom->createElement( 'summary', strtoupper( $lang ) );
            $labels = array( 'sq' => 'Zgjidh gjuhën', 'en' => 'Choose language', 'de' => 'Sprache wählen' );
            $summary->setAttribute( 'aria-label', $labels[ $lang ] . ' · ' . self::LANGS[ $lang ] );
            $switcher->appendChild( $summary );
            $links = $dom->createElement( 'div' );
            foreach ( self::LANGS as $code => $name ) {
                $a = $dom->createElement( 'a', $name );
                $a->setAttribute( 'href', self::current_url( $code ) );
                $a->setAttribute( 'hreflang', $code );
                $a->setAttribute( 'lang', $code );
                if ( $lang === $code ) { $a->setAttribute( 'aria-current', 'page' ); }
                $links->appendChild( $a );
            }
            $credit = $dom->createElement( 'a', 'DB-IP' );
            $credit->setAttribute( 'href', 'https://db-ip.com/' );
            $links->appendChild( $credit );
            $switcher->appendChild( $links );
            if ( $nav && str_contains( $nav->getAttribute( 'class' ), 'yea-sector-nav' ) ) {
                $nav->appendChild( $switcher );
            } elseif ( $nav ) {
                $nav->parentNode->insertBefore( $switcher, $nav );
            } else { $header->appendChild( $switcher ); }
        }
        return preg_replace( '/<\?xml[^>]*>/', '', $dom->saveHTML() );
    }
    public static function client() {
        if ( ! self::active() ) { return; }
        $sources = json_decode( file_get_contents( __DIR__ . '/locales/source.json' ), true );
        $strings = array();
        foreach ( $sources as $text ) { $strings[ $text ] = self::t( $text ); }
        wp_register_script( 'yea-json-i18n', plugins_url( 'client.js', __FILE__ ), array(), '0.4.0', false );
        wp_enqueue_script( 'yea-json-i18n' );
        wp_add_inline_script( 'yea-json-i18n', 'window.yeaTranslations=' . wp_json_encode( $strings, JSON_HEX_TAG | JSON_HEX_AMP ) . ';', 'before' );
    }
    private static function current_url( $lang ) {
        $uri = '/' . ltrim( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ), '/' );
        return self::url( remove_query_arg( 'yea_lang', $uri ), $lang );
    }
    public static function head() {
        if ( ! self::active() ) { return; }
        foreach ( self::LANGS as $code => $name ) { echo '<link rel="alternate" hreflang="' . esc_attr( $code ) . '" href="' . esc_url( self::current_url( $code ) ) . '">'; }
        wp_enqueue_style( 'yea-language-switcher', plugins_url( 'switcher.css', __FILE__ ), array(), '0.3.0' );
    }
    public static function status() {
        $sources = get_option( 'yea_i18n_sources', array() ); $counts = array();
        foreach ( self::LANGS as $lang => $name ) { $counts[ $lang ] = count( array_intersect_key( self::catalog( $lang ), $sources ) ); }
        return array(
            'jetpack_ip' => is_callable( array( \Automattic\Jetpack\IP\Utils::class, 'get_ip' ) ),
            'routing_checks' => array_map( array( __CLASS__, 'ip_language' ), array(
                'AL' => '17.118.208.0', 'AT' => '2.16.16.0', 'DE' => '1.178.10.255',
                'AL6' => '2001:470:181::', 'AT6' => '2001:470:26b::', 'DE6' => '2001:418:144d::', 'other' => '8.8.8.8',
            ) ),
            'enabled' => self::active(), 'sources' => count( $sources ), 'translated' => $counts, 'mode' => 'offline', 'needs_rescan' => (bool) get_option( 'yea_i18n_rescan', false ) );
    }
    public static function routes() {
        $permission = function () { return current_user_can( 'manage_options' ); };
        register_rest_route( 'yea-i18n/v1', '/status', array( 'methods' => 'GET', 'permission_callback' => $permission, 'callback' => array( __CLASS__, 'status' ) ) );
        register_rest_route( 'yea-i18n/v1', '/sources', array( 'methods' => 'GET', 'permission_callback' => $permission, 'callback' => function ( $request ) {
            $sources = get_option( 'yea_i18n_sources', array() );
            $page = max( 1, (int) $request->get_param( 'page' ) );
            $size = min( 100, max( 1, (int) ( $request->get_param( 'per_page' ) ?: 25 ) ) );
            $search = trim( (string) $request->get_param( 'search' ) );
            if ( $search ) { $sources = array_filter( $sources, function ( $text ) use ( $search ) { return false !== mb_stripos( $text, $search ); } ); }
            $total = count( $sources ); $rows = array();
            foreach ( array_slice( $sources, ( $page - 1 ) * $size, $size, true ) as $key => $source ) {
                $row = array( 'key' => $key, 'source' => $source );
                foreach ( self::LANGS as $lang => $label ) { $catalog = self::catalog( $lang ); $row[ $lang ] = $catalog[ $key ] ?? ''; }
                $rows[] = $row;
            }
            return array( 'total' => $total, 'page' => $page, 'pages' => (int) ceil( $total / $size ), 'rows' => $rows );
        } ) );
        foreach ( array( 'scan', 'enable', 'catalog' ) as $action ) {
            register_rest_route( 'yea-i18n/v1', '/' . $action, array( 'methods' => 'POST', 'permission_callback' => $permission, 'callback' => function ( $request ) use ( $action ) {
                if ( 'scan' === $action ) { $count = self::scan(); return array( 'sources' => $count ); }
                if ( 'enable' === $action ) {
                    $status = self::status();
                    if ( $request->get_param( 'enabled' ) && ( ! $status['sources'] || min( $status['translated'] ) < $status['sources'] ) ) { return new WP_Error( 'incomplete', 'Translate all indexed strings before enabling languages.', array( 'status' => 409 ) ); }
                    update_option( 'yea_i18n_enabled', (bool) $request->get_param( 'enabled' ), false ); flush_rewrite_rules(); return self::status();
                }
                $lang = $request->get_param( 'language' ); $entries = $request->get_param( 'entries' );
                if ( ! isset( self::LANGS[ $lang ] ) ) { return new WP_Error( 'invalid_language', 'Invalid language', array( 'status' => 400 ) ); }
                if ( null === $entries ) { return self::catalog( $lang ); }
                if ( ! is_array( $entries ) || count( $entries ) > 10000 ) { return new WP_Error( 'invalid_json', 'Invalid catalog', array( 'status' => 400 ) ); }
                foreach ( $entries as $key => $value ) { if ( ! preg_match( '/^[a-f0-9]{64}$/', $key ) || ! is_string( $value ) || strlen( $value ) > 72000 || strip_tags( $value ) !== $value ) { return new WP_Error( 'invalid_entry', 'Catalog must contain plain text entries with SHA256 keys.', array( 'status' => 400 ) ); } }
                self::merge( $lang, $entries ); return self::status();
            } ) );
        }
    }
    public static function admin() {
        if ( ! current_user_can( 'manage_options' ) ) { return; }
        echo '<div class="wrap"><h1>YEA Languages</h1><p>Albanian · English · German. Translations are saved as JSON in uploads/yea-i18n. No translation API or API key is used.</p><p>Scan public content, fill in the three translations below or import JSON, then enable languages. Rescan after publishing new content. Saved translations are kept.</p><pre id="yea-language-status"></pre>';
        foreach ( array( 'scan' => 'Scan content', 'enable' => 'Enable languages', 'disable' => 'Disable languages' ) as $action => $label ) { echo '<button class="button" data-yea-action="' . esc_attr( $action ) . '">' . esc_html( $label ) . '</button> '; }
        echo '<p>Export or import an editable JSON catalog:</p><select id="yea-language">';
        foreach ( self::LANGS as $code => $label ) { echo '<option value="' . esc_attr( $code ) . '">' . esc_html( $label ) . '</option>'; }
        echo '</select> <button class="button" data-yea-action="export">Export JSON</button> <input type="file" id="yea-import" accept="application/json,.json"><button class="button" data-yea-action="import">Import JSON</button><h2>Edit translations</h2><p>Use the same placeholders and mail-tags as the source. Empty inputs keep the source text.</p><input type="search" id="yea-search" placeholder="Search source text"><button class="button" id="yea-find">Search</button><p id="yea-page-info"></p><div id="yea-language-editor"></div><p><button class="button" id="yea-prev">Previous</button> <button class="button" id="yea-next">Next</button> <button class="button button-primary" id="yea-save">Save translations on this page</button></p></div>';
        wp_enqueue_script( 'yea-i18n-admin', plugins_url( 'admin.js', __FILE__ ), array(), '0.2.0', true );
        wp_add_inline_script( 'yea-i18n-admin', 'window.yeaLanguageAdmin=' . wp_json_encode( array( 'url' => rest_url( 'yea-i18n/v1/' ), 'nonce' => wp_create_nonce( 'wp_rest' ) ) ) . ';', 'before' );
    }
}
YEA_JSON_Languages::init();
function yea_i18n_t( $text, $vars = array(), $lang = null ) { return YEA_JSON_Languages::t( $text, $vars, $lang ?: ( defined( 'REST_REQUEST' ) && REST_REQUEST ? YEA_JSON_Languages::request_language() : null ) ); }
register_activation_hook( __FILE__, function () { flush_rewrite_rules(); } );
register_deactivation_hook( __FILE__, function () { wp_clear_scheduled_hook( 'yea_i18n_tick' ); delete_option( 'yea_i18n_lock' ); flush_rewrite_rules(); } );
