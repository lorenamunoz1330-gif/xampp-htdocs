<?php

add_shortcode("get_TemplateData", "getData");

function getData($atts){

    extract(shortcode_atts(array(
        'total_company' =>12
    ), $atts));
    
    ob_start();
    $image_urlCompany = plugin_dir_url( __FILE__ ) . 'images/logos/';   
    $brandName = isset($_GET['brandName']) ? $_GET['brandName'] : '0';
    $id_company = isset($_GET['id_company']) ? $_GET['id_company'] : '0';
    $brandName = stripslashes($brandName);
    $name_Company = [
        "Abu Dhabi",
        "McDonald's",
        "KFC",
        "Burger King",
        "El Corral",
        "Presto",
        "Frisby",
        "Mis Carnes Parrilla",
        "Pollos Arana",
        "Cosechas",
        "Starbucks",
        "Juan Valdez Café",
        "Tostao' Café & Pan"
    ];

    $umbral = 70; 
    $nombre_similar = null;
    $indice_similar = null;
    
    foreach ($name_Company as $index => $nombre) {
        if (stripos($brandName, $nombre) !== false) { 
            $indice_similar = $index;
            break; 
        }
    }
    
    if ($indice_similar === null) {
        foreach ($name_Company as $index => $nombre) {
            similar_text(strtolower($brandName), strtolower($nombre), $porcentaje);
            if ($porcentaje >= $umbral) {
                $indice_similar = $index;
                break; 
            }
        }
    }
    
   // echo " índice_similar: " . $indice_similar;
    
    if ($indice_similar === null) {     
        $indice_similar = 0;
    }
    
    $logoCompany = $image_urlCompany . $indice_similar . '.png';
    
    $food_court = isset($_GET['food_court']) ? $_GET['food_court'] : null;
    global $Ini_abu_dhabi;
    $coreTypeId =  $Ini_abu_dhabi->get_coreTypeId();
   
    $get_adcenters_with_branches =  $Ini_abu_dhabi->get_adcenters_with_branches();
   
    $test = $Ini_abu_dhabi->There_is_data_brand_configuration($id_company,$food_court);
 
    echo getTheTemplate($logoCompany);
    ?>
        
    <?php
    return ob_get_clean();
}

function getTheTemplate($logoCompany){
    ob_start();
    global $Ini_abu_dhabi;
    $id_company = isset($_GET['id_company']) ? $_GET['id_company'] : 0;
    $food_court = isset($_GET['food_court']) ? $_GET['food_court'] : null;
    //echo "food_court->".$food_court." id->".$id_company;
    $image_urlCompany = plugin_dir_url( __FILE__ ) . 'images/icons/';
    $urlBrandLogo = $logoCompany;
    $result = $Ini_abu_dhabi->get_data_brand_configuration($id_company, $food_court);
    $urlMainLogo = $result->urlMainLogo ?? '';
    $usePredefinedConfig = $result->usePredefinedConfig ?? 0;
    $checked = ($usePredefinedConfig == 1) ? 'checked' : '';

    $urlBackground = $result->urlBackground ?? '';
    $foodCourtName = isset($_GET['foodCourtName']) ? $_GET['foodCourtName'] : null;
    $brandName = isset($_GET['brandName']) ? $_GET['brandName'] : null;
    $urlShirtHatLogo = $result->urlShirtHatLogo ?? '';
    $shirtColor = $result->shirtColor ?? "#FFFFFF";
    $hatColor = $result->hatColor ?? "#FFFFFF";    

    $url_actual = "https://{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
    //echo  $checked;
    /*print_r($result);

    echo "color hatColor".$hatColor;
    echo "color shirtColor".$shirtColor;*/
    ?>
    
    <ul class="menu " id="menuCustom">
        <li>
            <img class="logo-mainAbu" src="<?php echo plugin_dir_url( __FILE__ ) . 'images/logos/0.png';?>" alt="Logo Abu Dhabi">
        </li>        
    </ul>

   

    <div class="container">       
        
        <div class="header">
            <div class="logo-marca"> <img src="<?php echo $urlBrandLogo; ?>" class="logo" width="200">
            </div>
            <input type="text" name="food_court" id="food_court" value="<?php echo $food_court;?>" class="food_court hide">
            <input type="text" name="foodCourtName" id="foodCourtName" value="<?php echo $foodCourtName;?>" class="foodCourtName hide">
            <input type="text" name="brandName" id="brandName" value="<?php echo $brandName;?>" class="brandName hide">
            
            <input type="text" name="idBrand" id="idBrand" value="<?php echo $id_company;?>" class="idBrand hide">
                <div class="marcar-select"><input type="checkbox" id="enableCustomization" name="usePredefinedConfig" <?php echo $checked; ?>>
                    <label for="enableCustomization">Habilitar personalización</label>
                </div>
        </div>
        <div class="Content1">
            <div class="Content_logoMain" data-type="imagen" >  
                <label for="logoMain"><h4 class="titul_secc">LOGO PRINCIPAL:</h4>
                <img src="<?php echo $urlMainLogo; ?>" name="imagePreview" class="imagePreview" id="imagePreview" data-type="image" width="100" >
                <img src="<?php echo $image_urlCompany."icono_de_imagen.png"; ?>" name="logoMain" class="iniez_icono_image" data-type="image" width="50" >
                <p class="nota">Sube la imagen de tu logo en .png que no supere los 200Mb</p>

                <input type="text" name="logoMain" id="imageUrl" value="<?php echo $urlMainLogo; ?>" class="imagen_url hide">
            </div>
            <div class="Content_background" data-type="imagen" >  
                <label for="imagePreview"><h4 class="titul_secc">FONDO:</h4>
                <img src="<?php echo $urlBackground; ?>" name="imagePreview" class="imagePreview" id="imagePreview" data-type="image" width="100" >
                <img src="<?php echo $image_urlCompany."icono_de_imagen.png"; ?>" name="background" class="iniez_icono_image" data-type="image" width="50" >
               <p class="nota">Sube la imagen de tu imagen en .jpg o .png que no supere los 200Mb</p>

                <input type="text" name="background" id="imageUrl" value="<?php echo $urlBackground; ?>" class="imagen_url hide">
            </div>
            <div class="Content_logoShirtCap" data-type="imagen" >  
                <label for="imagePreview"><h4 class="titul_secc">LOGO EN CAMISA Y GORRA:</h4>
                <img src="<?php echo $urlShirtHatLogo; ?>" name="imagePreview" class="imagePreview" id="imagePreview" data-type="image" width="100" >
                <img src="<?php echo $image_urlCompany."icono_de_imagen.png"; ?>" name="background" class="iniez_icono_image" data-type="image" width="50" >
                <p class="nota">Sube la imagen de tu logo en .png que no supere los 200Mb</p>

                <input type="text" name="logoShirtCap" id="imageUrl" value="<?php echo $urlShirtHatLogo; ?>" class="imagen_url hide">
            </div>
        </div>
        <div class="Content2">
            <div class="color-picker-container">
                <h4 for="colorPicker" class="titul_secc">Color de gorra:</h4>
                <div class="color-input-wrapper">
                    <input type="color" id="colorPicker" class="color-picker" value="<?php echo $hatColor; ?>"> 
                </div>
                <input type="text" id="colorHex" name="colorCap" class="color-hex" value="<?php echo $hatColor; ?>" maxlength="7">
                <p class="nota">Selecciona el color o agrega el código en el campo con #</p>
            </div>

            <div class="color-picker-container">
                <h4 for="colorPicker" class="titul_secc">Color de camisa:</h4>
                <div class="color-input-wrapper">
                    <input type="color" id="colorPicker" class="color-picker" value="<?php echo $shirtColor; ?>">
                </div>
                <input type="text" id="colorHex" name="colorShirt" class="color-hex" value="<?php echo $shirtColor; ?>" maxlength="7">
                <p class="nota">Selecciona el color o agrega el código en el campo con #</p>
            </div>
            <div class="content_empty"></div>
        </div>
        <input type="button" value="Guardar" id="saveData" class="saveData disabled" disabled=true>
    </div>

    
    <?php
    return ob_get_clean();
}

add_shortcode('validateLogin', 'validateLogin');

function validateLogin(){
    if ( is_user_logged_in() ) {
        wp_redirect( home_url( '/abu-dhabi/?id_company=0&food_court=0&foodCourtName=Abu%20Dhabi' ) ); 
    } else {
        //echo "Usuario no logueado";
    }
}


function decryptAES($encryptedDataWithIV) {
    $key = "7x!A%D*G-JaNdRgUkXp2s5v8y/B?E+H+"; 

    $data = hex2bin($encryptedDataWithIV);

    $iv = substr($data, 0, 16);

    $encryptedData = substr($data, 16);

    return openssl_decrypt(
        $encryptedData, 
        'aes-256-cbc', 
        $key, 
        OPENSSL_RAW_DATA, 
        $iv
    );
}





?>