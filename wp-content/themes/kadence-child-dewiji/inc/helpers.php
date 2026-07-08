<?php
/**
 * Common Helper Functions for Dewiji Yogyakarta Child Theme
 *
 * @package kadence-child-dewiji
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Format Price with Rupiah currency and custom suffix.
 * Handles empty values dynamically using the custom empty label.
 */
function dewiji_format_price( $price, $suffix = '', $empty_label = 'Hubungi kami' ) {
    if ( empty( $price ) || intval( $price ) === 0 ) {
        return $empty_label;
    }
    return 'Rp ' . number_format( intval( $price ), 0, ',', '.' ) . $suffix;
}

/**
 * Retrieve Global Settings from single CPT pengaturan_dewiji post
 */
function get_dewiji_global_settings() {
    $args = array(
        'post_type'      => 'pengaturan_dewiji',
        'posts_per_page' => 1,
        'post_status'    => 'publish',
    );
    $query = new WP_Query( $args );
    
    // Default fallback values
    $settings = array(
        'whatsapp'        => '6281348680937',
        'address'         => 'Yogyakarta, Indonesia',
        'email'           => 'info@dewijiyogyakarta.com',
        'instagram'       => 'https://instagram.com/dewiji.wisata',
        'tiktok'          => 'https://tiktok.com/@dewiji.wisata',
        'facebook'        => 'https://facebook.com/dewiji.wisata',
        'pelanggan_puas'  => '10.000+',
        'google_maps_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.973479634707!2d110.363383!3d-7.792615!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a578c772c63eb%3A0xc4aa0896bd45cfd3!2sJl.%20Malioboro%2C%20Sosromenduran%2C%20Gedong%20Tengen%2C%20Kota%20Yogyakarta%2C%20Daerah%20Istimewa%20Yogyakarta!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid',
    );

    if ( $query->have_posts() ) {
        $query->the_post();
        $post_id = get_the_ID();
        
        $wa = get_field( 'nomor_whatsapp_admin', $post_id );
        if ( $wa ) $settings['whatsapp'] = preg_replace( '/[^0-9]/', '', $wa );
        
        $addr = get_field( 'alamat_kantor', $post_id );
        if ( $addr ) $settings['address'] = $addr;
        
        $em = get_field( 'email_resmi', $post_id );
        if ( $em ) $settings['email'] = $em;
        
        $ig = get_field( 'instagram_url', $post_id );
        if ( $ig ) $settings['instagram'] = $ig;
        
        $tt = get_field( 'tiktok_url', $post_id );
        if ( $tt ) $settings['tiktok'] = $tt;
        
        $fb = get_field( 'facebook_url', $post_id );
        if ( $fb ) $settings['facebook'] = $fb;

        $pp = get_field( 'jumlah_pelanggan_puas', $post_id );
        if ( $pp ) $settings['pelanggan_puas'] = $pp;

        $gmap = get_field( 'google_maps_iframe_url', $post_id );
        if ( $gmap ) $settings['google_maps_url'] = $gmap;
    }
    wp_reset_postdata();
    return $settings;
}

/**
 * Helper to resolve local fallback images in child theme
 */
function get_dewiji_fallback_image( $type ) {
    $filename = 'default-' . $type . '.webp';
    return get_stylesheet_directory_uri() . '/assets/images/' . $filename;
}
