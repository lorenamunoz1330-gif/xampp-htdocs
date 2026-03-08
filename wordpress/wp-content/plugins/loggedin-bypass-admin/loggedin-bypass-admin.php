<?php
/**
 * Plugin Name: Loggedin Bypass Admin
 * Description: Permite que los administradores y editores no tengan límite de sesiones activas en LoggedIn.
 * Author: Lorena Muñoz
 * Version: 1.0
 */

add_filter('loggedin_bypass', function ($bypass, $user_id) {
    $user = get_userdata($user_id);
    
    if ($user && array_intersect(['administrator', 'editor'], (array) $user->roles)) {
        return true; // 🔓 Sin límite
    }
    
    return $bypass;
}, 10, 2);
