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

	public function __construct(){
		global $wpdb;
        $this->populate_variables();
        add_action('admin_notices', array( $this, 'ini_admin_notice' ) );        
        add_action('rest_api_init', array($this, 'register_log_reg_rest'));
        add_action('wp_enqueue_scripts', array($this, 'wp_enqueue_scripts_ini'));
        add_action( 'admin_init', array($this,'allow_subscribers_to_upload_files' ));
        require_once('ajax-actions.php');
        require_once(Ini_abu_dhabi_PATH.'/shortcodes.php');
	}

	public function wp_enqueue_scripts_ini(){        
        wp_enqueue_script('jquery');     
        wp_enqueue_media();
        wp_enqueue_style('add_css',trailingslashit( Ini_abu_dhabi_URL ) . 'css/style.css' );
        wp_enqueue_script('sweet', trailingslashit( Ini_abu_dhabi_URL ) . 'js/sweetalert.min.js',  array('jquery'), "1.0.0");
        wp_enqueue_script('crypto', trailingslashit( Ini_abu_dhabi_URL ) . 'js/crypto-js.min.js',  array('jquery'), "1.0.0");
        wp_enqueue_script('Ini_abu_dhabi_script', trailingslashit( Ini_abu_dhabi_URL ) . 'js/Ini_abu_dhabi.js', array('jquery',  'sweet', 'crypto'), "1.3.4",
    true);
        wp_localize_script('Ini_abu_dhabi_script', 'ajax_object',
        array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'resp' =>$this->get_adcenters_with_branches()
        )
    );

    }

    function populate_variables()
    {
        global $wpdb;
        $this->table_configuration = $wpdb->prefix . 'custom_configuration';
        $this->ro_lr_path_api = 'ini_abu_dhabi/v1';
    }
    function register_log_reg_rest()
    {
        $this->ro_register_rest('/test', 'POST', array($this, 'test'));
        $this->ro_register_rest('/get_configuration', 'POST', array($this, 'get_configuration'));
        $this->ro_register_rest('/set_configuration', 'POST', array($this, 'setConfiguration'));
        $this->ro_register_rest('/update_configuration', 'POST', array($this, 'update_configuration'));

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
            'isCustomBrandingEnabled' => ($result->usePredefinedConfig == '0') ? true : false,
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
        $auth_data = $this->get_coreTypeId();
    
        if (!is_array($auth_data) || !isset($auth_data['token'], $auth_data['coreTypeId'])) {
            return 'Error al obtener token o coreTypeId.';
        }
    
        $token = $auth_data['token'];
        $coreTypeId = $auth_data['coreTypeId'];
    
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
        
        $encrypted_dataTest = "516e6b03e82013f842fa4de9b322c8dfd474cc5c57051149624a7f00bce9fa089e812264304ac8ad859b9643cacb0e9e2da3560ad12b9252685d34778e186660c007ec666977c0e1037c4cfe9bdf37ee1e50ee3b5cff05dbf2680e6bb90dffdb8d2b75bf5e6b4f58108655ba1bf8c6b1e7e4a82d9906e6487c8139cbaa8a4bb678ca8cac39f94d5c98d70cba52d7801acc02f5dc33a4e4db69b85b54d87c821506afd8ea8290b2fcc8da133c8a25df570eb3709507363ad5c83e666d3a83dad553b5ebb03327c63e23ffb09f8345b9d12348c554d4fa006a3fc3081c17510f0cec072faea1ee3f1617cd2904532b87b6bc697de4fba793f4a64ae385add14d994c3070b71261e36b127f74054f6b06373e0aa44947119ae470a890d6eebe1e791e76ab3ab7fd454df3738307120d8bfc3c5bd494935d05d21fe4b002b379fd98f97ad44f3379bb3bf16a9cb2edf196cdbbef4861d07cfe1f64e0c7b1dcd2abe797e05f9e372c97f7593af711270c8190239754dbadd53b05e3490851b04accd8c37021560f366ce024db4e819a40743a6cb1b1823a955b43352dc2fa98a7c9f99f674ed763a11dff8b4290ec493821d0e6ee052f3b795957e89eb26e1ee171648283f43998df998ae45afb32b2e57844f41991e40ded3eb5133e5852f19363072009bcd53114399492085a903426ddb830517f9d35bf9b74152063f515fed228b2616618d5e905b4fbdc339bdb4ab568af92037d7169556119dd220ba8e8aec3f30925bd0d9adbf737a065da54423c5d7015de65a1affd4fabc6523a5d1cb47784140b5f213701553866a62f211376ef44d1bce9587c6fa7148f492954407cb70de471658ff698f8477076567cb5933b72a44f85b67b4e998d6f7dd88ebceceea6761d7c636d3a0c2f5dcb0ae49f3904786a60cf69f42ef96bf55a91d1772fa2179294f3fdb9532c931a300c9469e064d3adb000fe12454ef21ced36c8e441b8816de19005eaed329d9854ef26495c0566ca13c99e7ca52c57a7a6dcf5edd505561ad50bb65e399cbe387de2072ec74757402e0e466efbda3f3dd23d044c8943c5bcbb622e0fcf5f6b08296e59f2ce6743d7b4d63478e0bc39ba45234f03680cc1ae3eead82ef3178dd5b1c2304af24991dd64255429c372ab6a70dbfc3949335db1630a4cc69fd307322d26bdee385b46875502223d9a4fb1785bc0fa6bb4fff34c99e15557efc108269bdba840fbc8240a0d17acaecb3230bd9393c0127ea880813e61befa0618f8657a8259e376b25ab3c04f1ed487a587a655dae66e798ef7b18693e501b5bf33223f6a22d554321761c9bc8be65bd46a8d2f3aab68f07868dca664787dc04f8d33f3a34ba14aadded7f5236f8776c387e13e99ef5555f962fdfcba02608adedb8995cb8a3b44e7dee843963c1ae2c015c06d9967719c6b1fb27177f17025d9f6dbc4f6649e9b6c466d1bc5e2ff24b14535c140c55c4930c29d2e45f463bafd28e1d8d18892f5bea26a4154479889f75b95be02508c0107ce5e22a365017adad28e71308bc8648086ddfa0f23dfa4be83ef8a59ec16d86a1ef56911bdc3508a024a0897a81cfc73fd6dbb875c93ee81c8709a29644aa4f593d05f890ddad45fa0e44f743b6bae1e78a178af2fc0180aaaf6adc6238479a6d897599cbd6fba9b1aa4da5777ecbe1c7d8dae664df8d419feb8d9ae684335dff94aaa029a45e66c3b85ea1bb0fb67e253a443d5eadf7d851c1b5a62136080a540d6d0c9a5b7bf817da2ec063fc845dc6897c5cbb23da33a79e0dd86063be79c45d75d0a81b2e946d4c039afde57dad51ef1174a85032103194c8c2d868d686ed6f81f29f6951e3972705ef5c8981ad40f56af3b1d6c19d86c019c1d5f4caaca4418b48913fc2b1a7ac732e9c2c4b3887e385b3449667d1d1ecbe3c32a2d99ca57012895fd0d95b9f12be7be1e5e78e9149f82a2f97b46072a5261e983cbdefcb855be7a37ed00625fbf19098f633b52f11b0e14bac6b810694ba8ef8bceb6cb77444709fc6f7e32f56af69997f5ba75031d8ef7ee8480e6cc71f9b60c51c68034cb7278bcf2708d4ebba2460244f1b7c0c983229d1b4f40d3d446d1157a699ca34ec4128a34c170e878352a867667080f6a1fa848ee5c10d808d0e023d57c65cb546eb69272fe1010893495bdbc1612cd8bd6e46893a0b72b050664bd51e8dc4a93020ed19c65353ae1c81367bac49f833993cf763c690c528cbce87808737142263f6bd98ade03f8b81aeb0625f554fa15b79b3e7c4adb1e9297a544d366080fdc9c4b0bc0c5e0d84d6a957cfcb05e4b5dddc2148422c379310ac6441b1130a56e18a546a0af64de9f3d2083227be6a66fa9a72d82f7c22d92c8b318c76ecea0699fde841b22f5c8a2cba9e04c5ef29c79d64c6b2ad44e4021150023df31d3ab9e5d7ded1d6807ac852bb9d34dc5419064f23ca1d795320b1b2bfa5245a900b95cf571be79681be4c61840760009f1b4ac57baa5018e1f800b07e9d7d0c5d0d80e2b101189354a86823e3314aa87c4b63d1cafbf67259d8ee5191a17733efb6f13c987ba3d0f07b588c012d51e863ea8c19a6ba14982248c5ca6a6e7e246226a53dd7e652cb0f7e010bc1717917d83f84b5c9b333cb7d8d8e2b0c38041d71bd31916dffd8f80ca36004fde7763f914f563da49a9ccc67128d1246e473ba4f4c2d43e66091af0be6cabc57f621587d3604c5f4ce14d9acc378bd197c0d9f917f6d23203aeb517d634ce4c4ae227201ed10aa82c44623f37cd09ac3a60cf5684cfd5c92880169b3b815557813cc21c97670d79f3923aedb0d5a60b89ef582e37b6a3c5a391c05be9cd4468c1334df87620c44940041de7d44a3843af52cc3ddd12b8062135193abcd2af5d74a34fde0bb1e0bdfb71aa83786e48d1af69e7bcea1d248d6fb56962f1b08ad8dd49b6bc6beb9214f66a8c9833f04ca2fed867fd705598a64139108f32ada01202ecd416e9701c93e0dd3722e09e54bc5627099b52ddd25b9585e89163c503d1f07fede53c0fc6c9a84eda5fd338ccf9420d765df7d3a69b158a0a8676b86cb7d711e3eec63c34adc38a84475b5a9870ebb5f7058180cd55545c629ddbef17a7c777b93aafabc4df590692f63593c6b164ff0f3812a2ec35215b081f068bbd7258b0b47ecbdc976ff2007d1ad3efe3a1c08dd461de0db79475b082fb73aec44648f9d83d935ec9ccf376600981f1bccd7f506f727407e54d694f04e64ae8be298efc3e1c119b8c3a4bf86ea7f90603498585d25248e367e2a6d48caca059800130ef57bb85c85de7507e40a59c785feb504f9e3daf48a4c8f3bbf5198e86b01719a9d5ba99c3f87797472aea9b3a3baf6c3d9fedf3bfa149374fb0160c328fe9475d9918b7bf5fcdeb36614330a25e91ed12d5046af098ebb9a0d2ebf29799bb3063b136895ca0e20eeb99f60f587bceaf81239a2fb8e322142ad73747b84693764f13ecf54463388f0c7226c7e375eb90774b7db1f5dd8fbb852b52d3cc5bdd4ec5e4447b52ccc7fa61a32a65206cc3d402830ac33fa7fd0e1e99c702124aed773179ee83ad864f0b5cb664a1f461230d2b86f33e378027de21826b72170c7070df3e6e08b441d063ffd8235126b664bf6e4f11902ee55b0fe2880e70cdbfa13cdd9f34d43765080c44595f278631bf03aa0066f77360ae347ba32bbce9ba29f3106e4bf4163f6b67fce25bc52cf5a93907df27d0dedfd35bc3de7a4a75502397ae862b13bc897b0f3273ba50cc823fd5d2d202930643a9ef09803d057685580c9465b88e529a427a55be85ab3e5c63062485d2c98ea7f8635a5535ededb7d81d99c880c04741e2e6d5fd5f0afc9239d98fe6611e8c375d01fa66a9ae54921b023dcf0993e0c9fa99d5be1e5ca05a50493b54580d078c2d3046fb0db8ec9aafcdfda1453d5009a28a1a5faac66d0225ac6ffa5ce700c009de7e861ff80dfda43fb84ea986a5c98b006f7ef8a4aba030f3c59030c79f28e9f91f9a8d6198af7f1c28aba0ee80fca8958a2b6a5b814b9de03110dabd7b0611ccdf506061719908079b54716b4133282fb81d1f1211692916a4b86c84e9f2bae6f62562d4fd9a8e5e705f6d8b8dc3f9990cf821cd4ef60d086090fe8b04e0e2037113e382ab6eb3a9f64e15883c7e18c42901b889c463e46bb3fc2bcd2a7bf7c72f586154e29799e0223dfc0fea34f0f60bc06f3bb6b6d6f6212c521444a8ea67a354ffbff9b240894dc6482ee7736e1a2ab15029babc5a99b99e5315b5f935f54853c97a82fe1cf0853ffa597ddf14aedbc6086b396d23e831390d6398c559434197fca6598ed44c2c9b5d905bc36068a7c66d9ab6c746f495ef6149856aa6eea057fa42ead6f63680925c28ac1cdd3c0a8c6111fec6d7aa93a9c746fd92d0efec2912819ead7ebc4bdecff277b96c4c2044cb35b76c3e1df7e3c5bb72831234faa0de1501fbc60ef4e25ff0155ccb42f0e7bad7dd3ba4a17bdacb9b0657c72e54a09504ce7299313bb8b026b547f185ecbf8a236b731491129dc56a2e689a5a5252cf245b86e5d208b3604c90501c506e3a402f6408ebec6af89079f4fb80a7849c7d4779eda5cccc31d2bff787e88cd39adce8ac21a4197cea6d41577fc8321f0fd61e4b42400da6986111abb9d48b7ca746af97c29cb7075c02a43bbd6ad064bfb3780b39c79f3a7817a4c95fc6c4d7641c3f224b978f52e967c9f266c55a3cd8f37f80be3c68c1f514952a2a62dc180f0a355f5f36f07942768090466fb4ea96094e2ce326f6f6be2af6b866eaaf2c2118285372e0f015140f5c58bba277959da1912aa80f6f9e3b0cf375216cf3f3be06708174f1b91d2553a796ec43c76a83718dae0a0311885b6d7c6175a7f9c8bdc263971499667c67c9d2eaa56e97a4154d4a7e11ba85ef49f88aa2f1efe3b608c94cf8dd8c37f149067811556ad6d7deda8c5bc624789ef33cdae30aff6becbac98be128f8f6af06e17f142607387a24fb9640b6394e0e48a35743f7309e4bcbfa2fb3b247251b4088380d451a0397c7a6935e9fc186c2afb814c57620ebd255f204a4eb38bd89f2301358cd1ac564e214065eb2470002a9bd3e95761f8945bd57ec182129a1c08319bbce5f235d82cb70b922f558e7f089ac14adddcb53cb6827050647c61f215a67019d30f6edc7ac8b093e9ac3885de95b02f7bfde90f5fd390bda19b777db73a8f8a4fd64fd23dfe3ce60611fd2441ee0f8cf819b4b4333e9a411922a2adcf1410765589c90a78548aa110fbcdcdb2fec8fcc4700d58d2b99682ab6b3bce8611c90e594f140e58e20f677633d48067d090322af062e5dbb79c7d35ceff2e3059046f8df88f8f02b57d43c615d621a4f9f1ef51fa41f3fa231e9047fe5123479c85431ce8edf49eefe5f55c4443f38b6d53e64b729202d2c70ab90ab542aba249e9364bb15033dada6b6de282f025dd0c1e8500a05d48d446828e7c918d41151f725e99b841e10f8c7041f8e1a51441bf2f16e712cfad749a5ee795f5e0a45a65524b0e32c9ba7fe481e4302774d85ebc359a5f6e0a1a14c86690c07b5a124cd32aeaa4451e8c4bb9b47b71b3a295438dec029023df70b091e99bc332c8b3fb37b17d8bc1f8746697d80a60976acc376ed38d8b61462b166345e4304e898268a5f28cf7c511864881741517fab5ea8ab83184ac2543bc07bf73fb1a24dc20e3c6f0472880da9a4b0ee6cd55ab05d6d0d77fb01ff24c5731763dbf52895082285facdf6ba129a9a8702e0300e9edd128c34fc74266f8c14eab6720800c21b3259379262bdcd259730578bcc28acb9a4b0febe7e3752165d2c4040627147fc65d803f62bd344b48ec7c3139262f190027ddad22307940d0dda509c2b2e90e7115154a102a3e05912d512a0bb1b2159111536d1d435db85df827aaa6d707e05a1f7207924372ae8b11f8a2fb088586d831170197aed668a38790436383c00be91cf36509f2368dba42cf5d099ed1432567c26e65bd89cdd182cb89dca0a7c34935e670624131b58ed9fe653fc21a627b4d0b56125a6cc2686df25a7b91bcd0da40138a0581da125f8962c444499adb2e874837bc9cca4c2c475eb7555e2d68ce0aa1e713e5e6c075decc50a3b86eddca4803ff86f673fce395d0b01d6ff84695359db5b0258237bcb3efe8c27d4de5304801b0b7aaca56b15ca65e4a6ba2de2440f01f276d818d699ce63a8f6637f0122387be1bfc3ac287634ae2077792b1106fef2dd59bdd922f76760290af7493a83f39e4325c60cf7564349b39bbae89aa702c8e79325a2ffbdcbee7b625fc3ebe5d49ae5e3c4336f5227b866006bd6eac438f2119555134afa324075cfffb8f70b2302cfc2cbe3af6c7dbcb90d41dc9194f95877a9f6020edd0797052ab0fc1f3b00e51192c0b654403d0202eb076429a9265634252d3da025e403f0822a4faa51a480da2fd5e1ce058893b504956bae2da207595b430e85b604f69320ec91da54c8f8e6a5f1391574721353bf2baf22c3897cce21c0fc2428a67636a557cc24d1b32d6290a66585e533fb1e1b3f9c13c37fce7b261f19aa7f27faa535ca7d3327e682d5354890656eba63a80b0128512fde69a6afc153f95daa66c438021f79fc3c0834535eed249b76e1528f0da068a284abb10661885c54f1004e1684a6028138965db00b5efb0ca6688d293a9568bb67dcb9c636992d13f7d6befe3ed65ee692ed5e90fdd42e647ae987849881e3105db15c8c62a87b04d8b48fd578e1d922788839513b27a3e0e5a866f5ecac14797def0a605547f904196a0da1bffe75ab95d6e36eff9a6219032372bcfd35101f176ff78ee759779ecd6259b598217cbacf5e824db15be4311dc09bcd8c9c214d06c31a2046dd4ad1a1603b51bbbee1875dc315ca89b92ee8d29dc82831be31cd3fbdeaa6f316f093505519149b51411b3bceb7b88005dd298885494d11bda4ae73fb0d3fe7d3a8887eaf715b8241e97556a14d0b920cc412772791f1eaf6436a5f49c35b16e55aaa9e678d0f7bc254f27e5b55347e3addc0cda2921af058a157e6a827eb03c9867638dfdf14363b60fc9174c8099048914587df0e6ce8feb4d5ee2084e16c278e6419c68424d2e2a42125c51164ec4800cb67b2f33d4b2c8d59a06a4db25ef06664ee296f87762e660deed41c574bcfc2c7594ea2333361cb531dd7df3001f42d9c7855bc6f66873dcc576a93bc54243d88a0a62f6510ba4dfd8d23eac4aae71deddfe32bdc9aa7cc48595d53d1c278c44900083d7aaa5021484293c87618be4481ff8feffdd86a46564473186586a8c9c19d6e56a94a357bd624091899d9492a4aa579d1136a928b4f36fe7b6fd4f644ecf6fde0581c2d217773f618a3092ed79b3a1d1baa41b169648ce25249bd17724ac419edc39efb1c1f1f7246130636b08451b2aaed389681c4b75faa86a683d20c90c1880cca600aef1320feca11918af8f3a63245436411be316a0ec091e594964628e3791daa9743b31a02c86e1b4087985ceed4943a49dfebac238c6afc2eab98c3d4b7373350b33b9045cb3c461a5272f50d66c181a3c529be56b6d853c69f29fdafec574315b565ee86eeecfa659259061b963839a69d1a29bb1d6b33ac7d958c415d8944c588f73c05423a57486f8b8ffe70802f1b042f6d3ac504a57417c1752e209e32bd74559effb11ca96da63fabecc8d4dc966cba616c91383ed7901bd226889b83cef032085acb31a2c8b1ed490677f7a5835db7e8d9ffd182429a0135b3a88fd6e5ae4c941d138a69cc6f1ef336c47d249cfc0557cc7fe0c2c1705cbf3a135cee7c6dda4b5a08905775dca78e9780e3988d859615fadda21a3cf2aa5c26d80ad7c458a0ea00fa3ea39a4a0e2a9a2818b067ce523512fec243052e478aff5a2899609dc03309a618a39f92c47d009e710475f3909af4f917d250af170d8f10f9d338272b5f090ee41bbec477d525b915a8595b41ffd757234aecf284d4a2382dac3211af012f07535dcdb56ce152b3239143619302ba4ea660def229b82fd0bd46ad7af0fb0061a0db3c4cd7e28ba9fe582170e1f8dcd9f757e1d868917028e2c3fd3979e02bd8700f86b94bd5194a018ccb5dbc39f150d241bee701e7442f236b42d5391a2062add8e1445ad7f74dcbf598957020472e8f1179863146865e5868c678f6ac8039623d1509b2c14fa25e17eae76037c01f9d9e9bd06c3ba3c182e27ec75fc9c51897f475b38937dfcf51daf4caa3f67594b093e50f215e1f967d3a9423e336e258cec477aecbd0a4ece5670d24c28b53ff3b922f975b2d1d759e48c6ab062700fdd5fc7f2f5712fb62947b61c66440a19025e8ff973d07816218d68fb90f6f15d2989c559218e2ab5f0649dc60bafe18cb22b4aede935bf3b8c14be91fd90822d84cf9baa2c6df6879531203db4346ea59c722ba3bde9cbefbf94176f05009dc28ec2987a1d9f4310b72203e61585a11973981917d3555883741fe0f66785c7d57f4dee8a9cedfcd9ee840ec525aa0fd12d37deb3ec0562712f3b75cdedf0bd7d0d76337dc2b7eb9de05e7c4291f695224beeb5acf6ce459ed03f1246e5c7ffa2e7f2f94710f30bfdddfa90f68e6165d89537a86ab074b4625ffec4d8ee72459f82d919dedd57306fab7b6b591166fd8ebf4bbdc42a1ed503c1bac5c216b9c00d55fd54313b3786fda6a1ebdd462e2dcd3441ee0cb4a87a98f03e9dd5bcfb89f68f37c21e7b7013c81806bc313b4f67e6589b14f0f3633199dca084637468dfb13ce777593ccc29a8aca71abd61abdf99017821454dcadd3e351030ea04ce487b63bd4d8c816ed17255f071cbf808411abc246713f8f0c4311d4d15ddec7e028509b6b2927e70545404463e8c20da326e847ece71b1da7152b2b1c2ff01d88c459ff48314104e4c64a8f91095f632b18bd2f5c523514bf911ca659585cdd0dd9964db1fa60b1ca1808a17ed54dba152897fd4be55543e2bc822c8cdce26cd94e4d9df717e00bab71e00bf5358c40a8db28f32b3ee01a25fef828243f718019966d079b05db9b705dd1a343d71629470468d47846a81ee2702440cc47ed5ee44d27301c031464fc3a77729dd0b60710aab9001504f88eb3ca8177d25163ea771d9d9a82929132fe82e290ef251dba4044b6ad08d982f8ed224279e10c1249c3ac5b1e2b9254c9f10e8e5b22e1d7ae4601dd930acbc57e5f7bdd1759bcb042cc4bc886bf3c7a0807ba1f201ebfe8f271a7f0eb34152d880049a850408895cedfcc63c29a921c8cb4ae88fe7b7f5f17edf824fb69217e57a95907649a2e2d910950f5b272eb6b078ad3ead721339178abd8823653fc814a6f521bf2ea5f1e2e6008f074f693c7ca82ebdf6f276b6545bbda8bb196359feb09a1fb52a04333c12ca146fceb0bb10165bf67044cda35a86d12a9eaa4db7f2d531040fb4777de55f6e2fb95c80c2d4729b7d2e9528231d08de741f8c6e93c6cba56356e94defbdc63a2fe3908b49fc04117de2ceebfb61ed5228191a66fbd00b5bb3c43141f59d7fa96418e8052653891f1f90fbb4b7191c7ab219abaf6c7bc84f89fd5b9fac82e4cd4eff4c27c9a6abb2a767222bf425baa0a8e9ba52997be99439002e0b8df939c0cc420bb2d92e2da3ab17484c3bd6a01336fedc4c9010b9e6d3bc1ed17568ba0640e6df540085b974f4efdf2a87a2bfdd67f8c470819cf332c2fc96b0035444e39b5ae7dd8fe23b00de7675f7537b4d93e7fa2ab7d8f167c72d57cc68da04e67219e154abb94a27429d694a2500777afbf064ff65b3d0b69df47ae6dea0f68a2dc50f28615deea635075eca7b17f304984b15e3ebf1fccfe9e524880285bc4e774aa36fc973e2b049f810e2fe10fea0ed221d6c3d5f5eb901e851412134a89e904abdadcb8ba602d8a5b27d300dcaaada78c292c137c808c584a9e4130200852ed5374bb4402a7a1483a2a80cc81fd16fd8d449a340fcd0b33a6cec0e8a9ee9db499a0ce500aaa5d2bf957a7a82ab975f7a1a9d13219cba1cdcd6369d9e20bf80bfa6ab1972eb0b84c4dc1ad2f2553c43c1567140c05f9a02c0ba155481bae6c657b3dae160b811e82362d8874b332e4429604879657c0b7a0f8b355c3c8f38115f0b7929bf0db2063463c0a071ca4173f5c2f2311288de139a59682c7c0691f6e9681571e18c2d959db50653e0aeb90fcd37736fa7dfdcecb7aa4f9381bb8b9ae4d0a72aa69dec99705791e9dc20831ab0a1337602adfa05961b50e159e7c75f7fd841716f1dd36973544e39045331d7be12864926424c50a8be5807eb6577e92887cb2171c0a37e7df21b3928542993dd861dd5c77fd8790594f56462950b2e5cf19ccec675d2242fd6178a9b21d56e9a413e9b8fde566b6bd264e286f20f933e1a014706677213d0b5b27fc36d0ac8838925747c44bbca21bc8dd19c317599a0961c609530e54049ac6a238c9cc7296a722a9530365d76b9e81e7b0ced6ef127943259114e8afc9ad560ca0e5cbfb81f1a92939227759b4bc8b07f901e6e4aa6ec5b79ee4ac8155b5036babcef52f9b22ab44cdb53c2d0620591ea4c55e4c3dbfdadcb122c79223cd8a5dba4d62ceaecf19811cb314be8ccf6075ce888016db4e3d522f0ed8eb55b0f76a6540e5cc8c08c6deb32a31a53adbe7e76c632f2dcf5d13c79e1976453f9336fa159243de19f11b6ded23b4f20aab020c8919c34030d6c24c7d7f2ec7a39bbd2ee4a90d90894cda062fa8b141bbd7c672cd27abd57b42701145cecbd573e9604d7da2801506e22acc0241df309581b79272db0f48018051fdb47e5cd4b9c262895e3b2446eb94577350e88e6234ecd05158e5eb4e9c95ecc7ce6ce11b1c2d9c96289f274290589fcbe926e0121d2d7231ad7fb657f03c16df6980287d24dcb27ce868ee144c9c57248f8cbef81ef10bf9fd1fdfe87a5d4027c3844c5c9c72f46c6ba5c96a9309becb41ff54b7c00ed886c26dff0d44cbca6a93236d343936d5c38c7b97dd70b7dab01f281ba81159f926944385d16cfbaf4f470b6ea0989a20fa7b7f5406676a7930747098c45eb41166d52dae5f6ab29223d3e605d110ffdcae7e0853323531d7c93fd52cc9473b73b50a768a388df51efdd963831032dff6b065e1bcdcbe50e5b7255ea530bd74f2b325e92e8dc194c26ce2a673bb89bf14eb875fc7c693bcf75072288c9f06ed637b52afbd38da9cb22cc7b2ba133f113c567d0df59faeb6287dd850e5aa890969d0b7e3cb42077daaed45c965f7370d6ce6819644cc4f1160f285dc6639980f2f583baef8eadbd9aafc55a320e0095be25800e96d614271005c6c04e5c7c8dc9dea186ebb5e5645ae6b5fee5fa9baaca80d78e694c87320dd699eeb18007b5da0bb8ab923f6f8a29996ffedd2f3a899c1fc2f894d732e1fd6304a7e7b81f4e8187d7a419096312dad2805753d9106690aa46353459378392fa5c5649ee30e432344c88e64b9427548d1f758c3250d601875690be358052996821277056a656ce44afff4b9c1c612c0adbf549ef4e7509897fa0e5d2c68aebc46b874eda5cd2dffa7860a7b6059e7f7280433b89b969df8696aa0aba8acfb3b19a43c4023c6d884ffc77de83edea472724f80c2fe85ed0db9a5499c10405abb1bf4601b7ce8eff7228812f8df9dc3f573d82353f4aaf66172ffc98d77d0ca428a5fa982a4ba209011e4e853a8ca40d85a7d727019a331677c6885a560dbc0721f376a051f7cfa93a9865959f749dedaedb5c8bc5daa575a539c957192b74a584dc27840c1cee431c595f4d7ff07785a21b0a7ec9d78e506c6b5187286ae86719f6cf73db16c48af398ca6f706d26079edc20268ce2fa0eb79a7358395cc8de58853a698416a2ff93886d44be35b9d43833dafa02b116f002b20ea4a39705e9dab2471f63e321eef610d7d93f996a652eebfbf1c90b1d92abb2654869c7272f7cd0b716c97f2ac08e1bb9a8c2b8d9abeaf2dff34f23688e2941b5f548ec8";
        if (!$response || empty(json_decode($response, true))) {
            return $encrypted_dataTest;
        }

        $data = json_decode($response, true);   
       
        return $data['crypto'] ;
        
    }
    
    
    function fix_json_encoding($jsonString) {
        $jsonString = str_replace(["“", "”", "’", "‘"], '"', $jsonString);
    
        $posInicio = strpos($jsonString, '{');
        $posFin = strrpos($jsonString, '}');
    
        if ($posInicio !== false && $posFin !== false) {
            $jsonString = substr($jsonString, $posInicio, ($posFin - $posInicio + 1));
        }
    
        return $jsonString;
    }
    
    function decryptData($encryptedData, $key, $iv) {
        if (strlen($iv) < 16) {
            $iv = str_pad($iv, 16, "\0"); 
        } elseif (strlen($iv) > 16) {
            $iv = substr($iv, 0, 16); 
        }    
        return openssl_decrypt($encryptedData, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
    }
    
  
}
register_activation_hook(__FILE__, array('Ini_abu_dhabi', 'plugin_activation'));

$Ini_abu_dhabi = new Ini_abu_dhabi();
?>