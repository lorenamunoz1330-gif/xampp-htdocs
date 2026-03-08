<?php
/*
Plugin Name: Interacciones Evento con Tiempo
Version:     1.1
Description: Plugin para guardar interacciones de usuarios con fecha, nombre y correo después de un tiempo.
Author:      Lorena Muñoz
*/

if ( ! defined( 'ABSPATH' ) ) exit;

function interacciones_start_session() {
    if( !session_id() ) session_start();
}
add_action('init', 'interacciones_start_session');

function interacciones_create_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'interacciones_evento';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        nombre varchar(255) NOT NULL,
        correo varchar(255) NOT NULL,
        fecha date NOT NULL,
        fecha_creacion datetime NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta( $sql );
}
register_activation_hook(__FILE__, 'interacciones_create_table');

function interacciones_guardar_con_tiempo_shortcode($atts) {
    if (!isset($_SESSION["login_correcto"]) || $_SESSION["login_correcto"] !== true) {
        return "<p>No estás logueado.</p>";
    }

    $atts = shortcode_atts([
        'fecha'  => date('Y-m-d'),
        'tiempo' => 15  
    ], $atts);

    $correo = sanitize_text_field($_SESSION["correo_usuario"]);
    $nombre = sanitize_text_field($_SESSION["nombre_completo"] ?? 'Usuario');
    $fecha  = sanitize_text_field($atts['fecha']);
    $tiempo_ms = intval($atts['tiempo']) * 60000;

    ob_start();
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'action=interacciones_guardar_ajax&correo=<?php echo urlencode($correo); ?>&nombre=<?php echo urlencode($nombre); ?>&fecha=<?php echo urlencode($fecha); ?>'
            });
        }, <?php echo $tiempo_ms; ?>);
    });
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('guardar_asistencia', 'interacciones_guardar_con_tiempo_shortcode');

function interacciones_guardar_ajax_callback() {
    if (!isset($_POST['correo']) || !isset($_POST['fecha']) || !isset($_POST['nombre'])) wp_die();

    $correo = sanitize_text_field($_POST['correo']);
    $nombre = sanitize_text_field($_POST['nombre']);
    $fecha  = sanitize_text_field($_POST['fecha']);

    global $wpdb;
    $table_name = $wpdb->prefix . 'interacciones_evento';

    $existe = $wpdb->get_var(
        $wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE correo = %s AND fecha = %s",
            $correo, $fecha
        )
    );

    if (!$existe) {
        $wpdb->insert(
            $table_name,
            [
                'nombre' => $nombre,
                'correo' => $correo,
                'fecha' => $fecha,
                'fecha_creacion' => current_time('mysql')
            ],
            ['%s','%s','%s','%s']
        );
    }

    wp_die();
}
add_action('wp_ajax_interacciones_guardar_ajax', 'interacciones_guardar_ajax_callback');
add_action('wp_ajax_nopriv_interacciones_guardar_ajax', 'interacciones_guardar_ajax_callback');
