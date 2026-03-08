<?php
/*
Plugin Name: Trivia Popup
Description: Muestra trivias en pop-up mediante iframe con datos de usuario y control en tiempo real.
Version: 2.3
Author: Lorena Muñoz
*/

if (!defined('ABSPATH')) exit;

add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style(
        'trivia-popup-css',
        plugin_dir_url(__FILE__) . 'css/trivia-popup.css',
        [],
        '1.2'
    );

    wp_enqueue_script(
        'trivia-popup-js',
        plugin_dir_url(__FILE__) . 'js/trivia-popup.js',
        ['jquery'],
        '1.2',
        true
    );
});

add_shortcode('trivia_iframe2', function($atts) {
    $atts = shortcode_atts([
        'url' => '',
        'button_text' => 'Ver Trivia',
        'trivia_id' => 0, 
    ], $atts, 'trivia_iframe2');

    if (empty($atts['url'])) {
        return '<p class="trivia-iframe__error">Debe especificar el atributo <code>url</code>.</p>';
    }

    $button_id = intval($atts['trivia_id']);
    $is_open = get_option("brt_mostrar_boton_{$button_id}", false);

    $current_user = wp_get_current_user();
    $user_id = $current_user->ID ?: 0;
    $email = $current_user->user_email ?: '';

    $iframe_url = esc_url(add_query_arg([
        'user_id' => $user_id,
        'email'   => $email
    ], $atts['url']));

    $popup_id = "trivia_id" . $button_id;
    $closed_image_h = 'https://mundialdenegociosaltipal.com/wp-content/uploads/2025/10/Trivia_finalizoH.jpg';
    $closed_image_v = 'https://mundialdenegociosaltipal.com/wp-content/uploads/2025/10/Trivia_finalizoV.jpg';

    
    $closed_image_h_esc = esc_url($closed_image_h);
    $closed_image_v_esc = esc_url($closed_image_v);

    ob_start(); ?>

    <button class="trivia-popup-btn" data-popup-id="<?php echo esc_attr($popup_id); ?>" id="btn-<?php echo esc_attr($popup_id); ?>">
        <?php echo esc_html($atts['button_text']); ?>
    </button>

    <div class="trivia-popup-overlay" id="<?php echo esc_attr($popup_id); ?>">
        <div class="trivia-popup-content">
            <span class="trivia-popup-close">&times;</span>

            <?php if (!$is_open): ?>
                <img
                class="trivia-closed-image"
                id="trivia_closed_image_<?php echo esc_attr($popup_id); ?>"
                src="<?php echo $closed_image_h_esc; ?>"
                alt="Trivia cerrada"
                data-h="<?php echo $closed_image_h_esc; ?>"
                data-v="<?php echo $closed_image_v_esc; ?>"
                style="width:100%;height:100%;object-fit:cover;display:block;border-radius:20px;"
                >
            <?php else: ?>

                <iframe src="<?php echo esc_url($iframe_url); ?>" class="trivia-iframe"></iframe>
            <?php endif; ?>
        </div>
    </div>

    <?php
    return ob_get_clean();
});
