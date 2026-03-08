<?php
/*
Plugin Name: Botón en Tiempo Real
Description: Muestra un botón en el frontend controlado desde el admin en tiempo real.
Version: 4.1
Author: Lorena Muñoz
*/

if (!defined('ABSPATH')) exit;

// URL del servidor Socket.IO (tu servidor Node)
define('BRT_SOCKET_SERVER', 'https://socket.mundialdenegociosaltipal.com');

/**
 * Envía el estado del botón al servidor Node.js
 */
function brt_set_button_status($button, $status) {
    // Guardamos el estado en la base de datos por si se consulta después
    update_option("brt_mostrar_boton_$button", $status);

    // Preparamos los datos
    $data = [
        'button' => (string) $button,
        'show'   => (bool) $status
    ];

    // Enviamos el estado al servidor Node.js (endpoint /emit que debe existir en el servidor Node)
    $response = wp_remote_post(BRT_SOCKET_SERVER . '/emit', [
        'body'    => json_encode($data),
        'headers' => ['Content-Type' => 'application/json'],
        'timeout' => 3,
    ]);

    // Registro de errores
    if (is_wp_error($response)) {
        error_log('❌ Error al enviar al servidor Socket.IO: ' . $response->get_error_message());
    } else {
        error_log('✅ Estado del botón ' . $button . ' enviado correctamente.');
    }
}

/**
 * Registrar scripts (Socket.IO CDN + nuestro script)
 */
function brt_register_scripts() {
    // Registrar Socket.IO desde CDN
    wp_register_script(
        'brt-socketio',
        'https://cdn.socket.io/4.7.2/socket.io.min.js',
        array(),
        null,
        true
    );

    // Registrar nuestro archivo frontend (pero no lo encolamos aquí)
    $js_path = plugin_dir_path(__FILE__) . 'js/brt-frontend.js';
    $js_url  = plugin_dir_url(__FILE__) . 'js/brt-frontend.js';
    $ver = file_exists($js_path) ? filemtime($js_path) : false;

    wp_register_script(
        'brt-frontend',
        $js_url,
        array('brt-socketio'), // depende de socket.io
        $ver,
        true
    );
}
add_action('wp_enqueue_scripts', 'brt_register_scripts');


/**
 * Shortcode para mostrar los botones en frontend
 * [brt_boton]
 *
 * Encola los scripts registrados y pasa variables con wp_localize_script.
 * Retorna string vacío (el JS manipula elementos ya presentes en la página).
 */
add_shortcode('brt_boton', function() {
    // IDs que ya usabas en el JS original
    $uid0 = "trivia_id0";
    $uid1 = "trivia_id1";

    // Asegurarnos de que los scripts estén registrados (lo están por brt_register_scripts)
    // Encolar scripts
    wp_enqueue_script('brt-socketio');
    wp_enqueue_script('brt-frontend');

    // Pasar datos de PHP a JS
    $data = array(
        'socketServer' => BRT_SOCKET_SERVER,
        'uid0' => $uid0,
        'uid1' => $uid1,
    );
    wp_localize_script('brt-frontend', 'BRT_DATA', $data);

    // No devolvemos el <script> inline — el archivo JS hace el trabajo.
    return '';
});


/**
 * Página de configuración en el admin
 */
add_action('admin_menu', function() {
    add_menu_page(
        'Botón Tiempo Real',
        'Botón Tiempo Real',
        'manage_options',
        'brt-settings',
        'brt_admin_page',
        'dashicons-admin-generic',
        100
    );
});

/**
 * HTML de la página del admin
 */
function brt_admin_page() {
    if (!current_user_can('manage_options')) return;

    if (isset($_POST['brt_action']) && check_admin_referer('brt_nonce')) {
        $button = sanitize_text_field($_POST['button'] ?? '0');
        $status = ($_POST['brt_action'] === 'mostrar');
        brt_set_button_status($button, $status);
        echo '<div class="updated"><p>Estado del botón ' . esc_html($button) . ' actualizado.</p></div>';
    }

    $estado0 = get_option("brt_mostrar_boton_0", false);
    $estado1 = get_option("brt_mostrar_boton_1", false);
    ?>
    <div class="wrap">
        <h1>Botón en Tiempo Real</h1>

        <h2>Botón 0 TRIVIA MUNDIAL</h2>
        <p>Estado actual: <strong><?php echo $estado0 ? "Mostrado" : "Oculto"; ?></strong></p>
        <form method="post" style="margin-bottom:20px;">
            <?php wp_nonce_field('brt_nonce'); ?>
            <input type="hidden" name="button" value="0">
            <button name="brt_action" value="mostrar" class="button button-primary">Mostrar 0</button>
            <button name="brt_action" value="ocultar" class="button">Ocultar 0</button>
        </form>

        <h2>Botón 1 TRIVIA BOLTON</h2>
        <p>Estado actual: <strong><?php echo $estado1 ? "Mostrado" : "Oculto"; ?></strong></p>
        <form method="post">
            <?php wp_nonce_field('brt_nonce'); ?>
            <input type="hidden" name="button" value="1">
            <button name="brt_action" value="mostrar" class="button button-primary">Mostrar 1</button>
            <button name="brt_action" value="ocultar" class="button">Ocultar 1</button>
        </form>
    </div>
    <?php
}
