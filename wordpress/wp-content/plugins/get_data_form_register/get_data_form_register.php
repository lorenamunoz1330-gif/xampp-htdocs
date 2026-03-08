<?php
/**
 * Plugin Name: Get Data User Form Register
 * Description: Allows you to display user records filtered according to the profile specified using a shortcode. Ideal for customizing the content of your website according to different user profiles.
 * Version: 1.0.0
 * Author: Lorena Muñoz
 */

if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! defined( 'Get_Data_PATH') ){
	define( 'Get_Data_PATH', str_replace( '\\', '/', dirname( __FILE__ ) ) );
}
if ( ! defined( 'Get_Data_URL' ) ){
	define( 'Get_Data_URL', str_replace( str_replace( '\\', '/', WP_CONTENT_DIR ), str_replace( '\\', '/', WP_CONTENT_URL ), Get_Data_PATH ) );
}

class Get_Data_Form_Register {

    public function __construct() {
        add_shortcode('get_users_by_profile', array($this, 'get_users_by_profile_function'));
        require_once('ajax-actions.php');
        add_action('wp_enqueue_scripts', array($this, 'wp_enqueue_scripts'));
        add_action('wp_enqueue_scripts', array($this, 'wp_enqueue_scripts_getData'));
    }

    public function wp_enqueue_scripts_getData() {
        wp_enqueue_script('jquery');     
        wp_enqueue_script('get_data_form_register_script', trailingslashit(Get_Data_URL) . 'js/get_data_form_register.js', array('jquery'), "1.1.2");
        wp_localize_script('get_data_form_register_script', 'ajax_object', array('ajax_url' => admin_url('admin-ajax.php')));
    }

    public function get_user_data($profile) {
        global $wpdb;

        // Prepare the query to get user data and role
        $query = $wpdb->prepare("
            SELECT u.ID, u.user_login, u.user_email,
                MAX(CASE WHEN um.meta_key = 'first_name' THEN um.meta_value END) AS first_name,
                MAX(CASE WHEN um.meta_key = 'user_registration_empresa' THEN um.meta_value END) AS empresa,
                MAX(CASE WHEN um.meta_key = 'user_registration_cargo' THEN um.meta_value END) AS cargo,
                MAX(CASE WHEN um.meta_key = 'user_registration_telefono' THEN um.meta_value END) AS telefono,
                GROUP_CONCAT(DISTINCT SUBSTRING_INDEX(SUBSTRING_INDEX(um2.meta_value, '\"', -2), '\"', 1)) AS user_role
            FROM {$wpdb->users} u
            LEFT JOIN {$wpdb->usermeta} um ON u.ID = um.user_id AND um.meta_key IN ('first_name', 'user_registration_empresa', 'user_registration_cargo', 'user_registration_telefono')
            LEFT JOIN {$wpdb->usermeta} um2 ON u.ID = um2.user_id AND um2.meta_key = '{$wpdb->prefix}capabilities'
            WHERE um2.meta_value LIKE %s
            GROUP BY u.ID, u.user_login, u.user_email
            ORDER BY u.ID DESC
        ", '%' . $wpdb->esc_like($profile) . '%');

        $results = $wpdb->get_results($query, ARRAY_A);

        return $results;
    }

    public function get_users_by_profile_function($atts) {
        // Extract profile attribute from shortcode
        $atts = shortcode_atts(array(
            'profile' => ''  // Default to empty if not specified
        ), $atts);

        $profile = sanitize_text_field($atts['profile']);
        $results = $this->get_user_data($profile);
       // print_r($results);
        // Start output buffering
        ob_start();
        ?>
         <table class="profile-table" id="usuarios">
            <thead class="profile-head">
                <tr>
                    <th class="profile-header">#</th>
                    <th class="profile-header">Nombre completo</th>
                    <th class="profile-header">Empresa</th>
                    <th class="profile-header">Cargo</th>
                    <th class="profile-header">Celular</th>
                    <th class="profile-header">Correo</th>
                </tr>
            </thead>
            <tbody class="profile-body">
                <?php 
                    $num=1;
                    if (!empty($results)): ?>
                    <?php foreach ($results as $row): ?>
                        <tr class="profile-row">
                        <td class="profile-data"><?php echo $num++; ?></td>
                            <td class="profile-data"><?php echo esc_html($row['first_name']); ?></td>
                            <td class="profile-data"><?php echo esc_html($row['empresa']); ?></td>
                            <td class="profile-data"><?php echo esc_html($row['cargo']); ?></td>
                            <td class="profile-data"><?php echo esc_html($row['telefono']); ?></td>
                            <td class="profile-data"><?php echo esc_html($row['user_email']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No hay usuarios registados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php
        return ob_get_clean();
    }

}

$get_data_form_register = new Get_Data_Form_Register();
