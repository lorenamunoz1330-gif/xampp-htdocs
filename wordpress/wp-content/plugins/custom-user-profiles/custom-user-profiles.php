<?php
/*
Plugin Name: Custom User Profiles
Plugin URI: 
Description: A plugin to create custom user profiles.
Version: 1.0
Author: Lorena Muñoz
Author URI: 
*/

// Ensure this file is being run within the WordPress environment
if (!defined('ABSPATH')) {
    exit;
}

// Function to create a custom role
function cup_create_custom_role($role_name, $display_name, $capabilities = array()) {
    add_role($role_name, $display_name, $capabilities);
}

// Admin menu setup
function cup_setup_menu(){
    add_menu_page('Custom User Profiles', 'User Profiles', 'manage_options', 'custom-user-profiles', 'cup_admin_page', 'dashicons-admin-users');
}
add_action('admin_menu', 'cup_setup_menu');

// Admin page content
function cup_admin_page() {
    if (!current_user_can('manage_options')) {
        return;
    }

    // Handle form submission
    if (isset($_POST['cup_create_role'])) {
        $role_name = sanitize_text_field($_POST['role_name']);
        $display_name = sanitize_text_field($_POST['display_name']);
        $capabilities = array(
            'read' => isset($_POST['cap_read']),
            'edit_posts' => isset($_POST['cap_edit_posts']),
            'delete_posts' => isset($_POST['cap_delete_posts']),
        );

        cup_create_custom_role($role_name, $display_name, $capabilities);
        echo '<div class="updated"><p>Role created successfully.</p></div>';
    }

    // Form HTML
    ?>
    <div class="wrap">
        <h1>Create Custom User Profile</h1>
        <form method="post" action="">
            <table class="form-table">
                <tr valign="top">
                    <th scope="row"><label for="role_name">Role Name</label></th>
                    <td><input type="text" id="role_name" name="role_name" required /></td>
                </tr>
                <tr valign="top">
                    <th scope="row"><label for="display_name">Display Name</label></th>
                    <td><input type="text" id="display_name" name="display_name" required /></td>
                </tr>
                <tr valign="top">
                    <th scope="row">Capabilities</th>
                    <td>
                        <input type="checkbox" id="cap_read" name="cap_read" /> <label for="cap_read">Read</label><br />
                        <input type="checkbox" id="cap_edit_posts" name="cap_edit_posts" /> <label for="cap_edit_posts">Edit Posts</label><br />
                        <input type="checkbox" id="cap_delete_posts" name="cap_delete_posts" /> <label for="cap_delete_posts">Delete Posts</label>
                    </td>
                </tr>
            </table>
            <p class="submit">
                <input type="submit" name="cup_create_role" class="button-primary" value="Create Role" />
            </p>
        </form>
    </div>
    <?php
}

// Shortcode to create a new profile
function cup_create_profile_shortcode($atts) {
    $atts = shortcode_atts(
        array(
            'role' => 'subscriber',
            'display_name' => 'Subscriber',
        ),
        $atts,
        'create_custom_profile'
    );

    if (!is_user_logged_in()) {
        return 'You need to be logged in to create a profile.';
    }

    if (isset($_POST['cup_create_profile'])) {
        $user_id = get_current_user_id();
        wp_update_user(array('ID' => $user_id, 'role' => sanitize_text_field($atts['role'])));

        return 'Profile created successfully.';
    }

    ob_start();
    ?>
    <form method="post">
        <input type="submit" name="cup_create_profile" value="Create <?php echo esc_html($atts['display_name']); ?> Profile">
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode('create_custom_profile', 'cup_create_profile_shortcode');

// Function to handle role creation on plugin activation
function cup_activation_hook() {
    cup_create_custom_role('pluxee', 'Pluxee', array(
        'read' => true,
        'edit_posts' => false,
        'delete_posts' => false,
    ));
}
register_activation_hook(__FILE__, 'cup_activation_hook');

// Function to handle role removal on plugin deactivation
function cup_deactivation_hook() {
    remove_role('pluxee');
}
register_deactivation_hook(__FILE__, 'cup_deactivation_hook');
?>
