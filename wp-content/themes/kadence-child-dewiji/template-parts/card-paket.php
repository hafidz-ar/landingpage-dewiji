<?php
/**
 * Template part for rendering a Paket Wisata card with strict output escaping & CLS optimization
 *
 * @package kadence-child-dewiji
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

$post_id = get_the_ID();
$title = get_the_title();
$durasi = get_field( 'durasi_wisata', $post_id );
$harga_paket = get_field( 'harga_paket', $post_id );
$fasilitas_include = get_field( 'fasilitas_termasuk', $post_id );
$destinasi_wisata = get_field( 'destinasi_terhubung', $post_id );

$thumbnail_id = get_post_thumbnail_id( $post_id );

$wa_msg = "Halo Dewiji Yogyakarta, saya tertarik dengan paket wisata: " . $title . ". Mohon info detail itinerary dan pemesanan.";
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
            <img src="<?php echo esc_url( get_dewiji_fallback_image( 'paket' ) ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" width="400" height="300">
        <?php endif; ?>
        
        <span class="dewiji-card-badge"><?php echo esc_html( $durasi ? $durasi : 'Paket Populer' ); ?></span>
    </div>
    
    <div class="dewiji-card-body">
        <h3 class="dewiji-card-title"><?php echo esc_html( $title ); ?></h3>
        
        <?php if ( $destinasi_wisata ) : ?>
            <div style="font-size: 0.8rem; margin-bottom: 12px; color: var(--color-primary-dark); font-weight: 700;">
                📍 Kunjungan: 
                <?php 
                $dest_names = array();
                foreach ( $destinasi_wisata as $dest ) {
                    $dest_names[] = get_the_title( $dest->ID );
                }
                echo esc_html( implode( ', ', $dest_names ) );
                ?>
            </div>
        <?php endif; ?>
        
        <div class="dewiji-card-meta">
            <?php if ( $fasilitas_include ) : ?>
                <span>✔️ <?php echo esc_html( is_array( $fasilitas_include ) ? implode( ', ', $fasilitas_include ) : $fasilitas_include ); ?></span>
            <?php endif; ?>
        </div>
        
        <div class="dewiji-card-price" style="display: flex; flex-direction: column;">
            <?php if ( intval( $harga_paket ) > 0 ) : ?>
                <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-neutral-600); margin-bottom: 2px;">Mulai dari</span>
            <?php endif; ?>
            <div>
                <?php 
                $formatted_price = dewiji_format_price( $harga_paket, ' / pax', 'Hubungi untuk harga' );
                echo esc_html( $formatted_price ); 
                ?>
            </div>
        </div>
        
        <a href="<?php echo esc_url( $wa_url ); ?>" class="dewiji-card-btn-wa" target="_blank" rel="noopener noreferrer" aria-label="Pesan paket <?php echo esc_attr( $title ); ?> via WhatsApp">
            Pesan Paket Ini
        </a>
    </div>
</div>
