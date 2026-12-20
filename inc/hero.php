<?php
/**
 * Homepage hero photo: chosen in Appearance > Customize > Homepage hero.
 *
 * The homepage content keeps its own hero image block (class `hero-card-lg`). When a
 * photo is chosen here, it replaces that block's image on output, so editors can swap
 * the hero photo without opening the block editor. Clearing the setting brings back
 * the image saved in the page.
 *
 * @package YEA_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Customizer section and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @return void
 */
function yea_hero_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'yea_homepage_hero',
		array(
			'title'       => __( 'Homepage hero', 'yea-theme' ),
			'priority'    => 30,
			'description' => __( 'The large photo on the right of the homepage hero. Use a wide, high-resolution photo (at least 1800px wide) with people in the lower half. Leave empty to use the image saved in the homepage content.', 'yea-theme' ),
		)
	);

	$wp_customize->add_setting(
		'yea_hero_image',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'yea_hero_image',
			array(
				'label'     => __( 'Hero photo', 'yea-theme' ),
				'section'   => 'yea_homepage_hero',
				'mime_type' => 'image',
			)
		)
	);

	$wp_customize->add_setting(
		'yea_hero_focus',
		array(
			'default'           => 'auto',
			'sanitize_callback' => 'yea_sanitize_hero_focus',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'yea_hero_focus',
		array(
			'label'       => __( 'Keep in view', 'yea-theme' ),
			'description' => __( 'Which part of the photo stays visible when it is cropped.', 'yea-theme' ),
			'section'     => 'yea_homepage_hero',
			'type'        => 'select',
			'choices'     => yea_hero_focus_choices(),
		)
	);
}
add_action( 'customize_register', 'yea_hero_customize_register' );

/**
 * Crop focus options mapped to CSS object-position values.
 *
 * @return array<string, string>
 */
function yea_hero_focus_choices() {
	return array(
		'auto'   => __( 'Automatic', 'yea-theme' ),
		'top'    => __( 'Top', 'yea-theme' ),
		'center' => __( 'Middle', 'yea-theme' ),
		'bottom' => __( 'Bottom', 'yea-theme' ),
	);
}

/**
 * Sanitize the focus choice.
 *
 * @param string $value Submitted value.
 * @return string
 */
function yea_sanitize_hero_focus( $value ) {
	return array_key_exists( $value, yea_hero_focus_choices() ) ? $value : 'auto';
}

/**
 * Swap the hero image block's photo for the one chosen in the Customizer.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 * @return string
 */
function yea_hero_replace_image( $block_content, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( false === strpos( $class, 'hero-card-lg' ) ) {
		return $block_content;
	}

	$attachment_id = absint( get_theme_mod( 'yea_hero_image', 0 ) );
	$focus         = yea_sanitize_hero_focus( get_theme_mod( 'yea_hero_focus', 'auto' ) );
	$positions     = array(
		'auto'   => '50% 70%',
		'top'    => '50% 15%',
		'center' => '50% 50%',
		'bottom' => '50% 85%',
	);

	if ( $attachment_id && wp_attachment_is_image( $attachment_id ) ) {
		$alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
		$img = wp_get_attachment_image(
			$attachment_id,
			'full',
			false,
			array(
				'class'         => 'yea-hero-photo',
				'alt'           => $alt ? $alt : '',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'decoding'      => 'async',
				'sizes'         => '(max-width: 960px) 100vw, 60vw',
				'style'         => 'object-position:' . $positions[ $focus ],
			)
		);
		if ( $img ) {
			$replaced = preg_replace( '/<img\b[^>]*>/i', $img, $block_content, 1 );
			return is_string( $replaced ) ? $replaced : $block_content;
		}
	}

	if ( 'auto' !== $focus ) {
		$replaced = preg_replace( '/<img\b/i', '<img style="object-position:' . esc_attr( $positions[ $focus ] ) . '"', $block_content, 1 );
		return is_string( $replaced ) ? $replaced : $block_content;
	}

	return $block_content;
}
add_filter( 'render_block_core/image', 'yea_hero_replace_image', 10, 2 );

/**
 * Light logo for dark backgrounds (the teal page heads and the footer).
 * Defaults to the bundled white-wordmark version of the YEA! logo; can be replaced
 * in Appearance > Customize > Site Identity.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @return void
 */
function yea_light_logo_customize_register( $wp_customize ) {
	$wp_customize->add_setting(
		'yea_logo_light',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'yea_logo_light',
			array(
				'label'       => __( 'Logo on dark backgrounds', 'yea-theme' ),
				'description' => __( 'Shown over the teal page header and in the footer. Leave empty to use the built-in light version of the YEA! logo.', 'yea-theme' ),
				'section'     => 'title_tagline',
				'mime_type'   => 'image',
				'priority'    => 9,
			)
		)
	);
}
add_action( 'customize_register', 'yea_light_logo_customize_register' );

/**
 * Add the light logo next to the regular one; CSS shows whichever fits the background.
 *
 * @param string $html Custom logo markup.
 * @return string
 */
function yea_add_light_logo( $html ) {
	if ( '' === $html || false !== strpos( $html, 'yea-logo-light' ) ) {
		return $html;
	}

	$attachment_id = absint( get_theme_mod( 'yea_logo_light', 0 ) );
	if ( $attachment_id && wp_attachment_is_image( $attachment_id ) ) {
		$light = wp_get_attachment_image(
			$attachment_id,
			'medium',
			false,
			array(
				'class'    => 'custom-logo yea-logo-light',
				'alt'      => '',
				'decoding' => 'async',
			)
		);
	} else {
		$light = sprintf(
			'<img class="custom-logo yea-logo-light" src="%s" width="640" height="254" alt="" decoding="async">',
			esc_url( get_theme_file_uri( 'assets/images/logo-light.webp' ) )
		);
	}

	$updated = preg_replace( '/(<\/a>)\s*$/', $light . '$1', $html, 1 );
	return is_string( $updated ) ? $updated : $html;
}
add_filter( 'get_custom_logo', 'yea_add_light_logo' );
