<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package pixora
 */

$post_id = get_queried_object_id();
$theme_bg_id = function_exists('tpmeta_field') ? tpmeta_field('pixora_theme_bg_color', $post_id) : '';

$theme_bg_color = '';
if ($theme_bg_id == 'dark') {
    $theme_bg_color = 'pixora-dark bf-dark';
} elseif ($theme_bg_id == 'light') {
    $theme_bg_color = 'pixora-light';
} elseif ($theme_bg_id == 'default') {
    $theme_bg_color = '';
}

$pixora_smooth_scroll = get_theme_mod('pixora_theme_smooth_scroll_switch', 'off');
$pixora_smooth_scroll_from_page = function_exists('tpmeta_field') ? tpmeta_field('pixora_smooth_scroll') : NULL;
$enable_smooth_scroll_condition = !empty($pixora_smooth_scroll_from_page) && $pixora_smooth_scroll_from_page == 'default' ? $pixora_smooth_scroll : $pixora_smooth_scroll_from_page;
$enable_smooth_scroll = ($enable_smooth_scroll_condition == 'on') ? true : false;
?>

<!doctype html>
<html <?php language_attributes(); ?> class="<?php echo esc_attr($theme_bg_color); ?>">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <?php if (is_singular() && pings_open(get_queried_object())): ?>
    <?php endif; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(' tp-magic-cursor'); ?>>

    <?php wp_body_open(); 
    $pixora_preloader = get_theme_mod('pixora_preloader_switch', false);
    $pixora_preloader_loading_text = get_theme_mod('pixora_preloader_loading_text', __('Loading', 'pixora'));
    $pixora_preloader_logo = get_theme_mod('pixora_preloader_logo', get_template_directory_uri() . '/assets/img/logo/preloader.png');

    $pixora_backtotop = get_theme_mod('pixora_backtotop_switch', false);

    //Blur overlay
    $global_overlay = get_theme_mod('pixora_theme_blur_overlay_switch', false);
    $page_overlay = function_exists('tpmeta_field') ? tpmeta_field('pixora_blur_footer_overlay') : NULL;
    $blur_overlay_condition = !empty($page_overlay) && $page_overlay == 'default' ? $global_overlay : $page_overlay;
    $enable_blur = ($blur_overlay_condition == 'on') ? true : false;



    $magic_cursor_switcher_theme = get_theme_mod('pixora_theme_magic_cursor_switch', false);
    $small_cursor_from_global = get_theme_mod('pixora_theme_magic_cursor_small_pointer', '#000');
    $big_cursor_from_global = get_theme_mod('pixora_theme_magic_cursor_big_pointer', '#fff');
    $cursor_text_from_global = get_theme_mod('pixora_theme_magic_cursor_text_color', '#000');

    $magic_cursor_from_page = function_exists('tpmeta_field') ? tpmeta_field('pixora_magic_cursor_from_page') : NULL;
    $small_cursor_from_page = function_exists('tpmeta_field') ? tpmeta_field('pixora_magic_cursor_from_page_small') : NULL;
    $big_cursor_from_page = function_exists('tpmeta_field') ? tpmeta_field('pixora_magic_cursor_from_page_big') : NULL;
    $cursor_text_from_page = function_exists('tpmeta_field') ? tpmeta_field('pixora_magic_cursor_text_color_from_page') : NULL;

    if ($magic_cursor_from_page == 'default') {
        $magic_cursor = $magic_cursor_switcher_theme;
        $small_cursor = $small_cursor_from_global;
        $big_cursor = $big_cursor_from_global;
        $text_color = $cursor_text_from_global;
    } elseif ($magic_cursor_from_page == 'on') {
        $magic_cursor = true;
        $small_cursor = $small_cursor_from_page;
        $big_cursor = $big_cursor_from_page;
        $text_color = $cursor_text_from_page;
    } else {
        $magic_cursor = false;
        $small_cursor = $small_cursor_from_global;
        $big_cursor = $big_cursor_from_global;
        $text_color = $cursor_text_from_global;
    }
    
    // set default from global
    $magic_cursor = false;
    $small_cursor = $small_cursor_from_global;
    $big_cursor = $big_cursor_from_global;
    $text_color = $cursor_text_from_global;

    if ($magic_cursor_from_page === 'default') {
        $magic_cursor = $magic_cursor_switcher_theme;
    } elseif ($magic_cursor_from_page === 'on') {
        $magic_cursor = true;
        $small_cursor = $small_cursor_from_page;
        $big_cursor = $big_cursor_from_page;
        $text_color = $cursor_text_from_page;
    }

    ?>

    <!-- Begin magic cursor -->
    <?php if ($magic_cursor): ?>
        <div id="magic-cursor" class="cursor-white-bg">
            <div id="ball" data-text-color="<?php echo esc_attr($text_color); ?>"
                style="background-color: <?php echo esc_attr($small_cursor); ?>"
                data-small-cursor="<?php echo esc_attr($small_cursor); ?>"
                data-big-cursor="<?php echo esc_attr($big_cursor); ?>"></div>
        </div>
    <?php endif; ?>
    <!-- End magic cursor -->

    <!-- preloader -->
    <?php if ($pixora_preloader): ?>
        <div id="loader" class="loader">
            <div class="loader__wrapper">
                <div class="loader__content">
                    <div class="loader__count">
                        <span class="count__text">0</span>
                        <span class="count__percent">%</span>
                    </div>
                </div>
                <span class="count__bdr"></span>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($pixora_backtotop): ?>
        <div class="back-to-top-wrapper">
            <button id="back_to_top" type="button" class="back-to-top-btn">
                <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11 6L6 1L1 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>
        </div>
    <?php endif; ?>
    <?php if ($enable_blur): ?>
        <div class="px-blur-bottom"></div>
    <?php endif; ?>

    <!-- header start -->
    <?php do_action('pixora_header_style'); ?>
    <!-- header end -->

    <?php if ($enable_smooth_scroll == 'on'): ?>
        <div id="smooth-wrapper">
            <div id="smooth-content">
            <?php endif; ?>
            <?php do_action('pixora_before_main_content'); ?>