<?php
// Add WooCommerce support
add_action('after_setup_theme', function () {
    add_theme_support('woocommerce');
});

// Enqueue styles
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('shopco-style', get_stylesheet_uri());
    wp_enqueue_style('satoshi', 'https://api.fontshare.com/v2/css?f[]=satoshi@900,700,500,300,400&display=swap');
    wp_enqueue_style('archivo', 'https://fonts.googleapis.com/css2?family=Archivo+Black&display=swap');
});
