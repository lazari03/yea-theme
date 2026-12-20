<?php
/**
 * Site texts and footer links that editors manage from the dashboard.
 *
 * Every visible string the theme prints on its own (footer, mega menu,
 * Academy call to action, programme catalogue) is read from here, so it can
 * be changed in Appearance > Customize > Site texts. Footer link columns and
 * legal links come from Appearance > Menus. Defaults keep the current wording,
 * and yea-i18n still translates the rendered output into sq/en/de.
 *
 * @package YEA_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Editable texts: key => [ section, label, default, control type ].
 *
 * @return array<string, array{0:string,1:string,2:string,3:string}>
 */
function yea_site_text_fields() {
	return array(
		// Footer.
		'yea_footer_blurb'          => array( 'yea_texts_footer', __( 'Short description under the logo', 'yea-theme' ), 'Young Entrepreneurs Albania — education, entrepreneurship, innovation and social responsibility.', 'textarea' ),
		'yea_footer_copyright'      => array( 'yea_texts_footer', __( 'Copyright line ({year} is replaced with the current year)', 'yea-theme' ), '© {year} Young Entrepreneurs Albania', 'text' ),
		'yea_footer_sectors'        => array( 'yea_texts_footer', __( 'Show programme sectors from the main menu', 'yea-theme' ), '1', 'checkbox' ),
		// Navigation.
		'yea_nav_panel_eyebrow'     => array( 'yea_texts_nav', __( 'Label at the top of the Projects dropdown', 'yea-theme' ), 'Explore our programmes', 'text' ),
		'yea_nav_academy_signed_in' => array( 'yea_texts_nav', __( 'Academy button text for signed-in students', 'yea-theme' ), 'My Academy', 'text' ),
		// Academy.
		'yea_catalogue_title'       => array( 'yea_texts_academy', __( 'Programme catalogue title', 'yea-theme' ), 'Programmes', 'text' ),
		'yea_catalogue_intro'       => array( 'yea_texts_academy', __( 'Programme catalogue intro', 'yea-theme' ), 'Browse what YEA! runs, then sign in or create an account to apply.', 'textarea' ),
		'yea_catalogue_all'         => array( 'yea_texts_academy', __( 'Filter button for all sectors', 'yea-theme' ), 'All', 'text' ),
		'yea_programme_cta_title'   => array( 'yea_texts_academy', __( 'Programme page box: title', 'yea-theme' ), 'Discover YEA! Academy', 'text' ),
		'yea_programme_cta_text'    => array( 'yea_texts_academy', __( 'Programme page box: text', 'yea-theme' ), 'Explore programmes and sign in to your account. Online course enrolment will be introduced in a future release.', 'textarea' ),
		'yea_programme_cta_button'  => array( 'yea_texts_academy', __( 'Programme page box: button', 'yea-theme' ), 'Academy Login', 'text' ),
		'yea_programme_cta_show'    => array( 'yea_texts_academy', __( 'Show the Academy box at the end of programme pages', 'yea-theme' ), '1', 'checkbox' ),
	);
}

/**
 * Read an editable text, falling back to its default.
 *
 * @param string $key Theme mod key from yea_site_text_fields().
 * @return string
 */
function yea_text( $key ) {
	$fields  = yea_site_text_fields();
	$default = isset( $fields[ $key ] ) ? $fields[ $key ][2] : '';
	$value   = get_theme_mod( $key, $default );
	$value   = is_string( $value ) ? trim( $value ) : (string) $value;
	if ( 'yea_footer_copyright' === $key ) {
		$value = str_replace( '{year}', wp_date( 'Y' ), $value );
	}
	return $value;
}

/**
 * Whether an on/off setting is on.
 *
 * @param string $key Theme mod key.
 * @return bool
 */
function yea_text_enabled( $key ) {
	return (bool) yea_text( $key );
}

add_action(
	'customize_register',
	static function ( $wp_customize ) {
		$wp_customize->add_panel(
			'yea_texts',
			array(
				'title'       => __( 'Site texts', 'yea-theme' ),
				'priority'    => 31,
				'description' => __( 'Wording the theme shows outside page content. Write it in English; translate it in Settings › YEA Languages. Footer links are edited in Appearance › Menus (Footer columns and Legal links).', 'yea-theme' ),
			)
		);
		$sections = array(
			'yea_texts_footer'  => __( 'Footer', 'yea-theme' ),
			'yea_texts_nav'     => __( 'Navigation', 'yea-theme' ),
			'yea_texts_academy' => __( 'Academy', 'yea-theme' ),
		);
		foreach ( $sections as $id => $title ) {
			$wp_customize->add_section( $id, array( 'title' => $title, 'panel' => 'yea_texts' ) );
		}
		foreach ( yea_site_text_fields() as $key => $field ) {
			list( $section, $label, $default, $type ) = $field;
			$wp_customize->add_setting(
				$key,
				array(
					'default'           => $default,
					'transport'         => 'refresh',
					'sanitize_callback' => 'checkbox' === $type ? 'yea_sanitize_checkbox' : ( 'textarea' === $type ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
				)
			);
			$wp_customize->add_control(
				$key,
				array(
					'label'   => $label,
					'section' => $section,
					'type'    => $type,
				)
			);
		}
	},
	20
);

/**
 * Footer menu locations: link columns and the legal row.
 */
add_action(
	'after_setup_theme',
	static function () {
		register_nav_menus(
			array(
				'footer' => __( 'Footer columns (top level = column heading)', 'yea-theme' ),
				'legal'  => __( 'Legal links (footer bottom row)', 'yea-theme' ),
			)
		);
	},
	20
);

/**
 * Menu items assigned to a location, grouped by parent ID.
 *
 * @param string $location Menu location.
 * @return array<int, array<int, WP_Post>>
 */
function yea_menu_tree( $location ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return array();
	}
	$items = wp_get_nav_menu_items( (int) $locations[ $location ] );
	if ( ! $items || is_wp_error( $items ) ) {
		return array();
	}
	$tree = array();
	foreach ( $items as $item ) {
		if ( 'publish' === $item->post_status && empty( $item->_invalid ) ) {
			$tree[ (int) $item->menu_item_parent ][] = $item;
		}
	}
	return $tree;
}

/**
 * One menu link.
 *
 * @param WP_Post $item Menu item.
 * @return string
 */
function yea_menu_item_link( $item ) {
	$target = '_blank' === $item->target ? ' target="_blank" rel="noopener noreferrer"' : '';
	$label  = html_entity_decode( wp_strip_all_tags( $item->title ), ENT_QUOTES, get_bloginfo( 'charset' ) ?: 'UTF-8' );
	return '<a href="' . esc_url( $item->url ) . '"' . $target . '>' . esc_html( $label ) . '</a>';
}

/**
 * Footer link columns from the "footer" menu location, or the theme defaults
 * until a menu is assigned.
 *
 * @return string
 */
function yea_footer_columns_markup() {
	$tree = yea_menu_tree( 'footer' );
	$html = '';
	if ( ! empty( $tree[0] ) ) {
		foreach ( $tree[0] as $heading ) {
			$links = '';
			foreach ( $tree[ (int) $heading->ID ] ?? array() as $child ) {
				$links .= '<li>' . yea_menu_item_link( $child ) . '</li>';
			}
			$title = '#' === $heading->url || '' === $heading->url
				? esc_html( wp_strip_all_tags( $heading->title ) )
				: yea_menu_item_link( $heading );
			$html .= '<section class="yea-directory-group"><h3>' . $title . '</h3>' . ( $links ? '<ul>' . $links . '</ul>' : '' ) . '</section>';
		}
		return $html;
	}
	foreach ( yea_footer_default_columns() as $heading => $links ) {
		$items = '';
		foreach ( $links as $slug => $label ) {
			$url = yea_academy_page_url( $slug );
			if ( $url ) {
				$items .= '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
			}
		}
		if ( $items ) {
			$html .= '<section class="yea-directory-group"><h3>' . esc_html( $heading ) . '</h3><ul>' . $items . '</ul></section>';
		}
	}
	return $html;
}

/**
 * Legal links from the "legal" menu location, or the theme defaults.
 *
 * @return string
 */
function yea_footer_legal_markup() {
	$tree = yea_menu_tree( 'legal' );
	$html = '';
	if ( ! empty( $tree[0] ) ) {
		foreach ( $tree[0] as $item ) {
			$html .= yea_menu_item_link( $item );
		}
		return $html;
	}
	foreach ( yea_footer_default_legal() as $slug => $label ) {
		$url = yea_academy_page_url( $slug );
		if ( $url ) {
			$html .= '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
		}
	}
	return $html;
}

/**
 * Fallback columns, used only until a Footer columns menu is assigned.
 *
 * @return array<string, array<string, string>>
 */
function yea_footer_default_columns() {
	return array(
		__( 'Organisation', 'yea-theme' ) => array( 'about' => __( 'About YEA!', 'yea-theme' ), 'team' => __( 'Our team', 'yea-theme' ), 'contact-2' => __( 'Contact', 'yea-theme' ) ),
		__( 'Academy', 'yea-theme' )      => array( 'academy' => __( 'Academy Login', 'yea-theme' ), 'projects' => __( 'All programmes', 'yea-theme' ), 'yea-certificate-validator' => __( 'Certificate validator', 'yea-theme' ) ),
		__( 'Resources', 'yea-theme' )    => array( 'blog' => __( 'Blog', 'yea-theme' ), 'latest-news' => __( 'Latest news', 'yea-theme' ), 'learning-resources' => __( 'Learning resources', 'yea-theme' ) ),
	);
}

/**
 * Fallback legal links, used only until a Legal links menu is assigned.
 *
 * @return array<string, string>
 */
function yea_footer_default_legal() {
	return array(
		'privacy-policy'       => __( 'Privacy Policy', 'yea-theme' ),
		'terms-and-conditions' => __( 'Terms & Conditions', 'yea-theme' ),
		'cookie-policy'        => __( 'Cookie Policy', 'yea-theme' ),
	);
}

/**
 * Sector description for the Projects dropdown: the menu item's Description
 * field (Appearance › Menus › Screen Options › Description), else the default.
 *
 * @param WP_Post $item Menu item.
 * @return string
 */
function yea_sector_description( $item ) {
	$own = trim( (string) $item->description );
	if ( '' !== $own ) {
		return $own;
	}
	$slug     = 'post_type' === $item->type ? get_post_field( 'post_name', $item->object_id ) : '';
	$defaults = array(
		'yea-after-school'      => __( 'Academic support and peer learning.', 'yea-theme' ),
		'yea-tech'              => __( 'Coding, technology and innovation.', 'yea-theme' ),
		'yea-entrepreneurship'  => __( 'Business ideas, skills and opportunities.', 'yea-theme' ),
		'yea-social-activities' => __( 'Community support and social impact.', 'yea-theme' ),
		'yea-international'     => __( 'Youth mobility and cooperation.', 'yea-theme' ),
		'yea-voices'            => __( 'Ideas, conversations and public dialogue.', 'yea-theme' ),
	);
	return $defaults[ $slug ] ?? '';
}
