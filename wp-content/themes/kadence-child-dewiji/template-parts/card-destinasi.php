<?php
/**
 * Template part for rendering a Destinasi card with strict output escaping & CLS optimization
 *
 * @package kadence-child-dewiji
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

$post_id = get_the_ID();
$title = get_the_title();
$lokasi_label = get_field( 'lokasi_label', $post_id );
$lokasi_link = get_field( 'lokasi_link', $post_id );
$jam_operasional = get_field( 'jam_operasional', $post_id );
$harga_tiket = get_field( 'harga_tiket', $post_id );

$thumbnail_id = get_post_thumbnail_id( $post_id );

$wa_msg = "Halo Dewiji Yogyakarta, saya ingin info lebih lanjut mengenai destinasi wisata: " . $title;
$wa_url = get_dewiji_whatsapp_link( $wa_msg );
?>
<div class="dewiji-card">
    <div class="dewiji-card-img">
        <?php if ( $thumbnail_id ) : ?>
            <?php echo wp_get_attachment_image( $thumbnail_id, 'medium_large', false, array(
                'loading' => 'lazy',
                'alt' => esc_attr( $title ),
                'width' => '400',
                'height' => '300',
            ) ); ?>
        <?php else : ?>
            <img src="<?php echo esc_url( get_dewiji_fallback_image( 'destinasi' ) ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" width="400" height="300">
        <?php endif; ?>
        
        <?php if ( $lokasi_label ) : ?>
            <span class="dewiji-card-badge"><?php echo esc_html( $lokasi_label ); ?></span>
        <?php endif; ?>
    </div>
    
    <div class="dewiji-card-body">
        <h3 class="dewiji-card-title"><?php echo esc_html( $title ); ?></h3>
        
        <div class="dewiji-card-meta">
            <?php if ( $jam_operasional ) : ?>
                <span>🕒 <?php echo esc_html( $jam_operasional ); ?></span>
            <?php endif; ?>
            <?php if ( $lokasi_link ) : ?>
                <span>📍 <a href="<?php echo esc_url( $lokasi_link ); ?>" target="_blank" rel="noopener noreferrer">Buka Maps</a></span>
            <?php endif; ?>
        </div>
        
        <div class="dewiji-card-price">
            <?php 
            $formatted_price = dewiji_format_price( $harga_tiket, '', 'Gratis' );
            echo esc_html( $formatted_price ); 
            ?>
            <?php if ( intval( $harga_tiket ) > 0 ) : ?>
                <span>/ tiket masuk</span>
            <?php endif; ?>
        </div>
        
        <a href="<?php echo esc_url( $wa_url ); ?>" class="dewiji-card-btn-wa" target="_blank" rel="noopener noreferrer" aria-label="Tanyakan detail destinasi <?php echo esc_attr( $title ); ?> via WhatsApp">
            Tanya Detail Destinasi
        </a>
    </div>
</div>
