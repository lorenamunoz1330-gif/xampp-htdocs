<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_ajax_insert_brand_configuration', 'insert_brand_configuration_api' );
add_action( 'wp_ajax_nopriv_insert_brand_configuration', 'insert_brand_configuration_api' );

add_action( 'wp_ajax_update_brand_configuration', 'update_brand_configuration_api' );
add_action( 'wp_ajax_nopriv_update_brand_configuration', 'update_brand_configuration_api' );


add_action('wp_ajax_validate_data_brand_configuration_api', 'validate_data_brand_configuration_api');
add_action('wp_ajax_nopriv_validate_data_brand_configuration_api', 'validate_data_brand_configuration_api'); // Para usuarios no autenticados



function insert_brand_configuration_api() {
    if ( ! isset( $_POST['idBrand'], $_POST['brandName'], $_POST['usePredefinedConfig'], $_POST['urlMainLogo'], $_POST['urlBackground'], $_POST['urlShirtHatLogo'], $_POST['shirtColor'], $_POST['hatColor'], $_POST['food_court'] ) ) {
        wp_send_json_error( array( 'message' => 'Faltan parámetros necesarios' ) );
        return;
    }

    $idBrand = sanitize_text_field( $_POST['idBrand'] );
    $brandName = sanitize_text_field( $_POST['brandName'] );
    $usePredefinedConfig = intval( $_POST['usePredefinedConfig'] );
    $urlMainLogo = esc_url_raw( $_POST['urlMainLogo'] );
    $urlBackground = esc_url_raw( $_POST['urlBackground'] );
    $urlShirtHatLogo = esc_url_raw( $_POST['urlShirtHatLogo'] );
    $shirtColor = sanitize_hex_color( $_POST['shirtColor'] );
    $hatColor = sanitize_hex_color( $_POST['hatColor'] );
    $food_courts = $_POST['food_court']!='' ? esc_url_raw($_POST['food_court']) : null;


    $ini_abu_dhabi = new Ini_abu_dhabi();
    $insert_id = $ini_abu_dhabi->insert_brand_configuration( $idBrand, $brandName, $usePredefinedConfig, $urlMainLogo, $urlBackground, $urlShirtHatLogo, $shirtColor, $hatColor,  $food_courts);

    if ( $insert_id ) {
        wp_send_json_success( array( 'sucess' => 'Configuración de marca insertada con éxito', 'id' => $insert_id ) );
    } else {
        wp_send_json_error( array( 'error' => 'Hubo un error al insertar la configuración' ) );
    }
}


function update_brand_configuration_api() {
    if ( ! isset( $_POST['idBrand'],  $_POST['brandName'], $_POST['usePredefinedConfig'], $_POST['urlMainLogo'], $_POST['urlBackground'], $_POST['urlShirtHatLogo'], $_POST['shirtColor'], $_POST['hatColor'], $_POST['food_court'] ) ) {
        wp_send_json_error( array( 'message' => 'Faltan parámetros necesarios' ) );
        return;
    }

    $idBrand = sanitize_text_field( $_POST['idBrand'] );
    $brandName = sanitize_text_field( $_POST['brandName'] );
    $usePredefinedConfig = intval( $_POST['usePredefinedConfig'] );
    $urlMainLogo = esc_url_raw( $_POST['urlMainLogo'] );
    $urlBackground = esc_url_raw( $_POST['urlBackground'] );
    $urlShirtHatLogo = esc_url_raw( $_POST['urlShirtHatLogo'] );
    $shirtColor = sanitize_hex_color( $_POST['shirtColor'] );
    $hatColor = sanitize_hex_color( $_POST['hatColor'] );
    $food_courts = esc_url_raw( $_POST['food_court'] );
    $ini_abu_dhabi = new Ini_abu_dhabi();
    $updated = $ini_abu_dhabi->update_brand_configuration( $idBrand, $brandName, $usePredefinedConfig, $urlMainLogo, $urlBackground, $urlShirtHatLogo, $shirtColor, $hatColor,$food_courts );

    if ( $updated !== false ) {
        wp_send_json_success( array( 'sucess' => 'Configuración de marca actualizada con éxito' ) );
    } else {
        wp_send_json_error( array( 'error' => 'Hubo un error al actualizar la configuración' ) );
    }
}

function validate_data_brand_configuration_api() {   
    $idBrand = isset($_POST['idBrand']) ? sanitize_text_field($_POST['idBrand']) : null;
    $brandName = isset($_POST['brandName']) ? sanitize_text_field($_POST['brandName']) : null;
    $usePredefinedConfig = isset($_POST['usePredefinedConfig']) ? intval($_POST['usePredefinedConfig']) : null;
    $urlMainLogo = !empty($_POST['logoMain']) ? esc_url_raw($_POST['logoMain']) : null;
    $urlBackground = !empty($_POST['background']) ? esc_url_raw($_POST['background']) : null;
    $urlShirtHatLogo = !empty($_POST['logoShirtCap']) ? esc_url_raw($_POST['logoShirtCap']) : null;
    $shirtColor = !empty($_POST['colorShirt']) ? sanitize_hex_color($_POST['colorShirt']) : "#FFFFFF";
    $hatColor = !empty($_POST['colorCap']) ? sanitize_hex_color($_POST['colorCap']) : "#FFFFFF";
    $food_courts = $_POST['food_court']!='' ? $_POST['food_court'] : null;
    $foodCourtName = !empty($_POST['foodCourtName']) ? $_POST['foodCourtName'] : null;

    error_log("idBrand: " . ($idBrand !== null ? $idBrand : "NULL"));
    error_log("brandName,: " . ($brandName !== null ? $brandName : "NULL"));
    error_log("usePredefinedConfig: " . ($usePredefinedConfig !== null ? $usePredefinedConfig : "NULL"));
    error_log("urlMainLogo: " . ($urlMainLogo ?: "NULL"));
    error_log("urlBackground: " . ($urlBackground ?: "NULL"));
    error_log("urlShirtHatLogo: " . ($urlShirtHatLogo ?: "NULL"));
    error_log("shirtColor: " . $shirtColor);
    error_log("hatColor: " . $hatColor);
    error_log("food_court: " .($food_courts ?: "NULL"));
    error_log("foodCourtName: " .($foodCourtName ?: "NULL"));
    $ini_abu_dhabi = new Ini_abu_dhabi();   

    $rest = array();
    if ($idBrand !== null && $usePredefinedConfig !== null && $food_courts !== null) { 
        $rest["result"] = $ini_abu_dhabi->ThereIsData(
            $idBrand, 
            $brandName,
            $usePredefinedConfig, 
            $urlMainLogo, 
            $urlBackground, 
            $urlShirtHatLogo, 
            $shirtColor, 
            $hatColor,
            $food_courts,
            $foodCourtName
        );
    } else {
        $rest["error"] = "Las variables son nulas"; 
    }   

    echo json_encode($rest);
    wp_die(); 
}




?>
