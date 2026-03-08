<?php

/**
 * pixora functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package pixora
 */

if (!function_exists('pixora_setup')):
    /**
     * Sets up theme defaults and registers support for various WordPress features.
     *
     * Note that this function is hooked into the after_setup_theme hook, which
     * runs before the init hook. The init hook is too late for some features, such
     * as indicating support for post thumbnails.
     */
    function pixora_setup()
    {
        /*
         * Make theme available for translation.
         * Translations can be filed in the /languages/ directory.
         * If you're building a theme based on pixora, use a find and replace
         * to change 'pixora' to the name of your theme in all the template files.
         */
        load_theme_textdomain('pixora', get_template_directory() . '/languages');

        // Add default posts and comments RSS feed links to head.
        add_theme_support('automatic-feed-links');

        /*
         * Let WordPress manage the document title.
         * By adding theme support, we declare that this theme does not use a
         * hard-coded <title> tag in the document head, and expect WordPress to
         * provide it for us.
         */
        add_theme_support('title-tag');

        /*
         * Enable support for Post Thumbnails on posts and pages.
         *
         * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
         */
        add_theme_support('post-thumbnails');

        // This theme uses wp_nav_menu() in one location.
        register_nav_menus([
            'main-menu' => esc_html__('Main Menu', 'pixora'),
        ]);

        /*
         * Switch default core markup for search form, comment form, and comments
         * to output valid HTML5.
         */
        add_theme_support('html5', [
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
        ]);

        // Set up the WordPress core custom background feature.
        add_theme_support('custom-background', apply_filters('pixora_custom_background_args', [
            'default-color' => 'ffffff',
            'default-image' => '',
        ]));

        // Add theme support for selective refresh for widgets.
        add_theme_support('customize-selective-refresh-widgets');

        //Enable custom header
        add_theme_support('custom-header');

        /**
         * Add support for core custom logo.
         *
         * @link https://codex.wordpress.org/Theme_Logo
         */
        add_theme_support('custom-logo', [
            'height' => 250,
            'width' => 250,
            'flex-width' => true,
            'flex-height' => true,
        ]);

        /**
         * Enable suporrt for Post Formats
         *
         * see: https://codex.wordpress.org/Post_Formats
         */
        add_theme_support('post-formats', [
            'image',
            'audio',
            'video',
            'gallery',
            'quote',
        ]);

        // Add support for Block Styles.
        add_theme_support('wp-block-styles');

        // Add support for full and wide align images.
        add_theme_support('align-wide');

        // Add support for editor styles.
        add_theme_support('editor-styles');

        // Add support for responsive embedded content.
        add_theme_support('responsive-embeds');

        remove_theme_support('widgets-block-editor');

        // Add support for woocommerce.
        add_theme_support('woocommerce');

        // Remove woocommerce defauly styles
        add_filter('woocommerce_enqueue_styles', '__return_false');

        //add_theme_support( 'wc-product-gallery-lightbox' );
        add_theme_support('wc-product-gallery-slider');

        add_theme_support('woocommerce', array(
            'thumbnail_image_width' => 200,
            'gallery_thumbnail_image_width' => 200,
        ));


        add_theme_support('editor-styles');
        add_editor_style('css/editor-style.css');
    }
endif;
add_action('after_setup_theme', 'pixora_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function pixora_content_width()
{
    // This variable is intended to be overruled from themes.
    // Open WPCS issue: {@link https://github.com/WordPress-Coding-Standards/WordPress-Coding-Standards/issues/1043}.
    // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
    $GLOBALS['content_width'] = apply_filters('pixora_content_width', 640);
}
add_action('after_setup_theme', 'pixora_content_width', 0);



/**
 * Enqueue scripts and styles.
 */

define('PIXORA_THEME_DIR', get_template_directory());
define('PIXORA_THEME_URI', get_template_directory_uri());
define('PIXORA_THEME_CSS_DIR', PIXORA_THEME_URI . '/assets/css/');
define('PIXORA_THEME_JS_DIR', PIXORA_THEME_URI . '/assets/js/');
define('PIXORA_THEME_INC', PIXORA_THEME_DIR . '/inc/');



// wp_body_open
if (!function_exists('wp_body_open')) {
    function wp_body_open()
    {
        do_action('wp_body_open');
    }
}

/**
 * Implement the Custom Header feature.
 */
require PIXORA_THEME_INC . 'custom-header.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require PIXORA_THEME_INC . 'template-functions.php';

/**
 * Custom template helper function for this theme.
 */
require PIXORA_THEME_INC . 'template-helper.php';

/**
 * initialize kirki customizer class.
 */
add_action('init', function () {
    if (class_exists('Kirki')) {
        include_once PIXORA_THEME_INC . 'kirki-customizer.php';
    }
});
/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
    require PIXORA_THEME_INC . 'jetpack.php';
}


/**
 * include pixora functions file
 */
require_once PIXORA_THEME_INC . 'class-navwalker.php';
require_once PIXORA_THEME_INC . 'class-tgm-plugin-activation.php';
require_once PIXORA_THEME_INC . 'add_plugin.php';
require_once PIXORA_THEME_INC . '/common/pixora-breadcrumb.php';
require_once PIXORA_THEME_INC . '/common/pixora-scripts.php';
require_once PIXORA_THEME_INC . '/common/pixora-widgets.php';
require_once PIXORA_THEME_INC . 'register/register.php';


if (function_exists('tpmeta_kick')) {
    require_once PIXORA_THEME_INC . 'tp-metabox.php';
}

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function pixora_pingback_header()
{
    if (is_singular() && pings_open()) {
        printf('<link rel="pingback" href="%s">', esc_url(get_bloginfo('pingback_url')));
    }
}
add_action('wp_head', 'pixora_pingback_header');


/**
 * shortcode supports for removing extra p, spance etc
 *
 */
add_filter('the_content', 'pixora_shortcode_extra_content_remove');
/**
 * Filters the content to remove any extra paragraph or break tags
 * caused by shortcodes.
 *
 * @since 1.0.0
 *
 * @param string $content  String of HTML content.
 * @return string $content Amended string of HTML content.
 */
function pixora_shortcode_extra_content_remove($content)
{

    $array = [
        '<p>[' => '[',
        ']</p>' => ']',
        ']<br />' => ']',
    ];
    return strtr($content, $array);
}

// pixora_search_filter_form
if (!function_exists('pixora_search_filter_form')) {
    function pixora_search_filter_form($form)
    {

        $form = sprintf(
            '<form class="sidebar-search" action="%s" method="get">
                <div class="sidebar-search-input">
                    <input type="text" value="%s" required name="s" placeholder="%s">
                    <button type="submit">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.9999 19L14.6499 14.65M17 9C17 13.4183 13.4183 17 9 17C4.58172 17 1 13.4183 1 9C1 4.58172 4.58172 1 9 1C13.4183 1 17 4.58172 17 9Z" stroke="currentcolor" stroke-opacity="0.8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </button>
                </div>
            </form>',
            esc_url(home_url('/')),
            esc_attr(get_search_query()),
            esc_attr__('Search ....', 'pixora')
        );

        return $form;
    }
    add_filter('get_search_form', 'pixora_search_filter_form');
}

add_action('admin_enqueue_scripts', 'pixora_admin_custom_scripts');

function pixora_admin_custom_scripts()
{
    wp_enqueue_media();
    wp_enqueue_style('customizer-style', get_template_directory_uri() . '/inc/css/customizer-style.css', array());
    wp_register_script('pixora-admin-custom', get_template_directory_uri() . '/inc/js/admin_custom.js', ['jquery'], '', true);
    wp_enqueue_script('pixora-admin-custom');
}



add_filter('intermediate_image_sizes_advanced', 'stop_thumbs');
function stop_thumbs($sizes)
{
    return array();
}


if (!function_exists('pixora_implode_html_attributes')) {
    function pixora_implode_html_attributes($raw_attributes)
    {
        $attributes = array();
        foreach ($raw_attributes as $name => $value) {
            $attributes[] = esc_attr($name) . '="' . esc_attr($value) . '"';
        }
        return implode(' ', $attributes);
    }
}
;
// remove_etn_add_to_calendar
$pixora_event_calendar_switcher = get_theme_mod('pixora_event_calendar_switcher', false);

if ($pixora_event_calendar_switcher == "on") {
    function remove_etn_add_to_calendar()
    {
        remove_action("etn_after_single_event_meta", "etn_after_single_event_meta_add_to_calendar", 11);
    }
    add_action('init', 'remove_etn_add_to_calendar');
}


// woocommerce mini cart count icon
if (!function_exists('pixora_header_add_to_cart_fragment')) {
    function pixora_header_add_to_cart_fragment($fragments)
    {
        ob_start();
        ?>
        <span class="cart__count cartmini-item-count" id="tp-cart-item">
            <?php echo esc_html(WC()->cart->cart_contents_count); ?>
        </span>
        <?php
        $fragments['#tp-cart-item'] = ob_get_clean();

        return $fragments;
    }
}
add_filter('woocommerce_add_to_cart_fragments', 'pixora_header_add_to_cart_fragment');




// Disable default image sizes
function remove_default_image_sizes( $sizes ) {
    unset( $sizes['thumbnail'] );
    unset( $sizes['medium'] );
    unset( $sizes['medium_large'] );
    unset( $sizes['large'] );
    unset( $sizes['1536x1536'] );
    unset( $sizes['2048x2048'] );
    return $sizes;
}
add_filter( 'intermediate_image_sizes_advanced', 'remove_default_image_sizes' );

// Disable any additional image sizes set by themes/plugins
function stop_image_sizes_from_theme() {
    foreach ( get_intermediate_image_sizes() as $size ) {
        remove_image_size( $size );
    }
}
add_action( 'init', 'stop_image_sizes_from_theme', 100 );

add_filter( 'big_image_size_threshold', '__return_false' );



// image missing code
add_filter('pre_delete_attachment', 'prevent_deletion_of_elementor_images', 10, 2);

function prevent_deletion_of_elementor_images($delete, $post) {
    if ($post->post_type !== 'attachment') {
        return $delete;
    }

    global $wpdb;

    $attachment_id = $post->ID;

    // Get the file name from _wp_attached_file
    $file_name = $wpdb->get_var($wpdb->prepare(
        "SELECT meta_value FROM {$wpdb->postmeta}
         WHERE post_id = %d AND meta_key = '_wp_attached_file'",
        $attachment_id
    ));

    if (!$file_name) {
        return $delete; // No file name, allow deletion
    }

    // Check if that file name exists in any Elementor data
    $usage = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM {$wpdb->postmeta}
         WHERE meta_key = '_elementor_data' AND meta_value LIKE %s",
        '%' . $wpdb->esc_like($file_name) . '%'
    ));

    if ($usage > 0) {
        return false; // Prevent deletion — used in Elementor
    }

    return $delete; // Safe to delete
}

// pure_register_block_styles
function pure_register_block_styles()
{
    register_block_style(
        'core/image',
        array(
            'name' => 'fancy-border',
            'label' => __('Fancy Border', 'pixora'),
            'inline_style' => '',
        )
    );
}
add_action('init', 'pure_register_block_styles');

// register_block_pattern
function pixora_register_block_patterns()
{
    register_block_pattern(
        'pixora/hero-banner',
        array(
            'title' => __('Hero Banner', 'pixora'),
            'description' => _x('A full-width hero banner with heading and button.', 'Block pattern description', 'pixora'),
            'content' => '<!-- wp:cover {"overlayColor":"primary","minHeight":400,"contentPosition":"center center"} -->
            <div class="wp-block-cover" style="min-height:400px">
                <span aria-hidden="true" class="wp-block-cover__background has-primary-background-color has-background-dim-60 has-background-dim"></span>
                <div class="wp-block-cover__inner-container">
                    <!-- wp:heading {"textAlign":"center"} -->
                    <h2 class="has-text-align-center">Welcome to Our Website</h2>
                    <!-- /wp:heading -->

                    <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
                    <div class="wp-block-buttons">
                        <!-- wp:button -->
                        <div class="wp-block-button"><a class="wp-block-button__link">Get Started</a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
            </div>
            <!-- /wp:cover -->',
            'categories' => array('pixora-patterns'),
        )
    );
}
add_action('init', 'pixora_register_block_patterns');