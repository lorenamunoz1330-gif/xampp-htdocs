<?php
/*
Plugin Name: Login Sencillo
Plugin URI:  https://lenix.co.il/plugin/lenix-elementor-leads-addon/
Version:     1.0.0
Description: Para realizar consultas del los registros. Loguearse sin contraseña
Author:      Oscar Gutierrez y Lorena
Author URI:  https://rooxiplay.com/
Depends: Lenix Elementor Leads addon
Text Domain: elementor-leads
*/

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if ( ! defined( 'LOGIN_PATH') ){
	define( 'LOGIN_PATH', str_replace( '\\', '/', dirname( __FILE__ ) ) );
}
if ( ! defined( 'LOGIN_URL' ) ){
	define( 'LOGIN_URL', str_replace( str_replace( '\\', '/', WP_CONTENT_DIR ), str_replace( '\\', '/', WP_CONTENT_URL ), LOGIN_PATH ) );
}
function start_meseta_session()
{
  if( !session_id() ) {
    session_start();
  }
}

add_action('init', 'start_meseta_session');
function consulta_shortcode($atts)
{
	$a = shortcode_atts( array(
		'form_id' => '',
		'element_form' => ''
	), $atts );
	ob_start();
	
	if(isset($_POST["correo"])){
		//Consultar aquí:
		$form_slug = sanitize_key($a["element_form"]);
		$form_post_id = sanitize_key($a["form_id"]);
        global $wp;
        $enlaceNuevaConsulta = '<a href="'.home_url( $wp->request ).'">Realizar nueva consulta</a>';
		if(class_exists('Lenix_Register_Elementor_Forms')){
			$lenix_leader = new Lenix_Register_Elementor_Forms();
			
			$args = array(
				'post_type'              => 'elementor_lead',
				'posts_per_page'         => '-1',
			);
			
			if($form_slug){
				$args['elementor_form'] = $form_slug;
			}
			
			if($form_post_id){
				$args['elementor_form_post_id'] = $form_post_id;
			}
            global $leads_query;
			$leads_query = true;
			$query = new WP_Query( $args );
			$leads_query = false;
            $form = $lenix_leader->get_form_data($form_slug,$form_post_id);
            
            if ( $query->have_posts() ) {
                //$csv_data = array();
                $existUser = false;
                //$passwordUser = "";
                //$nombre = "";
                while ( $query->have_posts() ) {
					$query->the_post();
					$values = array();
					
					$post_time = get_post_time('U', true);
					//$values[] = date('d-m-Y',$post_time);
					//$values[] = date('h:i A',$post_time);
					
					$json_lead_data = get_post_meta(get_the_ID(),'lead_data',true);
					$lead_data = json_decode($json_lead_data,true);
					
					/*foreach($form['form_data']['settings']['form_fields'] as $field):
						
						if(isset($field['type']) && $field['type'] == 'html'){
							continue;
						}
						
						$field_id = isset($field['custom_id']) && $field['custom_id'] ? $field['custom_id'] : $field['_id'];

                        if($lead_data){

                            if(isset($lead_data[$field_id])){

                                $values[$field_id] = $lead_data[$field_id]['value'];

                            }

                        }
					endforeach;*/
                    if($lead_data){

                        if(isset($lead_data["email"])){
                            if($lead_data["email"]['value'] == $_POST["correo"]){
                                $existUser = true;
                                
                                echo "<h3>Hola ".$lead_data["name"]['value']."</h3>";
                                echo "<p>";
                                echo "<br>Tu codigo es: <strong>".$lead_data["telefono"]['value']."</strong>";
                                echo "</p>";
                                echo "<p>".$enlaceNuevaConsulta."</p>";
                                break;
                            }
                            $values[$field_id] = $lead_data[$field_id]['value'];

                        }

                    }
					
					$csv_data[] = $values;
				}
                if(!$existUser){
                    ?>
                    <p><span class="error">Usuario no encontrado</span><p>
                    <?php
                    echo "<p>".$enlaceNuevaConsulta."</p>";
                }
                //print_r($csv_data);
            }else{
                ?>
                    <p><span class="error">No hay datos en esta consulta</span></p>
                    <?php
                    echo "<p>".$enlaceNuevaConsulta."</p>";
            }
		}else{
			echo 'la clase Lenix_Register_Elementor_Forms no existe, por eso el error!';
		}
		
	}else{
        ?>
        <h2>Consultar código</h2>
        <form method="post">
        <label for="correo">Correo eléctronico</label>
            <input type="Text" name="correo" placeholder="Escribe aquí el correo a consultar">
            <input type="submit" value="Consultar">

        </form>
       
	    <?php
    }
    return ob_get_clean();
}

function login_festival_fun($atts)
{
	$a = shortcode_atts( array(
		'redirect' => ''
	), $atts );
	
	ob_start();
	date_default_timezone_set("America/Bogota");
	$tiempo=date( 'Y-m-d H:i:s' );
	global $wpdb;
	if(isset($_POST["log"])){
		$correo=$_POST["log"];
		$telefono=$_POST["pass"];
		$redirectURL = $a["redirect"];
		$UserExist=correo_existe($correo, $telefono);
		$UserExistcsv=correo_existe_csv($correo);
		if($UserExist==true or $UserExistcsv==true){
			//if(true){//si el login es correcto hacer esto:
				$ip=ip_cliente();
			 	$table_name = $wpdb->prefix . 'login_leads';
				$loginSave = $wpdb->insert(
					$table_name,
					 array(
					 	"id"=>'',
						"correo" => $correo,
						"ultima_visita" => $tiempo,
						"ip" => $ip
					)
					);
				//session_start();
				$_SESSION["login_correcto"] = true;
				$_SESSION["correo_usuario"] = $correo;
				?>
				<span style="color:#CC0404">Accesso correcto, redireccionando...</span>
				<script type="text/javascript">
				    //window.setTimeout(function() {
				        window.location.href='<?php echo $redirectURL; ?>';
				    //}, 2000 );
				</script> 
				<?php
			}else{
				?><span style="color:red">Usurario o contraseña incorrecta. “Recuerda que tu contraseña es el número de celular”</span>
				
				<?php
			}
	}
	
	?>
    <div class="elementor-element elementor-element-0e447ad elementor-button-align-center elementor-widget elementor-widget-login" data-id="0e447ad" data-element_type="widget" data-widget_type="login.default" style="font-family: 'Montserrat', Sans-serif;">
				<div class="elementor-widget-container">
					<form class="elementor-login elementor-form" method="post" style="text-align: center;">
			<div class="elementor-form-fields-wrapper">
				<div class="elementor-field-type-text elementor-field-group elementor-column elementor-col-100 elementor-field-required">
					<label for="user" style="color: #CC0404; font-size:24px;width:100%;">Usuario Registrado</label><input style="border-radius: 10px 10px 10px 10px;color:#000;" 
       size="1" 
       type="text" 
       name="log" 
       id="user" 
       placeholder="Digita tu correo electrónico" 
       class="elementor-field elementor-field-textual elementor-size-sm"
       value="<?php echo isset($_POST['log']) ? esc_attr($_POST['log']) : ''; ?>">
			<br></div>
				<div class="elementor-field-type-text elementor-field-group elementor-column elementor-col-100 elementor-field-required">
					<label for="user" style="color: #CC0404; font-size:24px;width:100%;display:none;">Contraseña</label><input style="border-radius: 10px 10px 10px 10px;color:#000;" size="1" type="text" name="pass" id="pass" placeholder="Digita tu correo contraseña" class="elementor-field elementor-field-textual elementor-size-sm">				</div>
				
				<div class="elementor-field-group elementor-column elementor-field-type-submit elementor-col-100" style="margin-top:10px;">
					
					<button type="submit" class="elementor-size-sm elementor-button ingresar" name="wp-submit ingresar" style="background-color: #CC0404; border-radius: 40px; padding: 10px 20px 10px 20px; color:#fff; font-size:24px; font-family: 'Montserrat', Sans-serif;">

					<span class="elementor-button-text">Ingresar</span>
												</button>
				</div>

							</div>
		</form>
				</div>
	</div>
	<?php
	$content = ob_get_clean();
	return $content;
	//return "";
}

function add_shortcodes_init()
{
	add_shortcode("consultar_codigo","consulta_shortcode");
	add_shortcode("login_festival", "login_festival_fun");
	add_shortcode("create_table_login", "create_login_fun");
	add_shortcode("table_all", "table_all_fun");
	add_shortcode("pagina_privada", "redirect_if_not_logged_in");
	add_shortcode("tabla_registrados", "tabla_registrados_fun");
	add_shortcode("tabla_preguntas", "tabla_preguntas_fun");
	create_login_fun();
}
add_action("init", "add_shortcodes_init");

function redirect_if_not_logged_in($atts)
{
	$a = shortcode_atts( array(
		'redirect' => ''
	), $atts );
	$correo=$_POST["log"];
	$redirectURL = $a["redirect"];
    if(current_user_can( 'administrator' )) return "";
	//session_start();

	if($_SESSION['login_correcto'] != true /*&& (is_page('evento') || is_page('muestra') || is_page('escoger'))*/){
        ob_start();
		?>
		<script type="text/javascript">
				    //window.setTimeout(function() {
				        window.location.href='<?php echo $redirectURL; ?>';
				    //}, 2000 );
		</script> 
		<?php
		return ob_get_clean();
        //wp_redirect($redirectURL);
    	exit;
    }
}

	function find_form_element($element_data,$post_id) {
	
		if(!$element_data['elType']){
			return;
		}
		
		if ( 'widget' === $element_data['elType'] && 'form' === $element_data['widgetType'] ) {
	
			$this->forms[] = array(
				'post_id' => $post_id,
				'form_data' => $element_data,
			);
		}

		if ( ! empty( $element_data['elements'] ) ) {
			foreach ( $element_data['elements'] as $element ) {
				$this->find_form_element( $element,$post_id );
			}
		}
		
	}
function correo_existe($correo, $telefono){
        $form_slug = "60a35522";
		$form_post_id = "2240";
		$correo = trim($correo);
		$telefono = trim($telefono);
        global $wp;
		if(class_exists('Lenix_Register_Elementor_Forms')){
			$lenix_leader = new Lenix_Register_Elementor_Forms();
			
			$args = array(
				'post_type'              => 'elementor_lead',
				'posts_per_page'         => '-1',
			);
			
			if($form_slug){
				$args['elementor_form'] = $form_slug;
			}
			
			if($form_post_id){
				$args['elementor_form_post_id'] = $form_post_id;
			}
            global $leads_query;
			$leads_query = true;
			$query = new WP_Query( $args );
			$leads_query = false;
            $form = $lenix_leader->get_form_data($form_slug,$form_post_id);
            
            if ( $query->have_posts() ) {
                $existUser = false;
                while ( $query->have_posts() ) {
					$query->the_post();
					$values = array();
					
					$post_time = get_post_time('U', true);
					
					$json_lead_data = get_post_meta(get_the_ID(),'lead_data',true);
					$lead_data = json_decode($json_lead_data,true);
					
					
                    if($lead_data){

                        if(isset($lead_data["email"]) && isset($lead_data["telefono"])){
                            if(strtolower($lead_data["email"]['value']) == strtolower($correo) && trim($lead_data["telefono"]["value"]) == $telefono){
                                $existUser = true;
                                
                                /*echo "<h3>Hola ".$lead_data["name"]['value']."</h3>";
                                echo "<p>";
                                echo "<br>Tu codigo es: <strong>".$lead_data["telefono"]['value']."</strong>";
                                echo "</p>";
                                echo "<p>".$enlaceNuevaConsulta."</p>";*/

								if(isset($lead_data["name"]["value"])){
									$_SESSION["nombre_completo"] = $lead_data["name"]["value"];
									if(isset($lead_data["apellido"]["value"])){
										$_SESSION["nombre_completo"] .= " " . $lead_data["apellido"]["value"];
									}
								}
                                break;
                            }
                           // $values[$field_id] = $lead_data[$field_id]['value'];

                        }

                    }
				}
                return $existUser;
                //print_r($csv_data);
            }else{
                return false;
            }
		}else{
            return false;
			//echo 'la clase Lenix_Register_Elementor_Forms no existe, por eso el error!';
		}
}
	function correo_existe_csv($correo)
	{
	
		global $wpdb;
		 $rest = array();
		 require_once (dirname(__FILE__) .'/csv_importer.php');
		 $passCorrect = false;
		 $contador = 0;
		 date_default_timezone_set("America/Bogota");
		 $tiempo=date( 'Y-m-d H:i:s' );
		 $importer = new CsvImporter(LOGIN_PATH."/datos.csv",true,";");
		 $data = $importer->get();
		 $userExists = false;
		 foreach ($data as $key => $value) {
		 	
		 	foreach ($value as $key2 => $value2)if(strtolower($correo) == strtolower($value2)) $userExists = true;

		 }
		 if($userExists){
		 	

		 	

			//echo "el usuario si esta en el csv";
			return true;
		}else{
			//echo "el usuario no esta en el csv";
			return false;
		}
		 //fclose($importer);
		echo json_encode($rest);
		wp_die();

	}

	function create_login_fun(){
		global $wpdb;
		$table_name = $wpdb->prefix . 'login_leads';
		require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
		$login_table = "CREATE TABLE  IF NOT EXISTS $table_name (
		  id mediumint(9) NOT NULL AUTO_INCREMENT,
		  correo VARCHAR(255) NOT NULL,
		  ultima_visita datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
		  ip VARCHAR(255) NOT NULL,
		  PRIMARY KEY (id)
		)CHARACTER SET utf8 COLLATE utf8_general_ci;";
		dbDelta( $login_table );
	}

    function ip_cliente() {
        $ipaddress = '';
        if (getenv('HTTP_CLIENT_IP'))
            $ipaddress = getenv('HTTP_CLIENT_IP');
        else if(getenv('HTTP_X_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        else if(getenv('HTTP_X_FORWARDED'))
            $ipaddress = getenv('HTTP_X_FORWARDED');
        else if(getenv('HTTP_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        else if(getenv('HTTP_FORWARDED'))
           $ipaddress = getenv('HTTP_FORWARDED');
        else if(getenv('REMOTE_ADDR'))
            $ipaddress = getenv('REMOTE_ADDR');
        else
            $ipaddress = 'UNKNOWN';
        return $ipaddress;
    }

	function get_all()
		{
			global $wpdb;
			$table_name = $wpdb->prefix . 'login_leads';
			$user_in_table = $wpdb->get_results( "SELECT * FROM $table_name" );
			return $user_in_table ;
		}
	function table_all_fun()
	{

	ob_start();


	?>

	<meta http-equiv="content-type" content="application/vnd.ms-excel; charset=UTF-8">

	<table border="3">
	    <tr>
	        <th>USUARIOS</th>
	    </tr>
	    <tr>
	    	<th>N°</th>
	        <th>Correo</th>
	        <th>Fecha de ultima visita</th>
	        <th>Ip</th>
	        
	    </tr>
	    
	<?php

	   $datos = get_all();
	   //print_r($datos);
	   for( $i=0; $i<sizeof($datos); $i++ )
			{
				$datos2 = $datos[$i];
			
				echo "<tr>";
				foreach ($datos2 as $key => $value) {
				if($key == "id"){
					echo "<td>".($i+1);
				}else{
					echo "<td>".$value;
				}
	     }


	?>

	<?php
	}?></td></tr>	
	</table>
	<?php
	return ob_get_clean();
	}
function generar_csv_registrados($form_slug, $form_post_id) {
    if (!class_exists('Lenix_Register_Elementor_Forms')) {
        wp_die('El plugin requerido no está activo.');
    }

    $lenix_leader = new Lenix_Register_Elementor_Forms();

    $args = [
        'post_type'      => 'elementor_lead',
        'posts_per_page' => -1,
    ];

    if ($form_slug) {
        $args['elementor_form'] = $form_slug;
    }

    if ($form_post_id) {
        $args['elementor_form_post_id'] = $form_post_id;
    }

    global $leads_query;
    $leads_query = true;
    $query = new WP_Query($args);
    $leads_query = false;

    if (!$query->have_posts()) {
        wp_die('No hay registros para exportar.');
    }

    if (ob_get_length()) {
        @ob_end_clean();
    }

    remove_all_actions('shutdown');
    remove_all_actions('wp_footer');
    remove_all_actions('admin_footer');
    remove_all_actions('wp_head');
    remove_all_actions('admin_head');

    header("Content-Type: text/csv; charset=utf-8");
    header("Content-Disposition: attachment; filename=registrados.csv");
    header("Pragma: no-cache");
    header("Expires: 0");

    $output = fopen('php://output', 'w');
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    fputcsv($output, [
        '#',
        'Nombres',
        'Apellidos',
        'Correo',
        'Número de teléfono',
        'Farmacia',
        'Ciudad',
        'Cargo',
        'Fecha y hora'
    ], ';');

    $i = 0;

    while ($query->have_posts()) {
        $query->the_post();
        $post_time = get_post_time('U', true);
        $json_lead_data = get_post_meta(get_the_ID(), 'lead_data', true);
        $lead_data = json_decode($json_lead_data, true);

        if ($lead_data) {
            $i++;
            fputcsv($output, [
                $i,
                $lead_data["name"]["value"] ?? '',
                $lead_data["apellido"]["value"] ?? '',
                $lead_data["email"]["value"] ?? '',
                $lead_data["telefono"]["value"] ?? '',
                $lead_data["farmacia"]["value"] ?? '',
                $lead_data["field_2619061"]["value"] ?? '',
                $lead_data["field_d16fa04"]["value"] ?? '',
                get_date_from_gmt(date('Y-m-d H:i:s', $post_time), 'd-m-Y h:i A')
            ], ';');
        }
    }

    fclose($output);
    exit;
}

add_action('init', function () {
    if (isset($_GET['descargar_csv'])) {
        $form_slug = "101a1bd";
        $form_post_id = "16";
        generar_csv_registrados($form_slug, $form_post_id);
        exit;
    }
});


function tabla_registrados_fun()
{
	$form_slug = "101a1bd";
	$form_post_id = "16";

	if(class_exists('Lenix_Register_Elementor_Forms')){
		$lenix_leader = new Lenix_Register_Elementor_Forms();

		$args = array(
			'post_type'      => 'elementor_lead',
			'posts_per_page' => -1,
		);

		if($form_slug){
			$args['elementor_form'] = $form_slug;
		}
		if($form_post_id){
			$args['elementor_form_post_id'] = $form_post_id;
		}

		global $leads_query;
		$leads_query = true;
		$query = new WP_Query($args);
		$leads_query = false;

		if ( $query->have_posts() ) {
			ob_start();
			?>
			<form method="get">
				<input type="hidden" name="descargar_csv" value="1">
				<button type="submit" style="margin-bottom:10px;">Descargar CSV</button>
			</form>

			<table style="font-size:12px">
				<tr>
					<th>#</th>
					<th>Nombres</th>
					<th>Apellidos</th>
					<th>Correo</th>
					<th>Número de teléfono</th>
					<th>Farmacia</th>
					<th>Ciudad</th>
					<th>Cargo</th>
					<th>Fecha y hora</th>
				</tr>
			<?php
			$i = 0;
			while ( $query->have_posts() ) {
				$query->the_post();
				$post_time = get_post_time('U', true);
				$json_lead_data = get_post_meta(get_the_ID(),'lead_data',true);
				$lead_data = json_decode($json_lead_data,true);

				if($lead_data){
					$i++;
					$correo = isset($lead_data["email"]["value"]) ? $lead_data["email"]["value"] : '';
					$user = get_user_by('email', $correo);				
					
					?>
					<tr>
						<td><?php echo $i; ?></td>
						<td><?php echo $lead_data["name"]["value"]; ?></td>
						<td><?php echo $lead_data["apellido"]["value"]; ?></td>
						<td><?php echo $correo; ?></td>
						<td><?php echo $lead_data["telefono"]["value"]; ?></td>
						<td><?php echo $lead_data["farmacia"]["value"]; ?></td>
						<td><?php echo $lead_data["field_2619061"]["value"]; ?></td>
						<td><?php echo $lead_data["field_d16fa04"]["value"]; ?></td>
						<td><?php echo get_date_from_gmt(date('Y-m-d H:i:s',$post_time), 'd-m-Y h:i A'); ?></td>
					</tr>
					<?php
				}
			}
			echo "</table>";

			return ob_get_clean();
		} else {
			return "No hay registros aún";
		}
	}else{
		return "No está instalado el plugin Lenix_Register_Elementor_Forms";
	}
}

	function tabla_preguntas_fun()
	{
		$form_slug = "86b2f2d";
		$form_post_id = "2844";
        global $wp;
		if(class_exists('Lenix_Register_Elementor_Forms')){
			$lenix_leader = new Lenix_Register_Elementor_Forms();
			
			$args = array(
				'post_type'              => 'elementor_lead',
				'posts_per_page'         => '-1',
			);
			
			if($form_slug){
				$args['elementor_form'] = $form_slug;
			}
			
			if($form_post_id){
				$args['elementor_form_post_id'] = $form_post_id;
			}
            global $leads_query;
			$leads_query = true;
			$query = new WP_Query( $args );
			$leads_query = false;
            $form = $lenix_leader->get_form_data($form_slug,$form_post_id);
            
            if ( $query->have_posts() ) {
            	ob_start();
            	?>
            	<div id="Preguntas">
            		<!-- <tr>
						<th>#</th>
				    	<th>Nombre</th>
				        <th>Pregunta</th>
				    </tr> -->
            	<?php
                //$existUser = false;
				$i = 0;
                while ( $query->have_posts() ) {
					$query->the_post();
					
					$post_time = get_post_time('U', true);
					
					$json_lead_data = get_post_meta(get_the_ID(),'lead_data',true);
					$lead_data = json_decode($json_lead_data,true);
					
					
                    if(isset($lead_data["message"])){
						$i++;
                        if(isset($lead_data["email"])){
                        }
                        ?>
                        <div class="pregunta_simple">
                        	<div class="pregunta_texto"><?php echo $lead_data["message"]["value"]; ?></div>
						    <div class="conteo_pregunta"><?php echo $i; ?></div>
                        	<div class="remitente_pregunta"><?php echo $lead_data["name"]["value"]; ?></div>
                        </div>
                        <?php

                    }
				}
                ?>
                <!-- </table> -->
                <?php
                return ob_get_clean();
                //print_r($csv_data);
            }else{
                return "No hay registros aún";
            }
		}else{
            return "No esta instalado el plugin Lenix_Register_Elementor_Forms";
			//echo 'la clase Lenix_Register_Elementor_Forms no existe, por eso el error!';
		}
	}
	add_action('wp_enqueue_scripts','meseta_simplelogin_enqueue_scripts');
	function meseta_simplelogin_enqueue_scripts(){
		wp_enqueue_style( 'meseta_simplelogin_style', trailingslashit( LOGIN_URL ) . 'style/simple-login.css' );
	}
