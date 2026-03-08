<?php
/*
Plugin Name: Avatar AI Asistente
Description: Shortcode + REST API para mostrar y controlar avatar Unity con Convai.
Version: 1.1
Author: Lorena Muñoz
*/

if (!defined('ABSPATH')) exit; // Evitar acceso directo

// =============================
// Registrar Rutas REST API
// =============================
add_action('rest_api_init', function () {
    // POST: actualizar configuración
    register_rest_route('avatarai/v1', '/update', array(
        'methods' => 'POST',
        'callback' => 'avatarai_post_update',
        'permission_callback' => '__return_true',
    ));

    // GET: obtener configuración actual
    register_rest_route('avatarai/v1', '/settings', array(
        'methods' => 'GET',
        'callback' => 'avatarai_get_settings',
        'permission_callback' => '__return_true',
    ));
});

// =============================
// POST /update → recibe convai_id + avatar y los guarda
// =============================
function avatarai_post_update(WP_REST_Request $request) {
    $convai_id = sanitize_text_field($request->get_param('convai_id'));
    $avatar = sanitize_text_field($request->get_param('avatar'));

    // Guardar en opciones de WordPress
    update_option('avatarai_convai_id', $convai_id);
    update_option('avatarai_avatar', $avatar);

    return array(
        'status' => 'ok',
        'mensaje' => 'Datos recibidos y guardados correctamente',
        'data' => array(
            'convai_id' => $convai_id,
            'avatar' => $avatar
        )
    );
}

// =============================
// GET /settings → devuelve convai_id + avatar actuales
// =============================
function avatarai_get_settings(WP_REST_Request $request) {
    return array(
        'convai_id' => get_option('avatarai_convai_id', 'default_id'),
        'avatar' => get_option('avatarai_avatar', 'man')
    );
}

// =============================
// Shortcode: [avatar_ai convai_id="123" avatar="mujer" width="400" height="600"]
// =============================
function avatar_ai_shortcode($atts) {
    $atts = shortcode_atts(array(
        'convai_id' => get_option('avatarai_convai_id', ''), // valor guardado o vacío
        'avatar' => get_option('avatarai_avatar', 'man'),
        'width' => '400',
        'height' => '600',
    ), $atts, 'avatar_ai');

    $base_url = 'https://ezpheratech.com/pruebas/testAvatarflotante/AvatarSiluetaV0.0.2/';

    $url = $base_url . '?convai_id=' . urlencode($atts['convai_id']) . '&avatar=' . urlencode($atts['avatar']);

    return '<iframe src="' . esc_url($url) . '" width="' . esc_attr($atts['width']) . '" height="' . esc_attr($atts['height']) . '" style="border:none;" allow="microphone; xr"></iframe>';
}
add_shortcode('avatar_ai', 'avatar_ai_shortcode');
