jQuery(document).ready(function($) {
  var pathname = window.location.pathname;
  var ez_path_pages = ajax_object["ez_path_pages"];
  var ez_passsword_input = ajax_object["ez_passsword_input"];
  var idinput;

  if (ez_passsword_input != undefined && ez_path_pages != undefined) {
      var pages = ez_path_pages.split(',');

      pages.forEach(function(page) {
          if (pathname.trim() === page.trim()) {
              if (page.includes('/ingresar/')) {
                  idinput = ajax_object["ez_id_pass_login"];
              } else {
                  idinput = ajax_object["ez_id_pass_register"];
              }
              esconderContrase(idinput, ez_passsword_input);
          }
      });
  }

    function esconderContrase(idinput, valuepass) {
      var attemptCount = 0;

      function trySetPassword() {
          var inputElement = document.getElementById(idinput);

          if (inputElement) {
              // Ocultar el campo de contraseña
              inputElement.classList.add("hide");

              // Establecer el valor de la contraseña
              inputElement.value = valuepass;

              // Quitar cualquier enlace de error de registro
              $(".user-registration-error").find("a").remove();
          } else if (attemptCount < 5) { // Intenta hasta 5 veces
              attemptCount++;
              setTimeout(trySetPassword, 500); // Espera 500ms antes de volver a intentar
          } else {
              console.warn("Elemento con ID '" + idinput + "' no encontrado.");
          }
      }

      trySetPassword();
  }


  $(document).on("click", ".user-registration-Button", function() {
      $(".user-registration-error").find("a").remove();
  });
  

    

  

    var CR = `<b class="titulo">C. RICA - TRATAMIENTO Y CONFIDENCIALIDAD DE DATOS PERSONALES & POLITICA DE PRIVACIDAD.</b><br>

    

  Autorizo expresamente a  JOHNSON & JOHNSON MEDICAL CARIBBEAN, una división de Johnson & Johnson International, para hacer el tratamiento de mis datos personales, obtenidos como resultado del diligenciamiento de este formulario  y de cualquier interacción futura con el suscrito, para ser incluido en las bases de datos de esta compañía y para recibir comunicaciones sobre los productos y servicios de JOHNSON & JOHNSON MEDICAL CARIBBEAN, una división de Johnson & Johnson International, a través de los medios de comunicación que selecciono a continuación.<br><br>

  

  NOTA: Es posible que transfiramos su información a otras afiliadas de Johnson & Johnson o a terceros que nos prestan servicios dentro y fuera del país para cumplir con los propósitos descritos anteriormente. En caso de transferir su información tomaremos todas las medidas de seguridad requeridas para protegerla en contra de acceso no autorizado, perdida, modificación o usos inapropiados.<br> 

  Para mayor información sobre nuestra Política De Privacidad, por favor revísela en el link:  <a href="https://www.acuvue.co.cr/politica-privacidad" target="_blank"> https://www.acuvue.co.cr/politica-privacidad.</a><br><br>

   

  Esta información personal puede incluir, sin limitarse, a los siguientes datos: nombre, correo electrónico, número de identificación, profesión, información sobre transferencias de valor. Estos podrán ser tratados, recolectados, recopilados, almacenados, reportados, consultados, puestos en circulación, transmitidos, transferidos, procesados y usados por Johnson & Johnson Medical Caribbean.  para las finalidades que autorizo más adelante.<br><br>

  

  El tratamiento de los datos personales mencionados tendrá las siguientes finalidades: i) alimentar las bases de datos de J&J, relacionadas con los profesionales de la salud con el objeto de realizar visitas por parte de sus funcionarios para dar información relacionada con los productos de J&J; ii) enviar y controlar la entrega de muestras médicas y/u otros materiales como artículos, libros, etc., y asegurarse de que fueron recibidos a satisfacción; iii) contactarlo para la participación en conferencias, simposios y reuniones con especialistas en materia de salud; iv) contactarlo para invitaciones a eventos organizados por J&J; v) registrar su asistencia a eventos organizados por J&J; vi) enviarle información relacionada con sus solicitudes y preferencias; vii) enviarle información promocional, educacional y otra información relacionada con los productos y servicios de J&J; y viii) Enviarle información médica en respuesta a sus solicitudes.<br><br> 

  

  Adicionalmente, manifiesto tener conocimiento que el presente consentimiento se otorga para el tratamiento de los datos que sean suministrados y que atiendan la siguiente finalidad: Ser entregados a la autoridad competente para que publique la información que sea reportada a mi nombre para dar cumplimiento a un requerimiento de Transparencia o Reporte de Transferencias de Valor aplicable.<br><br>

  

  Excepto por algunas excepciones determinadas por la ley, usted puede solicitar revisar, corregir, actualizar o borrar su información personal, o si tiene alguna duda o comentario sobre nuestra Política de Privacidad, puede contactarnos vía telefónica a la línea de atención al consumidor 1 (800) 843-2020, por correo electrónico a la dirección <a href="mailto:RA-VISUS-AcuvueCCA@ITS.JNJ.com">RA-VISUS-AcuvueCCA@ITS.JNJ.com</a>, o escriba a la dirección donde estamos ubicados:<br><br>

   

  Customer Relations<br>

  E-QA<br>

  7500 Centurion Parkway<br>

  Jacksonville, FL 32256`;

  

    var CO = `<b class="titulo">COLOMBIA - TRATAMIENTO Y CONFIDENCIALIDAD DE DATOS PERSONALES & POLITICA DE PRIVACIDAD.</b><br> 

    Con el propósito de proteger mis datos y garantizar que estos sean utilizados únicamente para los propósitos que yo mismo acepto, con la suscripción del presente documento autorizo el tratamiento de mis datos personales en los términos que se indican a continuación.<br><br>

  

  Mediante la suscripción del presente documento autorizo de manera expresa, voluntaria e informada a Johnson & Johnson de Colombia S.A, identificada como Johnson & Johnson de Colombia S.A,y domiciliada en Calle 15 No. 31-146 URB. ACOPI Apartado 6530 – CALI, Colombia (en adelante, “J&J”), quien será Responsable por el tratamiento de mis datos personales, de manera que toda la información y datos suministrados, y en general todos los datos personales que le entregue a J&J por cualquier medio o como consecuencia de las relaciones que tenga con J&J o que J&J obtenga como consecuencia de la relación que mantendré con ellos. La información personal objeto de este consentimiento se refiere a datos personales regulados por las normas que regulan la Protección de Datos Personales, el Registro de Transferencias de Valor y las demás normas que la regulen, modifiquen o adicionen.<br><br>

  

  Esta información personal puede incluir, sin limitarse, a los siguientes datos: nombre, dirección, correo electrónico, número de identificación, profesión, subespecialidad, número de tarjeta profesional, información sobre transferencias de valor. Estos podrán ser tratados, recolectados, recopilados, almacenados, reportados, consultados, puestos en circulación, transmitidos, transferidos, procesados y usados por J&J para las finalidades que autorizo más adelante.<br><br>

  

  El tratamiento de los datos personales mencionados tendrá las siguientes finalidades: i) alimentar las bases de datos de J&J, relacionadas con los profesionales de la salud con el objeto de realizar visitas por parte de sus funcionarios para dar información relacionada con los productos de J&J; ii) enviar y controlar la entrega de muestras médicas y/u otros materiales como artículos, libros, etc., y asegurarse de que fueron recibidos a satisfacción; iii) contactarlo para la participación en conferencias, simposios y reuniones con especialistas en materia de salud; iv) contactarlo para invitaciones a eventos organizados por J&J; v) registrar su asistencia a eventos organizados por J&J; vi) enviarle información relacionada con sus solicitudes y preferencias; vii) enviarle información promocional, educacional y otra información relacionada con los productos y servicios de J&J, si usted así lo autoriza y por el medio que autorice; y viii) Enviarle información médica en respuesta a sus solicitudes.<br><br>

  

  Adicionalmente, manifiesto tener conocimiento que el presente consentimiento se otorga para el tratamiento de los datos que sean suministrados y que atiendan la siguiente finalidad: Ser entregados a la autoridad competente para que publique la información que sea reportada a mi nombre para dar cumplimiento a un requerimiento de Transparencia o Reporte de Transferencias de Valor aplicable.<br><br>

  

  Reconozco que la información reportada y publicada incluirá el valor de los pagos o transferencias de valor y la modalidad de las mismas, en cumplimiento de la regulación aplicable. Soy consciente de que la mencionada publicación de información se realiza con el propósito de garantizar la transparencia las relaciones entre actores del sector salud y la industria farmacéutica y de tecnologías en salud, por lo que con la suscripción del presente documento autorizo que mi información personal sea tratada en aras de cumplir con las finalidades señaladas en el presente documento.` ;

    

  

  

    var SV =`<b class="titulo">El Salv.- TRATAMIENTO Y CONFIDENCIALIDAD DE DATOS PERSONALES & POLITICA DE PRIVACIDAD.</b><br>

     

  Autorizo expresamente a  JOHNSON & JOHNSON MEDICAL CARIBBEAN, una división de Johnson & Johnson International, para hacer el tratamiento de mis datos personales, obtenidos como resultado del diligenciamiento de este formulario  y de cualquier interacción futura con el suscrito, para ser incluido en las bases de datos de esta compañía y para recibir comunicaciones sobre los productos y servicios de JOHNSON & JOHNSON MEDICAL CARIBBEAN, una división de Johnson & Johnson International, a través de los medios de comunicación que selecciono a continuación.<br><br>

   

  NOTA: Es posible que transfiramos su información a otras afiliadas de Johnson & Johnson o a terceros que nos prestan servicios dentro y fuera del país para cumplir con los propósitos descritos anteriormente. En caso de transferir su información tomaremos todas las medidas de seguridad requeridas para protegerla en contra de acceso no autorizado, perdida, modificación o usos inapropiados.<br> 

  Para mayor información sobre nuestra Política De Privacidad, por favor revísela en el link:  <a href="https://www.acuvue.com.sv/politica-privacidad" target="_blank"> https://www.acuvue.com.sv/politica-de-privacidad.</a><br><br>

   

  Esta información personal puede incluir, sin limitarse, a los siguientes datos: nombre, correo electrónico, número de identificación, profesión, información sobre transferencias de valor. Estos podrán ser tratados, recolectados, recopilados, almacenados, reportados, consultados, puestos en circulación, transmitidos, transferidos, procesados y usados por Johnson & Johnson Medical Caribbean.  para las finalidades que autorizo más adelante.<br><br>

  

  El tratamiento de los datos personales mencionados tendrá las siguientes finalidades: i) alimentar las bases de datos de J&J, relacionadas con los profesionales de la salud con el objeto de realizar visitas por parte de sus funcionarios para dar información relacionada con los productos de J&J; ii) enviar y controlar la entrega de muestras médicas y/u otros materiales como artículos, libros, etc., y asegurarse de que fueron recibidos a satisfacción; iii) contactarlo para la participación en conferencias, simposios y reuniones con especialistas en materia de salud; iv) contactarlo para invitaciones a eventos organizados por J&J; v) registrar su asistencia a eventos organizados por J&J; vi) enviarle información relacionada con sus solicitudes y preferencias; vii) enviarle información promocional, educacional y otra información relacionada con los productos y servicios de J&J; y viii) Enviarle información médica en respuesta a sus solicitudes.<br><br> 

  

  Adicionalmente, manifiesto tener conocimiento que el presente consentimiento se otorga para el tratamiento de los datos que sean suministrados y que atiendan la siguiente finalidad: Ser entregados a la autoridad competente para que publique la información que sea reportada a mi nombre para dar cumplimiento a un requerimiento de Transparencia o Reporte de Transferencias de Valor aplicable.<br><br>

  

  Excepto por algunas excepciones determinadas por la ley, usted puede solicitar revisar, corregir, actualizar o borrar su información personal, o si tiene alguna duda o comentario sobre nuestra Política de Privacidad, puede contactarnos vía telefónica a la línea de atención al consumidor 1 (800) 843-2020, por correo electrónico a la dirección <a href="mailto:RA-VISUS-AcuvueCCA@ITS.JNJ.com">RA-VISUS-AcuvueCCA@ITS.JNJ.com</a>, o escriba a la dirección donde estamos ubicados:<br><br>

   

  Customer Relations<br>

  E-QA<br>

  7500 Centurion Parkway<br>

  Jacksonville, FL 32256` ;



  var GT =`<b class="titulo">GUATEMALA- TRATAMIENTO Y CONFIDENCIALIDAD DE DATOS PERSONALES & POLITICA DE PRIVACIDAD.</b><br>

Autorizo expresamente a  JOHNSON & JOHNSON MEDICAL CARIBBEAN, una división de Johnson & Johnson International, para hacer el tratamiento de mis datos personales, obtenidos como resultado del diligenciamiento de este formulario  y de cualquier interacción futura con el suscrito, para ser incluido en las bases de datos de esta compañía y para recibir comunicaciones sobre los productos y servicios de JOHNSON & JOHNSON MEDICAL CARIBBEAN, una división de Johnson & Johnson International, a través de los medios de comunicación que selecciono a continuación.<br><br>

 

NOTA: Es posible que transfiramos su información a otras afiliadas de Johnson & Johnson o a terceros que nos prestan servicios dentro y fuera del país para cumplir con los propósitos descritos anteriormente. En caso de transferir su información tomaremos todas las medidas de seguridad requeridas para protegerla en contra de acceso no autorizado, perdida, modificación o usos inapropiados. <br>

Para mayor información sobre nuestra Política De Privacidad, por favor revísela en el link:  <a href="https://www.acuvue.com.gt/politica-de-privacidad" target="_blank">https://www.acuvue.com.gt/politica-de-privacidad.</a>

 

Esta información personal puede incluir, sin limitarse, a los siguientes datos: nombre, correo electrónico, número de identificación, profesión, información sobre transferencias de valor. Estos podrán ser tratados, recolectados, recopilados, almacenados, reportados, consultados, puestos en circulación, transmitidos, transferidos, procesados y usados por JOHNSON & JOHNSON MEDICAL CARIBBEAN  para las finalidades que autorizo más adelante.<br><br>



El tratamiento de los datos personales mencionados tendrá las siguientes finalidades: i) alimentar las bases de datos de J&J, relacionadas con los profesionales de la salud con el objeto de realizar visitas por parte de sus funcionarios para dar información relacionada con los productos de J&J; ii) enviar y controlar la entrega de muestras médicas y/u otros materiales como artículos, libros, etc., y asegurarse de que fueron recibidos a satisfacción; iii) contactarlo para la participación en conferencias, simposios y reuniones con especialistas en materia de salud; iv) contactarlo para invitaciones a eventos organizados por J&J; v) registrar su asistencia a eventos organizados por J&J; vi) enviarle información relacionada con sus solicitudes y preferencias; vii) enviarle información promocional, educacional y otra información relacionada con los productos y servicios de J&J; y viii) Enviarle información médica en respuesta a sus solicitudes.<br><br> 



Adicionalmente, manifiesto tener conocimiento que el presente consentimiento se otorga para el tratamiento de los datos que sean suministrados y que atiendan la siguiente finalidad: Ser entregados a la autoridad competente para que publique la información que sea reportada a mi nombre para dar cumplimiento a un requerimiento de Transparencia o Reporte de Transferencias de Valor aplicable.<br><br>



Excepto por algunas excepciones determinadas por la ley, usted puede solicitar revisar, corregir, actualizar o borrar su información personal, o si tiene alguna duda o comentario sobre nuestra Política de Privacidad, puede contactarnos vía telefónica a la línea de atención al consumidor 1 (800) 843-2020, por correo electrónico a la dirección <a href="mailto:RA-VISUS-AcuvueCCA@ITS.JNJ.com">RA-VISUS-AcuvueCCA@ITS.JNJ.com</a>, o escriba a la dirección donde estamos ubicados:<br><br>

 

Customer Relations<br>

E-QA<br>

7500 Centurion Parkway<br>

Jacksonville, FL 32256`;

  

    var HN = `<b class="titulo">HOND - TRATAMIENTO Y CONFIDENCIALIDAD DE DATOS PERSONALES & POLITICA DE PRIVACIDAD. </b><br>

  Autorizo expresamente a  JOHNSON & JOHNSON MEDICAL CARIBBEAN, una división de Johnson & Johnson International, para hacer el tratamiento de mis datos personales, obtenidos como resultado del diligenciamiento de este formulario  y de cualquier interacción futura con el suscrito, para ser incluido en las bases de datos de esta compañía y para recibir comunicaciones sobre los productos y servicios de JOHNSON & JOHNSON MEDICAL CARIBBEAN, una división de Johnson & Johnson International, a través de los medios de comunicación que selecciono a continuación.<br><br>

   

  NOTA: Es posible que transfiramos su información a otras afiliadas de Johnson & Johnson o a terceros que nos prestan servicios dentro y fuera del país para cumplir con los propósitos descritos anteriormente. En caso de transferir su información tomaremos todas las medidas de seguridad requeridas para protegerla en contra de acceso no autorizado, perdida, modificación o usos inapropiados.<br> 

  Para mayor información sobre nuestra Política De Privacidad, por favor revísela en el link: <a href="https://www.acuvue.hn/politica-privacidad" target="_blank"> https://www.acuvue.hn/politica-de-privacidad.</a><br><br> 

   

  Esta información personal puede incluir, sin limitarse, a los siguientes datos: nombre, correo electrónico, número de identificación, profesión, información sobre transferencias de valor. Estos podrán ser tratados, recolectados, recopilados, almacenados, reportados, consultados, puestos en circulación, transmitidos, transferidos, procesados y usados por Johnson & Johnson Medical Caribbean.  para las finalidades que autorizo más adelante.<br><br>

  

  El tratamiento de los datos personales mencionados tendrá las siguientes finalidades: i) alimentar las bases de datos de J&J, relacionadas con los profesionales de la salud con el objeto de realizar visitas por parte de sus funcionarios para dar información relacionada con los productos de J&J; ii) enviar y controlar la entrega de muestras médicas y/u otros materiales como artículos, libros, etc., y asegurarse de que fueron recibidos a satisfacción; iii) contactarlo para la participación en conferencias, simposios y reuniones con especialistas en materia de salud; iv) contactarlo para invitaciones a eventos organizados por J&J; v) registrar su asistencia a eventos organizados por J&J; vi) enviarle información relacionada con sus solicitudes y preferencias; vii) enviarle información promocional, educacional y otra información relacionada con los productos y servicios de J&J; y viii) Enviarle información médica en respuesta a sus solicitudes.<br><br> 

  

  Adicionalmente, manifiesto tener conocimiento que el presente consentimiento se otorga para el tratamiento de los datos que sean suministrados y que atiendan la siguiente finalidad: Ser entregados a la autoridad competente para que publique la información que sea reportada a mi nombre para dar cumplimiento a un requerimiento de Transparencia o Reporte de Transferencias de Valor aplicable.<br><br>

  

  Excepto por algunas excepciones determinadas por la ley, usted puede solicitar revisar, corregir, actualizar o borrar su información personal, o si tiene alguna duda o comentario sobre nuestra Política de Privacidad, puede contactarnos vía telefónica a la línea de atención al consumidor 1 (800) 843-2020, por correo electrónico a la dirección <a href="mailto:RA-VISUS-AcuvueCCA@ITS.JNJ.com">RA-VISUS-AcuvueCCA@ITS.JNJ.com</a>, o escriba a la dirección donde estamos ubicados:<br><br>

   

  Customer Relations<br>

  E-QA<br>

  7500 Centurion Parkway<br>

  Jacksonville, FL 32256`;

  

    var NI = `<b>NICARAGUA - TRATAMIENTO Y CONFIDENCIALIDAD DE DATOS PERSONALES & POLITICA DE PRIVACIDAD.</b><br>

  Autorizo expresamente a  JOHNSON & JOHNSON MEDICAL CARIBBEAN, una división de Johnson & Johnson International, para hacer el tratamiento de mis datos personales, obtenidos como resultado del diligenciamiento de este formulario  y de cualquier interacción futura con el suscrito, para ser incluido en las bases de datos de esta compañía y para recibir comunicaciones sobre los productos y servicios de JOHNSON & JOHNSON MEDICAL CARIBBEAN, una división de Johnson & Johnson International, a través de los medios de comunicación que selecciono a continuación.<br><br>

   

  NOTA: Es posible que transfiramos su información a otras afiliadas de Johnson & Johnson o a terceros que nos prestan servicios dentro y fuera del país para cumplir con los propósitos descritos anteriormente. En caso de transferir su información tomaremos todas las medidas de seguridad requeridas para protegerla en contra de acceso no autorizado, perdida, modificación o usos inapropiados.<br> 

  Para mayor información sobre nuestra Política De Privacidad, por favor revísela en el link:  <a href="https://www.acuvue.hn/politica-de-privacidad" target="_blank"> https://www.acuvue.hn/politica-de-privacidad.</a><br><br>

   

  Esta información personal puede incluir, sin limitarse, a los siguientes datos: nombre, correo electrónico, número de identificación, profesión, información sobre transferencias de valor. Estos podrán ser tratados, recolectados, recopilados, almacenados, reportados, consultados, puestos en circulación, transmitidos, transferidos, procesados y usados por Johnson & Johnson Medical Caribbean.  para las finalidades que autorizo más adelante.<br><br>

  

  El tratamiento de los datos personales mencionados tendrá las siguientes finalidades: i) alimentar las bases de datos de J&J, relacionadas con los profesionales de la salud con el objeto de realizar visitas por parte de sus funcionarios para dar información relacionada con los productos de J&J; ii) enviar y controlar la entrega de muestras médicas y/u otros materiales como artículos, libros, etc., y asegurarse de que fueron recibidos a satisfacción; iii) contactarlo para la participación en conferencias, simposios y reuniones con especialistas en materia de salud; iv) contactarlo para invitaciones a eventos organizados por J&J; v) registrar su asistencia a eventos organizados por J&J; vi) enviarle información relacionada con sus solicitudes y preferencias; vii) enviarle información promocional, educacional y otra información relacionada con los productos y servicios de J&J; y viii) Enviarle información médica en respuesta a sus solicitudes.<br><br> 

  

  Adicionalmente, manifiesto tener conocimiento que el presente consentimiento se otorga para el tratamiento de los datos que sean suministrados y que atiendan la siguiente finalidad: Ser entregados a la autoridad competente para que publique la información que sea reportada a mi nombre para dar cumplimiento a un requerimiento de Transparencia o Reporte de Transferencias de Valor aplicable.<br><br>

  

  Excepto por algunas excepciones determinadas por la ley, usted puede solicitar revisar, corregir, actualizar o borrar su información personal, o si tiene alguna duda o comentario sobre nuestra Política de Privacidad, puede contactarnos vía telefónica a la línea de atención al consumidor 1 (800) 843-2020, por correo electrónico a la dirección <a href="mailto:RA-VISUS-AcuvueCCA@ITS.JNJ.com">RA-VISUS-AcuvueCCA@ITS.JNJ.com</a>, o escriba a la dirección donde estamos ubicados:<br><br>

   

  Customer Relations<br>

  E-QA<br>

  7500 Centurion Parkway<br>

  Jacksonville, FL 32256`;

  

    var PA = `<b>PANAMA - TRATAMIENTO Y CONFIDENCIALIDAD DE DATOS PERSONALES & POLITICA DE PRIVACIDAD.</b><br>

   

  Autorizo expresamente a  JOHNSON & JOHNSON MEDICAL CARIBBEAN, una división de Johnson & Johnson International, para hacer el tratamiento de mis datos personales, obtenidos como resultado del diligenciamiento de este formulario  y de cualquier interacción futura con el suscrito, para ser incluido en las bases de datos de esta compañía y para recibir comunicaciones sobre los productos y servicios de JOHNSON & JOHNSON MEDICAL CARIBBEAN, una división de Johnson & Johnson International, a través de los medios de comunicación que selecciono a continuación.<br><br>

   

  NOTA: Es posible que transfiramos su información a otras afiliadas de Johnson & Johnson o a terceros que nos prestan servicios dentro y fuera del país para cumplir con los propósitos descritos anteriormente. En caso de transferir su información tomaremos todas las medidas de seguridad requeridas para protegerla en contra de acceso no autorizado, perdida, modificación o usos inapropiados.<br> 

  Para mayor información sobre nuestra Política De Privacidad, por favor revísela en el link: <a href="https://www.acuvue.com.pa/politica-privacidad" target="_blank"> https://www.acuvue.com.pa/politica-privacidad.</a><br><br>

   

  Esta información personal puede incluir, sin limitarse, a los siguientes datos: nombre, correo electrónico, número de identificación, profesión, información sobre transferencias de valor. Estos podrán ser tratados, recolectados, recopilados, almacenados, reportados, consultados, puestos en circulación, transmitidos, transferidos, procesados y usados por Johnson & Johnson Medical Caribbean.  para las finalidades que autorizo más adelante.<br><br>

  

  El tratamiento de los datos personales mencionados tendrá las siguientes finalidades: i) alimentar las bases de datos de J&J, relacionadas con los profesionales de la salud con el objeto de realizar visitas por parte de sus funcionarios para dar información relacionada con los productos de J&J; ii) enviar y controlar la entrega de muestras médicas y/u otros materiales como artículos, libros, etc., y asegurarse de que fueron recibidos a satisfacción; iii) contactarlo para la participación en conferencias, simposios y reuniones con especialistas en materia de salud; iv) contactarlo para invitaciones a eventos organizados por J&J; v) registrar su asistencia a eventos organizados por J&J; vi) enviarle información relacionada con sus solicitudes y preferencias; vii) enviarle información promocional, educacional y otra información relacionada con los productos y servicios de J&J; y viii) Enviarle información médica en respuesta a sus solicitudes. <br><br>

  

  Adicionalmente, manifiesto tener conocimiento que el presente consentimiento se otorga para el tratamiento de los datos que sean suministrados y que atiendan la siguiente finalidad: Ser entregados a la autoridad competente para que publique la información que sea reportada a mi nombre para dar cumplimiento a un requerimiento de Transparencia o Reporte de Transferencias de Valor aplicable.<br><br>

  

  

  Excepto por algunas excepciones determinadas por la ley, usted puede solicitar revisar, corregir, actualizar o borrar su información personal, o si tiene alguna duda o comentario sobre nuestra Política de Privacidad, puede contactarnos vía telefónica a la línea de atención al consumidor 1 (800) 843-2020, por correo electrónico a la dirección <a href="mailto:RA-VISUS-AcuvueCCA@ITS.JNJ.com">RA-VISUS-AcuvueCCA@ITS.JNJ.com<a>, o escriba a la dirección donde estamos ubicados:<br><br>

   

  Customer Relations<br>

  E-QA<br>

  7500 Centurion Parkway<br>

  Jacksonville, FL 32256`;

  

  

  

  let obj = {"CR":CR,"NI":NI,"SV":SV,"CO":CO,

    "GT":GT,"HN":HN,"PA":PA}

    

    

    

  





    $("#pais").change(function(){

        var pais = $("#pais").val();

        legales=obj[pais];

        if(legales===undefined){

          legales='';

        }

        if($("#pais").hasClass("agregar")){

          const element = document.getElementById('legal');

          element.remove();

            $("#pais_field").append("<span class='legales' id='legal'>"+legales+"</span>");



        }else{

           

            $("#pais_field").append("<span class='legales' id='legal'>"+legales+"</span>");

        }

        //alert(pais);

     

        $("#pais").addClass("agregar");

       

       

    });

   

  

  

    console.log(pathname);

   

  });

    