<?php 

add_filter( 'manage_users_columns', 'add_user_columns' );
add_filter( 'manage_users_custom_column', 'add_user_column_data', 10, 3 );
function add_user_columns($column) {
    // $column['resp1'] = 'Team';
    $column['datos_adicionales'] = 'Datos Adicionales';

    return $column;
}


add_action( 'show_user_profile', 'exuser_profile_fields' );
add_action( 'edit_user_profile', 'exuser_profile_fields' );

function exuser_profile_fields( $user ) { ?>
    <h3><?php _e("Redes Sociales", "blank"); ?></h3>

    <table class="form-table">
        <tr>
            <th><label for="whatsapp"><?php _e("Whatsapp"); ?></label></th>
            <td>
                <input type="text" name="whatsapp" id="whatsapp" value="<?php echo esc_attr( get_user_meta( $user->ID , 'whatsapp', true) ); ?>" class="regular-text" /><br />
                <span class="description"><?php _e("Please enter your whatsapp."); ?></span>
            
            <h2><?php echo get_user_meta( $user->ID , 'whatsapp', true); ?></h2>
            </td>
        </tr>
        <tr>
             <th><label for="facebook"><?php _e("Facebook"); ?></label></th>
            <td>
                <input type="text" name="facebook" id="facebook" value="<?php echo esc_attr( get_user_meta( $user->ID , 'facebook', true) ); ?>" class="regular-text" /><br/>
                <span class="description"><?php _e("Please enter your Facebook account."); ?></span>
            
            <h2><?php echo get_user_meta( $user->ID , 'facebook', true); ?></h2>
            </td>
        </tr>
         <tr>
             <th><label for="instagram"><?php _e("Instagram"); ?></label></th>
            <td>
                <input type="text" name="instagram" id="instagram" value="<?php echo esc_attr( get_user_meta( $user->ID , 'instagram', true) ); ?>" class="regular-text" /><br />
                <span class="description"><?php _e("Please enter your Instagram."); ?></span>
            
            <h2><?php echo get_user_meta( $user->ID , 'instagram', true); ?></h2>
            </td>
        </tr>
        <tr>
             <th><label for="linkedin"><?php _e("LinkedIn"); ?></label></th>
            <td>
                <input type="text" name="linkedin" id="linkedin" value="<?php echo esc_attr( get_user_meta( $user->ID , 'linkedin', true) ); ?>" class="regular-text" /><br />
                <span class="description"><?php _e("Please enter your LinkedIn."); ?></span>
            
            <h2><?php echo get_user_meta( $user->ID , 'linkedin', true); ?></h2>
            </td>
        </tr>
    </table>
     <h3><?php _e("Datos adicionales", "blank"); ?></h3>
    <table class="form-table">
        <tr>
             <th><label for="empresa"><?php _e("Empresa"); ?></label></th>
            <td>
                <input type="text" name="empresa" id="empresa" value="<?php echo esc_attr( get_user_meta( $user->ID , 'empresa', true) ); ?>" class="regular-text" /><br />
                <span class="description"><?php _e("Please enter your empresa."); ?></span>
            
            <h2><?php echo get_user_meta( $user->ID , 'empresa', true); ?></h2>
            </td>
        </tr>
        <tr>
            <th><label for="cargo"><?php _e("Cargo"); ?></label></th>
            <td>
                <input type="text" name="cargo" id="cargo" value="<?php echo esc_attr( get_user_meta( $user->ID , 'cargo', true) ); ?>" class="regular-text" /><br />
                <span class="description"><?php _e("Please enter your cargo."); ?></span>
            
            <h2><?php echo get_user_meta( $user->ID , 'cargo', true); ?></h2>
            </td>
        </tr>
        <tr>
            <th><label for="pais"><?php _e("Pais"); ?></label></th>
            <td>
                <input type="text" name="pais" id="pais" value="<?php echo esc_attr( get_user_meta( $user->ID , 'pais', true) ); ?>" class="regular-text" /><br />
                <span class="description"><?php _e("Please enter your pais."); ?></span>
            
            <h2><?php echo get_user_meta( $user->ID , 'pais', true); ?></h2>
            </td>
        </tr>
          <tr>
            <th><label for="ciudad"><?php _e("Ciudad"); ?></label></th>
            <td>
                <input type="text" name="ciudad" id="ciudad" value="<?php echo esc_attr( get_user_meta( $user->ID , 'ciudad', true) ); ?>" class="regular-text" /><br />
                <span class="description"><?php _e("Please enter your ciudad."); ?></span>
            
            <h2><?php echo get_user_meta( $user->ID , 'ciudad', true); ?></h2>
            </td>
        </tr>
    </table>
<?php }

add_action( 'personal_options_update', 'ro_save_extra_user_profile_fields' );
add_action( 'edit_user_profile_update', 'ro_save_extra_user_profile_fields' );

function ro_save_extra_user_profile_fields( $user_id ) {
    if ( !current_user_can( 'edit_user', $user_id ) ) { 
        return false; 
    }
    update_user_meta( $user_id, 'whatsapp', $_POST['whatsapp'] );
    update_user_meta( $user_id, 'facebook', $_POST['facebook'] );
    update_user_meta( $user_id, 'instagram', $_POST['instagram'] );
    update_user_meta( $user_id, 'linkedin', $_POST['linkedin'] );
    update_user_meta( $user_id, 'empresa', $_POST['empresa']);
    update_user_meta( $user_id, 'pais', $_POST['pais']);
    update_user_meta( $user_id, 'ciudad', $_POST['ciudad']);
    update_user_meta( $user_id, 'cargo', $_POST['cargo']);
}
//add_filter('get_avatar_data', 'ht1_change_avatar', 120, 5);

/*function ht1_change_avatar($args, $id_or_email) {
    if($id_or_email == 1) {
        $args['url'] = 'https://i.pinimg.com/originals/56/07/4c/56074ca37b63ed0a479aeeba1d19b720.jpg';
    }

 
    return $args;
} /*

?>