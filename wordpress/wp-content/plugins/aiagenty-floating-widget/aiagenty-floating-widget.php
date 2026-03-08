<?php

/**

 * Plugin Name: Aiagenty Floating Widget

 * Description: Icono flotante Aiagenty que abre un iframe personalizable.

 * Version: 1.1

 * Author: Lorena Muñoz

 */



if (!defined('ABSPATH')) exit;
define('AIAGENTY_VERSION', '1.5');



add_action('admin_menu', function() {

    add_menu_page(

        'Aiagenty Widget',

        'Aiagenty Widget',

        'manage_options',

        'aiagenty-floating-widget',

        'aiagenty_admin_page',

        plugin_dir_url(__FILE__) . 'assets/imgs/icon.png',

        25

    );

});

add_action('admin_head', function() {

    echo '

    <style>

        #toplevel_page_aiagenty-floating-widget .wp-menu-image img {

            width: 28px !important;

            height: 28px !important;

            margin-top: -5px !important;

            margin-left: 2px !important;

            object-fit: contain !important;

        }

    </style>

    ';

});





add_action('admin_init', function() {

    register_setting('aiagenty_settings_group', 'aiagenty_icon_image');

    register_setting('aiagenty_settings_group', 'aiagenty_iframe_url');

    register_setting('aiagenty_settings_group', 'aiagenty_position');

    register_setting('aiagenty_settings_group', 'aiagenty_button_text');
    register_setting('aiagenty_settings_group', 'aiagenty_display_pages');

});



function aiagenty_admin_page() {

    include plugin_dir_path(__FILE__) . 'admin-page.php';

}



add_action('admin_enqueue_scripts', function ($hook) {



    if ($hook !== 'toplevel_page_aiagenty-floating-widget') return;



    wp_enqueue_media();



    wp_enqueue_script(

        'aiagenty-admin-script',

        plugin_dir_url(__FILE__) . 'assets/js/admin.js',

        ['jquery'],

        false,

        true

    );

});

add_action('wp_enqueue_scripts', function() {



    wp_enqueue_style(

        'aiagenty-style',

        plugin_dir_url(__FILE__) . 'assets/css/style.css'

    );



    wp_enqueue_script(
        'aiagenty-script',
        plugin_dir_url(__FILE__) . 'assets/js/aiagenty.js',
        [], 
        AIAGENTY_VERSION,
        true
    );




    wp_localize_script('aiagenty-script', 'AIAGENTY_SETTINGS', [

        'iframeUrl' => get_option('aiagenty_iframe_url'),

        'position'  => get_option('aiagenty_position', 'bottom-right'),

    ]);

});



add_action('wp_footer', function() {



    $pages = get_option('aiagenty_display_pages');



    if ($pages && $pages !== 'all' && !is_page(explode(',', $pages))) {

        return; 

    }



    $icon = get_option('aiagenty_icon_image') ?: plugin_dir_url(__FILE__) . 'assets/imgs/default-icon.png';

    ?>



    <div id="aiagenty-launcher" class="<?php echo esc_attr(get_option('aiagenty_position', 'bottom-right')); ?>">
        <span class="aiagenty-text"><?php echo esc_html( get_option('aiagenty_button_text', 'Pruébame, habla conmigo') ); ?></span>
        <img src="<?php echo esc_url($icon); ?>" id="aiagenty-icon" />        
    </div>


    <div id="aiagenty-iframe-container" class="<?php echo esc_attr(get_option('aiagenty_position', 'bottom-right')); ?>">
         <button id="aiagenty-close2" class="hidden" aria-label="Cerrar iframe">✕</button>
    <iframe id="aiagenty-iframe" src="<?php echo esc_url(get_option('aiagenty_iframe_url')); ?>" allow="microphone; xr; fullscreen"
  allowfullscreen></iframe>
    </div>
   
    <?php

});

