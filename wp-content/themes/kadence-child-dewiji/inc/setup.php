<?php
/**
 * Theme Setup and Settings Post Management for Dewiji Yogyakarta
 *
 * @package kadence-child-dewiji
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Enable post thumbnails support
add_action( 'after_setup_theme', 'dewiji_child_theme_setup' );
function dewiji_child_theme_setup() {
    add_theme_support( 'post-thumbnails' );
}

/**
 * Initialize Single Settings Post on Theme Activation
 */
add_action( 'after_switch_theme', 'dewiji_init_settings_post' );
function dewiji_init_settings_post() {
    $settings_id = get_option( 'dewiji_settings_post_id' );
    
    // Check if post still exists
    if ( ! $settings_id || ! get_post( $settings_id ) ) {
        // Create new post
        $post_id = wp_insert_post( array(
            'post_title'  => 'Pengaturan Global Dewiji',
            'post_status' => 'publish',
            'post_type'   => 'pengaturan_dewiji',
        ) );
        
        if ( ! is_wp_error( $post_id ) ) {
            update_option( 'dewiji_settings_post_id', $post_id );
            
            // Set some initial field fallbacks if ACF is active
            if ( function_exists( 'update_field' ) ) {
                update_field( 'nomor_whatsapp_admin', '6281348680937', $post_id );
                update_field( 'alamat_kantor', 'Yogyakarta, Indonesia', $post_id );
                update_field( 'email_resmi', 'info@dewijiyogyakarta.com', $post_id );
                update_field( 'jumlah_pelanggan_puas', '10.000+', $post_id );
            }
        }
    }
}

/**
 * Manage Admin Menu: Remove "Add New" for pengaturan_dewiji CPT
 */
add_action( 'admin_menu', 'dewiji_restrict_settings_menu' );
function dewiji_restrict_settings_menu() {
    // Hide "Add New" submenu under Pengaturan Dewiji
    remove_submenu_page( 'edit.php?post_type=pengaturan_dewiji', 'post-new.php?post_type=pengaturan_dewiji' );
}

/**
 * Redirect settings list page to the single post edit page in Admin Panel
 */
add_action( 'current_screen', 'dewiji_redirect_settings_list_page' );
function dewiji_redirect_settings_list_page() {
    $screen = get_current_screen();
    if ( $screen && $screen->post_type === 'pengaturan_dewiji' && $screen->base === 'edit' ) {
        $settings_id = get_option( 'dewiji_settings_post_id' );
        if ( $settings_id ) {
            wp_redirect( admin_url( 'post.php?post=' . $settings_id . '&action=edit' ) );
            exit;
        }
    }
}

/**
 * Hide the "Add New" button visually on the edit screen
 */
add_action( 'admin_head', 'dewiji_hide_add_new_button' );
function dewiji_hide_add_new_button() {
    $screen = get_current_screen();
    if ( $screen && $screen->post_type === 'pengaturan_dewiji' ) {
        echo '<style>
            .page-title-action, .row-actions .inline, .row-actions .trash { display: none !important; }
            #favorite-actions { display: none !important; }
        </style>';
    }
}
