jQuery(document).ready(function($) {

    const resp = ajax_object.resp;
     console.log(resp);
     
    const SECRET_KEY = CryptoJS.enc.Utf8.parse("7x!A%D*G-JaNdRgUkXp2s5v8y/B?E+H+"); // Debe tener 256 bits para AES-256
    const SECRET_IV = CryptoJS.enc.Utf8.parse("G#92jDF!oP43lkjf"); // Debe tener 128 bits (16 bytes)
    const decryptMessage = (encryptedMessage) => {
        try {
            // crypted message in hex format
            const encryptedHex = encryptedMessage; // Completo

            // Convert text to bytes
            const encryptedBytes = CryptoJS.enc.Hex.parse(encryptedHex);

            // Create a CipherParams object
            const cipherParams = CryptoJS.lib.CipherParams.create({
                ciphertext: encryptedBytes
            });
            const decrypted = CryptoJS.AES.decrypt(cipherParams, SECRET_KEY, {
            iv: SECRET_IV,
            mode: CryptoJS.mode.CBC,
            padding: CryptoJS.pad.Pkcs7
            });
            console.log("message decrypted:", decrypted.toString(CryptoJS.enc.Utf8));
            return decrypted.toString(CryptoJS.enc.Utf8);
        } catch (error) {
            console.error("Error decrypting message:", error);
            return "Error decrypting message";
        }
    };    
    var decryptedMessage = decryptMessage(resp);
    console.log("decryptedMessage =>", decryptedMessage);
   

    let menu = $("#menuCustom");
    let get_food_courts = ajax_object.food_courts;
    let domainCurrent = window.location.origin;
    let pathnameCurrent = window.location.pathname;
    let urlLoad = domainCurrent +'/'+ pathnameCurrent;
    let food_court = 0;
    let name_Company = [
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

  //  console.log(get_food_courts);
   // console.log("->"+urlLoad);
   if (decryptedMessage) {
    const parsedMessage = JSON.parse(decryptedMessage);
    const idsFood_court = parsedMessage.data.map(item => item.id);
    console.log(idsFood_court);
    let menuHtml = '';  
    let abuDhabiItem = `
        <li class="menu-item">
            <a href="${urlLoad}?id_company=0&food_court=${food_court}&foodCourtName=Abu Dhabi">
                Abu Dhabi
            </a>
        </li>`;
    menuHtml += abuDhabiItem;
    
    let name_Company = [];

    parsedMessage.data.forEach(centro => {
         let centroItem = $(`
            <li class="menu-item">
                <a href="#" class="toggle" data-id="${centro.id}">${centro.name} ▾</a>
                <ul class="submenu"></ul>
            </li>
        `);
        let submenu = centroItem.find(".submenu");
        console.log("branches1:", centro.branches);
        $.each(centro.branches, function (index, restaurante) {
            console.log("branches2:", restaurante);
            let restaurantName = restaurante.generalConfig.name;
            if (!name_Company.includes(restaurantName)) {
                name_Company.push(restaurantName);
            }
            let position = name_Company.indexOf(restaurantName);
            submenu.append(`
                <li>
                    <a href="${urlLoad}?id_company=${restaurante.id}&food_court=${centro.id}&foodCourtName=${centro.name}&brandName=${restaurantName}">
                        ${restaurantName}
                    </a>
                </li>
            `);
        });
        
        // Concatenamos el HTML del centro (con sus ramas) al menú
        menuHtml += centroItem.prop('outerHTML');
    });
    
    // Insertamos el menú en el contenedor (por ejemplo, un elemento con id "menuCustom")
    $("#menuCustom").append(menuHtml);
}

    

    ValidateData();

    $(document).on("click", ".iniez_icono_image", function() {
        var button = $(this); 
        var parentDiv = button.parent();
        var input = $(parentDiv).find("#imageUrl"); 
        var mediaUploader = wp.media({
            title: "Seleccionar Imagen",
            button: { text: "Usar esta imagen" },
            library: { type: "image" },
            multiple: false
        });

        mediaUploader.on("select", function() {
            var attachment = mediaUploader.state().get("selection").first().toJSON();
            input.val(attachment.url); 
            $(parentDiv).find("#imagePreview").attr("src", attachment.url); 
            formChanged = true;
            $("#saveData").removeAttr("disabled");
            $("#saveData").removeClass("disabled");
        });

        mediaUploader.open();
    });

    function updateColor(color, parentDiv) {
        var input = $(parentDiv).find(".color-picker"); 
        input.val(color);
        $(parentDiv).find(".color-hex").val(color.toUpperCase());
    }
    
    $(".color-picker").on("input", function() {
        var parentDiv = $(this).closest('.color-picker-container');
        updateColor($(this).val(), parentDiv);
    });
    
    
    $(".color-hex").on("input", function() {
        let color = $(this).val();
        var parentDiv = $(this).closest('.color-picker-container'); 
        if (/^#([0-9A-F]{3}){1,2}$/i.test(color)) {
            updateColor(color, parentDiv);
        }
    });
    
    $("#saveData").on("click", function (e) {
        e.preventDefault();
        //console.log("aca guardaremos los datos");
        let formData = {};
        $(".container input").each(function(){
            let name= $(this).attr("name");
            if(name){
                formData[name] = $(this).val();
            }
        });    

        formData["action"] = "validate_data_brand_configuration_api";
        formData["usePredefinedConfig"] = $("#enableCustomization").is(":checked") ? 1 : 0;
        console.log("formData ",formData);
        $.ajax({
            type: "post",
            url: ajax_object.ajax_url,
            data: formData,
            beforeSend: function () {
                swal("Cargando", "Espere un momento...", "info");
            },
            success: function (response) {
                let rest = JSON.parse(response);
                swal("Guardado", rest.result, "success").then(() => {
                  window.location.reload();
                  //console.log("formData ",response);
                });
            },
            error: function (response) {
                swal("Error", "Hubo un problema al guardar los datos.", "error");
                console.log("response ",response);
            }
        });
    });

    function ValidateData(){
        $("img").each(function(){
            let srcImage = $(this).attr("src");
            if(!srcImage || srcImage.trim() === ''){
                $(this).removeClass("hide");
            }
        });
    }
    
    let formChanged = false;

    $("input").on("input", function() {
        formChanged = true;
        $("#saveData").removeAttr("disabled");
        $("#saveData").removeClass("disabled");
    });
    $("input").on("change", function() {
        formChanged = true;
        $("#saveData").removeAttr("disabled");
        $("#saveData").removeClass("disabled");
    });
    
    $(window).on("beforeunload", function() {
        if (window.location.pathname === "/abu-dhabi/") {
            if (formChanged) {
                return "Tienes cambios sin guardar. ¿Seguro que quieres salir?";
            }
        }
    });


    if (window.location.pathname === "/abu-dhabi/" && window.location.search === "") {
        const newUrl = window.location.origin + window.location.pathname + '?id_company=0&food_court=0&foodCourtName=Abu%20Dhabi';
        window.history.replaceState({}, '', newUrl);
      }
      
    
    
    

    $("#saveData").on("click", function() {
        formChanged = false;
        $(this).attr("disabled", true);
        $("#saveData").addClass("disabled");
    });

    $("a").on("click", function(e) {
        if (formChanged) {
            const confirmExit = confirm("Tienes cambios sin guardar. ¿Quieres salir sin guardar?");
            if (!confirmExit) {
                e.preventDefault(); 
            }
        }
    });

    $("#logo").attr("href", "#");
    $(".toggle").click(function() {
        $(".submenu").not($(this).next()).slideUp();
        
        $(this).next().slideToggle();
    });
});

