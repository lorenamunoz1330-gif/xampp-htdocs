<div class="wrap">
    <h1>AutoPass Settings</h1>
    <form method="post" action="options.php">
        <?php
        settings_fields('autopass_settings');
        do_settings_sections('autopass_settings');
        ?>
        <table class="form-table">
            <tr>
                <th scope="row">ID del campo de usuario</th>
                <td><input type="text" name="autopass_user_input_id" value="<?php echo get_option('autopass_user_input_id', 'user_input'); ?>" /></td>
            </tr>
            <tr>
                <th scope="row">ID del campo de contraseña</th>
                <td><input type="text" name="autopass_password_input_id" value="<?php echo get_option('autopass_password_input_id', 'user_pass'); ?>" /></td>
            </tr>
            <tr>
                <th scope="row">Páginas donde aplicar</th>
                <td><input type="text" name="autopass_pages" value="<?php echo get_option('autopass_pages', '/login/,/register/'); ?>" /></td>
            </tr>
        </table>
        <?php submit_button(); ?>
    </form>
</div>
