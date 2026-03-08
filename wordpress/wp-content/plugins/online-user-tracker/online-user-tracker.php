<?php
/*
Plugin Name: Online User Tracker
Description: Tracks all user sessions (start, last activity, duration) and shows admin-only active users and session history.
Version: 1.1
Author: Lorena Muñoz
*/

if (!defined('ABSPATH')) exit;

add_action('init', function(){
    if (!session_id()) @session_start();
}, 1);

add_action('wp_login', function($user_login, $user){
    $sid = session_id() ?: uniqid('sess_', true);
    if (!session_id()) { @session_id($sid); @session_start(); }

    $sessions = get_user_meta($user->ID, 'ous_sessions', true) ?: [];
    $sessions[$sid] = [
        'start' => time(),
        'last'  => time(),
        'ip'    => $_SERVER['REMOTE_ADDR'] ?? '',
        'ua'    => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
    ];
    update_user_meta($user->ID, 'ous_sessions', $sessions);

    $history = get_user_meta($user->ID, 'ous_sessions_history', true) ?: [];
    $history[] = [
        'session_id' => $sid,
        'start' => time(),
        'last' => time(),
        'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
        'ua' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
    ];
    update_user_meta($user->ID, 'ous_sessions_history', $history);

}, 10, 2);

add_action('init', function(){
    if (!is_user_logged_in()) return;
    $user_id = get_current_user_id();
    $sid = session_id();
    if (!$sid) return;

    $sessions = get_user_meta($user_id, 'ous_sessions', true) ?: [];
    if (isset($sessions[$sid])) {
        $sessions[$sid]['last'] = time();
        $sessions[$sid]['ip'] = $_SERVER['REMOTE_ADDR'] ?? $sessions[$sid]['ip'];
        $sessions[$sid]['ua'] = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);
        update_user_meta($user_id, 'ous_sessions', $sessions);
    }

    $history = get_user_meta($user_id, 'ous_sessions_history', true) ?: [];
    foreach ($history as &$h) {
        if ($h['session_id'] === $sid) {
            $h['last'] = time();
            break;
        }
    }
    update_user_meta($user_id, 'ous_sessions_history', $history);
});

add_action('wp_logout', function(){
    $user_id = get_current_user_id();
    $sid = session_id();
    if (!$user_id || !$sid) return;

    $sessions = get_user_meta($user_id, 'ous_sessions', true) ?: [];
    if (isset($sessions[$sid])) {
        unset($sessions[$sid]);
        update_user_meta($user_id, 'ous_sessions', $sessions);
    }
});

function ous_get_active_sessions($idle_seconds = 300){
    $active = [];
    $users = get_users(['fields' => 'ID']);
    foreach ($users as $uid) {
        $sessions = get_user_meta($uid, 'ous_sessions', true) ?: [];
        foreach ($sessions as $sid => $info) {
            if (time() - $info['last'] <= $idle_seconds) {
                $user = get_userdata($uid);
                $active[] = [
                    'user_id' => $uid,
                    'login' => $user->user_login,
                    'name' => $user->first_name,
                    'email' => $user->user_email,
                    'role' => implode(', ', $user->roles),
                    'session_id' => $sid,
                    'start' => $info['start'],
                    'last' => $info['last'],
                    'ip' => $info['ip'],
                    'ua' => $info['ua'],
                ];
            }
        }
    }
    return $active;
}

add_shortcode('active_users', function($atts){
    //if (!current_user_can('manage_options')) return '<p>No permission.</p>';

    $idle = intval($atts['idle'] ?? 300);
    $active = ous_get_active_sessions($idle);
    if (!$active) return '<p>No users online.</p>';

    $users = [];
    foreach ($active as $a) {
        $users[$a['user_id']] = $a;
    }

    $count = count($users);
    $html = '<p><strong>Total usuarios conectados: '.$count.'</strong></p>';
    $html .= '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100%;">';
    $html .= '<tr style="background: #f0f0f0;"><th>#</th><th>Nombre</th><th>Documento</th><th>Correo</th><th>Estado</th><th>Cerrar sesión</th></tr>';

    $i = 1;
    foreach ($users as $user) {
        $html .= '<tr>';
        $html .= '<td style="text-align:center;">'.$i.'</td>';
        $html .= '<td>'.esc_html($user['name']).'</td>';
        $html .= '<td>'.esc_html($user['login']).'</td>';
        $html .= '<td>'.esc_html($user['email']).'</td>';
        $html .= '<td style="color:green; font-weight:bold;">Conectado</td>';
        $html .= '<td><button class="ous-logout-user" data-user="'.esc_attr($user['user_id']).'">Cerrar sesión</button></td>';
        $html .= '</tr>';
        $i++;
    }

    $html .= '</table>';
    $html .= '
    <script>
        document.querySelectorAll(".ous-logout-user").forEach(btn => {
            btn.addEventListener("click", function(){
                if(!confirm("¿Seguro quieres cerrar la sesión de este usuario?")) return;
                var user_id = this.dataset.user;
                fetch("'.admin_url('admin-ajax.php').'?action=ous_force_logout", {
                    method: "POST",
                    headers: {"Content-Type": "application/x-www-form-urlencoded"},
                    body: "user_id=" + user_id
                }).then(r => r.json()).then(d => {
                    if(d.success) {
                        alert("Sesión cerrada correctamente");
                        location.reload();
                    } else {
                        alert("No se pudo cerrar la sesión");
                    }
                });
            });
        });
        </script>';


    return $html;
});

add_shortcode('sessions_history', function($atts){
    if (!current_user_can('manage_options')) return '<p>No permission.</p>';
    
    $users = [];
    if (!empty($atts['user_id'])) {
        $user = get_user_by('id', intval($atts['user_id']));
        if ($user) $users[] = $user;
    } else {
        $users = get_users();
    }

    $rows = [];
    foreach ($users as $user) {
        $history = get_user_meta($user->ID, 'ous_sessions_history', true) ?: [];
        foreach ($history as $s) {
            $rows[] = [
                'user_id' => $user->ID,
                'session_id' => $s['session_id'],
                'name' => $user->first_name,
                'login' => $user->user_login,
                'start' => date('Y-m-d H:i:s', $s['start']),
                'last' => date('Y-m-d H:i:s', $s['last']),
                'duration' => gmdate('H:i:s', max(0, $s['last'] - $s['start'])),
            ];
        }
    }

    if (!$rows) return '<p>No session history.</p>';

    $html = '<table border="1" cellpadding="5">';
    $html .= '<tr><th>Nombre</th><th>Documento</th><th>Inicio actividad</th><th>Finalizo actividad</th><th>Duración</th><th>Acción</th></tr>';
    foreach ($rows as $r) {
        $html .= '<tr>';
        $html .= '<td>' . esc_html($r['name']) . '</td>';
        $html .= '<td>' . esc_html($r['login']) . '</td>';
        $html .= '<td>' . esc_html($r['start']) . '</td>';
        $html .= '<td>' . esc_html($r['last']) . '</td>';
        $html .= '<td>' . esc_html($r['duration']) . '</td>';
        $html .= '<td><button class="delete-session" data-user="'.esc_attr($r['user_id']).'" data-session="'.esc_attr($r['session_id']).'">Borrar</button></td>';
        $html .= '</tr>';
    }
    $html .= '</table>';

    $html .= '
    <script>
    document.querySelectorAll(".delete-session").forEach(btn => {
        btn.addEventListener("click", function(){
            if(!confirm("¿Seguro quieres borrar esta sesión?")) return;
            var user_id = this.dataset.user;
            var session_id = this.dataset.session;
            fetch("'.admin_url('admin-ajax.php').'?action=ous_delete_session", {
                method: "POST",
                headers: {"Content-Type": "application/x-www-form-urlencoded"},
                body: "user_id="+user_id+"&session_id="+session_id
            }).then(r=>r.json()).then(d=>{
                if(d.success) location.reload();
                else alert("No se pudo borrar.");
            });
        });
    });
    </script>';

    return $html;
});

add_action('wp_ajax_ous_delete_session', function(){
    if (!current_user_can('manage_options')) wp_send_json_error('No permission');
    $user_id = intval($_POST['user_id'] ?? 0);
    $session_id = sanitize_text_field($_POST['session_id'] ?? '');
    if (!$user_id || !$session_id) wp_send_json_error('Datos inválidos');

    $history = get_user_meta($user_id, 'ous_sessions_history', true) ?: [];
    error_log("Historia: ".print_r($history,true)); 

    $found = false;
    foreach ($history as $k => $s) {
        if ($s['session_id'] === $session_id) {
            unset($history[$k]);
            $found = true;
            break;
        }
    }
    if ($found) {
        update_user_meta($user_id, 'ous_sessions_history', $history);
        wp_send_json_success();
    }
    wp_send_json_error('Sesión no encontrada');
});

add_action('wp_footer', function(){
    if (!is_user_logged_in()) return;
    ?>
    <script>
    setInterval(function(){
        fetch('<?php echo admin_url('admin-ajax.php?action=ous_heartbeat'); ?>', {method:'POST'});
    }, 300000); 
    </script>
    <?php
});
add_action('wp_ajax_ous_heartbeat', function(){
    if (!is_user_logged_in()) wp_send_json_error();
    $user_id = get_current_user_id();
    $sid = session_id();
    if (!$sid) wp_send_json_error();
    $sessions = get_user_meta($user_id, 'ous_sessions', true) ?: [];
    if (isset($sessions[$sid])) {
        $sessions[$sid]['last'] = time();
        update_user_meta($user_id, 'ous_sessions', $sessions);
        $history = get_user_meta($user_id, 'ous_sessions_history', true) ?: [];
        foreach ($history as &$h) {
            if ($h['session_id'] === $sid) { $h['last'] = time(); break; }
        }
        update_user_meta($user_id, 'ous_sessions_history', $history);
        wp_send_json_success();
    }
    wp_send_json_error();
});
add_action('wp_ajax_ous_force_logout', function(){
    if (!current_user_can('manage_options')) wp_send_json_error('No permission');
    
    $user_id = intval($_POST['user_id'] ?? 0);
    if (!$user_id) wp_send_json_error('Usuario inválido');

    if (!class_exists('WP_Session_Tokens')) {
        require_once ABSPATH . WPINC . '/class-wp-session-tokens.php';
    }

    $manager = WP_Session_Tokens::get_instance($user_id);
    $manager->destroy_all(); 

    delete_user_meta($user_id, 'ous_sessions');

    wp_send_json_success('Sesión cerrada');
});
