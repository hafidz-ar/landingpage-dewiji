<?php
/**
 * Register and Enqueue Scripts/Stylesheets for Dewiji Child Theme
 *
 * @package kadence-child-dewiji
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

add_action( 'wp_enqueue_scripts', 'dewiji_enqueue_child_theme_styles', 15 );
function dewiji_enqueue_child_theme_styles() {
    // Parent theme main style
    wp_enqueue_style( 'kadence-parent-style', get_template_directory_uri() . '/style.css' );
    
    // Child theme main style
    wp_enqueue_style( 'kadence-child-style', get_stylesheet_uri(), array( 'kadence-parent-style' ), '1.0.0' );

    // Child theme components style with filemtime versioning for Cache Busting
    $css_file = get_stylesheet_directory() . '/assets/css/dewiji-components.css';
    if ( file_exists( $css_file ) ) {
        $version = filemtime( $css_file );
        wp_enqueue_style( 
            'dewiji-components', 
            get_stylesheet_directory_uri() . '/assets/css/dewiji-components.css', 
            array( 'kadence-child-style' ), 
            $version 
        );
    }
}

// Scroll Reveal Animation (Lightweight, no library)
add_action( 'wp_footer', 'dewiji_scroll_reveal_script' );
function dewiji_scroll_reveal_script() {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var revealElements = document.querySelectorAll('.dewiji-keunggulan-item, .dewiji-card, .trust-item, .dewiji-alur-step, .dewiji-faq-item, .testimoni-card');
        revealElements.forEach(function(el) {
            el.classList.add('reveal');
        });
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
        revealElements.forEach(function(el) {
            observer.observe(el);
        });
    });
    </script>
    <?php
}

