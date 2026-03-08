<?php
/**
 * This file represents an example of the code that themes would use to register
 * the required plugins.
 *
 * It is expected that theme authors would copy and paste this code into their
 * functions.php file, and amend to suit.
 *
 * @see http://tgmpluginactivation.com/configuration/ for detailed documentation.
 *
 * @package    TGM-Plugin-Activation
 * @subpackage Example
 * @version    2.6.1 for parent theme madison for publication on ThemeForest
 * @license    http://opensource.org/licenses/gpl-2.0.php GPL v2 or later
 * @link       https://github.com/TGMPA/TGM-Plugin-Activation
 */

add_action('tgmpa_register', 'pixora_register_required_plugins');

function pixora_register_required_plugins()
{

    /*
     * Array of plugin arrays. Required keys are name and slug.
     * If the source is NOT from the .org repo, then source is also required.
     */
    $url = 'https://wp.aqlova.com/pixora/source/';
    $plugins = [
        [
            'name' => esc_html__('Elementor Page Builder', 'pixora'),
            'slug' => 'elementor',
            'required' => true,
        ],
        [
            'name' => esc_html__('Breadcrumb NavXT', 'pixora'),
            'slug' => 'breadcrumb-navxt',
            'required' => false,
        ],
        [
            'name' => esc_html__('WP Classic Editor', 'pixora'),
            'slug' => 'classic-editor',
            'required' => false,
        ],
        [
            'name' => esc_html__('Pixora Core ', 'pixora'),
            'slug' => 'pixora-core',
            'source' => $url . 'pixora-core.zip',
            'required' => true,
            'external_url' => $url . 'pixora-core.zip',
        ],
        [
            'name' => esc_html__('Pure Metafields', 'pixora'),
            'slug' => 'pure-metafields',
            'required' => true,
        ],
        [
            'name' => esc_html__('Contact Form 7', 'pixora'),
            'slug' => 'contact-form-7',
            'required' => false,
        ],
        [
            'name' => esc_html__('One Click Demo Import', 'pixora'),
            'slug' => 'one-click-demo-import',
            'required' => false,
        ],
        [
            'name' => esc_html__('Kirki Customizer Framework', 'pixora'),
            'slug' => 'kirki',
            'required' => true,
        ],
    ];
    $config = [
        'id' => 'pixora', // Unique ID for hashing notices for multiple instances of TGMPA.
        'default_path' => '', // Default absolute path to bundled plugins.
        'menu' => 'tgmpa-install-plugins', // Menu slug.
        'has_notices' => true, // Show admin notices or not.
        'dismissable' => true, // If false, a user cannot dismiss the nag message.
        'dismiss_msg' => '', // If 'dismissable' is false, this message will be output at top of nag.
        'is_automatic' => false, // Automatically activate plugins after installation or not.
        'message' => '', // Message to output right before the plugins table.

        'strings' => [
            'page_title' => esc_html__('Install Required Plugins', 'pixora'),
            'menu_title' => esc_html__('Install Plugins', 'pixora'),
            'installing' => esc_html__('Installing Plugin: %s', 'pixora'),
            'updating' => esc_html__('Updating Plugin: %s', 'pixora'),
            'oops' => esc_html__('Something went wrong with the plugin API.', 'pixora'),
            'notice_can_install_required' => _n_noop(
                'This theme requires the following plugin: %1$s.',
                'This theme requires the following plugins: %1$s.',
                'pixora'
            ),
            'notice_can_install_recommended' => _n_noop(
                'This theme recommends the following plugin: %1$s.',
                'This theme recommends the following plugins: %1$s.',
                'pixora'
            ),
            'notice_ask_to_update' => _n_noop(
                'The following plugin needs to be updated to its latest version to ensure maximum compatibility with this theme: %1$s.',
                'The following plugins need to be updated to their latest version to ensure maximum compatibility with this theme: %1$s.',
                'pixora'
            ),
            'notice_ask_to_update_maybe' => _n_noop(
                'There is an update available for: %1$s.',
                'There are updates available for the following plugins: %1$s.',
                'pixora'
            ),
            'notice_can_activate_required' => _n_noop(
                'The following required plugin is currently inactive: %1$s.',
                'The following required plugins are currently inactive: %1$s.',
                'pixora'
            ),
            'notice_can_activate_recommended' => _n_noop(
                'The following recommended plugin is currently inactive: %1$s.',
                'The following recommended plugins are currently inactive: %1$s.',
                'pixora'
            ),
            'install_link' => _n_noop(
                'Begin installing plugin',
                'Begin installing plugins',
                'pixora'
            ),
            'update_link' => _n_noop(
                'Begin updating plugin',
                'Begin updating plugins',
                'pixora'
            ),
            'activate_link' => _n_noop(
                'Begin activating plugin',
                'Begin activating plugins',
                'pixora'
            ),
            'return' => esc_html__('Return to Required Plugins Installer', 'pixora'),
            'plugin_activated' => esc_html__('Plugin activated successfully.', 'pixora'),
            'activated_successfully' => esc_html__('The following plugin was activated successfully:', 'pixora'),
            'plugin_already_active' => esc_html__('No action taken. Plugin %1$s was already active.', 'pixora'),
            'plugin_needs_higher_version' => esc_html__('Plugin not activated. A higher version of %s is needed for this theme. Please update the plugin.', 'pixora'),
            'complete' => esc_html__('All plugins installed and activated successfully. %1$s', 'pixora'),
            'dismiss' => esc_html__('Dismiss this notice', 'pixora'),
            'notice_cannot_install_activate' => esc_html__('There are one or more required or recommended plugins to install, update or activate.', 'pixora'),
            'contact_admin' => esc_html__('Please contact the administrator of this site for help.', 'pixora'),
            'nag_type' => '',
        ],
    ];
    tgmpa($plugins, $config);
}

add_action('admin_enqueue_scripts', 'pixora_admin_enqueue_scripts');
function pixora_admin_enqueue_scripts()
{
    wp_enqueue_style('pixora-admin-style', get_template_directory_uri() . '/inc/css/admin.css', [], '1.0.0');
}