<?php
/**
 * Template part for rendering a Testimoni card with strict output escaping & CLS optimization
 *
 * @package kadence-child-dewiji
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

$post_id = get_the_ID();
$title = get_the_title();
$rating = get_field( 'rating_bintang', $post_id );
$ulasan = get_field( 'ulasan_lengkap', $post_id );

$thumbnail_id = get_post_thumbnail_id( $post_id );

$stars = str_repeat( '★', intval( $rating ? $rating : 5 ) ) . str_repeat( '☆', 5 - intval( $rating ? $rating : 5 ) );
?>
<div class="dewiji-card hover-scale" style="background:#fff; padding: 25px;">
    <div style="display:flex; align-items:center; gap: 15px; margin-bottom: 15px;">
        <?php if ( $thumbnail_id ) : ?>
            <?php echo wp_get_attachment_image( $thumbnail_id, 'thumbnail', false, array(
                'style' => 'width: 50px; height: 50px; border-radius: 50%; object-fit: cover;',
                'loading' => 'lazy',
                'alt' => esc_attr( $title ),
                'width' => '50',
                'height' => '50',
            ) ); ?>
        <?php else : ?>
            <img src="<?php echo esc_url( get_dewiji_fallback_image( 'testimoni' ) ); ?>" alt="<?php echo esc_attr( $title ); ?>" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;" loading="lazy" width="50" height="50">
        <?php endif; ?>
        
        <div>
            <h4 style="margin:0; font-size:1.1rem; font-weight:700; color:var(--dewiji-primary);"><?php echo esc_html( $title ); ?></h4>
            <span style="color: var(--dewiji-secondary); font-size: 1.1rem; letter-spacing: 2px;" aria-label="<?php echo esc_attr($rating); ?> Bintang"><?php echo esc_html( $stars ); ?></span>
        </div>
    </div>
    
    <p style="font-size: 0.98rem; line-height: 1.6; color: var(--dewiji-text); margin: 0; font-style: italic;">
        "<?php echo esc_html( $ulasan ? $ulasan : get_the_excerpt() ); ?>"
    </p>
</div>
