<?php
/**
 * Template part for rendering a Mobil card with strict output escaping & CLS optimization
 *
 * @package kadence-child-dewiji
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

$post_id = get_the_ID();
$title = get_the_title();
$kapasitas = get_field( 'kapasitas_penumpang', $post_id );
$transmisi = get_field( 'transmisi', $post_id );
$fasilitas = get_field( 'fasilitas_layanan', $post_id );
$harga_12j = get_field( 'harga_12_jam', $post_id );
$harga_full = get_field( 'harga_full_day', $post_id );

$thumbnail_id = get_post_thumbnail_id( $post_id );

$wa_msg = "Halo Dewiji Yogyakarta, saya ingin menyewa mobil: " . $title . ". Mohon info ketersediaan dan detail tarif.";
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
            <img src="<?php echo esc_url( get_dewiji_fallback_image( 'mobil' ) ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" width="400" height="300">
        <?php endif; ?>
        
        <span class="dewiji-card-badge"><?php echo esc_html( $transmisi ? $transmisi : 'All-In' ); ?></span>
    </div>
    
    <div class="dewiji-card-body">
        <h3 class="dewiji-card-title"><?php echo esc_html( $title ); ?></h3>
        
        <div class="dewiji-card-meta">
            <?php if ( $kapasitas ) : ?>
                <span>👥 <?php echo esc_html( $kapasitas ); ?> Penumpang</span>
            <?php endif; ?>
            <?php if ( $fasilitas ) : ?>
                <span>✨ <?php echo esc_html( is_array( $fasilitas ) ? implode( ', ', $fasilitas ) : $fasilitas ); ?></span>
            <?php endif; ?>
        </div>
        
        <div class="dewiji-card-price">
            <?php 
            $formatted_12j = dewiji_format_price( $harga_12j, ' / 12 Jam', 'Hubungi untuk harga' );
            echo esc_html( $formatted_12j ); 
            ?>
            <?php if ( $harga_full ) : ?>
                <div style="font-size: 0.95rem; font-weight: 700; margin-top: 5px; color: var(--color-primary-dark);">
                    <?php 
                    $formatted_full = dewiji_format_price( $harga_full, ' / Full Day', 'Hubungi untuk harga' );
                    echo esc_html( $formatted_full ); 
                    ?>
                </div>
            <?php endif; ?>
        </div>
        
        <a href="<?php echo esc_url( $wa_url ); ?>" class="dewiji-card-btn-wa" target="_blank" rel="noopener noreferrer" aria-label="Sewa armada <?php echo esc_attr( $title ); ?> via WhatsApp">
            Sewa Armada Ini
        </a>
    </div>
</div>
