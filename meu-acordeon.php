<?php
/**
 * Plugin Name: Meu Acordeon Elementor
 * Description: Widget de carrossel estilo acordeon personalizado para Elementor.
 * Version: 1.0
 * Author: Devequi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Sai se acessado diretamente
}

// Função para carregar o widget apenas se o Elementor estiver ativo
function register_meu_acordeon_widget( $widgets_manager ) {
	require_once( __DIR__ . '/widget.php' );
	$widgets_manager->register( new \Elementor_Meu_Acordeon_Widget() );
}
add_action( 'elementor/widgets/register', 'register_meu_acordeon_widget' );

// Enfileirar CSS e JS
function register_meu_acordeon_assets() {
	wp_register_style( 'meu-acordeon-css', plugins_url( 'style.css', __FILE__ ) );
	wp_register_script( 'meu-acordeon-js', plugins_url( 'script.js', __FILE__ ), [ 'jquery' ], '1.0', true );
}
add_action( 'wp_enqueue_scripts', 'register_meu_acordeon_assets' );