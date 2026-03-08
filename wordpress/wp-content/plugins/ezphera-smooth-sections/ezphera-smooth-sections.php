<?php
/**
 * Plugin Name: Ezphera Smooth Sections
 * Description: Scroll suave con snap elegante para secciones.
 * Version: 1.0.0
 * Author: Lorena Muñoz
 */

if (!defined('ABSPATH')) exit;

function ezphera_enqueue_smooth_scroll() {

  $css_path = plugin_dir_path(__FILE__) . 'smooth-sections.css';
  $js_path  = plugin_dir_path(__FILE__) . 'smooth-sections.js';

  wp_enqueue_style(
    'ezphera-smooth-sections-style',
    plugin_dir_url(__FILE__) . 'smooth-sections.css',
    [],
    filemtime($css_path)
  );

  wp_enqueue_script(
    'ezphera-smooth-sections',
    plugin_dir_url(__FILE__) . 'smooth-sections.js',
    [],
    filemtime($js_path), 
    true
  );
}

add_action('wp_enqueue_scripts', 'ezphera_enqueue_smooth_scroll');
