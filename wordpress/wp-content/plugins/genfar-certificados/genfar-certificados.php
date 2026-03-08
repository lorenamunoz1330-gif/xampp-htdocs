<?php
/*
Plugin Name: Certificados desde Interacciones
Description: Descarga de certificados en PDF y CSV con shortcodes separados.
Author: Lorena Muñoz
Version: 2.0
*/

if (!defined('ABSPATH')) exit;

if (!class_exists('FPDF')) {
    $fpdf_path = plugin_dir_path(__FILE__) . 'fpdf186/fpdf.php';
    if (file_exists($fpdf_path)) {
        require_once $fpdf_path;
    }
}
add_action('init', function() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
});

function generar_certificado_pdf() {
    if (isset($_GET['descargar_certificado'])) {
        $nombre = sanitize_text_field($_GET['nombre'] ?? '');
        $fecha  = sanitize_text_field($_GET['fecha'] ?? '');
        if (empty($nombre) || empty($fecha)) return;

        $nombre = ucwords(strtolower($nombre));
        $pdf = new FPDF('L','mm','A4');
        $pdf->AddPage();

        $pdf->AddFont('Montserrat','B','Montserrat-Bold.php');

        $imagen_fondo = plugin_dir_path(__FILE__) .'certificados/certificado_'. $fecha.'.png';
        if(file_exists($imagen_fondo)) {
            $pdf->Image($imagen_fondo, 0, 0, 297, 210);
        }

        $pdf->SetTextColor(0, 0, 0); 
        $x = 46.5; $y = 78; $ancho = 220; $alto = 15;
        $tamano_fuente = 40;
        $pdf->SetFont('Montserrat','B',$tamano_fuente);

       $nombre_width = $pdf->GetStringWidth(utf8_decode($nombre));
        $x_centrado = (297 - $nombre_width) / 2; 
        $pdf->SetXY($x_centrado, $y);
        $pdf->Cell($nombre_width, $alto, utf8_decode($nombre), 0, 0, 'C');
      
        $fecha_formateada = strtolower(date_i18n('jF', strtotime($fecha)));

        $nombre_archivo = 'Certificado_' . preg_replace('/\s+/', '_', $nombre) . '_' . $fecha_formateada . '.pdf';

        $pdf->Output('D', $nombre_archivo);

        exit;
    }
}
add_action('template_redirect', 'generar_certificado_pdf');
function generar_certificados_csv() {
    if (isset($_GET['descargar_csv_analiticascertificado']) && !empty($_GET['fecha'])) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'interacciones_evento';
        $fecha = sanitize_text_field($_GET['fecha']);

        if ($fecha === 'todo') {
            $usuarios = $wpdb->get_results("SELECT nombre, correo, fecha FROM $table_name ORDER BY fecha DESC", ARRAY_A);
        } else {
            $usuarios = $wpdb->get_results(
                $wpdb->prepare("SELECT nombre, correo, fecha FROM $table_name WHERE fecha = %s", $fecha),
                ARRAY_A
            );
        }

        if ($usuarios) {
            header('Content-Type: text/csv; charset=UTF-8');
            header('Content-Disposition: attachment; filename="usuarios_analiticas_certificados_'.$fecha.'.csv"');

            $output = fopen('php://output', 'w');

            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($output, ['#','Nombre','Correo','Fecha']);

            foreach ($usuarios as $i => $u) {
                fputcsv($output, [$i+1, $u['nombre'], $u['correo'], $u['fecha']]);
            }
            fclose($output);
            exit;
        }
    }
}


add_action('template_redirect', 'generar_certificados_csv');
function certificados_tabla_shortcode() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'interacciones_evento';

    $fechas_db = $wpdb->get_col("SELECT DISTINCT fecha FROM $table_name ORDER BY fecha DESC");

    $usuarios = [];
    $fecha_seleccionada = $_GET['fecha'] ?? '';

    if ($fecha_seleccionada === 'todo') {
        $usuarios = $wpdb->get_results("SELECT nombre, correo, fecha FROM $table_name ORDER BY fecha DESC");
    } elseif ($fecha_seleccionada) {
        $usuarios = $wpdb->get_results(
            $wpdb->prepare("SELECT nombre, correo, fecha FROM $table_name WHERE fecha = %s", $fecha_seleccionada)
        );
    }

    ob_start();
    ?>
    <form method="GET">
        <label for="fecha">Selecciona la fecha del evento:</label>
        <select name="fecha" id="fecha" onchange="this.form.submit()">
            <option value="">-- Seleccionar --</option>
            <option value="todo" <?php selected($fecha_seleccionada, 'todo'); ?>>Todo</option>
            <?php foreach ($fechas_db as $fecha): ?>
                <option value="<?php echo esc_attr($fecha); ?>" <?php selected($fecha_seleccionada, $fecha); ?>>
                    <?php echo esc_html(date_i18n('d F Y', strtotime($fecha))); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if ($fecha_seleccionada && $usuarios): ?>
        <h3>
            <?php echo $fecha_seleccionada === 'todo' 
                ? 'Todos los usuarios registrados' 
                : 'Usuarios registrados para '.esc_html(date_i18n('d F Y', strtotime($fecha_seleccionada))); ?>
        </h3>

        <p>
            <a href="<?php echo esc_url(add_query_arg([
                'descargar_csv_analiticascertificado' => 1,
                'fecha' => $fecha_seleccionada
            ])); ?>" class="button button-primary button_descargar">
                Descargar CSV
            </a>
        </p>

        <table border="1" cellpadding="5" cellspacing="0" style="border-collapse:collapse;" class="tbl">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Fecha</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $i => $u): ?>
                    <tr>
                        <td><?php echo $i+1; ?></td>
                        <td><?php echo esc_html($u->fecha); ?></td>
                        <td><?php echo esc_html($u->nombre); ?></td>
                        <td><?php echo esc_html($u->correo); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif ($fecha_seleccionada): ?>
        <p>No hay usuarios registrados para esta fecha.</p>
    <?php endif;

    return ob_get_clean();
}

add_shortcode('certificados_tabla', 'certificados_tabla_shortcode');
function mis_certificados_shortcode() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'interacciones_evento';

    if (empty($_SESSION["login_correcto"]) || $_SESSION["login_correcto"] !== true) {
        if (!empty($_POST['correo_input'])) {
            $correo = sanitize_email($_POST['correo_input']);
            $_SESSION["correo_usuario"] = $correo;

            $certificados = $wpdb->get_results(
                $wpdb->prepare("SELECT nombre, fecha FROM $table_name WHERE correo = %s ORDER BY fecha DESC", $correo)
            );

            ob_start();
            if ($certificados) {
                echo '<h3 class="txt_certificados">Certificados para: '.esc_html($correo).'</h3>';
                foreach ($certificados as $c) {
                    echo '<div class="mis_certificados">';
                    echo '<span class="fecha_certificado">'.esc_html(date_i18n('d F Y', strtotime($c->fecha))).'</span>';
                    echo ' <a class="btn_certificado" href="'.esc_url(add_query_arg([
                        'descargar_certificado' => 1,
                        'nombre' => $c->nombre,
                        'fecha' => $c->fecha
                    ])).'">Descargar PDF</a>';
                    echo '</div>';
                }
            } else {
                echo '<p>No se encontraron certificados para ese correo.</p>';
            }
            return ob_get_clean();
        }

        return '
            <form method="POST">
                <label for="correo_input">Ingresa tu correo para ver tus certificados:</label><br>
                <input type="email" name="correo_input" id="correo_input" required>
                <button type="submit">Buscar certificados</button>
            </form>
        ';
    }

    $correo = sanitize_email($_SESSION["correo_usuario"]);
    $certificados = $wpdb->get_results(
        $wpdb->prepare("SELECT nombre, fecha FROM $table_name WHERE correo = %s ORDER BY fecha DESC", $correo)
    );

    ob_start();
    if ($certificados) {
        echo '<h3 class="txt_certificados">Mis certificados</h3>';
        foreach ($certificados as $c) {
            echo '<div class="mis_certificados">';
            echo '<span class="fecha_certificado">'.esc_html(date_i18n('d F Y', strtotime($c->fecha))).'</span>';
            echo ' <a class="btn_certificado" href="'.esc_url(add_query_arg([
                'descargar_certificado' => 1,
                'nombre' => $c->nombre,
                'fecha' => $c->fecha
            ])).'">Descargar PDF</a>';
            echo '</div>';
        }
    } else {
        echo '<p>No tienes certificados disponibles.</p>';
    }
    return ob_get_clean();
}

add_shortcode('mis_certificados', 'mis_certificados_shortcode');
