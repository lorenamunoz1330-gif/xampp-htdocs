<?php
/*
Plugin Name: Usuarios viendo el En Vivo
Description: Muestra qué usuarios tienen abierta la página del en vivo y guarda el historial de conexión/desconexión.
Version: 1.3
Author: Lorena Muñoz
*/

if (!defined('ABSPATH')) exit;

register_activation_hook(__FILE__, function() {
    global $wpdb;
    $table = $wpdb->prefix . 'en_vivo_status';

    $wpdb->query("
        CREATE TABLE IF NOT EXISTS $table (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            user_id bigint(20) unsigned NOT NULL,
            user_login varchar(100) NOT NULL,
            user_email varchar(200) DEFAULT '',
            estado varchar(20) DEFAULT 'desconectado',
            last_update datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY user_id (user_id)
        ) DEFAULT CHARSET=utf8mb4;
    ");
});

add_action('init', function() {
    if (!session_id()) @session_start();
}, 1);

add_action('wp_ajax_update_en_vivo_status', 'update_en_vivo_status');
add_action('wp_ajax_nopriv_update_en_vivo_status', 'update_en_vivo_status');

function update_en_vivo_status() {
    if (!is_user_logged_in()) wp_send_json_error();

    global $wpdb;
    $user_id = get_current_user_id();
    $table = $wpdb->prefix . 'en_vivo_status';
    $status = sanitize_text_field($_POST['status'] ?? 'desconectado');

    $user = wp_get_current_user();
    date_default_timezone_set('America/Bogota');
    $fecha = date('Y-m-d H:i:s');

    $wpdb->replace(
        $table,
        [
            'user_id' => $user_id,
            'user_login' => $user->user_login,
            'user_email' => $user->user_email,
            'estado' => $status,
            'last_update' => $fecha,
        ],
        ['%d', '%s', '%s', '%s', '%s']
    );

    wp_send_json_success();
}

add_shortcode('usuarios_en_vivo', function() {
    global $wpdb;
    $table = $wpdb->prefix . 'en_vivo_status';

    $rows = $wpdb->get_results("SELECT * FROM $table ORDER BY estado DESC, last_update DESC");
    $viendo = $wpdb->get_var("SELECT COUNT(*) FROM $table WHERE estado='viendo'");

    ob_start();
    ?>
    <div style="font-family: Arial; margin: 10px 0;">
        <h3>🔵 Usuarios viendo el en vivo: <?php echo intval($viendo); ?></h3>
        <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width:100%; text-align:left;">
            <thead style="background:#f3f3f3;">
                <tr>
                    <th>Documento</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Estado</th>
                    <th>Última actualización</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($rows): ?>
                    <?php foreach ($rows as $r): 
                        $first_name = get_user_meta($r->user_id, 'first_name', true);
                            $nombre = $first_name ?: '(Sin nombre)';
                        ?>
                        
                        <tr>
                            <td><?php echo esc_html($r->user_login); ?></td>
                             <td><?php echo esc_html($first_name); ?></td>
                            <td><?php echo esc_html($r->user_email); ?></td>
                            <td style="color:<?php echo $r->estado === 'viendo' ? 'green' : 'gray'; ?>">
                                <?php echo esc_html(ucfirst($r->estado)); ?>
                            </td>
                            <td><?php echo esc_html($r->last_update); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4">Sin registros aún.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
    return ob_get_clean();
});

add_action('wp_footer', function() {
    if (!is_user_logged_in()) return;

    $pagina_en_vivo = '/evento/';

    if (strpos($_SERVER['REQUEST_URI'], $pagina_en_vivo) === false) return;
    ?>
    <script>
    fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=update_en_vivo_status&status=viendo'
    });

    window.addEventListener('beforeunload', function() {
        navigator.sendBeacon(
            '<?php echo admin_url('admin-ajax.php'); ?>',
            new URLSearchParams({
                'action': 'update_en_vivo_status',
                'status': 'desconectado'
            })
        );
    });
    </script>
    <?php
});
