<?php 
/*
Plugin Name: Set Password User
Plugin URI: 
Author:Lorena Muñoz
Description: Este plugin nos permite esconder el campo de contraseña en el login y el registro de los usuarios, asignándole una contraseña por seguridad, los clientes se loguean  con el correo o usuario solamente, ellos no visualizan el campo de contraseña
Version: 1.0.0
Author URI: http://lorenaworld.com
*/
if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! defined( 'password_PATH') ){
	define( 'password_PATH', str_replace( '\\', '/', dirname( __FILE__ ) ) );
}
if ( ! defined( 'password_URL' ) ){
	define( 'password_URL', str_replace( str_replace( '\\', '/', WP_CONTENT_DIR ), str_replace( '\\', '/', WP_CONTENT_URL ), password_PATH ) );
}
class password
{
	public $version = "1.0";
	public $activated = "0";
	public $password_table_name;
	public $password_path_api;

	function __construct(){

		
        
  		
		add_action('plugins_loaded', array( $this, 'load_text_domain' ));

		
		add_action( 'admin_menu', array( $this, 'register_options_page' ));
		add_action('admin_init', array($this, 'register_settings_func'));
		add_action('wp_enqueue_scripts', array($this, 'enqueue_password_scripts'));
		require_once( password_PATH. "/ajax-actions.php");
		require_once(password_PATH ."/shortcodes.php" );
		
		//add_action( 'admin_init',  array( $this, 'ez_get_value_form' ), 10, 4 );
	
	}
	
 	
	
	/* load text domain */
	function load_text_domain(){
		load_plugin_textdomain( 'password_login_register', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );	
	}
	

	function register_options_page(){
		add_menu_page(__('password Event', 'password_login_register'), __('password Event', 'password_login_register'), 'manage_options', 'password_login_register/password_manager.php', '', plugins_url('password_login_register/css/images/password.png'));
	
	// /*Admin location*/
	}
	
	function enqueue_password_scripts()
	{
		//settings_fields( 'ez_options_form' );
      $ez_path_ingreso =  empty(get_option('ez_path_ingreso')) ? '/ingresar/' : get_option('ez_path_ingreso');
	  $ez_path_pages =  empty(get_option('ez_path_pages')) ? '/ingresar/,/registrarse/' : get_option('ez_path_pages');
      $ez_id_pass_login = empty(get_option('ez_id_pass_login')) ? 'user_pass' : get_option('ez_id_pass_login');

      $ez_path_registro =  empty(get_option('ez_path_registro')) ? '/registrarse/' : get_option('ez_path_registro');

      $ez_id_pass_register = empty(get_option('ez_id_pass_register')) ? 'password' : get_option('ez_id_pass_register');
      
      $ez_passsword_input = empty(get_option('ez_passsword')) ? 'password' : get_option('ez_passsword');


		wp_enqueue_style( 'password_css', trailingslashit( password_URL ) . 'css/style.css' );
		
		wp_enqueue_script('jquery');
		
		
		wp_enqueue_script('utils', trailingslashit( password_URL ) . 'js/utils.js', array('jquery'), "1.0.0");
		wp_enqueue_script('ez_password', trailingslashit( password_URL ) . 'js/password.js', array('jquery'), "1.0.3");
		wp_localize_script( 'ez_password', 'ajax_object',
            array( 'ajax_url' => admin_url( 'admin-ajax.php' ),  'ez_path_pages' => $ez_path_pages, 'ez_path_ingreso' =>   $ez_path_ingreso,  'ez_id_pass_login' =>   $ez_id_pass_login,  'ez_path_registro' =>   $ez_path_registro,  'ez_id_pass_register' =>   $ez_id_pass_register,  'ez_passsword_input' =>   $ez_passsword_input));
		

	}


    function register_settings_func() {

        register_setting( 'ez_options_form', 'ez_path_ingreso');

        register_setting( 'ez_options_form', 'ez_path_registro');

        register_setting( 'ez_options_form', 'ez_id_pass_login');

		register_setting( 'ez_options_form', 'ez_path_pages');


        register_setting( 'ez_options_form', 'ez_id_pass_register');

         register_setting( 'ez_options_form', 'ez_passsword');


    }

}
$password = new password();