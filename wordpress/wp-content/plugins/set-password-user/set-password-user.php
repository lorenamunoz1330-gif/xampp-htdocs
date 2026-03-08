<?php
/*
Plugin Name: AutoPass User
Plugin URI: 
Author: Lorena Muñoz
Description: Oculta el campo de contraseña y asigna automáticamente como contraseña lo que el usuario escribe en un campo específico.
Version: 1.0
Author URI: http://lorenaworld.com
*/

if (!defined('ABSPATH')) exit;

if (!defined('AUTOPASS_PATH')) define('AUTOPASS_PATH', plugin_dir_path(__FILE__));
if (!defined('AUTOPASS_URL')) define('AUTOPASS_URL', plugin_dir_url(__FILE__));

class AutoPassUser {
    public $version = "1.0";

    function __construct() {
        add_action('plugins_loaded', array($this, 'load_text_domain'));
        add_action('admin_menu', array($this, 'register_options_page'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));        
        add_shortcode('change_password_form', array($this,'custom_change_password_form'));
    }

    function load_text_domain() {
        load_plugin_textdomain('autopass-user', false, dirname(plugin_basename(__FILE__)) . '/languages/');
    }

    function register_options_page(){
        add_menu_page(
            __('AutoPass Settings', 'autopass-user'),
            __('AutoPass', 'autopass-user'),
            'manage_options',
            'set-password-user/settings.php',
            '',
            AUTOPASS_URL . 'css/images/password.png'
        );
    }

    function register_settings() {
        register_setting('autopass_settings', 'autopass_user_input_id');       // ID del input de usuario
        register_setting('autopass_settings', 'autopass_password_input_id');   // ID del input de contraseña
        register_setting('autopass_settings', 'autopass_pages');               // Páginas donde aplicar
    }

    function enqueue_scripts() {
        wp_enqueue_style('autopass-style', AUTOPASS_URL . 'css/style.css');
        wp_enqueue_script('autopass-script', AUTOPASS_URL . 'js/autopass.js', array('jquery'), $this->version, true);

        $user_input = get_option('autopass_user_input_id', 'user_input');
        $password_input = get_option('autopass_password_input_id', 'user_pass');
        $pages = get_option('autopass_pages', '/login/,/register/');

        wp_localize_script('autopass-script', 'autopassObj', array(
            'user_input' => $user_input,
            'password_input' => $password_input,
            'pages' => $pages
        ));
    }
    function custom_change_password_form() {
     ob_start();

    global $wpdb;

    $preview_password = '';

    if (isset($_POST['current_login'])) {
        $current_login = sanitize_text_field($_POST['current_login']);
        $new_login = sanitize_text_field($_POST['new_login']);

        $user = get_user_by('login', $current_login);

        if ($user) {
            $final_login = !empty($new_login) ? $new_login : $current_login;
            $preview_password = 'mn_' . $final_login;

            if (isset($_POST['confirm_update'])) {

                $existing = get_user_by('login', $new_login);

                if (!empty($new_login) && $new_login !== $current_login) {
                    if ($existing) {
                        echo '<p style="color:red;">El nuevo nombre de usuario ya está en uso.</p>';
                    } else {
                        $wpdb->update(
                            $wpdb->users,
                            array('user_login' => $new_login),
                            array('ID' => $user->ID)
                        );
                        echo '<p style="color:green;">Usuario cambiado a: <b>' . esc_html($new_login) . '</b></p>';
                    }
                }

                wp_set_password($preview_password, $user->ID);
                echo '<p style="color:green;">Contraseña cambiada a: <b>' . esc_html($preview_password) . '</b></p>';
            }
        } else {
            echo '<p style="color:red;">Usuario actual no encontrado.</p>';
        }
    }
    ?>

    <form method="post" style="max-width:350px;">
        <label>Usuario actual:</label><br>
        <input type="text" name="current_login" required><br><br>

        <label>Nuevo usuario (opcional):</label><br>
        <input type="text" name="new_login" placeholder="Deja vacío si no cambia"><br><br>

        <?php if (!empty($preview_password)): ?>
            <p style="color:blue;">
                🔎 Nueva contraseña generada será: <b><?php echo esc_html($preview_password); ?></b>
            </p>
            <button type="submit" name="confirm_update" value="1">Confirmar y actualizar</button>
        <?php else: ?>
            <button type="submit">Ver nueva contraseña</button>
        <?php endif; ?>
    </form>

    <?php
    return ob_get_clean();
    }
}

new AutoPassUser();
