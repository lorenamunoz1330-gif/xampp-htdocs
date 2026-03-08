<?php

/**
 * pixora_scripts description
 * @return [type] [description]
 */
function pixora_scripts()
{


    /**
     * all css files
     */
    wp_enqueue_style('pixora-fonts', pixora_fonts_url(), array());
    if (is_rtl()) {
        wp_enqueue_style('bootstrap-rtl', PIXORA_THEME_CSS_DIR . 'bootstrap-rtl.css', array());
    } else {
        wp_enqueue_style('bootstrap', PIXORA_THEME_CSS_DIR . 'bootstrap.css', array());
    }
    wp_enqueue_style('font-awesome-pro', PIXORA_THEME_CSS_DIR . 'font-awesome-pro.css', []);
    wp_enqueue_style('swiper-bundle', PIXORA_THEME_CSS_DIR . 'swiper-bundle.css', []);
    wp_enqueue_style('swiper-gl', PIXORA_THEME_CSS_DIR . 'swiper-gl.css', []);
    wp_enqueue_style('magnific-popup', PIXORA_THEME_CSS_DIR . 'magnific-popup.css', []);
    wp_enqueue_style('spacing-pixora', PIXORA_THEME_CSS_DIR . 'spacing.css', []);
    wp_enqueue_style('slick', PIXORA_THEME_CSS_DIR . 'slick.css', []);
    wp_enqueue_style('nice-select', PIXORA_THEME_CSS_DIR . 'nice-select.css', []);
    wp_enqueue_style('pixora-atropos', PIXORA_THEME_CSS_DIR . 'atropos.min.css', []);
    wp_enqueue_style('pixora-unit', PIXORA_THEME_CSS_DIR . 'pixora-unit.css', [], time());
    wp_enqueue_style('pixora-core', PIXORA_THEME_CSS_DIR . 'pixora-core.css', [], time());
    wp_enqueue_style('pixora-custom-image', PIXORA_THEME_CSS_DIR . 'custom-image.css', []);
    wp_enqueue_style('pixora-shop', PIXORA_THEME_CSS_DIR . 'shop.css', []);
    wp_enqueue_style('pixora-custom-mediaquery', PIXORA_THEME_CSS_DIR . 'pixora-custom-mediaquery.css', []);
    wp_enqueue_style('pixora-style', get_stylesheet_uri());

    // all js
    wp_enqueue_script('bootstrap-bundle', PIXORA_THEME_JS_DIR . 'bootstrap-bundle.js', ['jquery'], '', true);
    wp_enqueue_script('swiper-bundle', PIXORA_THEME_JS_DIR . 'swiper-bundle.js', ['jquery'], false, true);
    wp_enqueue_script('plugin', PIXORA_THEME_JS_DIR . 'plugin.js', ['jquery'], '', true);
    wp_enqueue_script('three', PIXORA_THEME_JS_DIR . 'three.js', [], false, true);
    wp_enqueue_script('pixora-webgl', PIXORA_THEME_JS_DIR . 'webgl.js', ['three'], false, true);
    wp_enqueue_script('slick', PIXORA_THEME_JS_DIR . 'slick.js', ['jquery'], false, true);
    wp_enqueue_script('scroll-magic', PIXORA_THEME_JS_DIR . 'scroll-magic.js', ['jquery'], false, true);
    wp_enqueue_script('hover-effect', PIXORA_THEME_JS_DIR . 'hover-effect.umd.js', ['jquery'], false, true);
    wp_enqueue_script('magnific-popup', PIXORA_THEME_JS_DIR . 'magnific-popup.js', ['jquery'], '', true);
    wp_enqueue_script('nice-select', PIXORA_THEME_JS_DIR . 'nice-select.js', ['jquery'], '', true);
    wp_enqueue_script('purecounter', PIXORA_THEME_JS_DIR . 'purecounter.js', ['jquery'], '', true);
    wp_enqueue_script('isotope-pkgd', PIXORA_THEME_JS_DIR . 'isotope-pkgd.js', ['imagesloaded'], false, true);
    wp_enqueue_script('matter', PIXORA_THEME_JS_DIR . 'matter.js', ['jquery'], false, true);
    wp_enqueue_script('throwable', PIXORA_THEME_JS_DIR . 'throwable.js', ['jquery'], false, true);
    wp_enqueue_script('ripple', PIXORA_THEME_JS_DIR . 'ripple.js', ['jquery'], time(), true);
    wp_enqueue_script('pixora-slider-active', PIXORA_THEME_JS_DIR . 'slider-active.js', ['jquery'], false, true);
    wp_enqueue_script('pixora-slider-active-px', PIXORA_THEME_JS_DIR . 'slider-active-px.js', ['jquery'], false, true);
    wp_enqueue_script('tp-cursor', PIXORA_THEME_JS_DIR . 'tp-cursor.js', ['jquery'], false, true);
    wp_enqueue_script('atropos', PIXORA_THEME_JS_DIR . 'atropos.js', ['jquery'], false, true);
    wp_enqueue_script('observer', PIXORA_THEME_JS_DIR . 'Observer.min.js', ['jquery'], false, true);
    wp_enqueue_script('parallax', PIXORA_THEME_JS_DIR . 'parallax-scroll.js', ['jquery'], false, true);
    wp_enqueue_script('splitting', PIXORA_THEME_JS_DIR . 'splitting.min.js', ['jquery'], false, true);
    wp_enqueue_script('pixora-main', PIXORA_THEME_JS_DIR . 'main.js', ['jquery'], time(), true);
    wp_enqueue_script('pixora-main-px', PIXORA_THEME_JS_DIR . 'main-px.js', ['jquery', 'ripple', 'pixora-webgl', 'imagesloaded'], time(), true);
    wp_enqueue_script('split-type', PIXORA_THEME_JS_DIR . 'split-type.js');
    wp_enqueue_script('swiper-gl', PIXORA_THEME_JS_DIR . 'swiper-gl.js');
    wp_enqueue_script_module('pixora-parallax-slider', PIXORA_THEME_JS_DIR . 'parallax-slider.js');
    wp_enqueue_script('pixora-distortion-depend', PIXORA_THEME_JS_DIR . 'distortion-img-depend.js');
    wp_enqueue_script_module('pixora-distortion', PIXORA_THEME_JS_DIR . 'distortion-img.js');
    wp_enqueue_script_module('pixora-portfolio-slider-1', PIXORA_THEME_JS_DIR . 'portfolio-slider-1.js');
    wp_enqueue_script_module('img-revel', PIXORA_THEME_JS_DIR . 'img-revel/index.js');
    wp_enqueue_script_module('skew-slider', PIXORA_THEME_JS_DIR . 'skew-slider/index.js');
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'pixora_scripts');

/*
Register Fonts
 */
function pixora_fonts_url() {
    $font_url = '';

    /*
    Translators: If there are characters in your language that are not supported
    by chosen font(s), translate this to 'off'. Do not translate into your own language.
     */
    if ( 'off' !== _x( 'on', 'Google font: on or off', 'pixora' ) ) {
        $font_url = 'https://fonts.googleapis.com/css2?'. urlencode('family=Inter:wght@300;400;500;600;700;800&family=Besley:wght@400;500;600;700;800&family=Space+Grotesk:wght@300;400;500;600;700&family=Playfair+Display:wght@300;400;500;600;700;800&family=Satisfy:wght@400&family=Teko:wght@300;400;500;600;700&family=Phudu:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&family=Onest:wght@300;400;500;600;700;800&display=swap');
    }
    return $font_url;
}