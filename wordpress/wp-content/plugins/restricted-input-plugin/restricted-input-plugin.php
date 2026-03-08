<?php
/**
 * Plugin Name: Restricted Input Plugin
 * Description: Blocks specific characters in selected input fields from the admin settings.
 * Version: 1.4
 * Author: Lorena Muñoz
 */

if (!defined('ABSPATH')) exit;

add_action('wp_enqueue_scripts', function () {
    $options = get_option('restricted_input_settings', [
        'input_id' => '',
        'restricted_chars' => '',
        'allowed_paths' => ''
    ]);

    wp_enqueue_script(
        'restricted-input-plugin',
        plugin_dir_url(__FILE__) . 'js/restricted-input.js',
        ['jquery'],
        '1.5',
        true
    );

    wp_localize_script('restricted-input-plugin', 'RestrictedInputSettings', $options);
});

add_action('admin_menu', function () {
    add_menu_page(
        'Restricted Input Settings',
        'Restricted Input',
        'manage_options',
        'restricted-input-settings',
        'restricted_input_admin_page',
        'dashicons-editor-removeformatting',
        80
    );
});

function restricted_input_admin_page()
{
    if (isset($_POST['save_settings'])) {
        if (!current_user_can('manage_options')) {
            wp_die('Not allowed');
        }

        update_option('restricted_input_settings', [
            'input_id' => sanitize_text_field($_POST['input_id']),
            'restricted_chars' => sanitize_text_field($_POST['restricted_chars']),
            'allowed_paths' => sanitize_textarea_field($_POST['allowed_paths'])
        ]);

        echo '<div class="updated"><p>Settings saved!</p></div>';
    }

    $options = get_option('restricted_input_settings', [
        'input_id' => '',
        'restricted_chars' => '',
        'allowed_paths' => ''
    ]);
    ?>
    <div class="wrap">
        <h1>Restricted Input Configuration</h1>
        <form method="post">
            <table class="form-table">
                <tr>
                    <th><label for="input_id">Target Input ID</label></th>
                    <td><input type="text" name="input_id" id="input_id"
                               value="<?php echo esc_attr($options['input_id']); ?>"
                               placeholder="e.g. user_login" style="width: 300px;"></td>
                </tr>
                <tr>
                    <th><label for="restricted_chars">Forbidden Characters</label></th>
                    <td><input type="text" name="restricted_chars" id="restricted_chars"
                               value="<?php echo esc_attr($options['restricted_chars']); ?>"
                               placeholder="e.g. .,-@ * \" ' \\" style="width: 300px;"></td>
                </tr>
                <tr>
                    <th><label for="allowed_paths">Apply only on these paths</label></th>
                    <td>
                        <textarea name="allowed_paths" id="allowed_paths" rows="4" style="width: 300px;"
                                  placeholder="/&#10;/registro&#10;/mi-form/"><?php echo esc_textarea($options['allowed_paths']); ?></textarea>
                        <p class="description">Use comma or newline separated paths. Leave empty to apply on all pages.</p>
                    </td>
                </tr>
            </table>
            <input type="submit" name="save_settings" class="button button-primary" value="Save Settings">
        </form>
    </div>
    <?php
}
