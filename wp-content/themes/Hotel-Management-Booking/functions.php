<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// =============================================
// INCLUDE THEME MODULES
// =============================================
require_once get_template_directory() . '/inc/custom-post-types.php';
require_once get_template_directory() . '/inc/booking-engine.php';

// =============================================
// THEME SETUP
// =============================================
function hotel_adv_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'html5', array(
        'search-form', 'comment-form', 'gallery', 'caption'
    ) );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'hotel-adv' ),
    ) );
}
add_action( 'after_setup_theme', 'hotel_adv_setup' );

// =============================================
// ENQUEUE STYLES & SCRIPTS
// =============================================
function hotel_adv_scripts() {
    // CDN Styles
    wp_enqueue_style( 'bootstrap',    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array(), '5.3.3' );
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1' );
    wp_enqueue_style( 'swiper-css',   'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11.0' );

    // Theme Stylesheets
    wp_enqueue_style( 'hotel-style',      get_template_directory_uri() . '/css/style.css',      array(), '1.0' );
    wp_enqueue_style( 'hotel-responsive', get_template_directory_uri() . '/css/responsive.css', array( 'hotel-style' ), '1.0' );

    // CDN Scripts
    wp_enqueue_script( 'bootstrap-bundle', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), '5.3.3', true );
    wp_enqueue_script( 'swiper-js',        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',                   array(), '11.0',  true );

    // Theme main.js
    wp_enqueue_script( 'hotel-main-js', get_template_directory_uri() . '/js/main.js', array( 'jquery', 'swiper-js' ), '1.0', true );
}
add_action( 'wp_enqueue_scripts', 'hotel_adv_scripts' );