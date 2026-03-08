<?php 
/*
Plugin Name: Descargar tabla HTML en excel 
Plugin URI: 
Author:Lorena Muñoz
Description: Este plugin nos permite descargar una tabla html con id "usuarios" a xls por medio de un boton que tenga un id "descargar_datostable"
Version: 1.0.0
Author URI: http://lorenaworld.com
*/
if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! defined( 'descargar_tabla_excel_PATH') ){
	define( 'descargar_tabla_excel_PATH', str_replace( '\\', '/', dirname( __FILE__ ) ) );
}
if ( ! defined( 'descargar_tabla_excel_URL' ) ){
	define( 'descargar_tabla_excel_URL', str_replace( str_replace( '\\', '/', WP_CONTENT_DIR ), str_replace( '\\', '/', WP_CONTENT_URL ), descargar_tabla_excel_PATH ) );
}
class descargar_tabla_excel
{
	public $version = "1.0";
	public $activated = "0";

	function __construct(){  		
		add_action('plugins_loaded', array( $this, 'load_text_domain' ));		
		add_action('wp_enqueue_scripts', array($this, 'enqueue_descargar_tabla_excel_scripts'));
	}
	
 	
	
	/* load text domain */
	function load_text_domain(){
		load_plugin_textdomain( 'descargar_tabla_excel', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );	
	}
	

	
	
	function enqueue_descargar_tabla_excel_scripts()
	{
		
		
		wp_enqueue_script('jquery');
		
		wp_enqueue_script('xlsx2', trailingslashit( descargar_tabla_excel_URL ) . 'js/xlsx.full.min.js', array('jquery'), "1.0.1");
		
		wp_enqueue_script('FileSaver2', trailingslashit( descargar_tabla_excel_URL ) . 'js/FileSaver.min.js', array('jquery'), "1.0.1");

		wp_enqueue_script('ez_descargar_tabla_excel', trailingslashit( descargar_tabla_excel_URL ) . 'js/descargar.js', array('jquery','xlsx2', 'FileSaver2'), "1.2.4");

		wp_localize_script( 'ez_descargar_tabla_excel', 'ajax_varexcel',
            array( 'ajax_url' => admin_url( 'admin-ajax.php' )));
		

	}

}
$descargar_tabla_excel = new descargar_tabla_excel();