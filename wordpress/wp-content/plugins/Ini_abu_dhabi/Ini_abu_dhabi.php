<?php
/**
 * Plugin Name: Ini Abu Dhabi
 * Description: Este plugin nos ayuda a personalizar el avatar con los colores y logos de la marca seleccionada
 * Version: 1.0
 * Author: Lorena Muñoz
 */

if ( ! defined('ABSPATH') ) exit;

if ( ! defined('Ini_abu_dhabi_PATH') ){
	define( 'Ini_abu_dhabi_PATH', str_replace( '\\', '/', dirname( __FILE__ ) ) );
}
if ( ! defined( 'Ini_abu_dhabi_URL' ) ){
	define( 'Ini_abu_dhabi_URL', str_replace( str_replace( '\\', '/', WP_CONTENT_DIR ), str_replace( '\\', '/', WP_CONTENT_URL ), Ini_abu_dhabi_PATH ) );
}

class Ini_abu_dhabi {


    public $coreTypeId;
    public $token;
	public function __construct(){
		global $wpdb;
        $auth_data = $this->get_coreTypeId();

        if (!is_array($auth_data) || !isset($auth_data['token'], $auth_data['coreTypeId'])) {
            throw new Exception("Error al obtener el token o coreTypeId.");
        }

        $this->token = $auth_data['token'];
        $this->coreTypeId = $auth_data['coreTypeId'];
        $this->populate_variables2();
        add_action('admin_notices', array( $this, 'ini_admin_notice' ) );        
        add_action('rest_api_init', array($this, 'register_log_reg_rest2'));
        add_action('wp_enqueue_scripts', array($this, 'wp_enqueue_scripts_ini'));
        add_action( 'admin_init', array($this,'allow_subscribers_to_upload_files' ));
        add_action('init', array($this, 'allow_cors'));
        require_once('ajax-actions.php');
        require_once(Ini_abu_dhabi_PATH.'/shortcodes.php');

	}

	public function wp_enqueue_scripts_ini(){        
        wp_enqueue_script('jquery');     
        wp_enqueue_media();
        wp_enqueue_style('add_css',trailingslashit( Ini_abu_dhabi_URL ) . 'css/style.css' );
        wp_enqueue_script('sweet', trailingslashit( Ini_abu_dhabi_URL ) . 'js/sweetalert.min.js',  array('jquery'), "1.0.0");
        wp_enqueue_script('crypto', trailingslashit( Ini_abu_dhabi_URL ) . 'js/crypto-js.min.js',  array('jquery'), "1.0.0");
        wp_enqueue_script('Ini_abu_dhabi_script', trailingslashit( Ini_abu_dhabi_URL ) . 'js/Ini_abu_dhabi.js', array('jquery',  'sweet', 'crypto'), "1.4.0",
    true);
        wp_localize_script('Ini_abu_dhabi_script', 'ajax_object2',
        array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'resp' =>$this->get_adcenters_with_branches()
        )
    );

    }

    function populate_variables2()
    {
        global $wpdb;
        $this->table_configuration = $wpdb->prefix . 'custom_configuration';
        $this->ro_lr_path_api = 'ini_abu_dhabi/v1';
    }
    function register_log_reg_rest2()
    {
        $this->ro_register_rest('/test', 'POST', array($this, 'test'));
        $this->ro_register_rest('/get_configuration', 'POST', array($this, 'get_configuration'));
        $this->ro_register_rest('/set_configuration', 'POST', array($this, 'setConfiguration'));
        $this->ro_register_rest('/update_configuration', 'POST', array($this, 'update_configuration'));
        $this->ro_register_rest('/get_brands_existing', 'GET', array($this, 'Get_brands_Existing'));
        $this->ro_register_rest('/get_products_with_id_restaurants', 'GET', array($this, 'Get_products_with_id_restaurantsfree')); 
                $this->ro_register_rest('/get_products_with_id_restaurantsConvai', 'GET', array($this, 'Get_products_with_id_restaurantsConvai'));       
        $this->ro_register_rest('/get_ingredients_by_products', 'GET', array($this, 'Get_ingredients_by_products'));
        $this->ro_register_rest('/getRestaurantsAllDataEndPoint', 'GET', array($this, 'getRestaurantsAllDataEndPoint'));
    }
    
	function ro_register_rest($restPage,$methods,$callback)
	{
		register_rest_route( $this->ro_lr_path_api, $restPage, array(
			'methods'  => $methods,
			'callback' => $callback
	    ) );
	}
    public static function plugin_activation() {
		self::create_plugin_table();
	}
    function ini_admin_notice()	
	{
        ?>
        <div class="notice notice-success is-dismissible">
            <p><?php _e( '¡Muy bien!, use este api con la siguiente ruta : '.home_url("wp-json/ini_abu_dhabi/v1"), 'sample-text-domain' ); ?></p>
        </div>
        <?php
	}
   
    
    public function test(){
        return new WP_Rest_Response(
            array(
                'message' => 'Esta funcionando'
            )
        );
    }
    function allow_subscribers_to_upload_files() {
        $role = get_role( 'subscriber' );
        $role->add_cap( 'upload_files' );
    }
	function allow_cors() {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type");
    }


    public static function create_plugin_table() {
        global $wpdb;
        $table_configuration = $wpdb->prefix . 'custom_configuration';
        $charset_collate = $wpdb->get_charset_collate();
    
        $sql = "CREATE TABLE IF NOT EXISTS  $table_configuration (
            id INT NOT NULL AUTO_INCREMENT,
            date_Time DATETIME DEFAULT CURRENT_TIMESTAMP, 
            idBrand VARCHAR(255) DEFAULT NULL,
            brandName VARCHAR(255) DEFAULT NULL,
            usePredefinedConfig BOOLEAN DEFAULT FALSE,
            urlMainLogo VARCHAR(255) DEFAULT NULL,
            urlBackground VARCHAR(255) DEFAULT NULL,
            urlShirtHatLogo VARCHAR(255) DEFAULT NULL,
            shirtColor VARCHAR(20) DEFAULT NULL,
            hatColor VARCHAR(20) DEFAULT NULL,
            idFoodCourts VARCHAR(20) DEFAULT NULL,
            foodCourtName VARCHAR(20) DEFAULT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";
    
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }
    
    public function get_configuration_Id(  $idBrand  ) {
        global $wpdb;        
        $result = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->table_configuration} WHERE idBrand = %s", $idBrand));
        if (!$result) {
            return 'No configuration found';
        }        
      
        $response = array(
            'restaurantId' => $result->idBrand,
            'IdfoodCourt' => $result->idFoodCourt,
            'restaurantName' => stripslashes($result->brandName),  
            'foodCourtName' =>$result->foodCourtName,
            'isCustomBrandingEnabled' => ($result->usePredefinedConfig == '0') ? false : true,
            'brandingDetails' => array(
                'principalLogo' => $result->urlMainLogo,
                'clothLogo' => $result->urlShirtHatLogo,
                'background' => $result->urlBackground,
                'hatColor' => ($result->hatColor) ?  $result->hatColor : '#ffffff',
                'shirtColor' => ($result->shirtColor) ? $result->shirtColor : '#ffffff'
            ),
            'lastUpdated' => date('Y-m-d\TH:i:s\Z', strtotime($result->date_Time))
        );
        return  $response;
    }
    public function getUsePredefinedConfig($restaurantId){
        global $wpdb;        
        $result = $wpdb->get_var($wpdb->prepare("SELECT usePredefinedConfig FROM {$this->table_configuration} WHERE idBrand = %s", $restaurantId));   
        return $result;
    }

    public function get_configuration(WP_REST_Request $request) {
        $idBrand = strval($request->get_param('restaurantId'));
        
        $ifUsePredefinedChecked = $this->getUsePredefinedConfig($idBrand);
        $idBrand = ($ifUsePredefinedChecked == 1) ? $idBrand : '0';
        $result = $this->get_configuration_Id($idBrand);
        return new WP_REST_Response($result, 200);
    }
    
    

    public function setConfiguration( WP_REST_Request $request) {
        extract($request->get_params());        
        $result = $this->ThereIsData($idBrand,$brandName, $usePredefinedConfig, $urlMainLogo, $urlBackground, $urlShirtHatLogo, $shirtColor, $hatColor,  $food_court, $foodCourtName);
        return new WP_REST_Response(['success' => true, 'inserted_id' => $result], 200);
    }
  
    public function There_is_data_brand_configuration($idBrand, $food_court) {
        global $wpdb;
        $idBrand = isset($idBrand) ? sanitize_text_field($idBrand) : '';
        $food_court = (!empty($food_court) && is_string($food_court)) ? sanitize_text_field($food_court) : '';
    
        $sql = "SELECT COUNT(*) FROM {$this->table_configuration} WHERE idBrand = %s";
        $params = [$idBrand];
    
        if (!empty($food_court)) {
            $sql .= " AND idFoodCourt = %s";
            $params[] = $food_court;
        }
    
        $result = $wpdb->get_var($wpdb->prepare($sql, ...$params));
    
        return ($result > 0);
    }
    
    
    public function get_data_brand_configuration($idBrand){
        global $wpdb;
        $idBrand = isset($idBrand) ? sanitize_text_field($idBrand) : '';
        
        $result = $wpdb->get_row(
            $wpdb->prepare("SELECT * FROM {$this->table_configuration} WHERE idBrand = %s", $idBrand)
        );
        return $result;
    }
    

    public function ThereIsData($idBrand, $brandName, $usePredefinedConfig, $urlMainLogo, $urlBackground, $urlShirtHatLogo, $shirtColor, $hatColor, $food_court, $foodCourtName){
        $hasData = $this->There_is_data_brand_configuration($idBrand,  $food_court);
        if($hasData){
            $result = $this->update_brand_configuration($idBrand, $brandName, $usePredefinedConfig, $urlMainLogo, $urlBackground, $urlShirtHatLogo, $shirtColor, $hatColor, $food_court, $foodCourtName);
            $msn = $result ? "Actualizamos los datos correctamente" : "No se actualizaron los datos";
        }else{
            $result = $this->insert_brand_configuration($idBrand, $brandName, $usePredefinedConfig, $urlMainLogo, $urlBackground, $urlShirtHatLogo, $shirtColor, $hatColor, $food_court, $foodCourtName);
            $msn = $result ? "Insertamos los datos correctamente" : "No se insertaron los datos";

        }
        return  $msn;
    }
    public function insert_brand_configuration($idBrand,  $brandName, $usePredefinedConfig, $urlMainLogo, $urlBackground, $urlShirtHatLogo, $shirtColor, $hatColor, $food_court, $foodCourtName) {
        global $wpdb;   
        date_default_timezone_set("America/Bogota");
        $dateTime =  date('Y-m-d H:i:s');
        $result = $wpdb->insert(
            $this->table_configuration,
            array(
                'idBrand' => $idBrand,
                'brandName' => $brandName,
                'date_Time' => $dateTime,
                'usePredefinedConfig' => $usePredefinedConfig,
                'urlMainLogo' => $urlMainLogo,
                'urlBackground' => $urlBackground,
                'urlShirtHatLogo' => $urlShirtHatLogo,
                'shirtColor' => $shirtColor,
                'hatColor' => $hatColor,
                'idFoodCourt' => $food_court,
                'foodCourtName' => $foodCourtName
            ),
            array('%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s','%s' )
        );
    
        return ($result) ? $wpdb->insert_id : false;
    }

    
    public function update_brand_configuration($idBrand,  $brandName, $usePredefinedConfig, $urlMainLogo, $urlBackground, $urlShirtHatLogo, $shirtColor, $hatColor, $food_court, $foodCourtName) {
        global $wpdb;
        date_default_timezone_set("America/Bogota");
        $dateTime = date('Y-m-d H:i:s');
    
        $result = $wpdb->update(
            $this->table_configuration,
            array(
                'usePredefinedConfig' => $usePredefinedConfig,
                'brandName' => $brandName,
                'urlMainLogo' => $urlMainLogo,
                'urlBackground' => $urlBackground,
                'urlShirtHatLogo' => $urlShirtHatLogo,
                'shirtColor' => $shirtColor,
                'hatColor' => $hatColor,
                'foodCourtName' => $foodCourtName,
                'date_Time' => $dateTime
            ),
            array(
                'idBrand' => $idBrand,
                'idFoodCourt' => $food_court
            ), 
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s'), 
            array('%s', '%s')
        );
    
        return ($result !== false);
    }
    
    

    public function update_configuration( WP_REST_Request $request ) {
        extract($request->get_params());    
        $result = $this->update_brand_configuration(
            $idBrand, 
            $brandName,
            $usePredefinedConfig, 
            $urlMainLogo, 
            $urlBackground, 
            $urlShirtHatLogo, 
            $shirtColor, 
            $hatColor,
            $idFoodCourt,
            $foodCourtName
        );
    
        if ($result) {
            return new WP_REST_Response(array('success' => true, 'message' => 'Configuration updated successfully'), 200);
        } else {
            return new WP_REST_Response(array('success' => false, 'message' => 'Failed to update configuration'), 400);
        }
    }
    
    function Add_colum() {
        global $wpdb;
        $table_name = $this->table_configuration; 
    
        $sql = "ALTER TABLE $table_name ADD COLUMN food_court VARCHAR(255) NOT NULL;";
        $wpdb->query($sql);
    }
    function Add_colum2() {
        global $wpdb;
        $table_name = $this->table_configuration; 
    
        $sql = "ALTER TABLE $table_name ADD COLUMN brandName VARCHAR(255) NOT NULL;";
        $wpdb->query($sql);
    }
    function get_coreTypeId() {

        $auth_url = 'https://selfservices.abudhabitechgroup.com/api/auth/selfServiceAccess';
        $credentials = [
            'username' => 'autoservicio01',
            'password' => 'Abc12345$'
        ];
    
        $ch = curl_init($auth_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($credentials));
        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            return 'Error en la solicitud de autenticación: ' . $error_msg;
        }
        curl_close($ch);
        //prueba mientras se recupera el servidor - comentarla despuies
        /*$response = "071851c4f6eb3d4117c219ad43b0e028bbfdb403e2990bd005b325a2f9aa92a5106a4da90279764ef1088956c2e0dff57660591e7f11f7b3fa3c5501ea72574a0f9db3a0f0aea4905c35687cabd4fab56ebe3d70225d79ee8243264e182a0d5f8ec340c15ba93856b7be0435c5f7cc6660c97d0301b9f6e9da50df4c10b554d20e2981b30c52b647b373d8eedf26b23b14201d1615d9ad1834458c3b8831ecd4c4f12012be82075c2b9f45bf57c4a305e21d0f673b90d4c356165e32ae1841a09ee954216ab087f26111e6553edd95520d6b331ea64f655771a872974311691753bd80852a7c40ced8c467e45c7317552b2687628f64f8761977727d18c649c58862c5fa71fd7b346f9851ccaf5a72d532deb534add7a30741d15f0ac33be5b4504be8d4b0c50648fd86df92699af42bdf694ff208823ead28f829a28ca3b6c22954303b4d8e54819d8252314e502dc9216c20c71475b4a2c45456c41dd8db3a9f31892c228fc56d8c6e14d6c8051875b21e7503ca21ea849bba622ea1fb05eed3fd0d39c7c2fd7466a57d0b3346df04f7e5a0baaf1291ae4eb248275b214f88fe29c0843c86e86166cf8f3a3fa921a41e1cf79dd5bbfecc27455ac163d5f73b63cfa78f47c0ff03e022fc9aadec7b35552ab24a8377b2732e4cb575e002ae94910dc73910603c0aeba70d073b5113df22d0a2a453ae79df2835b3f3c236b1310d9e4e7d33dab216e16e8cb489cb30df62ef8b24807dcd361e4f347525a1a1eee46035b27e642a9648e599dd642b23a733493c0f0f4add5fe567fa8aa390bf768fdfb054b4bcfee9a6c499b40a5462099a2d05880a82bc32cb1c8cef45d7609fcd1143c55aa037e88041b31320d574fb47aba886668a9d5434350625588368544da61d9ebb4e7dfbc7bfdf8e92f9bd0f3df64b282b9996456b10be41c5e848bdbb168cdff01ff454a90b04994e3940363f0e516b022f9929e2529b0c66fa19ee6a75bb6e0ee97d62cc88d45e17d7ea9520093b519efef944fcc2d0cd4a2f87baadad6fe09d641fba31e4e5d17820f397d8bdca8decd9648798392625ddb6e56f8a8b33cac4b6454299f60aebaf4161a993836d4fd692d782480b7dbf31f18eed9807dd3bb8598d325488bf33211312f5aa3fe43c4545bf7d4b8206fe83b38ed3033f5fe446afc9d3d955bb696fda846f5fe6b86577461869bb744f48c09534d11c3e9acde5a1bbe741edb2225abb7bae4d8b80023c5c844237f98e0d1626d507b320e3d00df75a037b210147d94ab3b3ce9e05cf86188eb4e94839ed4d95d890";
    
        $responseSimulado = json_encode([
            "crypto" => $response
        ]);*/
        
     
        $data = json_decode($response, true);
        if ($data === null) {
            return 'Error al decodificar JSON de autenticación: ' . json_last_error_msg() . ". Respuesta: " . $response;
        }
        if (!isset($data['crypto'])) {
            return 'Error: La respuesta no contiene datos cifrados. Respuesta completa: ' . $response;
        }
        
        $key = "7x!A%D*G-JaNdRgUkXp2s5v8y/B?E+H+";
        $iv  = "1234567890123456";
        
        $decrypted_answer = $this->decrypt_answer($data['crypto'], $key, $iv);
        if (strpos($decrypted_answer, 'Error') === 0) {
            return $decrypted_answer;
        }

        
        
        $json_candidate =  $this->clean_json($decrypted_answer);
        
        if (strpos($json_candidate, ',"token":') !== false) {
            $parts = explode(',"token":', $json_candidate, 2);
            $service_part = $parts[0];
            $token_part   = $parts[1];
        
            $token_part = rtrim($token_part, "}");
            $token_part = trim($token_part, "\"");
        
            $reconstructed_json = '{"service":' . $service_part . ',"token":"' . $token_part . '"}';
        } else {
            $reconstructed_json = $json_candidate;
        }
        
       // var_dump($json_candidate);
        error_log("JSON reconstruido: " . $reconstructed_json);
        
        $json_data = json_decode($reconstructed_json, true);
        if ($json_data === null) {
            return 'Error al decodificar JSON: ' . json_last_error_msg() . ". JSON: " . $reconstructed_json;
        }
        
        return [
            'token'     => $json_data['token'] ?? 'No encontrado',
            'coreTypeId'=> $json_data['service']['coreTypeId'] ?? 'No encontrado'
        ];
    }
    
    function decrypt_answer($encrypted_hex, $key, $iv) {
        if (!ctype_xdigit($encrypted_hex)) {
            return 'Error: La respuesta cifrada no es un HEX válido.';
        }
        $encrypted_data = hex2bin($encrypted_hex);
        if (!$encrypted_data) {
            return 'Error: No se pudo convertir el texto hexadecimal a binario.';
        }
        $decrypted = openssl_decrypt($encrypted_data, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
        if ($decrypted === false) {
            return 'Error al descifrar los datos.';
        }
        return trim($decrypted);
    }
    
    function clean_json($texto) {
        $pos = strpos($texto, '{');
        if ($pos !== false) {
            return substr($texto, $pos);
        }
        return '{}';
    }
   
    function get_adcenters_with_branches() {       
    
        $token = $this->token;
        $coreTypeId = $this->coreTypeId; 
        $url = "https://selfservices.abudhabitechgroup.com/api/adcenters/withBranches/{$coreTypeId}";
    
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $token",
            "Content-Type: application/json"
        ]);
    
        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            return 'Error en la solicitud: ' . $error_msg;
        }
        curl_close($ch);
    
        if (!$response) {
            return 'Error: La API no devolvió datos.';
        }       
       

        $data = json_decode($response, true);   
       
        return $data['crypto'] ;
        
    }
    
    function Get_products_with_id_restaurantsfree(WP_REST_Request $request) {
        $alliedBranchId = $request->get_param('alliedBranchId');

        if (!$alliedBranchId) {
            return new WP_REST_Response(['error' => true, 'message' => 'Falta alliedBranchId'], 400);
        }

        $result = $this->get_products_for_restaurantsFree($alliedBranchId);
        return new WP_REST_Response($result, 200);
    }

        
    function Get_products_with_id_restaurantsConvai(WP_REST_Request $request) {
        $alliedBranchId = $request->get_param('alliedBranchId');

        if (!$alliedBranchId) {
            return new WP_REST_Response(['error' => true, 'message' => 'Falta alliedBranchId'], 400);
        }

        $result = $this->get_products_for_restaurants($alliedBranchId);
        return new WP_REST_Response($result, 200);
    }
    function Get_ingredients_by_products(WP_REST_Request $request) {
        $alliedBranchId = $request->get_param('alliedBranchId');
        $productId = $request->get_param('productId');
        if (!$alliedBranchId) {
            return new WP_REST_Response(['error' => true, 'message' => 'Falta alliedBranchId'], 400);
        }
        if(!$productId){
            return new WP_REST_Response(['error' => true, 'message' => 'Falta productId'], 400);
        }
        $result = $this->get_ingredients_for_products($alliedBranchId, $productId );
        return new WP_REST_Response($result, 200);
    }

    function get_ingredients_for_products($alliedBranchId, $productId ){
        $token = $this->token;
        $coreTypeId = $this->coreTypeId;
        $url = "https://selfservices.abudhabitechgroup.com/api/products/preparations/details-customization/{$productId}/{$alliedBranchId}";
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $token",
            "Content-Type: application/json"
        ]);

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            return ['error' => true, 'message' => 'Error en la solicitud: ' . $error_msg];
        }
        curl_close($ch);

        if (!$response) {
            return ['error' => true, 'message' => 'Error: La API no devolvió datos.'];
        }

        $data = json_decode($response, true);

        if (!isset($data['crypto'])) {
            return ['error' => true, 'message' => 'Error: No se encontró el campo crypto.'.$token];
        }

        $encryptedMessage = $data['crypto'];
        $key = "7x!A%D*G-JaNdRgUkXp2s5v8y/B?E+H+";
        $iv  = "G#92jDF!oP43lkjf";
        $key = substr($key, 0, 32);
        $iv  = substr($iv, 0, 16);

        $encryptedData = hex2bin($encryptedMessage);
        $decrypted = openssl_decrypt($encryptedData, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);

        if ($decrypted === false) {
            return ['error' => true, 'message' => 'Error al desencriptar el mensaje.'];
        }

        $decryptedData = json_decode($decrypted, true);

        if (!isset($decryptedData['data']) || !is_array($decryptedData['data'])) {
            return ['error' => true, 'message' => 'Error: No se encontró el campo data o no es un array.'];
        }
     

        return $decryptedData;
    }


    function get_products_for_restaurants($alliedBranchId) {
        $token = $this->token;
        $coreTypeId = $this->coreTypeId;
        $url = "https://selfservices.abudhabitechgroup.com/api/products/catalog/ByAlliedBranch/{$alliedBranchId}";

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $token",
            "Content-Type: application/json"
        ]);

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            return ['error' => true, 'message' => 'Error en la solicitud: ' . $error_msg];
        }
        curl_close($ch);

        if (!$response) {
            return ['error' => true, 'message' => 'Error: La API no devolvió datos.'];
        }

        $data = json_decode($response, true);

        if (!isset($data['crypto'])) {
            return ['error' => true, 'message' => 'Error: No se encontró el campo crypto.'];
        }

        $encryptedMessage = $data['crypto'];
        $key = "7x!A%D*G-JaNdRgUkXp2s5v8y/B?E+H+";
        $iv  = "G#92jDF!oP43lkjf";
        $key = substr($key, 0, 32);
        $iv  = substr($iv, 0, 16);

        $encryptedData = hex2bin($encryptedMessage);
        $decrypted = openssl_decrypt($encryptedData, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);

        if ($decrypted === false) {
            return ['error' => true, 'message' => 'Error al desencriptar el mensaje.'];
        }

        $decryptedData = json_decode($decrypted, true);

        if (!isset($decryptedData['data']) || !is_array($decryptedData['data'])) {
            return ['error' => true, 'message' => 'Error: No se encontró el campo data o no es un array.'];
        }
return $decryptedData;
        // Filtrar solo id y name
        $cleanedData = [];
        foreach ($decryptedData['data'] as $product) {
            if (isset($product['id']) && isset($product['name'])) {
                $cleanedData[] = [
                    'id' => $product['id'],
                    'name' => $product['name']
                ];
            }
        }

        
    }

    function get_products_for_restaurantsFree($alliedBranchId) {
        $token = $this->token;
        $coreTypeId = $this->coreTypeId;
        $url = "https://selfservices.abudhabitechgroup.com/api/products/catalog/ByAlliedBranch/{$alliedBranchId}";

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $token",
            "Content-Type: application/json"
        ]);

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            return ['error' => true, 'message' => 'Error en la solicitud: ' . $error_msg];
        }
        curl_close($ch);

        if (!$response) {
            return ['error' => true, 'message' => 'Error: La API no devolvió datos.'];
        }

        $data = json_decode($response, true);

        if (!isset($data['crypto'])) {
            return ['error' => true, 'message' => 'Error: No se encontró el campo crypto.'];
        }

        $encryptedMessage = $data['crypto'];
        $key = "7x!A%D*G-JaNdRgUkXp2s5v8y/B?E+H+";
        $iv  = "G#92jDF!oP43lkjf";
        $key = substr($key, 0, 32);
        $iv  = substr($iv, 0, 16);

        $encryptedData = hex2bin($encryptedMessage);
        $decrypted = openssl_decrypt($encryptedData, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);

        if ($decrypted === false) {
            return ['error' => true, 'message' => 'Error al desencriptar el mensaje.'];
        }

        $decryptedData = json_decode($decrypted, true);

        if (!isset($decryptedData['data']) || !is_array($decryptedData['data'])) {
            return ['error' => true, 'message' => 'Error: No se encontró el campo data o no es un array.'];
        }
        $cleanedData = [];
        foreach ($decryptedData['data'] as $product) {
            if (isset($product['id']) && isset($product['name'])) {
                $cleanedData[] = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'pronunciations' => $product['pronunciations']
                ];
            }
        }
        return  $cleanedData;
    }

    public function getRestaurantsAllDataEndPoint() {
        $branchesData = $this->get_adcenters_with_branches();
        $brandsData = $this->get_brands_configuration_from_encrypted_message($branchesData);
        $result = [];        
        if (!is_array($brandsData)) {
            return json_encode($result);
        }

        foreach ($brandsData as $foodCourt) {
            if (!isset($foodCourt['branches']) || !is_array($foodCourt['branches'])) {
                continue;
            }

            foreach ($foodCourt['branches'] as $branch) {
                $idBrand = $branch['idBrand'] ?? null;
                $brandName = $branch['brandName'] ?? null;
                $alliedBranchId = $idBrand ?? null; 

                if (!$idBrand || !$brandName || !$alliedBranchId) {
                    continue;
                }

                if (!isset($result[$brandName])) {
                    $productsData = $this->get_products_for_restaurants($idBrand);

                    if (isset($productsData['data']) && is_array($productsData['data'])) {
                        $products = [];

                        foreach ($productsData['data'] as $product) {
                            $productId = $product['id'] ?? null;

                            if ($productId) {
                                //$ingredients = $this->get_ingredients_for_products($alliedBranchId, $productId);
                               // $product['ingredients'] = $ingredients ?? [];
                               $product['ingredients'] = [
                                    'data' => [
                                        'description' => '',
                                        'customization' => null,
                                        'additionals' => null
                                    ]
                                ];

                            }

                            $products[] = $product;
                        }

                        $result[] = [
                            'idBrand' => $idBrand,
                            'brandName'=> $brandName,
                            'products' => $products
                        ];
                    }
                }
            }
        }

        return ['data' => $result];
    }




    function get_categories_with_id_restaurants($alliedBranchId) {
        $token = $this->token;
        $coreTypeId = $this->coreTypeId; 
        $url = "https://selfservices.abudhabitechgroup.com/api/products-categories/byAlliedBranch/{$alliedBranchId}?limit=1000&page=1&search=";

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $token",
            "Content-Type: application/json"
        ]);

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            return ['error' => true, 'message' => 'Error en la solicitud: ' . $error_msg];
        }
        curl_close($ch);

        if (!$response) {
            return ['error' => true, 'message' => 'Error: La API no devolvió datos.'];
        }

        $data = json_decode($response, true);

        if (!isset($data['crypto'])) {
            return ['error' => true, 'message' => 'Error: No se encontró el campo crypto.'];
        }

        // Desencriptar como en get_brands_configuration_from_encrypted_message
        $encryptedMessage = $data['crypto'];

        $key = "7x!A%D*G-JaNdRgUkXp2s5v8y/B?E+H+";
        $iv  = "G#92jDF!oP43lkjf";
        $key = substr($key, 0, 32);
        $iv  = substr($iv, 0, 16);

        $encryptedData = hex2bin($encryptedMessage);
        $decrypted = openssl_decrypt($encryptedData, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);

        if ($decrypted === false) {
            return ['error' => true, 'message' => 'Error al desencriptar el mensaje.'];
        }

        $decryptedData = json_decode($decrypted, true);

        return $decryptedData;
    }

    function get_specialities() {
        $token = $this->token;
        $coreTypeId = $this->coreTypeId; 
        $url = "https://selfservices.abudhabitechgroup.com/api/specialties?page=1&limit=1000";

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $token",
            "Content-Type: application/json"
        ]);

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            return ['error' => true, 'message' => 'Error en la solicitud: ' . $error_msg];
        }
        curl_close($ch);

        if (!$response) {
            return ['error' => true, 'message' => 'Error: La API no devolvió datos.'];
        }

        $data = json_decode($response, true);

        if (!isset($data['crypto'])) {
            return ['error' => true, 'message' => 'Error: No se encontró el campo crypto.'];
        }

        // Desencriptar como en get_brands_configuration_from_encrypted_message
        $encryptedMessage = $data['crypto'];

        $key = "7x!A%D*G-JaNdRgUkXp2s5v8y/B?E+H+";
        $iv  = "G#92jDF!oP43lkjf";
        $key = substr($key, 0, 32);
        $iv  = substr($iv, 0, 16);

        $encryptedData = hex2bin($encryptedMessage);
        $decrypted = openssl_decrypt($encryptedData, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);

        if ($decrypted === false) {
            return ['error' => true, 'message' => 'Error al desencriptar el mensaje.'];
        }

        $decryptedData = json_decode($decrypted, true);

        return $decryptedData;
    }

    function fix_json_encoding($jsonString) {
        // Reemplaza comillas tipográficas por comillas estándar
        $jsonString = str_replace(['“', '”', '’', '‘'], '"', $jsonString);

        // Aísla el contenido JSON entre llaves
        $posInicio = strpos($jsonString, '{');
        $posFin = strrpos($jsonString, '}');

        if ($posInicio !== false && $posFin !== false) {
            $jsonString = substr($jsonString, $posInicio, ($posFin - $posInicio + 1));
        }

        return $jsonString;
    }

    function decryptAES($encryptedDataWithIV) {
        $key = "7x!A%D*G-JaNdRgUkXp2s5v8y/B?E+H+"; 
        $key = substr($key, 0, 32); // Asegura que sea de 256 bits

        $data = hex2bin($encryptedDataWithIV);
        $iv = substr($data, 0, 16);
        $encryptedData = substr($data, 16);

        return openssl_decrypt($encryptedData, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);
    }

    function get_brands_configuration_from_encrypted_message($encryptedMessage) {
        $key = "7x!A%D*G-JaNdRgUkXp2s5v8y/B?E+H+";
        $iv  = "G#92jDF!oP43lkjf";

        $key = substr($key, 0, 32);
        $iv  = substr($iv, 0, 16);

        $encryptedData = hex2bin($encryptedMessage);
        $decrypted = openssl_decrypt($encryptedData, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);

        if ($decrypted === false) {
            return false;
        }

        // Obtener especialidades
        $specialities_response = $this->get_specialities();
        $specialities = [];

       if (isset($specialities_response['data']) && is_array($specialities_response['data'])) {
            foreach ($specialities_response['data'] as $speciality) {
                $specialities[] = [
                    'id' => $speciality['id'] ?? 'IDDesconocido',
                    'name' => $speciality['name'] ?? 'Desconocido'
                ];
            }
        }


        $data = json_decode($decrypted, true);
        if (!is_array($data)) {
            return false;
        }

        $grouped = [];

        if (isset($data['data']) && is_array($data['data'])) {
            foreach ($data['data'] as $center) {
                $centerId = $center['id'];
                if (!isset($grouped[$centerId])) {
                    $grouped[$centerId] = [
                        'food_court'    => $centerId,
                        'foodCourtName' => $center['name'],
                        'specialities'   => $specialities,
                        'branches'      => []
                    ];
                }

                if (isset($center['branches']) && is_array($center['branches'])) {
                    foreach ($center['branches'] as $branch) {
                        $categories_response = $this->get_categories_with_id_restaurants($branch['id']);
                        $categories = [];

                        if (isset($categories_response['data']) && is_array($categories_response['data'])) {
                            foreach ($categories_response['data'] as $cat) {
                                $categories[] = [
                                'id' => $cat['id'] ?? 'IDDesconocido',
                                'name' => $cat['name'] ?? 'Desconocido'
                                ];
                            }
                        }

                        $grouped[$centerId]['branches'][] = [
                            'idBrand'        => $branch['id'],
                            'brandName'      => $branch['generalConfig']['name'] ?? 'Sin nombre',
                            'pronunciations' => $branch['generalConfig']['pronunciations'] ?? [],
                            'categories'     => $categories
                        ];
                    }
                }
            }
        }

        return array_values($grouped);
    }

        
    function Get_brands_Existing(){

        $get_data_brands = $this->get_adcenters_with_branches();

        $brands_Existing = $this->get_brands_configuration_from_encrypted_message($get_data_brands);
        
        if ($brands_Existing) {
            return new WP_REST_Response($brands_Existing, 200);
        } else {
            return new WP_REST_Response(
                array('error' => true, 'message' => 'Failed to update configuration'),
                400
            );
        }
    }
    
}
register_activation_hook(__FILE__, array('Ini_abu_dhabi', 'plugin_activation'));

$Ini_abu_dhabi = new Ini_abu_dhabi();
?>