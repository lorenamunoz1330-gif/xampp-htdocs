<?php

?>

<!--<div>

  <h1 style="text-align: center;color:#0079da; font-size:35px">Set Password está activo  <br><br><br><img src="<?php //echo plugins_url('password_login_register/css/images/password2.png');?>"></h1>

</div>

<br>

<div>

  <span style="text-align: center; " >Para usarlo, solo tienes que crear dos páginas, una de ingreso y una registro.</span><br>

  <span style="text-align: center;" >En cada una de ellas, añade este shortcode </label> <span style="font-weight: bold"> //[set_password  pathname="example" password="examplepass"  idpass_login="exampleIdInput" idpass_register="exampleIdInput" page="examplelogin"] </span><br>

  <span>Cambiandole page="examplelogin" por page="login" o page="register"</span>

  <img style="text-align: center;display:block;margin:auto; width: 250px;" src="<?php ///echo plugins_url('password_login_register/css/images/tenor.gif');?>">

</div>-->



<?php

global $password;

$ez_id_pass_register = empty(get_option('ez_id_pass_register')) ? 'password' : get_option('ez_id_pass_register');
$ez_id_pass_login = empty(get_option('ez_id_pass_login')) ? 'user_pass' : get_option('ez_id_pass_login');


$password->enqueue_password_scripts();

?>


<div class="formu_pass">
  <br>
  <div>
      <img style="text-align: center;display:block;margin:auto;" src="<?php echo plugins_url('password_login_register/css/images/tenor.gif');?>">
  </div>
  <div>
      <h3 style="text-align: center;">Esconder campos de contraseña y asignar una</h3>

      <form method="post" action="options.php">

          <?php settings_fields('ez_options_form'); ?>

          <?php 
          $ez_passsword = empty(get_option('ez_passsword')) ? 'password' : get_option('ez_passsword');
          $ez_path_pages = empty(get_option('ez_path_pages')) ? '/ingresar/,/registrarse/' : get_option('ez_path_pages');
          ?>

          <span class="texto_importante"><b>IMPORTANTE:</b> Ingresa los slugs de las páginas separados por coma, ejemplo: /ingresar/,/registrarse/</span>
          <h6>Configuración:</h6>

          <label class="label_form" for="ez_passsword">Contraseña</label>
          <input type="text" name="ez_passsword" id="ez_passsword" placeholder="C@NTRA$#" value="<?php echo get_option('ez_passsword');?>">
                
          <br><br>

          <label class="label_form" for="ez_path_pages">Slugs de las páginas</label>
          <textarea name="ez_path_pages" id="ez_path_pages" placeholder="/ingresar/,/registrarse/"><?php echo get_option('ez_path_pages');?></textarea>
          <br><br> 
          <label class="label_form"  for="ez_id_pass_login">Id del campo de password en registro</label>

                <input type="text" name="ez_id_pass_login" id="ez_id_pass_login" placeholder="user_password" value="<?php echo get_option('ez_id_pass_login');?>">
         <br><br>   
                <label class="label_form"  for="ez_id_pass_login">Id del campo de password en login</label>
      
                <input type="text" name="ez_id_pass_register" id="ez_id_pass_register" placeholder="user_password" value="<?php echo get_option('ez_id_pass_register');?>">
          <?php submit_button(); ?>
      </form>
  </div>
</div>


<?php







?>

<?php



?>