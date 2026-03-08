jQuery(document).ready(function($) {
    var pathname = window.location.pathname;
    var pages = autopassObj.pages.split(',');
    console.log("entro2");
   pages.forEach(function(page) {
    if (pathname.trim() === page.trim() || pathname.trim() === "/") {

        var userInputIds = autopassObj.user_input.split(',');
        var userInput = null;
        var passwordInputGlobal = null;

        for (var i = 0; i < userInputIds.length; i++) {
            var tryUser = document.getElementById(userInputIds[i].trim());
            if (tryUser) {
                userInput = tryUser;
                break;
            }
        }

        if (!userInput) return;

        var passwordIds = autopassObj.password_input.split(',');
        passwordIds.forEach(function(passId) {
            var trimmedId = passId.trim();
            var passwordInput = document.getElementById(trimmedId);

            if (passwordInput) {
                passwordInput.classList.add('hide');
                passwordInputGlobal = passwordInput;
                passwordInput.value = "mn_" + userInput.value.replace(/[.\s,\-_'\\/]/g, '');
            }
        });

        var forbiddenChars = /[.\s,\-_'\\/]/g;
        $(userInput).on('input keyup paste change', function () {
            let original = $(this).val();
            let filtered = original.replace(forbiddenChars, '');
            if (filtered !== original) {
                $(this).val(filtered);
            }

            if (passwordInputGlobal) {
                passwordInputGlobal.value = "mn_" + filtered;
            }
        });
    }
});

    const url = window.location.href;
    if (url.includes('urm_error=')) {
        const $errorItem = $('.user-registration-error li');

        if ($errorItem.length && $errorItem.text().includes('Invalid login details')) {
            $errorItem.text('Ya tienes una sesión abierta, ciérrala e intenta ingresar aquí nuevamente');
        }
    }

    if (pathname === '/login/' || pathname === '/mi-cuenta/') {
        var $fieldDiv = $('div[data-field="username"]');

        if ($fieldDiv.length) {
            var $infoText = $('<span class="textLogin">')
                .text('Ingresa tu documento de identidad sin puntos ni espacios');

            $fieldDiv.find('label').after($infoText);
        }
    }
});
