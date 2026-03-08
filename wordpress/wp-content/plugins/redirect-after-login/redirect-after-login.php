<?php
/*
Plugin Name: Redirect to Original Page After Login
Description: Redirige al usuario automáticamente a la página que intentó visitar antes de iniciar sesión. Si inicia sesión directamente en /mi-cuenta/, lo envía a /evento/.
Author: Lorena Muñoz
Version: 1.5
*/

if (!defined('ABSPATH')) exit;

add_action('init', function() {
    if (!session_id()) session_start();

    if (!is_user_logged_in()) {
        $current_url = esc_url($_SERVER['REQUEST_URI']);

        if (
            strpos($current_url, '/mi-cuenta') === false &&
            strpos($current_url, '/registro') === false &&
            strpos($current_url, '/ingresar') === false &&
            strpos($current_url, 'wp-admin') === false
        ) {
            $_SESSION['redirect_after_login'] = home_url($current_url);
        }
    }
});

add_action('wp_login', function($user_login, $user) {
    if (!session_id()) session_start();

    if (isset($_SESSION['redirect_after_login']) && !empty($_SESSION['redirect_after_login'])) {
        $redirect_url = $_SESSION['redirect_after_login'];
        unset($_SESSION['redirect_after_login']);
        wp_safe_redirect($redirect_url);
        exit;
    }

    $default_redirect = home_url('/evento/');
    wp_safe_redirect($default_redirect);
    exit;
}, 99, 2);
