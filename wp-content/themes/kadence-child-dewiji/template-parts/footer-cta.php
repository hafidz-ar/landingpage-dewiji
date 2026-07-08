<?php
/**
 * Template part for rendering the large Footer CTA section with strict output escaping & A11y focus outlines
 *
 * @package kadence-child-dewiji
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

$settings = get_dewiji_global_settings();
$wa_msg = "Halo Dewiji Yogyakarta, saya siap berkonsultasi untuk rencana liburan saya ke Jogja.";
$wa_url = get_dewiji_whatsapp_link( $wa_msg, $settings['whatsapp'] );
?>
<div class="dewiji-footer-cta-wrapper" style="background: var(--gradient-brand); padding: 80px 20px; text-align: center; color: #fff; border-radius: 20px; margin: 60px 0; position: relative; overflow: hidden; box-shadow: var(--shadow-lg);">
    <div style="position: absolute; top: -50px; left: -50px; width: 150px; height: 150px; border-radius: 50%; background: rgba(0, 184, 148, 0.08); pointer-events: none;"></div>
    <div style="position: absolute; bottom: -80px; right: -80px; width: 250px; height: 250px; border-radius: 50%; background: rgba(0, 184, 148, 0.05); pointer-events: none;"></div>
    
    <div style="max-width: 700px; margin: 0 auto; position: relative; z-index: 2;">
        <h2 style="font-size: 2.5rem; font-weight: 800; color: #fff; margin-bottom: 20px; font-family: 'Poppins', 'Inter', sans-serif;">Siap Liburan Seru ke Yogyakarta?</h2>
        <p style="font-size: 1.25rem; color: #E2E8F0; margin-bottom: 40px; font-weight: 500; line-height: 1.6;">Rencanakan perjalanan impian Anda bersama Dewiji Yogyakarta. Konsultasikan rute, armada, dan jadwal liburan Anda secara gratis!</p>
        
        <div style="display: inline-flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
            <a href="<?php echo esc_url( $wa_url ); ?>" class="dewiji-card-btn" style="width: auto; background: var(--color-success); border-color: var(--color-success); padding: 16px 32px; border-radius: 50px; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 10px 20px rgba(37, 211, 102, 0.3);" target="_blank" rel="noopener noreferrer">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px; fill: currentColor;">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.023-5.101-2.885-6.965C16.29 1.978 13.82 1.95 11.996 1.95c-5.438 0-9.866 4.372-9.87 9.802 0 1.688.451 3.336 1.307 4.792L2.49 20.343l3.967-1.037l.19.148zm10.74-5.328c-.287-.144-1.702-.84-1.967-.936-.264-.096-.456-.144-.648.144-.19.288-.74.936-.907 1.127-.168.19-.336.216-.624.072-1.353-.678-2.24-1.119-3.136-2.656-.23-.396.23-.367.659-1.222.072-.145.037-.272-.018-.38-.056-.109-.456-1.1-.624-1.508-.164-.396-.345-.342-.472-.348-.122-.006-.264-.008-.408-.008-.144 0-.377.054-.575.272-.198.217-.754.737-.754 1.796 0 1.06.772 2.083.88 2.228.108.145 1.52 2.32 3.68 3.25 1.258.541 1.782.502 2.428.406.671-.1 1.703-.696 1.943-1.37.24-.674.24-1.252.168-1.37-.072-.12-.264-.192-.552-.336z"/>
                </svg>
                <span>Hubungi Kami Sekarang</span>
            </a>
            
            <a href="#paket" class="dewiji-card-btn" style="width: auto; padding: 16px 32px; border-radius: 50px; font-weight: 700; border: 2px solid var(--color-accent); background: var(--color-accent); color: var(--color-neutral-900) !important; transition: var(--transition-base); box-shadow: 0 10px 20px rgba(253, 203, 110, 0.15);">
                Lihat Pilihan Paket
            </a>
        </div>
    </div>
</div>
