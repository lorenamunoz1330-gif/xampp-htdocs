<?php
/*
Plugin Name: AvatarConvai Logger
Description: Receives JSON from Unity (AvatarConvai) and stores it in the database.
Author: Lorena Muñoz
Version: 1.0
*/

if (!defined('ABSPATH')) {
    exit; 
}

register_activation_hook(__FILE__, 'acl_create_table');
function acl_create_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'avatarconvai_logs';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id BIGINT(20) NOT NULL AUTO_INCREMENT,
        json_data LONGTEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

add_action('rest_api_init', function () {
    register_rest_route('avatarconvai/v1', '/log', array(
        'methods' => 'POST',
        'callback' => 'acl_receive_json',
        'permission_callback' => '__return_true', 
    ));
});

function acl_receive_json($request) {
    $data = $request->get_json_params();
    if (!$data) {
        return new WP_REST_Response(['error' => 'No JSON received'], 400);
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'avatarconvai_logs';

    $wpdb->insert(
        $table_name,
        [
            'json_data' => wp_json_encode($data),
        ]
    );

    return new WP_REST_Response(['success' => true], 200);
}
