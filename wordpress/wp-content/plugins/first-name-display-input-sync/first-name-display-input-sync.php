<?php
/*
Plugin Name: First Name Display & Input Sync
Description: Admin panel para actualizar display_name y duplicar inputs con jQuery con IDs configurables.
Version: 1.3
Author: Lorena Muñoz
*/

if (!defined('ABSPATH')) exit;

add_action('admin_menu', function() {
    add_menu_page(
        'First Name Display Sync',       
        'Display Name Sync',             
        'manage_options',               
        'display-name-sync',            
        'fndisplay_admin_page',         
        'dashicons-admin-users',         
        80                               
    );
});

function fndisplay_admin_page() {
    ?>
    <div class="wrap">
        <h1>Actualizar Display Name</h1>

        <form method="post">
            <?php wp_nonce_field('fndisplay_update','fndisplay_nonce'); ?>
            <p>
                <input type="submit" name="fndisplay_update_btn" class="button button-primary" value="Actualizar display_name al first_name">
            </p>
        </form>

        <div class="wrap">
            <h1>Duplicar Inputs en cualquier página</h1>

            <form method="post">
                <?php wp_nonce_field('fndisplay_save','fndisplay_nonce'); ?>

                <h2>Configurar IDs de los inputs</h2>
                <p>Define los IDs de los inputs que quieres duplicar:</p>
                <?php
                $source_id = get_option('fndisplay_source_id','input1');
                $target_id = get_option('fndisplay_target_id','input2');
                ?>
                <input type="text" name="fndisplay_source_id" value="<?php echo esc_attr($source_id); ?>" placeholder="ID del input fuente">
                <input type="text" name="fndisplay_target_id" value="<?php echo esc_attr($target_id); ?>" placeholder="ID del input destino">

                <p>
                    <input type="submit" name="fndisplay_save_ids_btn" class="button button-primary" value="Guardar IDs">
                </p>
            </form>
        </div>
    </div>
    <?php
}

add_action('admin_init', function() {

    if (isset($_POST['fndisplay_update_btn'])) {
        if (!isset($_POST['fndisplay_nonce']) || !wp_verify_nonce($_POST['fndisplay_nonce'], 'fndisplay_update')) return;

        $users = get_users();
        $updated = 0;

        foreach ($users as $user) {
            $first_name = get_user_meta($user->ID, 'first_name', true);
            if (!empty($first_name)) {
                wp_update_user([
                    'ID' => $user->ID,
                    'display_name' => $first_name
                ]);
                $updated++;
            }
        }

        add_action('admin_notices', function() use ($updated) {
            echo "<div class='notice notice-success'><p>Se actualizaron {$updated} display_name al first_name.</p></div>";
        });
    }
     if (isset($_POST['fndisplay_save_ids_btn'])) {
        if (!isset($_POST['fndisplay_nonce']) || !wp_verify_nonce($_POST['fndisplay_nonce'], 'fndisplay_save')) return;

        update_option('fndisplay_source_id', sanitize_text_field($_POST['fndisplay_source_id']));
        update_option('fndisplay_target_id', sanitize_text_field($_POST['fndisplay_target_id']));

        add_action('admin_notices', function() {
            echo "<div class='notice notice-success'><p>IDs guardados correctamente.</p></div>";
        });
    }
   
});
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_script('input-duplicator-global', plugin_dir_url(__FILE__) . 'input-duplicator-global.js', ['jquery'], '1.0', true);

    wp_localize_script('input-duplicator-global', 'FNDISPLAY', [
        'source' => get_option('fndisplay_source_id','input1'),
        'target' => get_option('fndisplay_target_id','input2'),
    ]);
});
