<?php

add_shortcode("set_password", "set_password_func");
function set_password_func($atts)
{

	 extract(shortcode_atts(array(
	 			'pathname' => 'wordpress/my-account',
                'password' =>'123',
                'idpass_login' =>'password',
                'idpass_register'=>'prueba',
                'page'=>'login'
                ), 

	 $atts));
	// echo $pathname;
	 ?>
	<script type="text/javascript">
	 	var pathnameus = "<?php echo $pathname; ?>";
	 	var password = "<?php echo $password; ?>";
	 	var idpass_login = "<?php echo $idpass_login; ?>";
	 	var idpass_register = "<?php echo $idpass_register; ?>";
	 	var page = "<?php echo $page; ?>";
	</script>
	<?php

}
?>