<?php
/**
 * Flavor Store Theme Functions
 *
 * @package FlavorStore
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'FLAVOR_STORE_VERSION', '1.0.0' );
define( 'FLAVOR_STORE_DIR', get_template_directory() );
define( 'FLAVOR_STORE_URI', get_template_directory_uri() );

/**
 * Theme setup.
 */
function flavor_store_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'woocommerce' );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'flavor-store' ),
        'footer'  => __( 'Footer Menu', 'flavor-store' ),
    ) );
}
add_action( 'after_setup_theme', 'flavor_store_setup' );

/**
 * Enqueue styles and scripts.
 */
function flavor_store_scripts() {
    // Google Fonts
    wp_enqueue_style(
        'flavor-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;500;600;700;800;900&display=swap',
        array(),
        null
    );

    // Font Awesome
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
        array(),
        '6.5.1'
    );

    // AOS (Animate On Scroll)
    wp_enqueue_style(
        'aos-css',
        'https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css',
        array(),
        '2.3.4'
    );

    // Swiper
    wp_enqueue_style(
        'swiper-css',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
        array(),
        '11'
    );

    // Theme main stylesheet
    wp_enqueue_style(
        'flavor-store-main',
        FLAVOR_STORE_URI . '/assets/css/home.css',
        array( 'flavor-google-fonts', 'font-awesome', 'aos-css', 'swiper-css' ),
        FLAVOR_STORE_VERSION
    );

    // AOS JS
    wp_enqueue_script(
        'aos-js',
        'https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js',
        array(),
        '2.3.4',
        true
    );

    // Swiper JS
    wp_enqueue_script(
        'swiper-js',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
        array(),
        '11',
        true
    );

    // Particles.js
    wp_enqueue_script(
        'particles-js',
        'https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js',
        array(),
        '2.0.0',
        true
    );

    // Theme main JS
    wp_enqueue_script(
        'flavor-store-home',
        FLAVOR_STORE_URI . '/assets/js/home.js',
        array( 'aos-js', 'swiper-js', 'particles-js' ),
        FLAVOR_STORE_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'flavor_store_scripts' );

/**
 * Register widget areas.
 */
function flavor_store_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Footer Widget 1', 'flavor-store' ),
        'id'            => 'footer-1',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer Widget 2', 'flavor-store' ),
        'id'            => 'footer-2',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'flavor_store_widgets_init' );

/**
 * Add custom image sizes.
 */
function flavor_store_image_sizes() {
    add_image_size( 'flavor-hero', 1920, 800, true );
    add_image_size( 'flavor-category', 600, 400, true );
    add_image_size( 'flavor-product', 400, 300, true );
}
add_action( 'after_setup_theme', 'flavor_store_image_sizes' );
