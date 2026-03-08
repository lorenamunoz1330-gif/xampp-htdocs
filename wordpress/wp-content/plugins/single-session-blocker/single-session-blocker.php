<?php
/*
Plugin Name: Single Session Blocker
Description: Previene que usuarios con rol "subscriber" inicien sesión si ya tienen una sesión activa.
Version: 2.0
Author: Lorena Muñoz
*/

if (!defined('ABSPATH')) exit;

add_action('init', function() {
    if (!session_id()) {
        session_start();
    }
});

add_filter('wp_authenticate_user', 'ssb_prevenir_sesion_duplicada', 10, 2);
function ssb_prevenir_sesion_duplicada($user, $password) {
    if (!($user instanceof WP_User)) {
        return $user;
    }

    if (!in_array('subscriber', (array) $user->roles)) {
        return $user;
    }

    if (class_exists('WP_Session_Tokens')) {
        $sessions = WP_Session_Tokens::get_instance($user->ID);
        $all_sessions = $sessions->get_all();

        if (empty($all_sessions)) {
            return $user;
        }

        $current = session_id();
        $otroActivo = false;
        foreach ($all_sessions as $token => $info) {
            if ($token !== $current) {
                $otroActivo = true;
                break;
            }
        }

        if ($otroActivo) {
            return new WP_Error(
                'sesion_duplicada',
                'Este usuario ya tiene una sesión activa. Debes cerrar la otra sesión para ingresar.'
            );
        }
    }

    return $user;
}
