<?php

/*
Plugin Name: Login and register API
Plugin URI: https://rooxyplay.com
Author: Oscar Gutierrez and Lorena Muñoz
Description: You can login or register from third party apps, if you need soport contact me at <a href="mailto:support@rooxyplay.com"> support@rooxyplay.com</a>
Version: 1.0.0
Author URI: http://rooxyplay.com
text-domain: rologapi
*/

/**
 * Login and register api.
 *
 * @package logorapi
 * @version 1.0.0
 */
if ( ! defined( 'ABSPATH' ) ) {
	return;
}
if ( ! defined( 'ROLOGAPI_PLUGIN_NAME' ) ) {
	define( 'ROLOGAPI_PLUGIN_NAME', 'Login and register api' );
}
if ( ! defined( 'ROLOGAPI_VERSION' ) ) {
	define( 'ROLOGAPI_VERSION', '1.0.0' );
}
if ( ! defined( 'ROLOGAPI_PLUGIN_DIR' ) ) {
	define( 'ROLOGAPI_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
} elseif ( ROLOGAPI_PLUGIN_DIR !== plugin_dir_path( __FILE__ ) ) {
	add_action( 'admin_notices', create_function( '', 'echo "' . "<div class='error'>" . sprintf(
				__( "%s detected a conflict; please deactivate the plugin located in %s.", 'rologapi' ),
				$ROLOGAPI_PLUGIN_NAME, ROLOGAPI_PLUGIN_DIR ) . "</div>" . '";' ) );
	return;
}
if ( ! defined( 'ROLOGAPI_PATH') ){
	define( 'ROLOGAPI_PATH', str_replace( '\\', '/', dirname( __FILE__ ) ) );
}
if ( ! defined( 'ROLOGAPI_URL' ) ){
	define( 'ROLOGAPI_URL', str_replace( str_replace( '\\', '/', WP_CONTENT_DIR ), str_replace( '\\', '/', WP_CONTENT_URL ), ROLOGAPI_PATH ) );
}

define('ROOXY_KEY_SECRET', 'GAMES2020');
class ro_login_register
{
	public $ro_lr_path_api;
	public $analytic_unity_table_name;
	public $rankingTable_Name;
	function __construct()
	{
		$this->populate_variables();
		
		add_action( 'rest_api_init', array( $this, 'register_log_reg_rest' ) );
		add_action('admin_notices', array( $this, 'ro_admin_notice' ) );
		add_action( 'admin_init', array($this, 'ezvr_register_settings') );
		add_action('admin_menu', array($this, 'ezvr_register_options_page') );
		add_action('admin_menu', array($this, 'login_register_add_menu') );	
		add_action( 'init', array($this,'ro_update_custom_roles') );
		require_once( ROLOGAPI_PATH. '/admin_users.php' );
		require_once( ROLOGAPI_PATH."/shortcodes.php" );
	}
	function ro_update_custom_roles()
	{
		if ( get_option( 'custom_roles_version' ) != 3 ) {
	        add_role( 'VIP', 'VIP', array( 'read' => true, 'level_0' => true ) );
	        add_role( 'Asesor', 'Asesor', array( 'read' => true, 'level_0' => true ) );
	        add_role( 'Invitado', 'Invitado', array( 'read' => true, 'level_0' => true ) );
			 add_role( 'Vendor Sponsor', 'Vendor Sponsor', array( 'read' => true, 'level_0' => true ) );
			 add_role( 'Usuario MSA', 'Usuario MSA', array( 'read' => true, 'level_0' => true ) );
			 add_role( 'Cliente de productos MSA', 'Cliente de productos MSA', array( 'read' => true, 'level_0' => true ) );
			add_role( 'Distribuidor', 'Distribuidor', array( 'read' => true, 'level_0' => true ) );
	        update_option( 'custom_roles_version', 5);
    	}
	}
	function populate_variables(){
		global $wpdb;
		$this->analytic_unity_table_name = $wpdb->prefix . "analitics_unity_events";
		$this->rankingTable_Name = $wpdb->prefix . "juegos_scoresV3";

		$this->$ro_lr_path_api = 'rooxyplay/login-register/v1';
	}
	function register_log_reg_rest()
	{
		$this->ro_register_rest('/login','POST',array($this , 'ro_login'));
		$this->ro_register_rest('/login-or-register','POST',array($this , 'ro_login_register'));
		$this->ro_register_rest('/register','POST',array($this , 'ro_register'));
		$this->ro_register_rest('/verify-code','POST',array($this , 'ro_code'));
		$this->ro_register_rest('/get_streaming_url','POST',array($this , 'ro_get_streaming_url'));
		$this->ro_register_rest('/update_user_data','POST',array($this , 'update_user_data'));
		$this->ro_register_rest('/retorn_user_data','POST',array($this , 'retorn_user_data'));
		$this->ro_register_rest('/add_to_ranking','POST',array($this , 'add_to_ranking_funct'));
		$this->ro_register_rest('/valida_si_jugo','POST',array($this , 'valida_si_jugo_funct'));
		$this->ro_register_rest('/traer_puntaje','POST',array($this , 'traer_puntaje'));

	}
	
	function create_table_juegos(){
		//Esta clase es necesaria para acceder a la base de datos y hacer consultas
		global $wpdb;
		//Esto es necesario cuando vamos a crear una tabla nueva en la base de datos de wordpress
		require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
		/*Estructura de nuestra nueva tabla*/
		$sql = "CREATE TABLE IF NOT EXISTS {$this->rankingTable_Name} (
		  id INT(9) NOT NULL AUTO_INCREMENT,
		  user_id VARCHAR(30) NOT NULL,
		  played_day datetime DEFAULT '0000-00-00  00:00:00' NOT NULL,
		  serie VARCHAR(255) NOT NULL,
		  game_name VARCHAR(255) NOT NULL,
		  user_name VARCHAR(30) NOT NULL,
		  user_score Numeric DEFAULT '0' NOT NULL,
		  user_mail  VARCHAR(255) NOT NULL,
		  pais VARCHAR(255) NOT NULL,
		  PRIMARY KEY (id)
		)CHARACTER SET utf8 COLLATE utf8_general_ci;";

		dbDelta( $sql );	

	}
	
	function install_urconfig(){
		//Esta clase es necesaria para acceder a la base de datos y hacer consultas
		global $wpdb;
		//Esto es necesario cuando vamos a crear una tabla nueva en la base de datos de wordpress
		require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
		/*Estructura de nuestra nueva tabla*/
		$sql = "CREATE TABLE IF NOT EXISTS {$this->rankingTable_Name} (
		  id INT(9) NOT NULL AUTO_INCREMENT,
		  user_id VARCHAR(30) NOT NULL,
		  played_day datetime DEFAULT '0000-00-00  00:00:00' NOT NULL,
		  serie VARCHAR(255) NOT NULL,
		  game_name VARCHAR(255) NOT NULL,
		  user_name VARCHAR(30) NOT NULL,
		  user_score Numeric DEFAULT '0' NOT NULL,
		  user_mail  VARCHAR(255) NOT NULL,
		  pais VARCHAR(255) NOT NULL,
		  PRIMARY KEY (id)
		)CHARACTER SET utf8 COLLATE utf8_general_ci;";

		dbDelta( $sql );	

		update_option( 'uranking_activation', '1');
		update_option( 'uranking_version', $this->version);	
	}
	
	function ro_register_rest($restPage,$methods,$callback)
	{
		register_rest_route( $this->$ro_lr_path_api, $restPage, array(
			'methods'  => $methods,
			'callback' => $callback
	    ) );

	}
	function get_ranking_user($user_id)
	{
		global $wpdb;
		$scores_table = $wpdb->get_results( "SELECT played_day, user_name, serie, user_score, user_mail, pais, user_score, sum(user_score) FROM {$this->rankingTable_Name} where user_id='{$user_id}' GROUP BY user_id ORDER BY sum(user_score) DESC" );
		return $scores_table;
	}
	function get_all_game2()
	{
		global $wpdb;
		$scores_table = $wpdb->get_results( "SELECT * FROM {$this->rankingTable_Name}" );
		return $scores_table;
	}
	function ranking_game1($game_name){
		global $wpdb;
		$scores_table = $wpdb->get_results( "SELECT sum(user_score) FROM {$this->rankingTable_Name}" );
		return $scores_table;
	}
	function get_all_game()
	{
		global $wpdb;
		$scores_table = $wpdb->get_results( "SELECT played_day, game_name, user_name, user_score, user_mail, pais, sum(user_score) FROM {$this->rankingTable_Name}  GROUP BY user_mail ORDER BY sum(user_score) DESC" );
		return $scores_table;
	}
	function get_games()
	{
		global $wpdb;
		$scores_table = $wpdb->get_results( "SELECT distinct(game_name) FROM {$this->rankingTable_Name}" );
		return $scores_table;
	}
	function get_ranking_user_2($user_id)
	{
		global $wpdb;
		$scores_table = $wpdb->get_results( "SELECT played_day, user_name, user_mail, pais, serie, user_score,  user_score, user_score FROM {$this->rankingTable_Name} where  user_id='{$user_id}'" );
		return $scores_table;
	}
	function get_top_10()

	{
		global $wpdb;
		$scores_table = $wpdb->get_results( "SELECT played_day, game_name, user_name, user_score, user_mail, pais, sum(user_score) FROM {$this->rankingTable_Name}  GROUP BY user_mail ORDER BY sum(user_score) DESC  LIMIT 15" );
		return $scores_table;
	}
	function get_all_score($game_name,$serie,$mail)
	{
		global $wpdb;
		
		$scores_table = $wpdb->get_results( "SELECT * FROM {$this->rankingTable_Name} WHERE  game_name='{$game_name}' and serie='{$serie}' and user_mail='{$mail}'" );
		return array_shift($scores_table);
	}

	function valida_si_jugo_funct(){
		global $wpdb;
		$params = json_decode(file_get_contents('php://input'), true);
		date_default_timezone_set("America/Bogota");
		$tiempo=date( 'Y-m-d H:i:s' );
		$hoy= date( 'Y-m-d' );
		if(isset($params))extract($params);


		if($game_name!="" && isset($mail))
		{

			$isEmail = filter_var($mail, FILTER_VALIDATE_EMAIL);
			$user = get_user_by( $isEmail ? 'email' : 'login', $mail );
			$user_id = $user->ID;
			$user_mail = $user->user_email;
			$serie=$game_name;
			$juego_name=$game_name;
			$juego_name[strlen($juego_name)-1] = "_";

			$prueba = $this->get_all_score($juego_name,$serie,$user_mail); //, $mail);
			if(!empty($prueba)){

				//return new WP_Rest_Response( array('error'=>'Ya participaste en este acertijo. Te invitamos a continuar con los otros.' ) );
				return new WP_Rest_Response( array('error'=>'You already participated in this riddle. We invite you to continue with the others.' ) );

			}else{
				//return new WP_Rest_Response( array('message'=>'¡Que comience el juego!' ) );
				return new WP_Rest_Response( array('message'=>'Let the game begin!' ) );
			}

		}else{
			return new WP_Rest_Response( array('error'=>'Te faltó algún dato, ¿Estás seguro que querias hacer esto?' ) );

		}
	}
	function add_to_ranking_funct()
	{
		global $wpdb;
		$params = json_decode(file_get_contents('php://input'), true);
		date_default_timezone_set("America/Bogota");
		$tiempo = date('Y-m-d H:i:s');
		$hoy = date('Y-m-d');
		if (isset($params)) extract($params);

		if ($game_name != "" && isset($score) && isset($mail)) {

			$isEmail = filter_var($mail, FILTER_VALIDATE_EMAIL);

			$user = get_user_by($isEmail ? 'email' : 'login', $mail);
			$serie = $game_name;
			$user_name = $user->user_login;
			$pais = 'N';
			$user_mail = $user->user_email;
			$juego_name = $game_name;
			$juego_name[strlen($juego_name) - 1] = "_";

			$user_id = $user->ID;
			$prueba = $this->get_all_score($juego_name, $serie, $user_mail); //, $mail);

			if (empty($prueba)) {
				$score_final = $ScoreTotal;
				$scoreSave = $wpdb->insert(
					$this->rankingTable_Name,
					array(
						'user_id' => $user_id,
						'played_day' => $tiempo,
						'serie' => $serie,
						'game_name' => $juego_name,
						'user_score' => $score,
						'user_name' => $user_name,
						'user_mail' => $user_mail,
						'pais' => $pais
					)
				);

				if ($scoreSave) {
					// Envío de correo
					$to= array(
						"lorena.munoz@ezphera.net",
						"oscar.gutierrez@ezphera.net" 
					);
					$subject = '¡Tu puntaje ha sido guardado!';
					$message = "Hola $user_name,\n\nTu puntaje de $score en el juego $game_name ha sido registrado correctamente.\n\n¡Gracias por jugar!";
					$headers = array('Content-Type: text/plain; charset=UTF-8');
					wp_mail($to, $subject, $message, $headers);

					return new WP_Rest_Response(array('message' => '¡Puntaje guardado correctamente!'));
				} else {
					$to= array(
						"lorena.munoz@ezphera.net",
						"oscar.gutierrez@ezphera.net" 
					);
					$subject = '¡No se guardó el score!';
					$message = "Hola $user_name,\n\nTu puntaje de $score en el juego $game_name NO ha sido registrado correctamente.\n\n¡Gracias por jugar!";
					$headers = array('Content-Type: text/plain; charset=UTF-8');
					wp_mail($to, $subject, $message, $headers);
					return new WP_Rest_Response(array('error' => '¡No se guardó el score! ' . $user_id));
				}
			} else {
				return new WP_Rest_Response(array('error' => 'You already played this riddle, we invite you to participate in the other games'));
			}
		} else {
			$to= array(
						"lorena.munoz@ezphera.net",
						"oscar.gutierrez@ezphera.net" 
					);
			$subject = '¡Te faltó algún dato, ¿Estás seguro que querías hacer esto?!';
			$message = "Hola $user_name,\n\nTu puntaje de $score en el juego $game_name NO ha sido registrado correctamente.\n\n¡Gracias por jugar!";
			$headers = array('Content-Type: text/plain; charset=UTF-8');
			wp_mail($to, $subject, $message, $headers);
			return new WP_Rest_Response(array('error' => 'Te faltó algún dato, ¿Estás seguro que querías hacer esto?'));
		}
	}

	function update_user_data($request){
		$params = json_decode(file_get_contents('php://input'), true);
		if(isset($params))extract($params);
		$isEmail = filter_var($user_name, FILTER_VALIDATE_EMAIL);
		$user = get_user_by( $isEmail ? 'email' : 'login', $user_name );
		if(!empty($user)){
			$user_id = $user->ID;
			update_user_meta( $user_id, 'first_name', $first_name );
    		update_user_meta( $user_id, 'last_name', $last_name );
    		update_user_meta( $user_id, 'whatsapp', $whatsapp );
    		update_user_meta( $user_id, 'facebook', $facebook );
    		update_user_meta( $user_id, 'instagram', $instagram );
    		update_user_meta( $user_id, 'empresa', $empresa );
    		update_user_meta( $user_id, 'cargo', $cargo );
    		update_user_meta( $user_id, 'pais', $pais );
    		update_user_meta( $user_id, 'ciudad', $ciudad );
    		return new WP_Rest_Response( array(
				'success' => 'Datos actualizados',
			) );
    	}else{
    		return new WP_Rest_Response( array(
				'error' => 'Los datos no se actualizaron',
			) );
    	}
	}
	function retorn_user_data($request)
	{
		$params = json_decode(file_get_contents('php://input'), true);
		if(isset($params))extract($params);
		$user = get_user_by( "ID", $user_id );
		$whatsapp= get_user_meta( $user->ID , 'whatsapp', true); 
		$facebook= get_user_meta( $user->ID , 'facebook', true);
		$instagram= get_user_meta( $user->ID , 'instagram', true);
		$linkedin = get_user_meta( $user->ID , 'linkedin', true);
		$empresa  =get_user_meta( $user->ID , 'empresa', true); 
		$cargo= get_user_meta( $user->ID , 'cargo', true);
		$pais= get_user_meta( $user->ID , 'pais', true);
		$ciudad= get_user_meta( $user->ID , 'ciudad', true); 

		if( $user && wp_check_password( $pass, $user->data->user_pass, $user->ID ))
		{
			return new WP_Rest_Response( array(
				'message' => "Acceso correcto",
				'user_id'=> $user->ID,
				'first_name' => $user->first_name,
				'last_name' => $user->last_name,
				'role' => $user->roles[0],// Admin, Asesor, guest, VIP
				'canCreate' => user_can($user->ID ,'edit_posts'),
				'whatsapp' => $whatsapp,
				'facebook' => $facebook,
				'instagram' => $instagram,
				'linkedin' => $linkedin,
				'empresa' => $empresa,
				'cargo' => $cargo,
				'pais' => $pais,
				'ciudad' => $ciudad,
				'email' => $user->user_email
			) );
		}
		else
		{
			return new WP_Rest_Response( array(
				'error' => 'Incorrect username and password',
			) );
		}
		
	
	}
	
	function analytic_user2($eventoName,$interaction,$nameInteract,$user_id,$ambiente,$plataforma,$hoy){
			global $wpdb;
		$analytic_event = $wpdb->get_results( "SELECT * FROM {$this->analytic_unity_table_name} WHERE event='{$eventoName}'  AND interaction ='{$interaction}' AND nameInteract ='{$nameInteract}' AND  user_id ='{$user_id}' AND ambiente ='{$ambiente}' AND  plataforma ='{$plataforma}' AND date(fecha)='{$hoy}'" );
		return  $analytic_event;
	}
	function get_intentos($eventoName,$interaction,$nameInteract,$user_id,$ambiente,$plataforma,$hoy){
			global $wpdb;
		$analytic_event = $wpdb->get_results( "SELECT * FROM {$this->analytic_unity_table_name} WHERE event='{$eventoName}'  AND interaction ='{$interaction}' AND nameInteract ='{$nameInteract}' AND  user_id ='{$user_id}' AND ambiente ='{$ambiente}' AND  plataforma ='{$plataforma}' AND date(fecha)='{$hoy}'" );
		return  array_shift($analytic_event);
	}
	function ro_login_Carrera($request)
	{
		header('Access-Control-Allow-Origin: *');
		//$params = $request->get_body_params();
		$params = json_decode(file_get_contents('php://input'), true);
		if(isset($params))extract($params);
		$isEmail = filter_var($user_name, FILTER_VALIDATE_EMAIL);
		$user = get_user_by( $isEmail ? 'email' : 'login', $user_name );
		$ciudad= get_user_meta( $user->ID , 'ciudad', true); 
		$eventoName='carrera de observacion';
		$nameInteract='Inicio sesion en plataforma virtual';
		$user_id=$user->ID;
		$interaction='Login';
		$plataforma='Plataforma virtual';
		$ambiente='Ingresar';
		$user_email=$user->user_email;
		$user_name=$user->first_name.' '.$user->last_name;
		$hoy=date( 'Y-m-d' );
		$day = $this->login_day();
		if( $user )//&& wp_check_password( $pass, $user->data->user_pass, $user->ID ))
		//if( $user && ($pass == "MSAVIRTUAL2021"))
		{
			/*$analytic_events = $this->analytic_user2($eventoName,$interaction,$nameInteract,$user_id,$ambiente,$plataforma,$hoy);
			if(empty($analytic_events) and $user_email!="registro@experienciavirtualmsa.com"){
					//Agregamos el usuario a la tabla ya que no existe en ella
				date_default_timezone_set("America/Bogota");
				$user_email=  $user->user_email;
				$tiempo=date( 'Y-m-d H:i:s' );
				global $wpdb;
				//Agregamos el usuario a la tabla ya que no existe en ella
				$info = $wpdb->insert(
					$this->analytic_unity_table_name, 
					array(  
						'id' => '',
						'fecha' => $tiempo,
						'user_id'=> $user->ID,
						'user_name'=> $user->first_name.' '.$user->last_name,
						'event' => "expedicion",
						'interaction'=>'Login',
						'nameInteract'=> 'Plataforma-virtual-expedicion',
						'role'=>$user->roles[0],
						'user_mail'=>$user_email
					)
				);
			
			}
			else{
					
				$get_intentos=$this->get_intentos($eventoName,$interaction,$nameInteract,$user_id,$ambiente,$plataforma,$hoy);
				$intentos=$get_intentos->cantidad_interacciones;
				$fechaprimer=$get_intentos->fecha;
				$info2 = $wpdb->update(
					$this->analytic_unity_table_name, 
					array(  
						'ultimo_ingreso' => $tiempo,
						'cantidad_interacciones'=>intval( $intentos ) + 1
					),array(
							'user_id'=> $user_id,
							'event' => $eventoName,
							'interaction'=>$interaction,
							'nameInteract'=> $nameInteract,
							'ambiente'=>$ambiente,
							'plataforma'=> $plataforma,
							'fecha'=>$fechaprimer
						));

			}*/

			//Guardamos los datos con los recibidos
			
			return new WP_Rest_Response( array(
				'message' => "Acceso correcto",
				'user_id'=> $user->ID,
				'first_name' => $user->first_name,
				'last_name' => $user->last_name,
				'user_name' => $user->first_name.' '.$user->last_name,
				'email' => $user->user_email,
				'day' =>  $day
			) );
		}
		else
		{
			return new WP_Rest_Response( array(
				'error' => 'Usuario no encontrado'.$user_name,
			) );
		}
		
	}
	function ro_login($request)
	{
		header('Access-Control-Allow-Origin: *');
		//$params = $request->get_body_params();
		$params = json_decode(file_get_contents('php://input'), true);
		if(isset($params))extract($params);
		$isEmail = filter_var($user_name, FILTER_VALIDATE_EMAIL);
		$user = get_user_by( $isEmail ? 'email' : 'login', $user_name );
		$email = $user_name;
		if(username_exists($user_name) || email_exists($email)) //user exist so we need login
		{
			//return new WP_Rest_Response(array('error' => "Este usuario ya existe") );
			return $this->ro_login_Carrera($email);
		}else //Not exist so register this
		{
			return $this->register_user($user_name,$email,$pass);
		}
	}
	function login_user($user_name, $pass)
	{
		$isEmail = filter_var($user_name, FILTER_VALIDATE_EMAIL);
		$user = get_user_by( $isEmail ? 'email' : 'login', $user_name );
		if( $user && wp_check_password( $pass, $user->data->user_pass, $user->ID ))
		{
			return new WP_Rest_Response( array(
				'message' => "Acceso correcto",
				'user_name' => $user->user_login,
				'role' => $user->roles[0],
				'canCreate' => user_can($user->ID ,'edit_posts'),
			) );
		}
		else
		{
			return new WP_Rest_Response( array(
				'error' => 'Usuario y contraseña no coinciden'
			) );
		}
	}
	function register_user($user_name, $email ,$pass)
	{
		$pass = "CarreraTdAb$@";
		if(username_exists($user_name)) 
		{
			return new WP_Rest_Response(array('error' => "Este usuario ya existe") );
		}
		else
		{
			$userdata = array(
			    'user_login' => $user_name,
			    'user_email' => $email,
			    //'first_name' => $first_name,
			    //'last_name'  => $last_name,
			    'user_pass'  => $pass
			);
			$user_id = wp_insert_user( $userdata );
			// On success.
			if ( ! is_wp_error( $user_id ) ) {
			    //echo "User created : ". $user_id;
			    //return new WP_Rest_Response(array('message' => "Registro exitoso") );
			    return new WP_Rest_Response( array(
					'message' => "Acceso correcto",
				'user_id'=> $user->ID,
				'first_name' => $user->first_name,
				'last_name' => $user->last_name,
				'user_name' => $user->first_name.' '.$user->last_name,
				'email' => $user->user_email,
				'day' =>  $day
				) );
			}else
			{
				return new WP_Rest_Response(array('error' => "No se pudo registrar, intentalo más tarde") );
			}
		}
	}

	function ro_register()
	{
		$params = json_decode(file_get_contents('php://input'), true);
		if(isset($params))extract($params);
		if(username_exists($user_name)) 
		{
			return new WP_Rest_Response(array('error' => "Este usuario ya existe") );
		}
		else
		{
			$userdata = array(
			    'user_login' => $user_name,
			    'user_email' => $user_email,
			    'first_name' => $first_name,
			    'last_name'  => $last_name,
			    'user_pass'  => $pass
			);
			$user_id = wp_insert_user( $userdata );
			// On success.
			if ( ! is_wp_error( $user_id ) ) {
			    //echo "User created : ". $user_id;
			    return new WP_Rest_Response(array('message' => "Registro exitoso") );
			}else
			{
				return new WP_Rest_Response(array('error' => "No se pudo registrar, intentalo más tarde") );
			}
		}
		
	}

	function ro_code()
	{
		$params = json_decode(file_get_contents('php://input'), true);
		if(isset($params))extract($params);
		// $isEmail = filter_var($user_name, FILTER_VALIDATE_EMAIL);
		// $user = get_user_by( $isEmail ? 'email' : 'login', $user_name );
		//-------------------Lectura de CSV-----------------
		$linea = 0;
		//Abrimos nuestro archivo
		$archivo = fopen(ROLOGAPI_PLUGIN_DIR."1000_unique_codes.csv", "r");
		//Lo recorremos
		$passCorrect = "no";
		$passMayus = strtoupper($pass);
		
		while (($datos = fgetcsv($archivo, ",")) == true) 
		{
			$num = count($datos);
			$linea++;
			//Recorremos las columnas de esa linea
		  	for ($columna = 0; $columna < $num; $columna++) 
	      	{
	         	//echo $datos[$columna] . "\n";
	     		//echo 'console.log('.$datos[$columna]. ')';
	     		$contra = strtoupper($datos[$columna]);
	     		
	     		if( $passMayus == $contra){
	     		//if(strcmp($pass, $contra) !== 0){
					$passCorrect = "yes";	     		
				}
	     	}
		}
		//Cerramos el archivo
		fclose($archivo);
		
		if( $passCorrect == "yes")
		{
			return new WP_Rest_Response( array(
				'message' => "Acceso correcto",
				'user_name' => $user_name,
				'canCreate' => false,
				'code' => $passMayus
			) );
		}else if($passMayus == "EZP1234"){
			return new WP_Rest_Response( array(
				'message' => "Acceso correcto",
				'user_name' => $user_name,
				'canCreate' => true,
				'code' => $passMayus
			) );
		}
		else
		{
			return new WP_Rest_Response( array(
				'error' => 'Incorrect code',
			) );
		}
	}

	function ro_admin_notice()
	{
		echo '<div class="notice notice-info is-dismissible">
             <p>Rooxy play Rest api is installed: </p>
             <p>link for usage is:</p>
             <p>'.home_url("wp-json/".$this->$ro_lr_path_api).'/<p>
         </div>';
	}
	function ro_get_streaming_url()
	{
		$params = json_decode(file_get_contents('php://input'), true);
		return new WP_Rest_Response( array(
				'streaming_url' => get_option('youtube_url'),
		) );
	}

	//ADMIN
	function ezvr_register_settings() {
		register_setting( 'ro_options_group', 'youtube_url');
	}
	function ezvr_register_options_page() {
	  add_options_page('Plan V', 'Plan V', 'manage_options', 'ro_lo', array($this , 'ro_options_page') );
	}
	
	function ro_options_page()
	{
		// wp_enqueue_media();
		// wp_register_script('ezvr_admin_js', plugin_dir_url( __FILE__ ) . 'admin/js/ezvr_admin.js', array('jquery'));
		// wp_enqueue_script( 'ezvr_admin_js' );
	?>
	  <div>
	  <?php screen_icon(); ?>
	  <h1 style="text-align: center;">Plan V Settings</h1>
	  <form method="post" action="options.php">
	  <?php settings_fields( 'ro_options_group' ); ?>

	  <h3>Configuración de video streaming</h3>
	  <label for="youtube_url">youtube live streaming: </label>
	  <input type="text" name="youtube_url" value="<?php echo get_option('youtube_url'); ?>">

	  <?php  submit_button(); ?>


	  </form>
	  </div>
	<?php
	}
	function login_register_add_menu() {
		add_menu_page(
			'Login Register', // Título de la página
			'Login Register', // Nombre del menú
			'manage_options', // Capacidad de acceso
			'login-register-settings', // Slug único
			array($this, 'login_register_settings_page'), // Llamada al método de la clase
			'', // Icono del menú (puedes añadir un icono si quieres)
			99 // Posición en el menú
		);
	}
	
	public function login_register_settings_page() {
        // Verifica si el formulario ha sido enviado y guarda la opción
        if (isset($_POST['login_day'])) {
            $selected_day = sanitize_text_field($_POST['login_day']);
            update_option('login_day', $selected_day);
            echo '<div class="notice notice-success is-dismissible"><p>¡El día de login ha sido guardado!</p></div>';
        }

        // Obtiene el valor actual de la opción guardada
        $current_day = get_option('login_day', '1');
        ?>

        <div class="wrap">
            <h1>Configuración</h1>
            <form method="post" action="">
                <table class="form-table">
                    <tr valign="top">
                        <th scope="row">Selecciona el día</th>
                        <td>
                            <select name="login_day">
                                <option value="1" <?php selected($current_day, '1'); ?>>Día 1</option>
                                <option value="2" <?php selected($current_day, '2'); ?>>Día 2</option>
                                <option value="3" <?php selected($current_day, '3'); ?>>Día 3</option>
                            </select>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>

        <?php
    }
	
	function login_day() {
		// Obtener el día seleccionado usando la clave correcta
		$day = get_option('login_day', '1'); // La clave debe ser 'login_day' como en la opción guardada
		return $day;
	}
	function vaciar_tabla_juegos() {
		global $wpdb;
	
		// Nombre de la tabla con el prefijo de WordPress
		$table_name = $this->rankingTable_Name; // Ajusta el nombre según tu caso
	
		// Ejecutar la consulta SQL para eliminar todos los registros
		$wpdb->query("TRUNCATE TABLE $table_name");
	}
	public function traer_puntaje(WP_REST_Request $request) {
	
		$params = $request->get_params();
		$user_email = isset($params['mail']) ? sanitize_email($params['mail']) : null;
	

		$series = ['utopia1', 'utopia2', 'moneyHeist1', 'moneyHeist2', 'squidGame1', 'squidGame2', 'suits1', 'suits2', 'gameThrones1', 'gameThrones2'];
	
		if ($user_email) {
			
			$puntajes = $this->get_user_scores_by_email($user_email, $series);
	
			
			$response = [];
			$index = 1; 
	
			foreach ($series as $serie) {
				
				if (isset($puntajes[$serie])) {
					$response["puntaje{$index}"] = (int)$puntajes[$serie]; 
				} else {
					$response["puntaje{$index}"] = -1; 
				}
				$index++;
			}
	
			$response['day'] = $this->login_day(); 
	
			return new WP_REST_Response($response, 200);
		} else {
			return new WP_REST_Response(array(
				'status' => 'error',
				'message' => 'No se proporcionó un email válido.',
			), 400);
		}
	}
	
	public function get_user_scores_by_email($email, $series) {
		global $wpdb;
		$table_name = $this->rankingTable_Name;
	
		$placeholders = implode(',', array_fill(0, count($series), '%s'));
	
		$query = $wpdb->prepare("
			SELECT serie, user_score 
			FROM $table_name 
			WHERE user_mail = %s AND serie IN ($placeholders)", array_merge([$email], $series));
	
		$results = $wpdb->get_results($query, ARRAY_A);
	
		$puntajes = [];
		foreach ($results as $row) {
			$puntajes[$row['serie']] = $row['user_score'];
		}
	
		return $puntajes;
	}
	
}
$ro_login_register = new ro_login_register();
?>