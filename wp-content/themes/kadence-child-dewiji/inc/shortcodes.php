<?php
/**
 * Register Gutenberg Shortcodes for Dewiji Yogyakarta Child Theme
 * Implements strict sanitization, dynamic fallback content, and performance optimizations.
 *
 * @package kadence-child-dewiji
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * 1. Shortcode: Floating WhatsApp Button
 * [dewiji_whatsapp_float]
 */
add_shortcode( 'dewiji_whatsapp_float', 'dewiji_whatsapp_float_shortcode' );
function dewiji_whatsapp_float_shortcode() {
    $settings = get_dewiji_global_settings();
    $message = "Halo Dewiji Yogyakarta, saya ingin bertanya tentang paket wisata dan sewa mobil.";
    $wa_url = get_dewiji_whatsapp_link( $message, $settings['whatsapp'] );
    
    ob_start();
    ?>
    <a href="<?php echo esc_url( $wa_url ); ?>" class="btn-whatsapp-float" target="_blank" rel="noopener noreferrer" aria-label="Hubungi Dewiji Yogyakarta via WhatsApp">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.023-5.101-2.885-6.965C16.29 1.978 13.82 1.95 11.996 1.95c-5.438 0-9.866 4.372-9.87 9.802 0 1.688.451 3.336 1.307 4.792L2.49 20.343l3.967-1.037l.19.148zm10.74-5.328c-.287-.144-1.702-.84-1.967-.936-.264-.096-.456-.144-.648.144-.19.288-.74.936-.907 1.127-.168.19-.336.216-.624.072-1.353-.678-2.24-1.119-3.136-2.656-.23-.396.23-.367.659-1.222.072-.145.037-.272-.018-.38-.056-.109-.456-1.1-.624-1.508-.164-.396-.345-.342-.472-.348-.122-.006-.264-.008-.408-.008-.144 0-.377.054-.575.272-.198.217-.754.737-.754 1.796 0 1.06.772 2.083.88 2.228.108.145 1.52 2.32 3.68 3.25 1.258.541 1.782.502 2.428.406.671-.1 1.703-.696 1.943-1.37.24-.674.24-1.252.168-1.37-.072-.12-.264-.192-.552-.336z"/>
        </svg>
        <span>Tanya Admin</span>
    </a>
    <?php
    return ob_get_clean();
}

/**
 * 2. Shortcode: Dynamic Trust Bar with Empty Count Fallbacks
 * [dewiji_trust_bar]
 */
add_shortcode( 'dewiji_trust_bar', 'dewiji_trust_bar_shortcode' );
function dewiji_trust_bar_shortcode() {
    $count_destinasi = intval( wp_count_posts( 'destinasi' )->publish );
    $count_mobil     = intval( wp_count_posts( 'mobil' )->publish );
    $count_paket     = intval( wp_count_posts( 'paket' )->publish );
    
    if ( $count_destinasi > 0 ) {
        $dest_num = $count_destinasi . '+';
        $dest_lbl = 'Destinasi Pilihan';
    } else {
        $dest_num = '—';
        $dest_lbl = 'Destinasi Pilihan';
    }

    if ( $count_mobil > 0 ) {
        $mob_num = $count_mobil . '+';
        $mob_lbl = 'Armada Mobil Prima';
    } else {
        $mob_num = '—';
        $mob_lbl = 'Armada dalam Persiapan';
    }

    if ( $count_paket > 0 ) {
        $pak_num = $count_paket . '+';
        $pak_lbl = 'Paket Tour Yogyakarta';
    } else {
        $pak_num = '—';
        $pak_lbl = 'Paket Segera Hadir';
    }

    $settings = get_dewiji_global_settings();
    $satisfied_num = esc_html( $settings['pelanggan_puas'] );

    ob_start();
    ?>
    <div class="trust-bar">
        <div class="trust-bar-grid">
            <div class="trust-item hover-scale">
                <h3><?php echo esc_html( $dest_num ); ?></h3>
                <p><?php echo esc_html( $dest_lbl ); ?></p>
            </div>
            <div class="trust-item hover-scale">
                <h3><?php echo esc_html( $mob_num ); ?></h3>
                <p><?php echo esc_html( $mob_lbl ); ?></p>
            </div>
            <div class="trust-item hover-scale">
                <h3><?php echo esc_html( $pak_num ); ?></h3>
                <p><?php echo esc_html( $pak_lbl ); ?></p>
            </div>
            <div class="trust-item hover-scale">
                <h3><?php echo esc_html( $satisfied_num ); ?></h3>
                <p>Pelanggan Puas</p>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * 3. Shortcode: Destinasi Grid
 * [dewiji_destinasi_grid limit="3"]
 */
add_shortcode( 'dewiji_destinasi_grid', 'dewiji_destinasi_grid_shortcode' );
function dewiji_destinasi_grid_shortcode( $atts ) {
    $a = shortcode_atts( array(
        'limit' => 3,
    ), $atts );

    $args = array(
        'post_type'      => 'destinasi',
        'posts_per_page' => intval( $a['limit'] ),
        'post_status'    => 'publish',
    );
    $query = new WP_Query( $args );
    
    if ( ! $query->have_posts() ) {
        $wa_url = get_dewiji_whatsapp_link( "Halo Dewiji Yogyakarta, saya ingin bertanya mengenai ketersediaan destinasi wisata Jogja pilihan." );
        ob_start();
        ?>
        <div class="dewiji-empty-state">
            <h4>Destinasi Pilihan Sedang Diperbarui</h4>
            <p>Daftar objek wisata terbaik kami sedang disiapkan. Silakan hubungi admin via WhatsApp untuk rekomendasi objek wisata terbaik.</p>
            <a href="<?php echo esc_url($wa_url); ?>" class="dewiji-card-btn" target="_blank" rel="noopener noreferrer">Hubungi via WhatsApp</a>
        </div>
        <?php
        return ob_get_clean();
    }

    ob_start();
    echo '<div class="dewiji-card-grid">';
    while ( $query->have_posts() ) {
        $query->the_post();
        include get_stylesheet_directory() . '/template-parts/card-destinasi.php';
    }
    echo '</div>';
    wp_reset_postdata();
    return ob_get_clean();
}

/**
 * 4. Shortcode: Mobil Grid
 * [dewiji_mobil_grid limit="3"]
 */
add_shortcode( 'dewiji_mobil_grid', 'dewiji_mobil_grid_shortcode' );
function dewiji_mobil_grid_shortcode( $atts ) {
    $a = shortcode_atts( array(
        'limit' => 3,
    ), $atts );

    $args = array(
        'post_type'      => 'mobil',
        'posts_per_page' => intval( $a['limit'] ),
        'post_status'    => 'publish',
    );
    $query = new WP_Query( $args );

    if ( ! $query->have_posts() ) {
        $wa_url = get_dewiji_whatsapp_link( "Halo Dewiji Yogyakarta, saya ingin sewa mobil. Mohon info ketersediaan armada mobil rental Jogja." );
        ob_start();
        ?>
        <div class="dewiji-empty-state">
            <h4>Armada Sewa Mobil Sedang Disiapkan</h4>
            <p>Pilihan armada rental mobil premium kami sedang diperbarui. Silakan hubungi admin via WhatsApp untuk melakukan pemesanan langsung.</p>
            <a href="<?php echo esc_url($wa_url); ?>" class="dewiji-card-btn" target="_blank" rel="noopener noreferrer">Hubungi via WhatsApp</a>
        </div>
        <?php
        return ob_get_clean();
    }

    ob_start();
    echo '<div class="dewiji-card-grid">';
    while ( $query->have_posts() ) {
        $query->the_post();
        include get_stylesheet_directory() . '/template-parts/card-mobil.php';
    }
    echo '</div>';
    wp_reset_postdata();
    return ob_get_clean();
}

/**
 * 5. Shortcode: Paket Wisata Grid
 * [dewiji_paket_grid limit="6"]
 */
add_shortcode( 'dewiji_paket_grid', 'dewiji_paket_grid_shortcode' );
function dewiji_paket_grid_shortcode( $atts ) {
    $a = shortcode_atts( array(
        'limit' => 6,
    ), $atts );

    $args = array(
        'post_type'      => 'paket',
        'posts_per_page' => intval( $a['limit'] ),
        'post_status'    => 'publish',
    );
    $query = new WP_Query( $args );

    if ( ! $query->have_posts() ) {
        $wa_url = get_dewiji_whatsapp_link( "Halo Dewiji Yogyakarta, saya tertarik berkonsultasi mengenai paket wisata kustom liburan Jogja." );
        ob_start();
        ?>
        <div class="dewiji-empty-state">
            <h4>Paket Wisata Sedang Diperbarui</h4>
            <p>Layanan paket wisata terbaik sedang kami perbarui. Silakan hubungi admin kami untuk berkonsultasi mengenai itinerary rute Jogja kustom impian Anda secara gratis.</p>
            <a href="<?php echo esc_url($wa_url); ?>" class="dewiji-card-btn" target="_blank" rel="noopener noreferrer">Konsultasi Rute via WhatsApp</a>
        </div>
        <?php
        return ob_get_clean();
    }

    ob_start();
    echo '<div class="dewiji-card-grid">';
    while ( $query->have_posts() ) {
        $query->the_post();
        include get_stylesheet_directory() . '/template-parts/card-paket.php';
    }
    echo '</div>';
    wp_reset_postdata();
    return ob_get_clean();
}

/**
 * 6. Shortcode: FAQ Accordion (details & summary, no JS)
 * [dewiji_faq_accordion]
 */
add_shortcode( 'dewiji_faq_accordion', 'dewiji_faq_accordion_shortcode' );
function dewiji_faq_accordion_shortcode() {
    $args = array(
        'post_type'      => 'faq',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    );
    $query = new WP_Query( $args );

    if ( ! $query->have_posts() ) {
        return '<p style="text-align: center; color: var(--dewiji-text-muted);">Tanya jawab FAQ akan segera hadir.</p>';
    }

    ob_start();
    echo '<div class="dewiji-faq-container">';
    while ( $query->have_posts() ) {
        $query->the_post();
        $post_id = get_the_ID();
        $jawaban = get_field( 'jawaban_faq', $post_id );
        ?>
        <details class="dewiji-faq-item">
            <summary class="dewiji-faq-question">
                <span><?php echo esc_html( get_the_title() ); ?></span>
                <span class="faq-icon" style="font-size: 1.5rem;">+</span>
            </summary>
            <div class="dewiji-faq-answer">
                <?php echo wp_kses_post( $jawaban ? $jawaban : get_the_content() ); ?>
            </div>
        </details>
        <?php
    }
    echo '</div>';
    wp_reset_postdata();
    return ob_get_clean();
}

/**
 * 7. Shortcode: Testimonials Grid
 * [dewiji_testimoni_grid limit="3"]
 */
add_shortcode( 'dewiji_testimoni_grid', 'dewiji_testimoni_grid_shortcode' );
function dewiji_testimoni_grid_shortcode( $atts ) {
    $a = shortcode_atts( array(
        'limit' => 3,
    ), $atts );

    $args = array(
        'post_type'      => 'testimoni',
        'posts_per_page' => intval( $a['limit'] ),
        'post_status'    => 'publish',
    );
    $query = new WP_Query( $args );

    if ( ! $query->have_posts() ) {
        return '<p style="text-align: center; color: var(--dewiji-text-muted);">Belum ada ulasan testimoni saat ini.</p>';
    }

    ob_start();
    echo '<div class="dewiji-card-grid">';
    while ( $query->have_posts() ) {
        $query->the_post();
        include get_stylesheet_directory() . '/template-parts/card-testimoni.php';
    }
    echo '</div>';
    wp_reset_postdata();
    return ob_get_clean();
}

/**
 * 8. Shortcode: Dynamic CPT-based Photo Gallery
 * [dewiji_gallery]
 */
add_shortcode( 'dewiji_gallery', 'dewiji_gallery_shortcode' );
function dewiji_gallery_shortcode() {
    $args = array(
        'post_type'      => 'galeri',
        'posts_per_page' => 8,
        'post_status'    => 'publish',
    );
    $query = new WP_Query( $args );
    
    ob_start();
    echo '<div class="dewiji-gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin: 30px 0;">';
    
    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $post_id = get_the_ID();
            $title = get_the_title();
            
            echo '<div class="dewiji-gallery-item" style="height: 250px; overflow: hidden; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); position: relative;">';
            if ( has_post_thumbnail( $post_id ) ) {
                echo wp_get_attachment_image( get_post_thumbnail_id( $post_id ), 'medium_large', false, array(
                    'style' => 'width: 100%; height: 100%; object-fit: cover;',
                    'loading' => 'lazy',
                    'alt' => esc_attr( $title )
                ) );
            } else {
                $fallback = esc_url( get_dewiji_fallback_image( 'galeri' ) );
                echo '<img src="' . $fallback . '" style="width:100%; height:100%; object-fit:cover;" loading="lazy" alt="' . esc_attr($title) . '" width="400" height="300">';
            }
            echo '</div>';
        }
    } else {
        // Fallback images in gallery (customer moments)
        $placeholders = array(
            'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1590001155093-a3c66ab0c3ff?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=600&q=80'
        );
        foreach ( $placeholders as $i => $url ) {
            echo '<div class="dewiji-gallery-item" style="height: 250px; overflow: hidden; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">';
            echo '<img src="' . esc_url($url) . '" alt="Customer Moment ' . ($i+1) . '" style="width: 100%; height: 100%; object-fit: cover;" loading="lazy" width="400" height="300">';
            echo '</div>';
        }
    }
    
    echo '</div>';
    wp_reset_postdata();
    return ob_get_clean();
}

/**
 * 9. Shortcode: Instagram Section (Aesthetic static grid)
 * [dewiji_instagram_feed]
 */
add_shortcode( 'dewiji_instagram_feed', 'dewiji_instagram_feed_shortcode' );
function dewiji_instagram_feed_shortcode() {
    $settings = get_dewiji_global_settings();
    $instagram_url = esc_url( $settings['instagram'] );
    
    ob_start();
    ?>
    <div class="dewiji-instagram-section" style="margin: 40px 0; text-align: center;">
        <div class="dewiji-instagram-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 15px; margin-bottom: 25px;">
            <?php
            // Static grid of promotional travel photos (distinct from customer photos)
            $imgs = array(
                'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=300&q=80',
                'https://images.unsplash.com/photo-1584810359583-96fc3448beaa?auto=format&fit=crop&w=300&q=80',
                'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=300&q=80',
                'https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?auto=format&fit=crop&w=300&q=80',
                'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=300&q=80',
                'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=300&q=80',
            );
            foreach ( $imgs as $i => $url ) :
            ?>
                <div class="dewiji-ig-item" style="height: 160px; overflow: hidden; border-radius: 8px;">
                    <a href="<?php echo $instagram_url; ?>" target="_blank" rel="noopener noreferrer" aria-label="Lihat foto instagram Dewiji">
                        <img src="<?php echo esc_url($url); ?>" alt="Instagram Photo <?php echo ($i+1); ?>" style="width: 100%; height: 100%; object-fit: cover;" loading="lazy" width="300" height="300">
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <a href="<?php echo $instagram_url; ?>" class="dewiji-card-btn" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 8px; width: auto; padding: 12px 25px; border-radius: 8px; font-weight: 700;">
            📸 Ikuti Instagram @dewiji.wisata
        </a>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * 10. Shortcode: Google Maps Embed (Lazy Loaded with Whitelist Host Validation & split info columns)
 * [dewiji_google_maps]
 */
add_shortcode( 'dewiji_google_maps', 'dewiji_google_maps_shortcode' );
function dewiji_google_maps_shortcode() {
    $settings = get_dewiji_global_settings();
    $map_url = $settings['google_maps_url'];
    
    // Whitelist Host Validation using wp_parse_url
    $map_host = wp_parse_url( $map_url, PHP_URL_HOST );
    $allowed_hosts = array(
        'www.google.com',
        'google.com',
        'maps.google.com',
        'www.googleusercontent.com',
        'googleusercontent.com',
    );
    
    $is_valid_map_url = $map_url && in_array( $map_host, $allowed_hosts, true );
    
    ob_start();
    ?>
    <div class="dewiji-maps-section" style="max-width: 1100px; margin: 30px auto; padding: 0 20px;">
        <div class="dewiji-maps-columns" style="display: flex; flex-wrap: wrap; gap: 30px; align-items: stretch;">
            
            <!-- Column 1: Contact Details -->
            <div class="dewiji-maps-info-card" style="flex: 1 1 350px; background: #fff; border-radius: 16px; border: 1px solid rgba(226, 232, 240, 0.8); padding: 30px; box-shadow: 0 4px 10px rgba(0,0,0,0.02); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <h3 style="margin-top: 0; margin-bottom: 20px; font-size: 1.4rem; color: var(--dewiji-primary); font-weight: 800;">Detail Kantor</h3>
                    <p style="font-size: 0.95rem; line-height: 1.6; color: var(--dewiji-text); margin-bottom: 15px;">
                        <strong>📍 Alamat:</strong><br>
                        <?php echo esc_html( $settings['address'] ); ?>
                    </p>
                    <p style="font-size: 0.95rem; color: var(--dewiji-text); margin-bottom: 15px;">
                        <strong>✉️ Email:</strong><br>
                        <a href="mailto:<?php echo esc_attr( $settings['email'] ); ?>" style="color: var(--dewiji-accent); font-weight: 600; text-decoration: none;"><?php echo esc_html( $settings['email'] ); ?></a>
                    </p>
                    <p style="font-size: 0.95rem; color: var(--dewiji-text); margin-bottom: 20px;">
                        <strong>🕒 Jam Layanan:</strong><br>
                        08:00 - 21:00 WIB (Setiap Hari)
                    </p>
                </div>
                
                <a href="<?php echo esc_url( get_dewiji_whatsapp_link("Halo Dewiji Yogyakarta, saya ingin berkonsultasi mengenai rute wisata.") ); ?>" class="dewiji-card-btn" target="_blank" rel="noopener noreferrer" style="width: 100%; border-radius: 8px; padding: 12px; font-weight: 700;">
                    Hubungi via WhatsApp
                </a>
            </div>
            
            <!-- Column 2: Embed Maps (Only renders if host is validated, else hides and lets Column 1 take full-width) -->
            <?php if ( $is_valid_map_url ) : ?>
                <div class="dewiji-maps-iframe-wrapper" style="flex: 1.5 1 500px; border-radius: 16px; overflow: hidden; border: 1px solid rgba(226, 232, 240, 0.8); height: 380px; box-shadow: 0 4px 10px rgba(0,0,0,0.02);">
                    <iframe src="<?php echo esc_url( $map_url ); ?>" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            <?php endif; ?>
            
        </div>
    </div>
    
    <!-- CSS fallback injector if no valid maps exists to set flex-basis of Col 1 to 100% -->
    <?php if ( ! $is_valid_map_url ) : ?>
        <style>
            .dewiji-maps-info-card { flex: 1 1 100% !important; max-width: 100% !important; }
        </style>
    <?php endif; ?>
    <?php
    return ob_get_clean();
}

/**
 * 11. Shortcode: Footer CTA Section
 * [dewiji_footer_cta]
 */
add_shortcode( 'dewiji_footer_cta', 'dewiji_footer_cta_shortcode' );
function dewiji_footer_cta_shortcode() {
    ob_start();
    include get_stylesheet_directory() . '/template-parts/footer-cta.php';
    return ob_get_clean();
}

/**
 * 12. Shortcode: Keunggulan Layanan (Why Choose Us)
 * [dewiji_keunggulan]
 */
add_shortcode( 'dewiji_keunggulan', 'dewiji_keunggulan_shortcode' );
function dewiji_keunggulan_shortcode() {
    ob_start();
    ?>
    <div class="dewiji-keunggulan-section">
        <div class="dewiji-keunggulan-item hover-scale">
            <div class="dewiji-keunggulan-icon">💰</div>
            <h3><?php echo esc_html( 'Harga Transparan' ); ?></h3>
            <p><?php echo esc_html( 'Tidak ada biaya tersembunyi. Semua tarif tertera jelas sejak awal, tanpa tambahan biaya di kemudian hari.' ); ?></p>
        </div>
        <div class="dewiji-keunggulan-item hover-scale">
            <div class="dewiji-keunggulan-icon">🧑‍✈️</div>
            <h3><?php echo esc_html( 'Driver Ramah & Berpengalaman' ); ?></h3>
            <p><?php echo esc_html( 'Tim driver profesional kami mengenal setiap rute wisata Yogyakarta dan siap memberikan rekomendasi terbaik.' ); ?></p>
        </div>
        <div class="dewiji-keunggulan-item hover-scale">
            <div class="dewiji-keunggulan-icon">🛤️</div>
            <h3><?php echo esc_html( 'Rute Fleksibel' ); ?></h3>
            <p><?php echo esc_html( 'Bebas memilih dan menyesuaikan destinasi wisata sesuai keinginan Anda. Itinerary bisa diubah kapan saja.' ); ?></p>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * 13. Shortcode: Alur Pemesanan (How to Book)
 * [dewiji_alur_pemesanan]
 */
add_shortcode( 'dewiji_alur_pemesanan', 'dewiji_alur_pemesanan_shortcode' );
function dewiji_alur_pemesanan_shortcode() {
    ob_start();
    ?>
    <div class="dewiji-alur-wrapper">
        <div class="dewiji-alur-section">
            <div class="dewiji-alur-step hover-scale">
                <div class="dewiji-alur-number">1</div>
                <div class="dewiji-alur-icon">📦</div>
                <h4><?php echo esc_html( 'Pilih Paket / Mobil' ); ?></h4>
                <p><?php echo esc_html( 'Jelajahi katalog paket wisata dan armada mobil di halaman ini.' ); ?></p>
            </div>
            <div class="dewiji-alur-step hover-scale">
                <div class="dewiji-alur-number">2</div>
                <div class="dewiji-alur-icon">💬</div>
                <h4><?php echo esc_html( 'Konsultasi via WhatsApp' ); ?></h4>
                <p><?php echo esc_html( 'Hubungi admin Dewiji untuk konfirmasi jadwal dan ketersediaan.' ); ?></p>
            </div>
            <div class="dewiji-alur-step hover-scale">
                <div class="dewiji-alur-number">3</div>
                <div class="dewiji-alur-icon">✅</div>
                <h4><?php echo esc_html( 'Konfirmasi & Pembayaran' ); ?></h4>
                <p><?php echo esc_html( 'Lakukan konfirmasi booking dan pembayaran DP sesuai kesepakatan.' ); ?></p>
            </div>
            <div class="dewiji-alur-step hover-scale">
                <div class="dewiji-alur-number">4</div>
                <div class="dewiji-alur-icon">🎉</div>
                <h4><?php echo esc_html( 'Liburan Dimulai!' ); ?></h4>
                <p><?php echo esc_html( 'Tim Dewiji menjemput Anda sesuai jadwal yang telah disepakati.' ); ?></p>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

