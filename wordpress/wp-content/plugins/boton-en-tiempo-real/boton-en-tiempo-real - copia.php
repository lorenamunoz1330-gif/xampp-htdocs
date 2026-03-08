<?php
/*
Plugin Name: Botón en Tiempo Real
Description: Muestra un botón en el frontend controlado desde el admin en tiempo real.
Version: 4.1
Author: Lorena Muñoz
*/

if (!defined('ABSPATH')) exit;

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

    // Enviamos el estado al servidor Node.js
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
 * Shortcode para mostrar los botones en frontend
 * [brt_boton]
 */
add_shortcode('brt_boton', function() {
    $uid0 = "trivia_id0";
    $uid1 = "trivia_id1";

    return <<<HTML
<script src="https://cdn.socket.io/4.7.2/socket.io.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const trivia0 = document.getElementById("{$uid0}");
    const trivia1 = document.getElementById("{$uid1}");
    const btn_trivia0 = document.getElementById("btn-{$uid0}");
    const btn_trivia1 = document.getElementById("btn-{$uid1}");

    const socket = io("https://socket.mundialdenegociosaltipal.com/");

    socket.on("connect", () => {
        console.log("✅ Conectado al servidor con ID:", socket.id);
    });

    socket.on("estadoBoton", (data) => {
        console.log("📩 Estado recibido:", data);

        // BOTÓN 0
        if (data.button === '0') {
            if (trivia0) trivia0.style.display = data.show ? "block" : "none";
            if (btn_trivia0) btn_trivia0.style.display = data.show ? "block" : "none";
            if (data.show && trivia1) trivia1.style.display = "none";
            if (data.show && btn_trivia1) btn_trivia1.style.display = "none";
        }

        // BOTÓN 1
        if (data.button === '1') {
            if (trivia1) trivia1.style.display = data.show ? "block" : "none";
            if (btn_trivia1) btn_trivia1.style.display = data.show ? "block" : "none";
            if (data.show && trivia0) trivia0.style.display = "none";
            if (data.show && btn_trivia0) btn_trivia0.style.display = "none";
        }
    });
});
</script>
HTML;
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
    if (isset($_POST['brt_action']) && check_admin_referer('brt_nonce')) {
        $button = $_POST['button'] ?? '0';
        $status = $_POST['brt_action'] === 'mostrar';
        brt_set_button_status($button, $status);
        echo '<div class="updated"><p>Estado del botón ' . esc_html($button) . ' actualizado.</p></div>';
    }

    $estado0 = get_option("brt_mostrar_boton_0", false);
    $estado1 = get_option("brt_mostrar_boton_1", false);
    ?>
    <div class="wrap">
        <h1>Botón en Tiempo Real</h1>

        <h2>Botón 0</h2>
        <p>Estado actual: <strong><?php echo $estado0 ? "Mostrado" : "Oculto"; ?></strong></p>
        <form method="post" style="margin-bottom:20px;">
            <?php wp_nonce_field('brt_nonce'); ?>
            <input type="hidden" name="button" value="0">
            <button name="brt_action" value="mostrar" class="button button-primary">Mostrar 0</button>
            <button name="brt_action" value="ocultar" class="button">Ocultar 0</button>
        </form>

        <h2>Botón 1</h2>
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
