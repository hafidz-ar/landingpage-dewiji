<?php
/**
 * WhatsApp Integration Helpers for Dewiji Yogyakarta Child Theme
 *
 * @package kadence-child-dewiji
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Generate a dynamic WhatsApp CTA link with predefined international number and message text
 */
function get_dewiji_whatsapp_link( $message, $whatsapp_number = '' ) {
    if ( empty( $whatsapp_number ) ) {
        $settings = get_dewiji_global_settings();
        $whatsapp_number = $settings['whatsapp'];
    }
    
    // Safety check: Clean WhatsApp number to digits only
    $whatsapp_number = preg_replace( '/[^0-9]/', '', $whatsapp_number );
    
    return 'https://wa.me/' . $whatsapp_number . '?text=' . rawurlencode( $message );
}
