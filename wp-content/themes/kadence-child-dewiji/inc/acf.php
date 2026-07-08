<?php
/**
 * Register Custom ACF Fields programmatically for Dewiji Yogyakarta Child Theme
 * Wraps local field groups definition in safe checks.
 *
 * @package kadence-child-dewiji
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

add_action( 'acf/init', 'dewiji_register_acf_fields' );
function dewiji_register_acf_fields() {
    // Protection fallback: exit if ACF plugin is inactive
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    // ACF Destinasi Fields
    acf_add_local_field_group( array(
        'key' => 'group_destinasi_fields',
        'title' => 'Detail Destinasi Wisata',
        'fields' => array(
            array(
                'key' => 'field_dest_lokasi_label',
                'label' => 'Lokasi (Label Singkat)',
                'name' => 'lokasi_label',
                'type' => 'text',
                'instructions' => 'Contoh: Sleman, Yogyakarta',
            ),
            array(
                'key' => 'field_dest_lokasi_link',
                'label' => 'Lokasi (Link Google Maps)',
                'name' => 'lokasi_link',
                'type' => 'url',
                'instructions' => 'Masukkan tautan berbagi Google Maps.',
            ),
            array(
                'key' => 'field_dest_jam_operasional',
                'label' => 'Jam Operasional',
                'name' => 'jam_operasional',
                'type' => 'text',
                'instructions' => 'Contoh: 08:00 - 17:00 WIB',
            ),
            array(
                'key' => 'field_dest_harga_tiket',
                'label' => 'Harga Tiket Masuk',
                'name' => 'harga_tiket',
                'type' => 'number',
                'instructions' => 'Masukkan angka saja (misal: 15000). Kosongkan jika gratis.',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'destinasi',
                ),
            ),
        ),
    ) );

    // ACF Mobil Fields
    acf_add_local_field_group( array(
        'key' => 'group_mobil_fields',
        'title' => 'Spesifikasi & Tarif Mobil',
        'fields' => array(
            array(
                'key' => 'field_mob_kapasitas',
                'label' => 'Kapasitas Penumpang',
                'name' => 'kapasitas_penumpang',
                'type' => 'number',
                'instructions' => 'Kapasitas maksimal penumpang (misal: 6).',
            ),
            array(
                'key' => 'field_mob_transmisi',
                'label' => 'Transmisi / Paket Layanan',
                'name' => 'transmisi',
                'type' => 'select',
                'choices' => array(
                    'Manual' => 'Manual',
                    'Matic' => 'Matic',
                    'All-In' => 'All-In (Mobil+Driver+BBM)',
                ),
                'default_value' => 'All-In',
            ),
            array(
                'key' => 'field_mob_fasilitas',
                'label' => 'Fasilitas Layanan',
                'name' => 'fasilitas_layanan',
                'type' => 'text',
                'instructions' => 'Contoh: AC, Driver, BBM, Air Mineral',
            ),
            array(
                'key' => 'field_mob_harga_12_jam',
                'label' => 'Harga Sewa (12 Jam)',
                'name' => 'harga_12_jam',
                'type' => 'number',
                'instructions' => 'Masukkan angka saja (misal: 450000).',
            ),
            array(
                'key' => 'field_mob_harga_full_day',
                'label' => 'Harga Sewa (Full Day)',
                'name' => 'harga_full_day',
                'type' => 'number',
                'instructions' => 'Masukkan angka saja (misal: 600000).',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'mobil',
                ),
            ),
        ),
    ) );

    // ACF Paket Fields
    acf_add_local_field_group( array(
        'key' => 'group_paket_fields',
        'title' => 'Detail Paket Liburan',
        'fields' => array(
            array(
                'key' => 'field_pak_durasi',
                'label' => 'Durasi Wisata',
                'name' => 'durasi_wisata',
                'type' => 'text',
                'instructions' => 'Contoh: 1 Hari (One Day Tour), atau 3 Hari 2 Malam',
            ),
            array(
                'key' => 'field_pak_harga',
                'label' => 'Harga Paket (Mulai Dari / per Pax)',
                'name' => 'harga_paket',
                'type' => 'number',
                'instructions' => 'Masukkan angka saja (misal: 350000).',
            ),
            array(
                'key' => 'field_pak_fasilitas',
                'label' => 'Fasilitas Termasuk (Inklusi)',
                'name' => 'fasilitas_termasuk',
                'type' => 'text',
                'instructions' => 'Contoh: Mobil, Driver, BBM, Tiket Masuk, Makan 1x',
            ),
            array(
                'key' => 'field_pak_destinasi',
                'label' => 'Destinasi Terhubung',
                'name' => 'destinasi_terhubung',
                'type' => 'relationship',
                'instructions' => 'Pilih destinasi yang dikunjungi dalam paket ini.',
                'post_type' => array( 'destinasi' ),
                'filters' => array( 'search' ),
                'elements' => array( 'featured_image' ),
                'return_format' => 'object',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'paket',
                ),
            ),
        ),
    ) );

    // ACF Testimoni Fields
    acf_add_local_field_group( array(
        'key' => 'group_testimoni_fields',
        'title' => 'Detail Testimoni Pelanggan',
        'fields' => array(
            array(
                'key' => 'field_test_rating',
                'label' => 'Rating Bintang',
                'name' => 'rating_bintang',
                'type' => 'select',
                'choices' => array(
                    '5' => '⭐⭐⭐⭐⭐ (5 Bintang)',
                    '4' => '⭐⭐⭐⭐ (4 Bintang)',
                    '3' => '⭐⭐⭐ (3 Bintang)',
                ),
                'default_value' => '5',
            ),
            array(
                'key' => 'field_test_ulasan',
                'label' => 'Ulasan Lengkap',
                'name' => 'ulasan_lengkap',
                'type' => 'textarea',
                'instructions' => 'Masukkan ulasan tertulis dari pelanggan.',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'testimoni',
                ),
            ),
        ),
    ) );

    // ACF FAQ Fields
    acf_add_local_field_group( array(
        'key' => 'group_faq_fields',
        'title' => 'Konten FAQ',
        'fields' => array(
            array(
                'key' => 'field_faq_jawaban',
                'label' => 'Jawaban FAQ',
                'name' => 'jawaban_faq',
                'type' => 'textarea',
                'instructions' => 'Masukkan penjelasan atau jawaban dari pertanyaan FAQ.',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'faq',
                ),
            ),
        ),
    ) );

    // ACF Pengaturan Dewiji Fields
    acf_add_local_field_group( array(
        'key' => 'group_pengaturan_fields',
        'title' => 'Pengaturan Kontak & Media Sosial Dewiji',
        'fields' => array(
            array(
                'key' => 'field_set_wa',
                'label' => 'Nomor WhatsApp Admin',
                'name' => 'nomor_whatsapp_admin',
                'type' => 'text',
                'instructions' => 'Gunakan format internasional tanpa spasi atau tanda hubung (misal: 6281348680937).',
            ),
            array(
                'key' => 'field_set_alamat',
                'label' => 'Alamat Kantor',
                'name' => 'alamat_kantor',
                'type' => 'textarea',
            ),
            array(
                'key' => 'field_set_email',
                'label' => 'Email Resmi',
                'name' => 'email_resmi',
                'type' => 'text',
            ),
            array(
                'key' => 'field_set_instagram',
                'label' => 'Tautan Instagram',
                'name' => 'instagram_url',
                'type' => 'url',
            ),
            array(
                'key' => 'field_set_tiktok',
                'label' => 'Tautan TikTok',
                'name' => 'tiktok_url',
                'type' => 'url',
            ),
            array(
                'key' => 'field_set_facebook',
                'label' => 'Tautan Facebook',
                'name' => 'facebook_url',
                'type' => 'url',
            ),
            array(
                'key' => 'field_set_pelanggan_puas',
                'label' => 'Jumlah Pelanggan Puas (Statistik)',
                'name' => 'jumlah_pelanggan_puas',
                'type' => 'text',
                'instructions' => 'Contoh: 15.000+ (ditampilkan dinamis di Trust Bar).',
                'default_value' => '15.000+',
            ),
            array(
                'key' => 'field_set_maps_iframe',
                'label' => 'Google Maps Embed Iframe URL',
                'name' => 'google_maps_iframe_url',
                'type' => 'textarea',
                'instructions' => 'Masukkan tautan Iframe Google Maps (hanya URL-nya saja dari src="...", misal: https://www.google.com/maps/embed?pb=...).',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'pengaturan_dewiji',
                ),
            ),
        ),
    ) );
}
