<?php



if ( !defined( 'WP_DEBUG' ) ) {

	die( 'Direct access forbidden.' );

}



add_action( 'wp_enqueue_scripts', 'pixora_child_enqueue_styles', 99 );



function pixora_child_enqueue_styles() {

   wp_enqueue_style( 'parent-style', get_stylesheet_directory_uri() . '/style.css' );
    wp_enqueue_script(
        'pixora-child-scroll-fixes',
        get_stylesheet_directory_uri() . '/js/scroll-fixes.js',
        ['jquery'],
        wp_get_theme()->get('Version'),
        true 
    );

}