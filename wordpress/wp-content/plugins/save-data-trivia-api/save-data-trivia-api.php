<?php
/*
Plugin Name: Save Trivia Data API
Description: API personalizada para guardar y consultar puntajes de trivias desde Unity WebGL.
Author: Lorena Muñoz
Version: 1.1
*/

if (!defined('ABSPATH')) exit;

register_activation_hook(__FILE__, function() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'trivia_scores';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id BIGINT UNSIGNED NULL,
        email VARCHAR(255) NULL,
        trivia_name VARCHAR(255) NOT NULL,
        score INT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
});

add_action('rest_api_init', function() {

    register_rest_route('savedata/v1', '/add', [
        'methods' => 'POST',
        'callback' => 'savedata_trivia_add_score',
        'permission_callback' => '__return_true'
    ]);

    register_rest_route('savedata/v1', '/ranking', [
        'methods' => 'GET',
        'callback' => 'savedata_trivia_get_ranking',
        'permission_callback' => '__return_true'
    ]);

    register_rest_route('savedata/v1', '/hasplayed', [
        'methods' => 'GET',
        'callback' => 'savedata_trivia_has_played',
        'permission_callback' => '__return_true'
    ]);

});

function savedata_trivia_add_score($request) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'trivia_scores';

    $logged_user_id = get_current_user_id();

    $user_id = intval($request->get_param('user_id')) ?: $logged_user_id;
    $email = sanitize_email($request->get_param('email'));
    $trivia_name = sanitize_text_field($request->get_param('trivia_name'));
    $score = intval($request->get_param('score'));

    if (empty($trivia_name) || !isset($score) || empty($email)) {
        return new WP_REST_Response([
            'success' => false,
            'error'   => 'missing_data',
            'message' => 'Faltan datos requeridos: trivia_name o score o email no enviados correctamente.',
            'received' => [
                'trivia_name' => $trivia_name,
                'score'       => $score,
                'email' => $email
            ]
        ], 400);
    }

    if ($score < 0) {
        return new WP_REST_Response([
            'success' => false,
            'error'   => 'invalid_score',
            'message' => 'El puntaje debe ser mayor que cero.',
            'received' => [
                'score' => $score
            ]
        ], 400);
    }

    $existing = $wpdb->get_var(
        $wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE user_id = %d AND trivia_name = %s",
            $user_id,
            $trivia_name
        )
    );

    if ($existing > 0) {
        return new WP_Error('already_played', 'Este usuario ya registró puntaje para esta trivia', ['status' => 400]);
    }

    date_default_timezone_set('America/Bogota');
    $wpdb->insert($table_name, [
        'user_id' => $user_id,
        'email' => $email,
        'trivia_name' => $trivia_name,
        'score' => $score,
        'created_at' => date('Y-m-d H:i:s')
    ]);


    return [
        'success' => true,
        'message' => 'Puntaje guardado correctamente',
        'data' => [
            'user_id' => $user_id,
            'email' => $email,
            'trivia_name' => $trivia_name,
            'score' => $score
        ]
    ];
}


function savedata_trivia_get_ranking($request) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'trivia_scores';

    $trivia_name = sanitize_text_field($request->get_param('trivia_name'));
    $limit = intval($request->get_param('limit'));

    if (empty($trivia_name)) {
        return new WP_Error('missing_trivia', 'Debe indicar el nombre de la trivia', ['status' => 400]);
    }

    $sql = $wpdb->prepare("SELECT * FROM $table_name WHERE trivia_name = %s ORDER BY score DESC", $trivia_name);
    if ($limit > 0) $sql .= $wpdb->prepare(" LIMIT %d", $limit);

    $results = $wpdb->get_results($sql);

    return [
        'success' => true,
        'count' => count($results),
        'data' => $results
    ];
}
add_shortcode('trivia_ranking', function($atts) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'trivia_scores';

    $atts = shortcode_atts([
        'trivia' => 'trivia_mundial0',
        'limit'  => 0
    ], $atts, 'trivia_ranking');

    $trivia_name = sanitize_text_field($atts['trivia']);
    $limit = intval($atts['limit']);

    $sql = $wpdb->prepare(
        "SELECT user_id, score, created_at
         FROM {$table_name}
         WHERE trivia_name = %s
         ORDER BY score DESC",
        $trivia_name
    );

    if ($limit > 0) {
        $sql .= " LIMIT " . intval($limit); 
    }

    $results = $wpdb->get_results($sql);

    if (empty($results)) {
        return '<p class="trivia-ranking__empty">No hay puntajes registrados aún para esta trivia.</p>';
    }

    $output  = '<div class="trivia-ranking"><table class="trivia-ranking__table">';
    $output .= '<thead><tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Cédula</th>
                    <th>PVD</th>
                    <th>Puntaje</th>
                    <th>Fecha</th>
                </tr></thead><tbody>';

    $pos = 1;
    foreach ($results as $row) {
        $user_id = intval($row->user_id);
        $user_info = get_userdata($user_id);

        $user_login = $user_info ? $user_info->user_login : '-';
        $first_name = $user_info ? $user_info->first_name : '';
        $pvd = $user_info ? get_user_meta($user_id, 'user_registration_NombrePDV', true) : '';

        $created_at = date('d/m/Y H:i:s', strtotime(get_date_from_gmt($row->created_at)));
        $row_class = $pos <= 3 ? 'trivia-ranking_row top3 row_'.$pos : 'trivia-ranking_row';

       $output .= sprintf(
            '<tr class="%s">
                <td>%d</td>
                <td>%s</td>
                <td>%s</td>
                <td>%s</td>
                <td>%d</td>
                <td>%s</td>
            </tr>',
            esc_attr($row_class),
            $pos++,
            esc_html($first_name),
            esc_html($user_login),            
            esc_html($pvd),
            intval($row->score),
            esc_html($created_at)
        );
    }

    $output .= '</tbody></table></div>';
    return $output;
});

add_shortcode('trivia_iframe', function($atts) {
    $atts = shortcode_atts([
        'url'   => ''
    ], $atts, 'trivia_iframe');

    if (empty($atts['url'])) {
        return '<p class="trivia-iframe__error">Debe especificar el atributo <code>url</code>.</p>';
    }

    $current_user = wp_get_current_user();
    $user_id = $current_user->ID ?: 0;
    $email = $current_user->user_email ?: '';

    $iframe_url = esc_url(add_query_arg([
        'user_id' => $user_id,
        'email'   => $email
    ], $atts['url']));

    return sprintf(
        '<iframe class="trivia-iframe" src="%s" style="border:none;"></iframe>',
        $iframe_url,
        esc_attr($atts['width']),
        esc_attr($atts['height'])
    );
});

function savedata_trivia_has_played($request) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'trivia_scores';

    $user_id = intval($request->get_param('user_id'));
    $trivia_name = sanitize_text_field($request->get_param('trivia_name'));

    if (empty($user_id) || empty($trivia_name)) {
        return new WP_REST_Response([
            'success' => false,
            'message' => 'Faltan parámetros: user_id o trivia_name'
        ], 400);
    }

    $existing = $wpdb->get_var(
        $wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE user_id = %d AND trivia_name = %s",
            $user_id,
            $trivia_name
        )
    );

    return new WP_REST_Response([
        'success' => true,
        'has_played' => $existing > 0 ? true : false
    ]);
}
