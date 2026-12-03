<?php
/**
 * YEA Theme Functions
 * Young Entrepreneurs Albania WordPress Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define theme version
define('YEA_VERSION', '1.3.74');

require_once get_template_directory() . '/inc/award-form-config.php';
require_once get_template_directory() . '/inc/award-delivery.php';

/**
 * Theme Setup
 */
function yea_theme_setup() {
    // Add theme support
    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('responsive-embeds');
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_editor_style(array('style.css', 'editor-style.css', 'assets/css/components/partner-logos.css', 'assets/css/components/navigation.css', 'assets/css/components/content.css', 'assets/css/components/project-directory.css', 'assets/css/components/forms.css', 'assets/css/components/award-portal.css'));
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('custom-header', array(
        'default-image' => '',
        'width'         => 1920,
        'height'        => 600,
        'flex-height'   => true,
        'flex-width'    => true,
    ));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary'   => __('Primary Menu', 'yea-theme'),
        'footer'    => __('Footer Menu', 'yea-theme'),
        'donors'    => __('Donors Menu', 'yea-theme'),
    ));
    
    // Load text domain
    load_theme_textdomain('yea-theme', get_template_directory() . '/languages');
}
add_action('after_setup_theme', 'yea_theme_setup');

/**
 * Enqueue Scripts and Styles
 */
function yea_enqueue_scripts() {
    // Google Fonts
    wp_enqueue_style('yea-google-fonts', 'https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap', array(), null);
    
    // Main stylesheet
    wp_enqueue_style('yea-style', get_stylesheet_uri(), array(), YEA_VERSION);
    
    wp_enqueue_style('yea-partner-logos', get_template_directory_uri() . '/assets/css/components/partner-logos.css', array('yea-style'), YEA_VERSION);
    wp_enqueue_style('yea-navigation', get_template_directory_uri() . '/assets/css/components/navigation.css', array('yea-style'), YEA_VERSION);

    wp_enqueue_style('yea-project-directory', get_template_directory_uri() . '/assets/css/components/project-directory.css', array('yea-style'), YEA_VERSION);
    if (is_page_template(array('page-project-directory', 'page-project-directory.html'))) {
        wp_enqueue_script('yea-project-directory', get_template_directory_uri() . '/js/project-directory.js', array(), YEA_VERSION, true);
    }
    wp_enqueue_style('yea-content', get_template_directory_uri() . '/assets/css/components/content.css', array('yea-style'), YEA_VERSION);
    wp_enqueue_style('yea-responsive', get_template_directory_uri() . '/assets/css/components/responsive.css', array('yea-navigation'), YEA_VERSION);
    wp_enqueue_style('yea-forms', get_template_directory_uri() . '/assets/css/components/forms.css', array('yea-style'), YEA_VERSION);

    if (is_page_template(array('page-award-portal', 'page-award-portal.html'))) {
        wp_enqueue_style('yea-award-portal', get_template_directory_uri() . '/assets/css/components/award-portal.css', array('yea-forms'), YEA_VERSION);
        wp_enqueue_script('yea-award-portal', get_template_directory_uri() . '/js/award-portal.js', array('yea-theme'), YEA_VERSION, true);
        wp_localize_script('yea-award-portal', 'yeaAward', array('deliveryRoot' => esc_url_raw(rest_url('yea/v1/award-delivery/'))));
    }

    // Theme scripts
    wp_enqueue_script('yea-editorial', get_template_directory_uri() . '/js/editorial.js', array(), YEA_VERSION, true);
    wp_enqueue_script('yea-theme', get_template_directory_uri() . '/js/theme.js', array(), YEA_VERSION, true);
    
    // Pass theme options to JavaScript
    wp_localize_script('yea-theme', 'yeaOptions', array(
        'openMenu' => __('Open menu', 'yea-theme'),
        'closeMenu' => __('Close menu', 'yea-theme'),
        'menuLabel' => __('Navigation', 'yea-theme'),
        'toggleSubmenu' => __('Toggle submenu:', 'yea-theme'),
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('yea_nonce'),
    ));
    
    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'yea_enqueue_scripts');

/**
 * Register Widget Areas
 */
function yea_widgets_init() {
    register_sidebar(array(
        'name'          => __('Footer Widget Area 1', 'yea-theme'),
        'id'            => 'footer-1',
        'description'   => __('Add widgets here to appear in footer column 1.', 'yea-theme'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer Widget Area 2', 'yea-theme'),
        'id'            => 'footer-2',
        'description'   => __('Add widgets here to appear in footer column 2.', 'yea-theme'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer Widget Area 3', 'yea-theme'),
        'id'            => 'footer-3',
        'description'   => __('Add widgets here to appear in footer column 3.', 'yea-theme'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer Widget Area 4', 'yea-theme'),
        'id'            => 'footer-4',
        'description'   => __('Add widgets here to appear in footer column 4.', 'yea-theme'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'yea_widgets_init');

/**
 * Sanitize checkbox values.
 *
 * @param mixed $checked Raw value.
 * @return bool
 */
function yea_sanitize_checkbox($checked) {
    return (bool) $checked;
}

/**
 * Register Customizer settings for theme-level options.
 *
 * Content still belongs in Gutenberg; these controls are for theme options only.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @return void
 */
function yea_customize_register($wp_customize) {
    $wp_customize->add_section(
        'yea_theme_options',
        array(
            'title'       => __('YEA Theme Options', 'yea-theme'),
            'priority'    => 35,
            'description' => __('Use Gutenberg for page content. Use these options for theme-wide presentation settings.', 'yea-theme'),
        )
    );

    $wp_customize->add_setting(
        'yea_show_brand_text',
        array(
            'default'           => true,
            'sanitize_callback' => 'yea_sanitize_checkbox',
            'transport'         => 'refresh',
        )
    );

    $wp_customize->add_control(
        'yea_show_brand_text',
        array(
            'label'   => __('Show logo text', 'yea-theme'),
            'section' => 'yea_theme_options',
            'type'    => 'checkbox',
        )
    );

    if (class_exists('WP_Customize_Color_Control')) {
        $wp_customize->add_setting(
            'yea_primary_color',
            array(
                'default'           => '#358c9d',
                'sanitize_callback' => 'sanitize_hex_color',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            new WP_Customize_Color_Control(
                $wp_customize,
                'yea_primary_color',
                array(
                    'label'   => __('Primary accent color', 'yea-theme'),
                    'section' => 'yea_theme_options',
                )
            )
        );
    }

    $wp_customize->add_section(
        'yea_header_buttons',
        array(
            'title'       => __('YEA Header Buttons', 'yea-theme'),
            'priority'    => 36,
            'description' => __('Control the header CTA button shown next to navigation.', 'yea-theme'),
        )
    );

    $wp_customize->add_setting(
        'yea_header_join_text',
        array(
            'default'           => __('Join YEA', 'yea-theme'),
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        )
    );

    $wp_customize->add_control(
        'yea_header_join_text',
        array(
            'label'   => __('Join button text', 'yea-theme'),
            'section' => 'yea_header_buttons',
            'type'    => 'text',
        )
    );

    $wp_customize->add_setting(
        'yea_header_join_url',
        array(
            'default'           => '#join',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        )
    );

    $wp_customize->add_control(
        'yea_header_join_url',
        array(
            'label'   => __('Join button link', 'yea-theme'),
            'section' => 'yea_header_buttons',
            'type'    => 'url',
        )
    );

    $wp_customize->add_section(
        'yea_footer_follow',
        array(
            'title'       => __('YEA Footer Follow', 'yea-theme'),
            'priority'    => 37,
            'description' => __('Only social links with a URL will be displayed in the footer.', 'yea-theme'),
        )
    );

    $wp_customize->add_section(
        'yea_footer_options',
        array(
            'title'       => __('YEA Footer', 'yea-theme'),
            'priority'    => 38,
            'description' => __('Control the footer closing text shown above the footer navigation.', 'yea-theme'),
        )
    );

    $wp_customize->add_setting(
        'yea_footer_text',
        array(
            'default'           => __('Built for community, trust, and visible impact.', 'yea-theme'),
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        )
    );

    $wp_customize->add_control(
        'yea_footer_text',
        array(
            'label'   => __('Footer closing text', 'yea-theme'),
            'section' => 'yea_footer_options',
            'type'    => 'text',
        )
    );

    $wp_customize->add_setting(
        'yea_footer_follow_title',
        array(
            'default'           => __('Follow', 'yea-theme'),
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        )
    );

    $wp_customize->add_control(
        'yea_footer_follow_title',
        array(
            'label'   => __('Follow title', 'yea-theme'),
            'section' => 'yea_footer_follow',
            'type'    => 'text',
        )
    );

    $wp_customize->add_setting(
        'yea_footer_follow_description',
        array(
            'default'           => __('Use this area for social links, newsletter signup, or donor contact information.', 'yea-theme'),
            'sanitize_callback' => 'sanitize_textarea_field',
            'transport'         => 'refresh',
        )
    );

    $wp_customize->add_control(
        'yea_footer_follow_description',
        array(
            'label'   => __('Follow description', 'yea-theme'),
            'section' => 'yea_footer_follow',
            'type'    => 'textarea',
        )
    );

    foreach (array(
        'instagram' => __('Instagram URL', 'yea-theme'),
        'facebook'  => __('Facebook URL', 'yea-theme'),
        'tiktok'    => __('TikTok URL', 'yea-theme'),
        'linkedin'  => __('LinkedIn URL', 'yea-theme'),
        'youtube'   => __('YouTube URL', 'yea-theme'),
    ) as $network => $label) {
        $wp_customize->add_setting(
            'yea_social_' . $network,
            array(
                'default'           => '',
                'sanitize_callback' => 'esc_url_raw',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            'yea_social_' . $network,
            array(
                'label'   => $label,
                'section' => 'yea_footer_follow',
                'type'    => 'url',
            )
        );
    }
}
add_action('customize_register', 'yea_customize_register');

/**
 * Check whether the Appearance menu already contains a submenu slug.
 *
 * @param string $slug Menu slug.
 * @return bool
 */
function yea_has_themes_submenu($slug) {
    global $submenu;

    if (empty($submenu['themes.php'])) {
        return false;
    }

    foreach ($submenu['themes.php'] as $item) {
        if (isset($item[2]) && $slug === $item[2]) {
            return true;
        }
    }

    return false;
}

/**
 * Ensure both the Customizer and the Theme Editor are visible under Appearance.
 */
function yea_add_theme_management_menus() {
    if (current_theme_supports('block-templates') && !yea_has_themes_submenu('site-editor.php')) {
        add_submenu_page(
            'themes.php',
            __('Theme Editor', 'yea-theme'),
            __('Theme Editor', 'yea-theme'),
            'edit_theme_options',
            'site-editor.php'
        );
    }

    if (!yea_has_themes_submenu('customize.php')) {
        add_submenu_page(
            'themes.php',
            __('Customizer', 'yea-theme'),
            __('Customizer', 'yea-theme'),
            'customize',
            'customize.php'
        );
    }
}
add_action('admin_menu', 'yea_add_theme_management_menus', 999);

/**
 * Build shared theme CSS variables.
 */
function yea_get_theme_css_variables($selector = ':root') {
    $primary_color = get_theme_mod('yea_primary_color', '#358c9d');
    $primary_color = sanitize_hex_color($primary_color) ?: '#358c9d';
    $brand_display = get_theme_mod('yea_show_brand_text', true) ? 'grid' : 'none';
    
    // Calculate darker and lighter variants
    $primary_dark = yea_adjust_brightness($primary_color, -30);
    $primary_light = yea_adjust_brightness($primary_color, 40);

    return sprintf(
        '%1$s { --primary: %2$s; --primary-dark: %3$s; --primary-light: %4$s; --brand-copy-display: %5$s; }',
        $selector,
        esc_attr($primary_color),
        esc_attr($primary_dark),
        esc_attr($primary_light),
        esc_attr($brand_display)
    );
}

/**
 * Output shared theme CSS variables.
 */
function yea_customizer_css() {
    ?>
    <style type="text/css">
        <?php echo yea_get_theme_css_variables(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
    </style>
    <?php
}
add_action('wp_head', 'yea_customizer_css');

/**
 * Load theme variables into the block editor.
 */
function yea_block_editor_assets() {
    wp_add_inline_style('wp-block-library', yea_get_theme_css_variables('.editor-styles-wrapper'));
}
add_action('enqueue_block_editor_assets', 'yea_block_editor_assets');

/**
 * Helper function to adjust color brightness
 */
function yea_adjust_brightness($hex, $steps) {
    $hex = ltrim($hex, '#');
    
    $r = max(0, min(255, hexdec(substr($hex, 0, 2)) + $steps));
    $g = max(0, min(255, hexdec(substr($hex, 2, 2)) + $steps));
    $b = max(0, min(255, hexdec(substr($hex, 4, 2)) + $steps));
    
    return sprintf('#%02x%02x%02x', $r, $g, $b);
}

/**
 * Custom excerpt length
 */
function yea_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'yea_excerpt_length');

/**
 * Custom excerpt more
 */
function yea_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'yea_excerpt_more');

/**
 * Add custom image sizes
 */
function yea_add_image_sizes() {
    add_image_size('yea-hero-lg', 800, 600, true);
    add_image_size('yea-hero-sm', 400, 300, true);
    add_image_size('yea-program', 600, 800, true);
    add_image_size('yea-community', 400, 400, true);
    add_image_size('yea-post-card', 600, 400, true);
}
add_action('after_setup_theme', 'yea_add_image_sizes');

/**
 * Add custom body classes
 */
function yea_body_classes($classes) {
    if (is_front_page()) {
        $classes[] = 'home-page';
    }
    
    if (is_singular()) {
        $classes[] = 'singular';
    }
    
    return $classes;
}
add_filter('body_class', 'yea_body_classes');

/**
 * Register block patterns
 */
function yea_register_block_patterns() {
    if (function_exists('register_block_pattern_category')) {
        register_block_pattern_category('yea', array(
            'label' => __('YEA Components', 'yea-theme'),
        ));

        register_block_pattern_category('yea-pages', array(
            'label' => __('YEA Page Starters', 'yea-theme'),
        ));
    }
}
add_action('init', 'yea_register_block_patterns');

/**
 * Register block styles used by YEA components.
 */
function yea_register_block_styles() {
    if (!function_exists('register_block_style')) {
        return;
    }

    register_block_style(
        'core/details',
        array(
            'name'  => 'yea-accordion',
            'label' => __('YEA Accordion', 'yea-theme'),
        )
    );

    register_block_style(
        'core/quote',
        array(
            'name'  => 'yea-testimonial',
            'label' => __('YEA Testimonial', 'yea-theme'),
        )
    );
}
add_action('init', 'yea_register_block_styles');

/**
 * Get registered pattern content by slug.
 *
 * @param string $slug Pattern slug.
 * @return string
 */
function yea_get_pattern_content($slug) {
    if (!class_exists('WP_Block_Patterns_Registry')) {
        return '';
    }

    $pattern = WP_Block_Patterns_Registry::get_instance()->get_registered($slug);

    return is_array($pattern) && !empty($pattern['content']) ? $pattern['content'] : '';
}

/**
 * Seed new pages with a starter pattern so the editor is never empty.
 *
 * @param string  $content Default content.
 * @param WP_Post $post    Current post object.
 * @return string
 */
function yea_default_page_content($content, $post) {
    if (!$post instanceof WP_Post || 'page' !== $post->post_type || '' !== trim($content)) {
        return $content;
    }

    $starter = yea_get_pattern_content('yea-theme/page-starter');

    return $starter ?: $content;
}
add_filter('default_content', 'yea_default_page_content', 10, 2);

/**
 * Move starter layouts into real page content so block templates stay editable.
 */
function yea_maybe_seed_editable_page_content() {
    if (!is_admin() || !current_user_can('edit_pages') || wp_doing_ajax()) {
        return;
    }

    $targets = array();

    $front_page_id = (int) get_option('page_on_front');
    if ($front_page_id > 0) {
        $targets[$front_page_id] = 'yea-theme/homepage-full';
    }

    $special_pages = get_posts(
        array(
            'post_type'      => 'page',
            'post_status'    => array('publish', 'draft', 'pending', 'private', 'future'),
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'meta_query'     => array(
                array(
                    'key'     => '_wp_page_template',
                    'value'   => array('page-builder', 'page-builder.html', 'page-contact', 'page-contact.html'),
                    'compare' => 'IN',
                ),
            ),
        )
    );

    foreach ($special_pages as $page_id) {
        $template_slug = (string) get_post_meta($page_id, '_wp_page_template', true);

        if (isset($targets[$page_id])) {
            continue;
        }

        if (in_array($template_slug, array('page-builder', 'page-builder.html'), true)) {
            $targets[$page_id] = 'yea-theme/page-starter';
            continue;
        }

        if (in_array($template_slug, array('page-contact', 'page-contact.html'), true)) {
            $targets[$page_id] = 'yea-theme/contact-details';
        }
    }

    foreach ($targets as $page_id => $pattern_slug) {
        $page = get_post($page_id);

        if (!$page instanceof WP_Post || 'page' !== $page->post_type) {
            continue;
        }

        $existing_content = trim((string) $page->post_content);
        $page_starter     = trim(yea_get_pattern_content('yea-theme/page-starter'));

        if ('' !== $existing_content) {
            $can_replace_generic_starter = '' !== $page_starter
                && $existing_content === $page_starter
                && 'yea-theme/page-starter' !== $pattern_slug;

            if (!$can_replace_generic_starter) {
                continue;
            }
        }

        $pattern_content = yea_get_pattern_content($pattern_slug);
        if ('' === $pattern_content) {
            continue;
        }

        wp_update_post(
            array(
                'ID'           => $page_id,
                'post_content' => $pattern_content,
            )
        );
    }
}
add_action('admin_init', 'yea_maybe_seed_editable_page_content');

/**
 * Build breadcrumb items for the current request.
 */
function yea_get_breadcrumb_items() {
    $items = array(
        array(
            'label' => __('Home', 'yea-theme'),
            'url'   => home_url('/'),
        ),
    );

    if (is_front_page()) {
        return $items;
    }

    if (is_home()) {
        $posts_page_id = (int) get_option('page_for_posts');

        if ($posts_page_id) {
            $items[] = array(
                'label' => get_the_title($posts_page_id),
                'url'   => '',
            );
        } else {
            $items[] = array(
                'label' => __('Blog', 'yea-theme'),
                'url'   => '',
            );
        }

        return $items;
    }

    if (is_singular('post')) {
        $posts_page_id = (int) get_option('page_for_posts');

        if ($posts_page_id) {
            $items[] = array(
                'label' => get_the_title($posts_page_id),
                'url'   => get_permalink($posts_page_id),
            );
        }

        $categories = get_the_category();
        if (!empty($categories)) {
            $primary_category = $categories[0];
            $ancestors        = array_reverse(get_ancestors($primary_category->term_id, 'category'));

            foreach ($ancestors as $ancestor_id) {
                $ancestor = get_term($ancestor_id, 'category');
                if ($ancestor && !is_wp_error($ancestor)) {
                    $items[] = array(
                        'label' => $ancestor->name,
                        'url'   => get_term_link($ancestor),
                    );
                }
            }

            $items[] = array(
                'label' => $primary_category->name,
                'url'   => get_term_link($primary_category),
            );
        }

        $items[] = array(
            'label' => get_the_title(),
            'url'   => '',
        );

        return $items;
    }

    if (is_page()) {
        global $post;

        if ($post instanceof WP_Post) {
            $ancestors = array_reverse(get_post_ancestors($post));

            foreach ($ancestors as $ancestor_id) {
                $items[] = array(
                    'label' => get_the_title($ancestor_id),
                    'url'   => get_permalink($ancestor_id),
                );
            }

            $items[] = array(
                'label' => get_the_title($post),
                'url'   => '',
            );
        }

        return $items;
    }

    if (is_category() || is_tag() || is_tax()) {
        $posts_page_id = (int) get_option('page_for_posts');
        if ($posts_page_id) {
            $items[] = array(
                'label' => get_the_title($posts_page_id),
                'url'   => get_permalink($posts_page_id),
            );
        }

        $term = get_queried_object();
        if ($term instanceof WP_Term) {
            $ancestors = array_reverse(get_ancestors($term->term_id, $term->taxonomy));

            foreach ($ancestors as $ancestor_id) {
                $ancestor = get_term($ancestor_id, $term->taxonomy);
                if ($ancestor && !is_wp_error($ancestor)) {
                    $items[] = array(
                        'label' => $ancestor->name,
                        'url'   => get_term_link($ancestor),
                    );
                }
            }

            $items[] = array(
                'label' => single_term_title('', false),
                'url'   => '',
            );
        }

        return $items;
    }

    if (is_search()) {
        $items[] = array(
            'label' => __('Search results', 'yea-theme'),
            'url'   => '',
        );

        return $items;
    }

    if (is_post_type_archive()) {
        $post_type_name = get_query_var('post_type');
        if (is_array($post_type_name)) {
            $post_type_name = reset($post_type_name);
        }

        $post_type = $post_type_name ? get_post_type_object($post_type_name) : null;

        if ($post_type) {
            $items[] = array(
                'label' => $post_type->labels->name,
                'url'   => '',
            );
        }

        return $items;
    }

    if (is_archive()) {
        $items[] = array(
            'label' => wp_strip_all_tags(get_the_archive_title()),
            'url'   => '',
        );

        return $items;
    }

    if (is_404()) {
        $items[] = array(
            'label' => __('Not found', 'yea-theme'),
            'url'   => '',
        );
    }

    return $items;
}

/**
 * Render breadcrumbs for templates and content.
 */
function yea_breadcrumbs_shortcode() {
    $items = array();

    // Keep the more specific destination when adjacent levels share a label
    // (for example, a Blog posts page followed by a Blog category).
    foreach (yea_get_breadcrumb_items() as $item) {
        $last_index = count($items) - 1;
        if ($last_index >= 0 && 0 === strcasecmp(
            trim(wp_strip_all_tags($items[$last_index]['label'])),
            trim(wp_strip_all_tags($item['label']))
        )) {
            $items[$last_index] = $item;
        } else {
            $items[] = $item;
        }
    }

    if (count($items) < 2) {
        return '';
    }

    $output = '<nav class="yea-breadcrumbs" aria-label="' . esc_attr__('Breadcrumb', 'yea-theme') . '"><ol class="breadcrumb-trail">';

    foreach ($items as $index => $item) {
        $is_last = ($index === count($items) - 1);
        $output .= '<li class="breadcrumb-item' . ($is_last ? ' is-current' : '') . '">';

        if (!$is_last && !empty($item['url'])) {
            $output .= '<a href="' . esc_url($item['url']) . '">' . esc_html($item['label']) . '</a>';
        } else {
            $output .= '<span>' . esc_html($item['label']) . '</span>';
        }

        $output .= '</li>';
    }

    $output .= '</ol></nav>';

    return $output;
}
add_shortcode('yea_breadcrumbs', 'yea_breadcrumbs_shortcode');

/** Resolve header fragments against the homepage; preserve configured URLs. */
function yea_resolve_header_url($url) {
    $url = trim((string) $url);
    return 0 === strpos($url, '#') ? home_url('/' . $url) : $url;
}

/**
 * Get header CTA button markup for desktop and mobile contexts.
 *
 * @param string $context Render context.
 * @return string
 */
function yea_get_header_ctas_markup($context = 'desktop') {
    $buttons = array(
        array(
            'text'  => trim((string) get_theme_mod('yea_header_join_text', __('Join YEA', 'yea-theme'))),
            'url'   => trim((string) get_theme_mod('yea_header_join_url', '#join')),
            'class' => '',
        ),
    );

    $items = '';

    foreach ($buttons as $button) {
        if ('' === $button['text'] || '' === $button['url']) {
            continue;
        }

        $button_class = 'wp-block-button';
        if ('' !== $button['class']) {
            $button_class .= ' ' . $button['class'];
        }

        $items .= sprintf(
            '<div class="%1$s"><a class="wp-block-button__link wp-element-button" href="%2$s">%3$s</a></div>',
            esc_attr($button_class),
            esc_url(yea_resolve_header_url($button['url'])),
            esc_html($button['text'])
        );
    }

    if ('' === $items) {
        return '';
    }

    $context_class = 'desktop';
    if ('mobile' === $context) {
        $context_class = 'mobile';
    }

    return sprintf(
        '<div class="wp-block-buttons header-actions header-actions--%1$s">%2$s</div>',
        esc_attr($context_class),
        $items
    );
}

/**
 * Render header CTA buttons from Customizer settings.
 *
 * @param array<string, string> $atts Shortcode attributes.
 * @return string
 */
function yea_header_ctas_shortcode($atts = array()) {
    $atts = shortcode_atts(
        array(
            'context' => 'desktop',
        ),
        $atts,
        'yea_header_ctas'
    );

    return yea_get_header_ctas_markup((string) $atts['context']);
}
add_shortcode('yea_header_ctas', 'yea_header_ctas_shortcode');

/**
 * Get configured footer social networks.
 *
 * @return array<string, array<string, string>>
 */
function yea_get_footer_social_networks() {
    return array(
        'instagram' => array(
            'label' => __('Instagram', 'yea-theme'),
            'mark'  => 'IG',
        ),
        'facebook' => array(
            'label' => __('Facebook', 'yea-theme'),
            'mark'  => 'FB',
        ),
        'tiktok' => array(
            'label' => __('TikTok', 'yea-theme'),
            'mark'  => 'TT',
        ),
        'linkedin' => array(
            'label' => __('LinkedIn', 'yea-theme'),
            'mark'  => 'IN',
        ),
        'youtube' => array(
            'label' => __('YouTube', 'yea-theme'),
            'mark'  => 'YT',
        ),
    );
}

/**
 * Render conditional footer follow links from Customizer settings.
 *
 * @return string
 */
function yea_footer_follow_shortcode() {
    $title       = trim((string) get_theme_mod('yea_footer_follow_title', __('Follow', 'yea-theme')));
    $description = trim((string) get_theme_mod('yea_footer_follow_description', __('Use this area for social links, newsletter signup, or donor contact information.', 'yea-theme')));
    $socials     = '';

    foreach (yea_get_footer_social_networks() as $network => $config) {
        $url = trim((string) get_theme_mod('yea_social_' . $network, ''));

        if ('' === $url) {
            continue;
        }

        $socials .= sprintf(
            '<li><a class="footer-social-link footer-social-link--%1$s" href="%2$s" target="_blank" rel="noopener noreferrer"><span class="footer-social-mark">%3$s</span><span class="footer-social-label">%4$s</span></a></li>',
            esc_attr($network),
            esc_url($url),
            esc_html($config['mark']),
            esc_html($config['label'])
        );
    }

    $output = '<div class="wp-block-group footer-widget footer-follow">';

    if ('' !== $title) {
        $output .= '<h4 class="wp-block-heading">' . esc_html($title) . '</h4>';
    }

    if ('' !== $description) {
        $output .= '<p>' . esc_html($description) . '</p>';
    }

    if ('' !== $socials) {
        $output .= '<ul class="footer-socials">' . $socials . '</ul>';
    }

    $output .= '</div>';

    return $output;
}
add_shortcode('yea_footer_follow', 'yea_footer_follow_shortcode');

/**
 * Determine whether a Query Loop belongs to the YEA blog feed component.
 */
function yea_is_limited_blog_query_block($attrs, $query_vars = array()) {
    if (!is_array($attrs)) {
        return false;
    }

    $class_name = isset($attrs['className']) ? (string) $attrs['className'] : '';
    $query = isset($attrs['query']) && is_array($attrs['query']) ? $attrs['query'] : array();
    $post_type = isset($query['postType']) ? $query['postType'] : 'post';

    if (!empty($query_vars['post_type'])) {
        $post_type = $query_vars['post_type'];
    }

    $is_post_query = 'post' === $post_type || (is_array($post_type) && in_array('post', $post_type, true));
    $is_legacy_homepage_blog_feed = is_front_page() && false !== strpos($class_name, 'archive-query');
    $is_yea_blog_query = false !== strpos($class_name, 'yea-blog-feed-query')
        || false !== strpos($class_name, 'yea-blog-page-query')
        || $is_legacy_homepage_blog_feed;

    if (!$is_post_query || !$is_yea_blog_query) {
        return false;
    }

    if (!empty($query['inherit'])) {
        return false;
    }

    return true;
}

/**
 * Get the desired post count for the YEA blog feed.
 *
 * The component stays dynamic: Gutenberg controls the count, while `6` remains
 * the safe default when no explicit perPage value is stored yet.
 */
function yea_get_blog_query_posts_per_page($attrs, $query_vars = array()) {
    $requested_per_page = 0;

    if (is_array($attrs) && isset($attrs['query']['perPage'])) {
        $requested_per_page = absint($attrs['query']['perPage']);
    } elseif (!empty($query_vars['posts_per_page'])) {
        $requested_per_page = absint($query_vars['posts_per_page']);
    }

    return $requested_per_page > 0 ? $requested_per_page : 6;
}

/**
 * Keep YEA blog query loops aligned with the saved Gutenberg post count.
 */
function yea_limit_blog_query_loops($parsed_block, $source_block, $parent_block) {
    if (!is_array($parsed_block) || empty($parsed_block['blockName']) || 'core/query' !== $parsed_block['blockName']) {
        return $parsed_block;
    }

    if (empty($parsed_block['attrs']['query']) || !is_array($parsed_block['attrs']['query'])) {
        return $parsed_block;
    }

    if (!yea_is_limited_blog_query_block($parsed_block['attrs'])) {
        return $parsed_block;
    }

    $parsed_block['attrs']['query']['perPage'] = yea_get_blog_query_posts_per_page($parsed_block['attrs']);

    return $parsed_block;
}
add_filter('render_block_data', 'yea_limit_blog_query_loops', 10, 3);

/**
 * Enforce the actual frontend query count for the YEA Blog Feed component.
 *
 * Some saved Query Loop instances can keep older attributes on the live site
 * even when the editor preview reflects the intended count. This filter makes
 * the real posts_per_page value match the saved Gutenberg setting.
 */
function yea_limit_blog_query_loop_vars($query_vars, $block, $page) {
    $parsed_block = array();

    if (is_object($block) && isset($block->parsed_block) && is_array($block->parsed_block)) {
        $parsed_block = $block->parsed_block;
    }

    $attrs = isset($parsed_block['attrs']) && is_array($parsed_block['attrs']) ? $parsed_block['attrs'] : array();
    if (!yea_is_limited_blog_query_block($attrs, $query_vars)) {
        return $query_vars;
    }

    $query_vars['posts_per_page'] = yea_get_blog_query_posts_per_page($attrs, $query_vars);
    $query_vars['nopaging'] = false;

    if (isset($query_vars['posts_per_archive_page'])) {
        $query_vars['posts_per_archive_page'] = $query_vars['posts_per_page'];
    }

    return $query_vars;
}
add_filter('query_loop_block_query_vars', 'yea_limit_blog_query_loop_vars', 20, 3);

/**
 * As a final safeguard, trim rendered YEA blog feed markup to the saved count.
 *
 * This handles installs where the Query Loop frontend render path still
 * outputs older saved results even after query vars are filtered.
 */
function yea_limit_rendered_blog_query_block($block_content, $block) {
    if (!is_string($block_content) || '' === $block_content) {
        return $block_content;
    }

    if (!is_array($block) || empty($block['blockName']) || 'core/query' !== $block['blockName']) {
        return $block_content;
    }

    $attrs = isset($block['attrs']) && is_array($block['attrs']) ? $block['attrs'] : array();

    if (!yea_is_limited_blog_query_block($attrs)) {
        return $block_content;
    }

    if (false === strpos($block_content, 'wp-block-post-template') || !class_exists('DOMDocument')) {
        return $block_content;
    }

    $limit = yea_get_blog_query_posts_per_page($attrs);

    $dom = new DOMDocument();
    $previous_state = libxml_use_internal_errors(true);
    $loaded = $dom->loadHTML(
        '<?xml encoding="utf-8" ?><div id="yea-query-root">' . $block_content . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );
    libxml_clear_errors();
    libxml_use_internal_errors($previous_state);

    if (!$loaded) {
        return $block_content;
    }

    $xpath = new DOMXPath($dom);
    $list_nodes = $xpath->query('//ul[contains(concat(" ", normalize-space(@class), " "), " wp-block-post-template ")]');

    if (!$list_nodes || 0 === $list_nodes->length) {
        return $block_content;
    }

    foreach ($list_nodes as $list_node) {
        $post_items = array();

        foreach ($list_node->childNodes as $child_node) {
            if (XML_ELEMENT_NODE === $child_node->nodeType && 'li' === strtolower($child_node->nodeName)) {
                $post_items[] = $child_node;
            }
        }

        if (count($post_items) <= $limit) {
            continue;
        }

        foreach (array_slice($post_items, $limit) as $extra_item) {
            $list_node->removeChild($extra_item);
        }
    }

    $root = $dom->getElementById('yea-query-root');

    if (!$root) {
        return $block_content;
    }

    $trimmed_html = '';

    foreach ($root->childNodes as $child) {
        $trimmed_html .= $dom->saveHTML($child);
    }

    return '' !== $trimmed_html ? $trimmed_html : $block_content;
}
add_filter('render_block', 'yea_limit_rendered_blog_query_block', 20, 2);

/**
 * Sync saved header template-part CTA markup with current Customizer settings.
 */
function yea_remove_header_donor_button($block_content, $block) {
    if (!is_string($block_content) || '' === $block_content) {
        return $block_content;
    }

    if (!is_array($block) || empty($block['blockName']) || 'core/template-part' !== $block['blockName']) {
        return $block_content;
    }

    $attrs = isset($block['attrs']) && is_array($block['attrs']) ? $block['attrs'] : array();
    if (empty($attrs['slug']) || 'header' !== $attrs['slug']) {
        return $block_content;
    }

    $cta_markup = yea_get_header_ctas_markup();

    if (false !== strpos($block_content, '[yea_header_ctas]')) {
        $block_content = preg_replace('/<p>\s*\[yea_header_ctas\]\s*<\/p>/i', $cta_markup, $block_content);
        $block_content = str_replace('[yea_header_ctas]', $cta_markup, $block_content);
    }

    if (false === strpos($block_content, 'header-actions') || !class_exists('DOMDocument')) {
        return $block_content;
    }

    $donor_text = trim((string) get_theme_mod('yea_header_donors_text', __('For Donors', 'yea-theme')));
    $donor_url = trim((string) get_theme_mod('yea_header_donors_url', '#transparency'));
    $join_text = trim((string) get_theme_mod('yea_header_join_text', __('Join YEA', 'yea-theme')));
    $join_url = yea_resolve_header_url(get_theme_mod('yea_header_join_url', '#join'));

    $dom = new DOMDocument();
    $previous_state = libxml_use_internal_errors(true);
    $loaded = $dom->loadHTML(
        '<?xml encoding="utf-8" ?><div id="yea-header-root">' . $block_content . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );
    libxml_clear_errors();
    libxml_use_internal_errors($previous_state);

    if (!$loaded) {
        return $block_content;
    }

    $xpath = new DOMXPath($dom);
    $button_links = $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " header-actions ")]//*[contains(concat(" ", normalize-space(@class), " "), " wp-block-button__link ")]');

    if ($button_links) {
        foreach ($button_links as $button_link) {
            $link_text = trim((string) $button_link->textContent);
            $href = trim((string) $button_link->getAttribute('href'));
            $matches_donor = ('' !== $donor_text && $link_text === $donor_text) || ('' !== $donor_url && $href === $donor_url);

            if (!$matches_donor) {
                continue;
            }

            $button_node = $button_link->parentNode;

            while ($button_node && XML_ELEMENT_NODE === $button_node->nodeType) {
                $class_attribute = '';

                if ($button_node->attributes instanceof DOMNamedNodeMap) {
                    $class_node = $button_node->attributes->getNamedItem('class');
                    if ($class_node) {
                        $class_attribute = (string) $class_node->nodeValue;
                    }
                }

                $class_name = ' ' . trim($class_attribute) . ' ';

                if (false !== strpos($class_name, ' wp-block-button ')) {
                    break;
                }

                $button_node = $button_node->parentNode;
            }

            if ($button_node && $button_node->parentNode) {
                $button_node->parentNode->removeChild($button_node);
            }
        }
    }

    $action_groups = $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " header-actions ")]');

    if ($action_groups) {
        foreach ($action_groups as $action_group) {
            $button_nodes = array();
            $button_query = $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " wp-block-button ")]', $action_group);

            if ($button_query) {
                foreach ($button_query as $button_node) {
                    $button_nodes[] = $button_node;
                }
            }

            if ('' === $join_text || '' === $join_url) {
                foreach ($button_nodes as $button_node) {
                    if ($button_node->parentNode) {
                        $button_node->parentNode->removeChild($button_node);
                    }
                }
                continue;
            }

            $primary_button = null;

            if (!empty($button_nodes)) {
                $primary_button = array_shift($button_nodes);
            }

            foreach ($button_nodes as $extra_button) {
                if ($extra_button->parentNode) {
                    $extra_button->parentNode->removeChild($extra_button);
                }
            }

            if (!$primary_button) {
                $primary_button = $dom->createElement('div');
                $primary_button->setAttribute('class', 'wp-block-button');
                $action_group->appendChild($primary_button);
            } else {
                $primary_button->setAttribute('class', 'wp-block-button');
            }

            $button_link = $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " wp-block-button__link ")]', $primary_button)->item(0);

            if (!$button_link) {
                $button_link = $dom->createElement('a');
                $button_link->setAttribute('class', 'wp-block-button__link wp-element-button');
                $primary_button->appendChild($button_link);
            }

            while ($button_link->firstChild) {
                $button_link->removeChild($button_link->firstChild);
            }

            $button_link->setAttribute('href', $join_url);
            $button_link->appendChild($dom->createTextNode($join_text));
        }
    }

    $root = $dom->getElementById('yea-header-root');

    if (!$root) {
        return $block_content;
    }

    $clean_html = '';

    foreach ($root->childNodes as $child) {
        $clean_html .= $dom->saveHTML($child);
    }

    return '' !== $clean_html ? $clean_html : $block_content;
}
add_filter('render_block', 'yea_remove_header_donor_button', 30, 2);

/**
 * Sync footer closing text with the Customizer value.
 */
function yea_sync_footer_text($block_content, $block) {
    if (!is_string($block_content) || '' === $block_content) {
        return $block_content;
    }

    if (!is_array($block) || empty($block['blockName']) || 'core/template-part' !== $block['blockName']) {
        return $block_content;
    }

    $attrs = isset($block['attrs']) && is_array($block['attrs']) ? $block['attrs'] : array();
    if (empty($attrs['slug']) || 'footer' !== $attrs['slug']) {
        return $block_content;
    }

    if (false === strpos($block_content, 'footer-inner') || !class_exists('DOMDocument')) {
        return $block_content;
    }

    $footer_text = trim((string) get_theme_mod('yea_footer_text', __('Built for community, trust, and visible impact.', 'yea-theme')));

    $dom = new DOMDocument();
    $previous_state = libxml_use_internal_errors(true);
    $loaded = $dom->loadHTML(
        '<?xml encoding="utf-8" ?><div id="yea-footer-root">' . $block_content . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );
    libxml_clear_errors();
    libxml_use_internal_errors($previous_state);

    if (!$loaded) {
        return $block_content;
    }

    $xpath = new DOMXPath($dom);
    $footer_inner = $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " footer-inner ")]')->item(0);

    if (!$footer_inner) {
        return $block_content;
    }

    $footer_paragraph = $xpath->query('.//p[1]', $footer_inner)->item(0);

    if (!$footer_paragraph) {
        $footer_paragraph = $dom->createElement('p');
        $footer_inner->insertBefore($footer_paragraph, $footer_inner->firstChild);
    }

    while ($footer_paragraph->firstChild) {
        $footer_paragraph->removeChild($footer_paragraph->firstChild);
    }

    $footer_paragraph->appendChild($dom->createTextNode($footer_text));

    $root = $dom->getElementById('yea-footer-root');

    if (!$root) {
        return $block_content;
    }

    $clean_html = '';

    foreach ($root->childNodes as $child) {
        $clean_html .= $dom->saveHTML($child);
    }

    return '' !== $clean_html ? $clean_html : $block_content;
}
add_filter('render_block', 'yea_sync_footer_text', 40, 2);

/**
 * Admin notice for required plugins (optional)
 */
function yea_admin_notice() {
    // Add any admin notices here if needed
}
add_action('admin_notices', 'yea_admin_notice');


/**
 * Remove old GeneratePress assets that conflict with this block theme.
 */
function yea_dequeue_conflicting_theme_assets() {
    $style_handles = array(
        'generate-blog-columns',
        'generate-sticky',
        'generate-offside',
        'gp-premium-icons',
        'generate-navigation-branding',
    );

    foreach ($style_handles as $handle) {
        wp_dequeue_style($handle);
        wp_deregister_style($handle);
    }

    $script_handles = array(
        'generate-offside',
        'generate-sticky',
    );

    foreach ($script_handles as $handle) {
        wp_dequeue_script($handle);
        wp_deregister_script($handle);
    }
}
add_action('wp_enqueue_scripts', 'yea_dequeue_conflicting_theme_assets', 100);

/**
 * Register a small reset screen for stale Site Editor overrides.
 */
function yea_register_reset_theme_page() {
    add_theme_page(
        __('YEA Reset', 'yea-theme'),
        __('YEA Reset', 'yea-theme'),
        'edit_theme_options',
        'yea-reset',
        'yea_render_reset_theme_page'
    );
}
add_action('admin_menu', 'yea_register_reset_theme_page');

/**
 * Render the reset page.
 */
function yea_render_reset_theme_page() {
    if (!current_user_can('edit_theme_options')) {
        return;
    }

    $reset_count = isset($_GET['yea_reset_count']) ? absint($_GET['yea_reset_count']) : 0;
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Reset YEA Site Editor Overrides', 'yea-theme'); ?></h1>
        <?php if (isset($_GET['yea_reset']) && '1' === $_GET['yea_reset']) : ?>
            <div class="notice notice-success is-dismissible">
                <p>
                    <?php
                    printf(
                        esc_html__('Removed %d saved template override(s). Header, footer, and templates now use the theme defaults again.', 'yea-theme'),
                        $reset_count
                    );
                    ?>
                </p>
            </div>
        <?php endif; ?>
        <p><?php esc_html_e('Use this if the site is still showing an old header, old navigation behavior, or stale block templates after updating the theme.', 'yea-theme'); ?></p>
        <p><?php esc_html_e('This removes saved Site Editor template and template-part overrides for the current theme. It does not delete pages, posts, menus, or Customizer settings.', 'yea-theme'); ?></p>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <?php wp_nonce_field('yea_reset_site_editor'); ?>
            <input type="hidden" name="action" value="yea_reset_site_editor" />
            <?php submit_button(__('Reset Saved Theme Overrides', 'yea-theme'), 'delete'); ?>
        </form>
    </div>
    <?php
}

/**
 * Delete saved block-template overrides for the current theme.
 */
function yea_handle_reset_site_editor() {
    if (!current_user_can('edit_theme_options')) {
        wp_die(esc_html__('You are not allowed to do that.', 'yea-theme'));
    }

    check_admin_referer('yea_reset_site_editor');

    $post_ids = get_posts(
        array(
            'post_type'      => array('wp_template', 'wp_template_part'),
            'post_status'    => 'any',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'tax_query'      => array(
                array(
                    'taxonomy' => 'wp_theme',
                    'field'    => 'slug',
                    'terms'    => get_stylesheet(),
                ),
            ),
        )
    );

    $deleted = 0;

    foreach ($post_ids as $post_id) {
        if (wp_delete_post($post_id, true)) {
            $deleted++;
        }
    }

    $redirect_url = add_query_arg(
        array(
            'page'            => 'yea-reset',
            'yea_reset'       => 1,
            'yea_reset_count' => $deleted,
        ),
        admin_url('themes.php')
    );

    wp_safe_redirect($redirect_url);
    exit;
}
add_action('admin_post_yea_reset_site_editor', 'yea_handle_reset_site_editor');


/**
 * Keep the Gutenberg header navigation in sync with the primary WordPress menu.
 *
 * Site Editor can save a separate wp_navigation post that otherwise diverges
 * from Appearance > Menus. Only the header's "nav" block is synchronized;
 * footer and other Navigation blocks remain independently editable.
 */
function yea_sync_header_navigation_from_primary_menu( $parsed_block ) {
    if ( ! is_array( $parsed_block ) || ( $parsed_block['blockName'] ?? '' ) !== 'core/navigation' ) {
        return $parsed_block;
    }

    $classes = $parsed_block['attrs']['className'] ?? '';
    if ( ! preg_match( '/(?:^|\s)nav(?:\s|$)/', $classes ) ) {
        return $parsed_block;
    }

    $locations = get_nav_menu_locations();
    $menu_id   = isset( $locations['primary'] ) ? (int) $locations['primary'] : 0;
    if ( ! $menu_id ) {
        return $parsed_block;
    }

    $items = wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'publish' ) );
    if ( empty( $items ) || is_wp_error( $items ) ) {
        return $parsed_block;
    }

    $by_parent = array();
    foreach ( $items as $item ) {
        if ( 'publish' !== $item->post_status ) {
            continue;
        }
        $by_parent[ (int) $item->menu_item_parent ][] = $item;
    }

    // Gutenberg Navigation uses its child blocks for both desktop and mobile.
    $build = static function ( $parent, $depth = 0 ) use ( &$build, $by_parent ) {
        if ( $depth > 5 || empty( $by_parent[ $parent ] ) ) {
            return array();
        }
        $result = array();
        foreach ( $by_parent[ $parent ] as $item ) {
            $children = $build( (int) $item->ID, $depth + 1 );
            $label    = html_entity_decode( wp_strip_all_tags( $item->title ), ENT_QUOTES, get_bloginfo( 'charset' ) ?: 'UTF-8' );
            $url      = esc_url_raw( $item->url );
            if ( '' === $label || '' === $url ) {
                continue;
            }
            $submenu  = ! empty( $children );
            $result[] = array(
                'blockName'    => $submenu ? 'core/navigation-submenu' : 'core/navigation-link',
                'attrs'        => array(
                    'label' => $label,
                    'url'   => $url,
                ),
                'innerBlocks'  => $children,
                'innerHTML'    => '',
                'innerContent' => array_fill( 0, count( $children ), null ),
            );
        }
        return $result;
    };

    $children = $build( 0 );
    if ( ! $children ) {
        return $parsed_block;
    }

    unset( $parsed_block['attrs']['ref'] );
    $parsed_block['innerBlocks']  = $children;
    $parsed_block['innerHTML']    = '';
    $parsed_block['innerContent'] = array_fill( 0, count( $children ), null );
    return $parsed_block;
}
add_filter( 'render_block_data', 'yea_sync_header_navigation_from_primary_menu', 20 );

require_once get_template_directory() . '/inc/i18n-installer.php';



/**
 * Render the primary menu as a wide, accessible sector directory.
 * Menu hierarchy and destinations remain editable in Appearance > Menus.
 */
function yea_render_sector_navigation($content, $block) {
    if (($block['blockName'] ?? '') !== 'core/navigation' ||
        !preg_match('/(?:^|\s)nav(?:\s|$)/', $block['attrs']['className'] ?? '')) {
        return $content;
    }
    $locations = get_nav_menu_locations();
    $items = !empty($locations['primary']) ? wp_get_nav_menu_items($locations['primary']) : array();
    if (!$items || is_wp_error($items)) {
        return $content;
    }
    $groups = array();
    foreach ($items as $item) {
        if ($item->post_status === 'publish') {
            $groups[(int) $item->menu_item_parent][] = $item;
        }
    }
    if (empty($groups[0])) {
        return $content;
    }
    $link = static function($item, $class = '') {
        $current = (int) $item->object_id === get_queried_object_id() && $item->type === 'post_type' && is_singular();
        if (is_front_page() && untrailingslashit($item->url) === untrailingslashit(home_url('/'))) {
            $current = true;
        }
        $target = $item->target === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : '';
        if ($class === 'yea-sector-mainlink' && $item->type === 'post_type' && get_post_field('post_name', $item->object_id) === 'academy') {
            $class .= ' yea-academy-cta';
        }
        return '<a class="' . esc_attr($class) . '" href="' . esc_url($item->url) . '"' . ($current ? ' aria-current="page"' : '') . $target . '>' . esc_html(html_entity_decode(wp_strip_all_tags($item->title), ENT_QUOTES, get_bloginfo('charset') ?: 'UTF-8')) . '</a>';
    };
    $desc = array(
        'yea-after-school' => __('Academic support and peer learning.', 'yea-theme'),
        'yea-tech' => __('Coding, technology and innovation.', 'yea-theme'),
        'yea-entrepreneurship' => __('Business ideas, skills and opportunities.', 'yea-theme'),
        'yea-social-activities' => __('Community support and social impact.', 'yea-theme'),
        'yea-international' => __('Youth mobility and cooperation.', 'yea-theme'),
        'yea-voices' => __('Ideas, conversations and public dialogue.', 'yea-theme'),
    );
    $uid = wp_unique_id('yea-sector-nav-');
    ob_start();
    ?>
    <nav class="yea-sector-nav" aria-label="<?php esc_attr_e('Primary navigation', 'yea-theme'); ?>">
        <button class="yea-sector-mobile" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr($uid); ?>" aria-label="<?php esc_attr_e('Toggle navigation', 'yea-theme'); ?>"><span></span><span></span><span></span></button>
        <ul class="yea-sector-main" id="<?php echo esc_attr($uid); ?>">
        <?php foreach ($groups[0] as $item) :
            $children = $groups[(int) $item->ID] ?? array();
            $panel_id = $uid . '-' . (int) $item->ID;
            ?>
            <li class="yea-sector-top<?php echo $children ? ' has-sectors' : ''; ?>">
                <div class="yea-sector-topline">
                    <?php echo $link($item, 'yea-sector-mainlink'); ?>
                    <?php if ($children) : ?>
                        <button class="yea-sector-toggle" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr($panel_id); ?>" aria-label="<?php echo esc_attr(sprintf(__('Toggle %s menu', 'yea-theme'), wp_strip_all_tags($item->title))); ?>"><span aria-hidden="true"></span></button>
                    <?php endif; ?>
                </div>
                <?php if ($children) : ?>
                    <div class="yea-sector-panel" id="<?php echo esc_attr($panel_id); ?>" hidden>
                        <div class="yea-sector-panel-inner">
                            <div class="yea-sector-eyebrow"><?php esc_html_e('Explore our programmes', 'yea-theme'); ?></div>
                            <ul class="yea-sector-grid">
                                <?php foreach ($children as $sector) :
                                    $programmes = $groups[(int) $sector->ID] ?? array();
                                    $slug = $sector->type === 'post_type' ? get_post_field('post_name', $sector->object_id) : '';
                                    ?>
                                    <li class="yea-sector-column">
                                        <?php echo $link($sector, 'yea-sector-heading'); ?>
                                        <?php if (isset($desc[$slug])) : ?><p class="yea-sector-description"><?php echo esc_html($desc[$slug]); ?></p><?php endif; ?>
                                        <?php if ($programmes) : ?>
                                            <ul class="yea-sector-programmes">
                                                <?php foreach ($programmes as $programme) : ?>
                                                    <li><?php echo $link($programme, 'yea-sector-programme'); ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <div class="yea-sector-panel-footer"><?php echo $link($item, 'yea-sector-all'); ?></div>
                        </div>
                    </div>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
        </ul>
    </nav>
    <?php
    return ob_get_clean();
}
add_filter('render_block', 'yea_render_sector_navigation', 50, 2);

function yea_enqueue_sector_navigation() {
    $css = <<<'CSS'
.site-header .yea-sector-nav { min-width:0; display:flex; justify-content:flex-end; align-items:center; font-family:Montserrat,system-ui,sans-serif; }
.yea-sector-nav ul { list-style:none; padding:0; margin:0; }
.yea-sector-nav [hidden] { display:none !important; }
.yea-sector-nav .yea-sector-main { display:flex; align-items:center; justify-content:flex-end; gap:clamp(12px,2vw,28px); }
.yea-sector-topline { display:flex; align-items:center; gap:2px; }
.yea-sector-mainlink { font-size:.88rem; font-weight:600; padding:12px 0; white-space:nowrap; color:var(--ink); }
.yea-sector-nav a:hover,.yea-sector-nav a[aria-current="page"] { color:var(--primary-dark); }
.yea-sector-nav button { font:inherit; color:var(--ink); cursor:pointer; background:transparent; border:0; }
.yea-sector-nav :is(a,button):focus-visible { outline:2px solid var(--primary); outline-offset:3px; }
.yea-sector-toggle { width:30px; height:36px; display:grid; place-items:center; }
.yea-sector-toggle span { width:7px; height:7px; border-right:1.7px solid currentColor; border-bottom:1.7px solid currentColor; transform:rotate(45deg) translate(-2px,-2px); }
.yea-sector-toggle[aria-expanded="true"] span { transform:rotate(225deg) translate(-2px,-2px); }
.yea-sector-mobile { display:none; }
.yea-sector-panel { position:absolute; top:100%; left:0; right:0; background:var(--card); border-block:1px solid var(--line); box-shadow:var(--shadow); max-height:calc(100dvh - 110px); overflow:auto; overscroll-behavior:contain; }
.yea-sector-panel-inner { width:min(var(--max),calc(100% - 48px)); margin:auto; }
.yea-sector-eyebrow { padding:18px 0; color:var(--muted); font-size:.73rem; letter-spacing:.09em; font-weight:700; text-transform:uppercase; border-bottom:1px solid var(--line); }
.yea-sector-nav .yea-sector-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); }
.yea-sector-column { padding:22px 24px; border-bottom:1px solid var(--line); border-right:1px solid var(--line); min-width:0; }
.yea-sector-column:nth-child(3n+1) { padding-left:0; }
.yea-sector-column:nth-child(3n) { border-right:0; }
.yea-sector-heading { display:inline-block; font-family:"Bebas Neue",Montserrat,sans-serif; font-weight:400; font-size:1.55rem; line-height:1.15; letter-spacing:.015em; color:var(--primary-dark); }
.yea-sector-description { margin:4px 0 11px; font-size:.77rem; line-height:1.5; color:var(--muted); }
.yea-sector-nav .yea-sector-programmes { display:grid; gap:2px; }
.yea-sector-programme { display:block; padding:5px 8px; margin-left:-8px; border-radius:4px; font-size:.84rem; line-height:1.5; font-weight:500; overflow-wrap:anywhere; }
.yea-sector-programme:hover { background:var(--soft); }
.yea-sector-panel-footer { display:flex; justify-content:flex-end; padding:12px 0 16px; }
.yea-sector-all { font-size:.85rem; font-weight:700; color:var(--primary-dark); }
@media(max-width:1024px) {
 .site-header .yea-sector-nav { flex:0 0 auto; }
 .yea-sector-mobile { display:flex; width:44px; height:44px; flex-direction:column; align-items:center; justify-content:center; gap:5px; }
 .yea-sector-mobile span { display:block; width:22px; height:2px; background:currentColor; }
 .yea-sector-mobile[aria-expanded="true"] span:first-child { transform:translateY(7px) rotate(45deg); }
 .yea-sector-mobile[aria-expanded="true"] span:nth-child(2) { opacity:0; }
 .yea-sector-mobile[aria-expanded="true"] span:last-child { transform:translateY(-7px) rotate(-45deg); }
 .yea-sector-nav .yea-sector-main { display:none; position:absolute; top:100%; left:0; right:0; background:var(--card); max-height:calc(100dvh - var(--yea-sector-header-height,80px)); overflow:auto; overscroll-behavior:contain; border-top:1px solid var(--line); padding:8px 20px 24px; }
 .yea-sector-nav.is-open .yea-sector-main { display:block; }
 .yea-sector-topline { justify-content:space-between; border-bottom:1px solid var(--line); }
 .yea-sector-mainlink { display:block; flex:1; padding:14px 0; font-size:1rem; }
 .yea-sector-toggle { width:44px; height:44px; }
 .yea-sector-panel { position:static; box-shadow:none; max-height:none; overflow:visible; border:0; }
 .yea-sector-panel-inner { width:100%; }
 .yea-sector-nav .yea-sector-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
 .yea-sector-column,.yea-sector-column:nth-child(3n+1) { padding:16px 12px; border-right:0; }
 .yea-sector-column:nth-child(odd) { padding-left:0; border-right:1px solid var(--line); }
 .yea-sector-programme { padding-block:9px; }
}
@media(max-width:560px) {
 .yea-sector-nav .yea-sector-grid { grid-template-columns:1fr; }
 .yea-sector-column,.yea-sector-column:nth-child(n) { border-right:0; padding:16px 0; }
}
CSS;
    wp_add_inline_style('yea-responsive', $css);
    $js = <<<'JS'
(function () {
    function init() {
        document.querySelectorAll('.yea-sector-nav').forEach(function(nav) {
            const mobile = nav.querySelector('.yea-sector-mobile');
            const toggles = Array.from(nav.querySelectorAll('.yea-sector-toggle'));
            const viewport = window.matchMedia('(max-width: 1024px)');
            const header = nav.closest('.site-header');
            let openToggle = null;
            function closePanel(restore) {
                if (!openToggle) return;
                const old = openToggle;
                document.getElementById(old.getAttribute('aria-controls')).hidden = true;
                old.setAttribute('aria-expanded','false');
                openToggle = null;
                if (restore) old.focus();
            }
            function setMobile(open, restore) {
                nav.classList.toggle('is-open',open);
                mobile.setAttribute('aria-expanded',String(open));
                if (header) nav.style.setProperty('--yea-sector-header-height',header.offsetHeight+'px');
                if (!open) closePanel(false);
                if (restore) mobile.focus();
            }
            mobile.addEventListener('click',function(){setMobile(!nav.classList.contains('is-open'),false);});
            const hoverViewport = window.matchMedia('(min-width: 1025px) and (any-hover: hover) and (any-pointer: fine)');
            let hoverTimer = null;
            function cancelHoverClose() {
                window.clearTimeout(hoverTimer);
                hoverTimer = null;
            }
            function openPanel(toggle) {
                cancelHoverClose();
                if (openToggle === toggle) return;
                closePanel(false);
                document.getElementById(toggle.getAttribute('aria-controls')).hidden = false;
                toggle.setAttribute('aria-expanded','true');
                openToggle = toggle;
            }
            function scheduleHoverClose() {
                cancelHoverClose();
                hoverTimer = window.setTimeout(function() {
                    if (openToggle && !openToggle.closest('.yea-sector-top').contains(document.activeElement)) closePanel(false);
                }, 240);
            }
            toggles.forEach(function(toggle) {
                const item = toggle.closest('.yea-sector-top');
                item.addEventListener('pointerenter',function(e) {
                    if (hoverViewport.matches && e.pointerType === 'mouse') openPanel(toggle);
                });
                item.addEventListener('pointerleave',function(e) {
                    if (hoverViewport.matches && e.pointerType === 'mouse' && openToggle === toggle) scheduleHoverClose();
                });
                toggle.addEventListener('click',function(){
                    cancelHoverClose();
                    if (openToggle === toggle) closePanel(false);
                    else openPanel(toggle);
                });
            });
            nav.querySelectorAll('.yea-sector-top:not(.has-sectors)').forEach(function(item) {
                item.addEventListener('pointerenter',function(e) {
                    if (hoverViewport.matches && e.pointerType === 'mouse') scheduleHoverClose();
                });
            });
            hoverViewport.addEventListener('change',function(){cancelHoverClose(); closePanel(false);});
            document.addEventListener('pointerdown',function(e){
                if (!nav.contains(e.target)) { closePanel(false); if (viewport.matches) setMobile(false,false); }
            });
            document.addEventListener('keydown',function(e){
                if (e.key !== 'Escape') return;
                if (openToggle) { e.preventDefault(); closePanel(true); }
                else if (nav.classList.contains('is-open')) { e.preventDefault(); setMobile(false,true); }
            });
            nav.addEventListener('focusout',function(e){
                if (!viewport.matches && e.relatedTarget && !nav.contains(e.relatedTarget)) closePanel(false);
            });
            viewport.addEventListener('change',function(){setMobile(false,false);});
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded',init);
    else init();
})();
JS;
    wp_add_inline_script('yea-theme', $js, 'after');
}
add_action('wp_enqueue_scripts', 'yea_enqueue_sector_navigation', 30);



/**
 * Academy entry point and shared programme directory.
 * This first phase uses WordPress authentication; enrolment is not yet implemented.
 */
function yea_academy_page_url($slug = 'academy') {
    $page = get_page_by_path($slug);
    return $page && $page->post_status === 'publish' ? get_permalink($page) : '';
}

function yea_academy_sectors() {
    $locations = get_nav_menu_locations();
    $items = !empty($locations['primary']) ? wp_get_nav_menu_items($locations['primary']) : array();
    if (!$items || is_wp_error($items)) return array();
    $by_parent = array();
    $projects_id = 0;
    foreach ($items as $item) {
        if ($item->post_status !== 'publish' || !empty($item->_invalid)) continue;
        if ($item->type === 'post_type' && get_post_status($item->object_id) !== 'publish') continue;
        $by_parent[(int) $item->menu_item_parent][] = $item;
        if (!(int) $item->menu_item_parent && $item->type === 'post_type' &&
            get_post_field('post_name', $item->object_id) === 'projects') {
            $projects_id = (int) $item->ID;
        }
    }
    if (!$projects_id || empty($by_parent[$projects_id])) return array();
    $result = array();
    foreach ($by_parent[$projects_id] as $sector) {
        $result[] = array('sector' => $sector, 'programmes' => $by_parent[(int) $sector->ID] ?? array());
    }
    return $result;
}

function yea_academy_menu_title($item) {
    return html_entity_decode(wp_strip_all_tags($item->title), ENT_QUOTES, get_bloginfo('charset') ?: 'UTF-8');
}

function yea_academy_menu_link($item) {
    return '<a href="' . esc_url($item->url) . '">' . esc_html(yea_academy_menu_title($item)) . '</a>';
}

/* Avoid caching the account-specific portal and its logout nonce. */
function yea_academy_no_cache() {
    if (is_page('academy')) {
        if (!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE', true);
        nocache_headers();
    }
}
add_action('template_redirect', 'yea_academy_no_cache', 0);

function yea_academy_portal_shortcode() {
    $url = yea_academy_page_url();
    if (!$url) return '';
    $contact = yea_academy_page_url('contact-2');
    ob_start();
    ?>
    <section class="yea-academy-portal" aria-label="<?php esc_attr_e('YEA Academy', 'yea-theme'); ?>">
        <?php if (!is_user_logged_in()) : ?>
            <div class="yea-academy-entry">
                <div class="yea-academy-intro">
                    <p class="yea-academy-kicker"><?php esc_html_e('One account. More opportunities.', 'yea-theme'); ?></p>
                    <h2><?php esc_html_e('Your learning journey starts here', 'yea-theme'); ?></h2>
                    <p><?php esc_html_e('Sign in to explore YEA! programmes and the student portal. Course enrolment and student services will be introduced in future releases.', 'yea-theme'); ?></p>
                </div>
                <div class="yea-academy-access">
                    <h3><?php esc_html_e('Academy Login', 'yea-theme'); ?></h3>
                    <p><?php esc_html_e('Use your existing YEA! website account.', 'yea-theme'); ?></p>
                    <a class="yea-academy-button" href="<?php echo esc_url(wp_login_url($url)); ?>"><?php esc_html_e('Sign in to Academy', 'yea-theme'); ?></a>
                    <a href="<?php echo esc_url(wp_lostpassword_url($url)); ?>"><?php esc_html_e('Forgot your password?', 'yea-theme'); ?></a>
                    <?php if ($contact) : ?><a href="<?php echo esc_url($contact); ?>"><?php esc_html_e('Request an account', 'yea-theme'); ?></a><?php endif; ?>
                    <?php if ($privacy = yea_academy_page_url('privacy-policy')) : ?><small><a href="<?php echo esc_url($privacy); ?>"><?php esc_html_e('Privacy Policy', 'yea-theme'); ?></a></small><?php endif; ?>
                </div>
            </div>
        <?php else : ?>
            <div class="yea-academy-dashboard-head">
                <div>
                    <p class="yea-academy-kicker"><?php esc_html_e('Student portal', 'yea-theme'); ?></p>
                    <h2><?php esc_html_e('Explore YEA! programmes', 'yea-theme'); ?></h2>
                    <p><?php esc_html_e('Browse the programme directory. Online course enrolment is not available yet.', 'yea-theme'); ?></p>
                </div>
                <a class="yea-academy-secondary" href="<?php echo esc_url(wp_logout_url($url)); ?>"><?php esc_html_e('Sign out', 'yea-theme'); ?></a>
            </div>
            <div class="yea-academy-grid">
                <?php foreach (yea_academy_sectors() as $group) : ?>
                    <section class="yea-academy-card">
                        <h3><?php echo yea_academy_menu_link($group['sector']); ?></h3>
                        <ul>
                            <?php foreach ($group['programmes'] as $item) : ?>
                                <li><?php echo yea_academy_menu_link($item); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endforeach; ?>
            </div>
            <div class="yea-academy-notice">
                <strong><?php esc_html_e('Coming in future releases', 'yea-theme'); ?></strong>
                <p><?php esc_html_e('My courses, applications, attendance, timetables, notifications and certificates. Existing registration procedures remain available on individual programme pages.', 'yea-theme'); ?></p>
                <?php if ($contact) : ?><a href="<?php echo esc_url($contact); ?>"><?php esc_html_e('Contact the YEA! team', 'yea-theme'); ?></a><?php endif; ?>
            </div>
        <?php endif; ?>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode('yea_academy_portal', 'yea_academy_portal_shortcode');

/* Only add the Academy call to action on actual programme pages. */
function yea_academy_programme_cta($content) {
    if (!is_page() || !is_main_query() || !in_the_loop() || is_admin()) return $content;
    $url = yea_academy_page_url();
    if (!$url) return $content;
    $id = get_queried_object_id();
    $programme = false;
    foreach (yea_academy_sectors() as $group) {
        foreach (array_merge(array($group['sector']), $group['programmes']) as $item) {
            if ($item->type === 'post_type' && (int) $item->object_id === (int) $id) {
                $programme = true;
                break 2;
            }
        }
    }
    if (!$programme || strpos($content, 'yea-academy-programme-cta') !== false) return $content;
    return $content . '<aside class="yea-academy-programme-cta"><div><h2>' .
        esc_html__('Discover YEA! Academy', 'yea-theme') . '</h2><p>' .
        esc_html__('Explore programmes and sign in to your account. Online course enrolment will be introduced in a future release.', 'yea-theme') .
        '</p></div><a class="yea-academy-button" href="' . esc_url($url) . '">' .
        esc_html__('Academy Login', 'yea-theme') . '</a></aside>';
}
add_filter('the_content', 'yea_academy_programme_cta', 25);

/* Expanded footer follows the same WordPress-managed sector menu as the header. */
function yea_academy_footer_group($heading, $links) {
    $html = '';
    foreach ($links as $slug => $label) {
        $url = yea_academy_page_url($slug);
        if ($url) $html .= '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>';
    }
    if (!$html) return;
    echo '<section class="yea-directory-group"><h3>' . esc_html($heading) . '</h3><ul>' . $html . '</ul></section>';
}

function yea_render_directory_footer($content, $block) {
    if (($block['blockName'] ?? '') !== 'core/template-part' ||
        ($block['attrs']['slug'] ?? '') !== 'footer') return $content;
    $sectors = yea_academy_sectors();
    if (!$sectors) return $content;
    ob_start();
    ?>
    <footer class="wp-block-group site-footer yea-directory-footer">
        <div class="container">
            <div class="yea-directory-intro">
                <div class="yea-directory-brand">
                    <?php if (has_custom_logo()) : ?>
                        <div class="footer-brand-logo"><?php echo get_custom_logo(); ?></div>
                    <?php else : ?>
                        <a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html(get_bloginfo('name')); ?></a>
                    <?php endif; ?>
                    <p><?php esc_html_e('Young Entrepreneurs Albania — education, entrepreneurship, innovation and social responsibility.', 'yea-theme'); ?></p>
                </div>
                <div class="yea-directory-social"><?php echo yea_footer_follow_shortcode(); ?></div>
            </div>
            <nav class="yea-directory-grid" aria-label="<?php esc_attr_e('Explore YEA! programmes', 'yea-theme'); ?>">
                <?php foreach ($sectors as $group) : ?>
                    <section class="yea-directory-group">
                        <h3><?php echo yea_academy_menu_link($group['sector']); ?></h3>
                        <ul>
                            <?php foreach ($group['programmes'] as $item) : ?>
                                <li><?php echo yea_academy_menu_link($item); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endforeach; ?>
                <?php yea_academy_footer_group(__('Organisation', 'yea-theme'), array('about'=>__('About YEA!', 'yea-theme'), 'team'=>__('Our team', 'yea-theme'), 'contact-2'=>__('Contact', 'yea-theme'))); ?>
                <?php yea_academy_footer_group(__('Academy', 'yea-theme'), array('academy'=>__('Academy Login', 'yea-theme'), 'projects'=>__('All programmes', 'yea-theme'), 'yea-certificate-validator'=>__('Certificate validator', 'yea-theme'))); ?>
                <?php yea_academy_footer_group(__('Resources', 'yea-theme'), array('blog'=>__('Blog', 'yea-theme'), 'latest-news'=>__('Latest news', 'yea-theme'), 'learning-resources'=>__('Learning resources', 'yea-theme'))); ?>
            </nav>
            <div class="yea-directory-bottom">
                <div>
                    <p><?php echo esc_html(sprintf(__('© %s Young Entrepreneurs Albania', 'yea-theme'), wp_date('Y'))); ?></p>
                    <small><?php echo esc_html(get_theme_mod('yea_footer_text', __('Built for community, trust, and visible impact.', 'yea-theme'))); ?></small>
                </div>
                <nav aria-label="<?php esc_attr_e('Legal information', 'yea-theme'); ?>">
                    <?php foreach (array('privacy-policy'=>__('Privacy Policy', 'yea-theme'), 'terms-and-conditions'=>__('Terms & Conditions', 'yea-theme'), 'cookie-policy'=>__('Cookie Policy', 'yea-theme')) as $slug => $label) :
                        $url = yea_academy_page_url($slug);
                        if (!$url) continue; ?>
                        <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
                    <?php endforeach; ?>
                </nav>
            </div>
        </div>
    </footer>
    <?php
    return ob_get_clean();
}
add_filter('render_block', 'yea_render_directory_footer', 60, 2);

/* Keep the portal and footer on the existing brand tokens and typography. */
function yea_enqueue_academy_directory_styles() {
    $css = <<<'CSS'
.yea-sector-nav .yea-academy-cta { background:var(--primary-dark);color:#fff;border-radius:999px;padding:10px 17px; }
.yea-sector-nav .yea-academy-cta:hover,.yea-sector-nav .yea-academy-cta[aria-current="page"] { background:var(--primary);color:#fff; }
.yea-academy-portal,.yea-academy-programme-cta { font-family:Montserrat,system-ui,sans-serif; }
.yea-academy-portal { margin-block:24px 48px; }
.yea-academy-entry { display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,.85fr);border:1px solid var(--line);background:var(--card);border-radius:var(--radius);overflow:hidden; }
.yea-academy-intro,.yea-academy-access { padding:clamp(24px,4vw,48px); }
.yea-academy-intro { background:var(--soft); }
.yea-academy-portal h2,.yea-academy-programme-cta h2 { font-family:"Bebas Neue",Montserrat,sans-serif;font-size:clamp(1.9rem,3.5vw,3rem);line-height:1.1;color:var(--ink);margin:0 0 12px; }
.yea-academy-kicker { text-transform:uppercase;font-size:.75rem;letter-spacing:.08em;font-weight:700;color:var(--primary-dark); }
.yea-academy-access { display:flex;flex-direction:column;align-items:flex-start;gap:12px; }
.yea-academy-access h3,.yea-academy-access p { margin:0; }
.yea-academy-access a:not(.yea-academy-button) { color:var(--primary-dark);font-size:.9rem; }
.yea-academy-button,.yea-academy-secondary { display:inline-flex;align-items:center;justify-content:center;min-height:44px;border-radius:999px;padding:10px 20px;font-weight:700;font-size:.88rem;text-decoration:none!important;white-space:normal;text-align:center; }
.yea-academy-button { background:var(--primary-dark);color:#fff!important; }
.yea-academy-button:hover { background:var(--primary); }
.yea-academy-secondary { border:1px solid var(--line);color:var(--primary-dark); }
.yea-academy-dashboard-head,.yea-academy-programme-cta { display:flex;justify-content:space-between;align-items:center;gap:24px; }
.yea-academy-grid { display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-block:24px; }
.yea-academy-card { border:1px solid var(--line);border-radius:16px;padding:20px;background:var(--card);min-width:0; }
.yea-academy-card h3 { font-family:"Bebas Neue",Montserrat,sans-serif;color:var(--primary-dark);font-size:1.5rem;margin:0 0 12px; }
.yea-academy-card ul { list-style:none;padding:0;margin:0; }
.yea-academy-card li a { display:block;border-top:1px solid var(--line);padding:10px 0;font-size:.86rem; }
.yea-academy-notice,.yea-academy-programme-cta { padding:24px;background:var(--soft);border:1px solid var(--line);border-radius:16px;margin-block:24px; }
.yea-academy-programme-cta p { margin:0; }
.yea-academy-portal a:focus-visible,.yea-academy-programme-cta a:focus-visible,.yea-directory-footer a:focus-visible { outline:2px solid var(--primary);outline-offset:4px; }
.site-footer.yea-directory-footer { padding-block:44px 24px;background:var(--bg);color:var(--ink);border-top:1px solid var(--line); }
.yea-directory-intro { display:flex;justify-content:space-between;gap:32px;padding-bottom:26px;border-bottom:1px solid var(--line); }
.yea-directory-brand { max-width:480px; }
.yea-directory-brand p,.yea-directory-social p { font-size:.88rem;color:var(--muted);line-height:1.6; }
.yea-directory-brand .footer-brand-logo img { max-width:152px;height:auto; }
.yea-directory-social { max-width:420px; }
.yea-directory-grid { display:grid;grid-template-columns:repeat(3,minmax(0,1fr)); }
.yea-directory-group { padding:22px 22px 22px 0;border-bottom:1px solid var(--line);min-width:0; }
.yea-directory-group h3 { color:var(--primary-dark);font-family:"Bebas Neue",Montserrat,sans-serif;font-weight:400;font-size:1.4rem;margin:0 0 10px; }
.yea-directory-group ul { list-style:none;padding:0;margin:0; }
.yea-directory-group li a { display:block;color:var(--muted);padding:4px 0;font-size:.85rem;overflow-wrap:anywhere; }
.yea-directory-footer a:hover { color:var(--primary-dark);text-decoration:underline; }
.yea-directory-bottom { display:flex;justify-content:space-between;gap:20px;align-items:center;padding-top:24px; }
.yea-directory-bottom p { margin:0;font-size:.82rem;font-weight:600; }
.yea-directory-bottom small { color:var(--muted);font-size:.75rem; }
.yea-directory-bottom nav { display:flex;gap:18px;flex-wrap:wrap; }
.yea-directory-bottom nav a { font-size:.78rem;color:var(--muted); }
@media(max-width:1024px) {
 .yea-sector-nav .yea-academy-cta { flex:0 1 auto;margin-block:6px; }
 .yea-academy-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
}
@media(max-width:700px) {
 .yea-academy-entry,.yea-academy-grid { grid-template-columns:1fr; }
 .yea-academy-dashboard-head,.yea-academy-programme-cta,.yea-directory-intro,.yea-directory-bottom { align-items:flex-start;flex-direction:column; }
 .yea-directory-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
}
@media(max-width:360px) { .yea-directory-grid { grid-template-columns:1fr; } }
CSS;
    wp_add_inline_style('yea-responsive', $css);
}
add_action('wp_enqueue_scripts', 'yea_enqueue_academy_directory_styles', 40);


/* Academy: contain the shortcode canvas independently of Gutenberg alignment rules. */
function yea_academy_ui_polish() {
    $css = <<<'CSS'
.site-header { background:rgba(246,251,252,.88); -webkit-backdrop-filter:blur(26px) saturate(155%); backdrop-filter:blur(26px) saturate(155%); border-bottom:1px solid rgba(37,109,122,.14); box-shadow:0 4px 20px rgba(20,55,65,.05),inset 0 1px 0 rgba(255,255,255,.8); }
.site-header.scrolled { background:rgba(246,251,252,.92); box-shadow:0 6px 24px rgba(20,55,65,.09); }
.site-header .yea-sector-mainlink { color:#172c35; font-weight:650; }
.site-header .yea-sector-nav .yea-academy-cta { color:#fff; background:#176777; }
.site-header .yea-sector-nav .yea-academy-cta:hover { color:#fff; background:#125462; }
.site-header .yea-sector-toggle,.site-header .yea-sector-mobile { color:#17343e; }
@media(min-width:1025px){
 .site-header .yea-sector-main { gap:clamp(8px,1.2vw,18px); }
 .site-header .yea-sector-topline { border-radius:999px; padding-inline:8px; }
 .site-header .yea-sector-topline:hover { background:rgba(37,109,122,.07); }
}
body.yac-academy-page .editorial-hero,body.page-id-4639 .editorial-hero { padding-block:clamp(24px,3vw,44px); margin-bottom:24px; }
body.yac-academy-page .editorial-header .wp-block-post-title,body.page-id-4639 .editorial-header .wp-block-post-title { font-size:clamp(2rem,3.7vw,3.4rem);margin-block:12px 0; }
body.yac-academy-page .editorial-content,body.page-id-4639 .editorial-content { width:100%;min-width:0; }
body.yac-academy-page .editorial-content > p:first-child,body.page-id-4639 .editorial-content > p:first-child { font-size:.95rem;line-height:1.6;text-align:center;margin:0 auto 24px; }
body .yac-portal { box-sizing:border-box; width:min(100%,1160px);max-width:1160px!important;margin:24px auto 64px!important;padding-inline:clamp(16px,3vw,32px);min-width:0; text-align:left; }
body .yac-portal *,body .yac-portal *::before,body .yac-portal *::after { box-sizing:border-box; }
body .yac-portal h2 { font-size:clamp(1.8rem,3.5vw,2.75rem);line-height:1.12;margin:8px 0 12px;text-align:left;overflow-wrap:anywhere; }
body .yac-portal .yac-kicker { color:#176777;font-weight:700; }
body .yac-portal .yac-catalogue-head { align-items:flex-start;gap:24px;padding:24px 28px;background:#f1f7f8;border:1px solid #dce8eb;border-radius:16px;margin-bottom:24px; }
body .yac-portal .yac-catalogue-head p { margin:0;max-width:65ch; }
body .yac-portal .yac-filters { gap:8px;margin-block:0 22px; }
body .yac-portal .yac-course-grid { grid-template-columns:repeat(auto-fit,minmax(min(100%,270px),1fr));gap:20px; }
body .yac-portal .yac-card { border-radius:16px;box-shadow:0 4px 16px rgba(24,49,59,.055);transition:box-shadow .18s ease,border-color .18s ease; }
body .yac-portal .yac-card:hover { border-color:#a9c9d0;box-shadow:0 8px 24px rgba(24,49,59,.09); }
body .yac-portal .yac-card-body { padding:18px 20px;gap:8px; }
body .yac-portal .yac-card h3 { font-family:Montserrat,system-ui,sans-serif;font-weight:700;font-size:1.12rem;line-height:1.4; }
body .yac-portal .yac-card p { font-size:.84rem;line-height:1.65; }
body .yac-portal .yac-detail-hero { display:grid;grid-template-columns:minmax(0,1fr) minmax(0,.75fr);align-items:center;gap:24px;background:#f1f7f8;border:1px solid #dce8eb;border-radius:18px;padding:clamp(20px,4vw,36px); }
body .yac-portal .yac-detail-hero > div { min-width:0; }
body .yac-portal .yac-detail-hero > img { width:100%;height:auto;max-height:320px;object-fit:cover;border-radius:12px; }
body .yac-portal .yac-detail-hero:not(:has(> img)) { grid-template-columns:minmax(0,1fr); }
body .yac-portal .yac-detail-hero .yac-button { margin:8px 6px 0 0; }
body .yac-portal .yac-detail-text { padding:24px 0;max-width:78ch;line-height:1.8; }
body .yac-portal > p:first-child { font-size:.85rem;margin:0 0 16px; }
body .yac-portal .yac-registration { width:100%;max-width:820px;margin:0 auto; }
body .yac-portal .yac-registration > h2 { margin-bottom:20px; }
body .yac-portal .yac-button { min-height:44px; padding:11px 20px; border-radius:10px; background:#176777; }
body .yac-portal .yac-secondary { background:#fff;color:#176777!important;border:1px solid #c9dce1; }
body .yac-portal .yac-button:hover { background:#125462; }
body .yac-portal .yac-secondary:hover { background:#edf6f7; }
body .yac-portal :is(input,select,textarea) { max-width:100%; }
body .yac-portal :is(a,button,input,select,textarea):focus-visible { outline:3px solid #358c9d;outline-offset:3px; }
@media(max-width:700px){
 body .yac-portal { padding-inline:12px;margin-block:16px 40px!important; }
 body .yac-portal .yac-catalogue-head { flex-direction:column;padding:20px; }
 body .yac-portal .yac-detail-hero { grid-template-columns:minmax(0,1fr);padding:20px; }
 body .yac-portal .yac-cta-actions { flex-wrap:wrap; }
 body .yac-portal .yac-registration { padding-inline:0; }
}
@media(prefers-reduced-motion:reduce){body .yac-portal .yac-card{transition:none}}
@supports not ((backdrop-filter:blur(1px)) or (-webkit-backdrop-filter:blur(1px))) { .site-header,.site-header.scrolled { background:#f6fbfc; } }
CSS;
    wp_add_inline_style('yea-responsive', $css);
}
add_action('wp_enqueue_scripts', 'yea_academy_ui_polish', 120);


/* Academy poster edge-to-edge */
add_action('wp_enqueue_scripts', function() {
    wp_add_inline_style('yea-responsive', '
body .yac-card > .yac-poster { display:block; position:relative; width:100%; aspect-ratio:16/9; flex:0 0 auto; padding:0!important; margin:0!important; overflow:hidden; border-radius:0; }
body .yac-card > .yac-poster > img { position:absolute; inset:0; display:block; width:100%!important; height:100%!important; max-width:none!important; max-height:none!important; object-fit:cover; object-position:center; margin:0!important; padding:0!important; border-radius:0!important; }
body .yac-card > .yac-poster > .yac-poster-fallback { position:absolute; inset:0; width:100%; height:100%; margin:0!important; box-sizing:border-box; }
');
}, 130);


/* Activity promotions: use the Academy catalogue, never duplicate courses. */
function yea_promotion_eligible($id) {
    $p = get_post($id);
    if (!$p || !in_array($p->post_type, array('post','page'), true)) return false;
    if ($p->post_type === 'post') return true;
    if ((int)$id === (int)get_option('page_on_front') || (int)$id === (int)get_option('page_for_posts')) return false;
    foreach (array_merge(array($id), get_post_ancestors($id)) as $ancestor) {
        $slug = get_post_field('post_name', $ancestor);
        if (preg_match('/^(about|rreth|contact|kontakt|home|kreu|team|partners|partneret|privacy|terms|legal|academy|login|register|dashboard|account|donate|donation|yea-certificate-validator)(-|$)/i', $slug)) return false;
    }
    return true;
}
add_action('add_meta_boxes', function() {
    foreach (array('post','page') as $type) {
        add_meta_box('yea-activity-promotion', __('Activity promotion','yea-theme'), 'yea_promotion_editor', $type, 'normal', 'default');
    }
});
function yea_promotion_editor($post) {
    if (!yea_promotion_eligible($post->ID)) { echo '<p>Promotions are excluded on this core page.</p>'; return; }
    wp_nonce_field('yea_promotion_save','yea_promotion_nonce');
    $selected = (array)get_post_meta($post->ID,'_yea_promotion_courses',true);
    $placement = get_post_meta($post->ID,'_yea_promotion_placement',true) ?: 'end';
    $courses = get_posts(array('post_type'=>'yea_course','post_status'=>'publish','numberposts'=>-1,'orderby'=>'title','order'=>'ASC'));
    echo '<p><label for="yea-promotion-courses">Select activities from YEA! Academy</label></p><select id="yea-promotion-courses" name="yea_promotion_courses[]" multiple size="8" style="width:100%">';
    foreach ($courses as $course) printf('<option value="%d" %s>%s</option>', $course->ID, selected(in_array((string)$course->ID,array_map('strval',$selected),true),true,false), esc_html(get_the_title($course)));
    echo '</select><p>Leave empty to disable. Hold Ctrl or Command to select multiple.</p><label for="yea-promotion-placement">Placement </label><select id="yea-promotion-placement" name="yea_promotion_placement">';
    foreach (array('start'=>'Before content','intro'=>'After introduction','middle'=>'Middle of content','end'=>'After content') as $key=>$label) printf('<option value="%s" %s>%s</option>',esc_attr($key),selected($placement,$key,false),esc_html($label));
    echo '</select>';
}
add_action('save_post', function($id) {
    if (!isset($_POST['yea_promotion_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['yea_promotion_nonce'])),'yea_promotion_save') || !current_user_can('edit_post',$id) || wp_is_post_revision($id) || wp_is_post_autosave($id) || !yea_promotion_eligible($id)) return;
    $ids = array_filter(array_unique(array_map('absint',(array)($_POST['yea_promotion_courses'] ?? array()))),function($course){return get_post_type($course)==='yea_course' && get_post_status($course)==='publish';});
    update_post_meta($id,'_yea_promotion_courses',array_values($ids));
    $placement = sanitize_key($_POST['yea_promotion_placement'] ?? 'end');
    update_post_meta($id,'_yea_promotion_placement',in_array($placement,array('start','intro','middle','end'),true)?$placement:'end');
});
add_filter('the_content', function($content) {
    if (is_admin() || !is_singular(array('post','page')) || !is_main_query() || !in_the_loop()) return $content;
    $id = get_queried_object_id();
    if (!yea_promotion_eligible($id)) return $content;
    $ids = (array)get_post_meta($id,'_yea_promotion_courses',true);
    $html = '';
    foreach ($ids as $course) {
        $course = absint($course);
        if (get_post_type($course)!=='yea_course' || get_post_status($course)!=='publish') continue;
        $anchor = 'yea-activity-'.$course;
        $return = get_permalink($id).'#'.$anchor;
        $url = apply_filters('yea_activity_promotion_enrollment_url',get_permalink($course),$course,$return);
        $href = is_user_logged_in() ? $url : wp_login_url($return);
        $html .= '<aside id="'.esc_attr($anchor).'" class="yea-academy-programme-cta"><div>'.get_the_post_thumbnail($course,'medium',array('style'=>'max-width:180px;height:auto')).'<p class="yea-academy-kicker">YEA! Academy</p><h2>'.esc_html(get_the_title($course)).'</h2><p>'.esc_html(wp_strip_all_tags(get_post_field('post_excerpt',$course))).'</p></div><a class="yea-academy-button" href="'.esc_url($href).'">'.esc_html__('Mëso më shumë','yea-theme').'</a></aside>';
    }
    if (!$html) return $content;
    $placement = get_post_meta($id,'_yea_promotion_placement',true);
    if ($placement==='start') return $html.$content;
    if (in_array($placement,array('intro','middle'),true) && preg_match_all('~</p>~i',$content,$matches,PREG_OFFSET_CAPTURE)) {
        $index = $placement==='intro'?0:(int)floor((count($matches[0])-1)/2);
        $offset = $matches[0][$index][1]+strlen($matches[0][$index][0]);
        return substr_replace($content,$html,$offset,0);
    }
    return $content.$html;
}, 30);
