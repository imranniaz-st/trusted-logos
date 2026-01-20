<?php
/**
 * Plugin Name: Trusted Logos Section
 * Description: Elementor-ready Trusted Logos section with marquee effect.
 * Version: 1.0
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Load Elementor widget
function tl_register_trusted_logos_widget( $widgets_manager ) {
    require_once( __DIR__ . '/widgets/trusted-logos-widget.php' );
    $widgets_manager->register( new \Trusted_Logos_Widget() );
}
add_action( 'elementor/widgets/register', 'tl_register_trusted_logos_widget' );

// Enqueue CSS and JS
function tl_enqueue_scripts() {
    wp_enqueue_style( 'trusted-logos-css', plugin_dir_url( __FILE__ ) . 'assets/css/trusted-logos.css' );
    wp_enqueue_script( 'trusted-logos-js', plugin_dir_url( __FILE__ ) . 'assets/js/trusted-logos.js', array('jquery'), false, true );
}
add_action( 'wp_enqueue_scripts', 'tl_enqueue_scripts' );
