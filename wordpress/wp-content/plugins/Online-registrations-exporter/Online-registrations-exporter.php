<?php
/**
 * Plugin Name:       Registrations Exporter
 * Description:       Envía los registros de nuevos usuarios a Google Sheets y muestra una tabla con todos los usuarios mediante un shortcode o desde el panel.
 * Version:           1.4.0
 * Author:            Lorena Muñoz
 * Text Domain:       registrations-exporter
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class Registrations_Exporter {
    const OPTION_GROUP = 'regexp_options';
    const OPTION_NAME  = 'regexp_settings';
    const COUNT_OPTION = 'regexp_user_count';

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );

        add_action( 'user_register', array( $this, 'on_user_register' ), 10, 1 );
        add_action( 'regexp_send_registration_data', array( $this, 'send_to_google_script' ) );

        add_shortcode( 'registered_users_list', array( $this, 'registered_users_list_fucntion' ) );
    }

    public function add_admin_menu() {
        add_menu_page(
            'Registrations Exporter',
            'Registros Usuarios',
            'manage_options',
            'registrations-exporter',
            array( $this, 'settings_page' ),
            'dashicons-database-export',
            80
        );
    }

    public function register_settings() {
        register_setting( self::OPTION_GROUP, self::OPTION_NAME, array( $this, 'sanitize_options' ) );
        add_settings_section( 'regexp_main', 'Configuración', null, 'registrations-exporter' );
        add_settings_field(
            'script_url',
            'Google Apps Script URL',
            array( $this, 'field_script_url' ),
            'registrations-exporter',
            'regexp_main'
        );
    }

    public function sanitize_options( $input ) {
        $out = array();
        $out['script_url'] = isset( $input['script_url'] ) ? esc_url_raw( trim( $input['script_url'] ) ) : '';
        return $out;
    }

    public function field_script_url() {
        $opts = get_option( self::OPTION_NAME, array() );
        $val = $opts['script_url'] ?? '';
        echo '<input type="url" name="' . self::OPTION_NAME . '[script_url]" value="' . esc_attr( $val ) . '" style="width:100%;" placeholder="https://script.google.com/macros/s/XXXXX/exec">';
        echo '<p class="description">Pega aquí la URL del Google Apps Script que recibirá los datos del registro.</p>';
    }

    public function settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) return;

        $count = get_option( self::COUNT_OPTION, 0 );
        ?>
        <div class="wrap">
            <h1>📋 Registrations Exporter</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields( self::OPTION_GROUP );
                do_settings_sections( 'registrations-exporter' );
                submit_button();
                ?>
            </form>

            <h2>Contador actual</h2>
            <p>Usuarios registrados exportados: <strong><?php echo intval( $count ); ?></strong></p>

            <form method="post">
                <?php wp_nonce_field( 'regexp_reset_count', 'regexp_reset_nonce' ); ?>
                <input type="hidden" name="reset_count" value="1">
                <?php submit_button( 'Reiniciar contador', 'delete' ); ?>
            </form>

            <hr>
            <h2>Lista de usuarios registrados</h2>
            <?php echo $this->registered_users_list_fucntion(); ?>
        </div>
        <?php

        if ( isset( $_POST['reset_count'] ) && check_admin_referer( 'regexp_reset_count', 'regexp_reset_nonce' ) ) {
            update_option( self::COUNT_OPTION, 0 );
            echo '<div class="notice notice-success"><p>Contador reiniciado.</p></div>';
        }
    }

    public function registered_users_list_fucntion() {
        $users = get_users();

        if ( empty( $users ) ) {
            return '<p>No hay usuarios registrados.</p>';
        }
        $count=1; 
        ob_start();
        echo '<button id="descargar_datostable">Descargar excel</button>';
        echo '<table class="tble-users" id="usuarios">';
        echo '<thead><tr>
            <th>Num</th>
            <th>Fecha de registro</th>
             <th>Documento</th>
            <th>Nombre</th>
            <th>Email</th>           
            <th>Nombre PDV</th>
            <th>NIT</th>
            <th>Celular</th>
            <th>Dirección</th>     
            <th>Asistencia</th>         
        </tr></thead><tbody>';

        foreach ( $users as $user ) {
            $user_id = $user->ID;
            echo '<tr>';
            echo '<td>' . $count++. '</td>';
            echo '<td>' . esc_html( $user->user_registered ) . '</td>';            
            echo '<td>' . esc_html( $user->user_login ) . '</td>';
            echo '<td>' . esc_html( $user->first_name ) . '</td>';
            echo '<td>' . esc_html( $user->user_email ) . '</td>';
            echo '<td>' . esc_html( get_user_meta( $user_id, 'user_registration_NombrePDV', true ) ) . '</td>';
            echo '<td>' . esc_html( get_user_meta( $user_id, 'user_registration_nit', true ) ) . '</td>';
            echo '<td>' . esc_html( get_user_meta( $user_id, 'user_registration_celular', true ) ) . '</td>';
            echo '<td>' . esc_html( get_user_meta( $user_id, 'user_registration_direccion', true ) ) . '</td>';
            echo '<td>' . esc_html( get_user_meta( $user_id, 'user_registration_asistencia', true ) ) . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
        return ob_get_clean();
    }

    public function shortcode_tabla_usuarios() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return '<p>No tienes permisos para ver esta información.</p>';
        }
        return $this->generar_tabla_usuarios();
    }

    public function on_user_register( $user_id ) {
        wp_schedule_single_event( time() + 1, 'regexp_send_registration_data', array( $user_id ) );
    }

    public function send_to_google_script( $user_id ) {
        $user = get_userdata( $user_id );
        if ( ! $user ) return;

        date_default_timezone_set('America/Bogota');
        $fecha = date('d/m/Y H:i:s');

        $data = array(
            'num' => 0,
            'date' => $fecha,
            'documento' => $user->user_login,
            'name' => trim( $user->first_name . ' ' . $user->last_name ) ?: $user->display_name,
            'email' => $user->user_email,
            'nombrePDV' => get_user_meta( $user_id, 'user_registration_NombrePDV', true ),
            'nit' => get_user_meta( $user_id, 'user_registration_nit', true ),
            'celular' => get_user_meta( $user_id, 'user_registration_celular', true ),
            'direccion' => get_user_meta( $user_id, 'user_registration_direccion', true ),
            'registration_asistencia' => get_user_meta( $user_id, 'user_registration_asistencia', true ),
        );

        $opts = get_option( self::OPTION_NAME, array() );
        if ( ! empty( $opts['script_url'] ) ) {
            wp_remote_post( $opts['script_url'], array(
                'body'    => $data,
                'timeout' => 10,
            ) );
        }

        $count = get_option( self::COUNT_OPTION, 0 );
        update_option( self::COUNT_OPTION, $count + 1 );
    }
}

new Registrations_Exporter();
