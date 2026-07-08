<?php
/**
 * Register Custom Post Types for Dewiji Yogyakarta Child Theme
 *
 * @package kadence-child-dewiji
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

add_action( 'init', 'dewiji_register_custom_post_types' );
function dewiji_register_custom_post_types() {
    // Destinasi
    register_post_type( 'destinasi', array(
        'labels' => array(
            'name'               => 'Destinasi',
            'singular_name'      => 'Destinasi',
            'add_new'            => 'Tambah Baru',
            'add_new_item'       => 'Tambah Destinasi Baru',
            'edit_item'          => 'Edit Destinasi',
            'new_item'           => 'Destinasi Baru',
            'view_item'          => 'Lihat Destinasi',
            'search_items'       => 'Cari Destinasi',
            'not_found'          => 'Destinasi tidak ditemukan',
            'not_found_in_trash' => 'Destinasi tidak ditemukan di tempat sampah',
        ),
        'public'              => true,
        'has_archive'         => false,
        'menu_icon'           => 'dashicons-location',
        'supports'            => array( 'title', 'thumbnail', 'editor' ),
        'show_in_rest'        => true,
        'exclude_from_search' => false,
        'publicly_queryable'  => true,
    ) );

    // Mobil
    register_post_type( 'mobil', array(
        'labels' => array(
            'name'               => 'Armada Mobil',
            'singular_name'      => 'Mobil',
            'add_new'            => 'Tambah Baru',
            'add_new_item'       => 'Tambah Mobil Baru',
            'edit_item'          => 'Edit Mobil',
            'new_item'           => 'Mobil Baru',
            'view_item'          => 'Lihat Mobil',
            'search_items'       => 'Cari Mobil',
            'not_found'          => 'Mobil tidak ditemukan',
        ),
        'public'              => true,
        'has_archive'         => false,
        'menu_icon'           => 'dashicons-car',
        'supports'            => array( 'title', 'thumbnail' ),
        'show_in_rest'        => true,
    ) );

    // Paket Wisata
    register_post_type( 'paket', array(
        'labels' => array(
            'name'               => 'Paket Wisata',
            'singular_name'      => 'Paket',
            'add_new'            => 'Tambah Baru',
            'add_new_item'       => 'Tambah Paket Baru',
            'edit_item'          => 'Edit Paket',
            'new_item'           => 'Paket Baru',
            'view_item'          => 'Lihat Paket',
            'search_items'       => 'Cari Paket',
            'not_found'          => 'Paket tidak ditemukan',
        ),
        'public'              => true,
        'has_archive'         => false,
        'menu_icon'           => 'dashicons-portfolio',
        'supports'            => array( 'title', 'thumbnail' ),
        'show_in_rest'        => true,
    ) );

    // Testimoni
    register_post_type( 'testimoni', array(
        'labels' => array(
            'name'               => 'Testimoni',
            'singular_name'      => 'Testimoni',
            'add_new'            => 'Tambah Baru',
            'add_new_item'       => 'Tambah Testimoni Baru',
            'edit_item'          => 'Edit Testimoni',
            'new_item'           => 'Testimoni Baru',
            'view_item'          => 'Lihat Testimoni',
            'search_items'       => 'Cari Testimoni',
            'not_found'          => 'Testimoni tidak ditemukan',
        ),
        'public'              => true,
        'has_archive'         => false,
        'menu_icon'           => 'dashicons-testimonial',
        'supports'            => array( 'title', 'thumbnail' ),
        'show_in_rest'        => true,
    ) );

    // FAQ
    register_post_type( 'faq', array(
        'labels' => array(
            'name'               => 'FAQ',
            'singular_name'      => 'FAQ',
            'add_new'            => 'Tambah Baru',
            'add_new_item'       => 'Tambah FAQ Baru',
            'edit_item'          => 'Edit FAQ',
            'new_item'           => 'FAQ Baru',
            'view_item'          => 'Lihat FAQ',
            'search_items'       => 'Cari FAQ',
            'not_found'          => 'FAQ tidak ditemukan',
        ),
        'public'              => true,
        'has_archive'         => false,
        'menu_icon'           => 'dashicons-editor-help',
        'supports'            => array( 'title' ),
        'show_in_rest'        => true,
        'hierarchical'        => false,
    ) );

    // Galeri Foto Wisata
    register_post_type( 'galeri', array(
        'labels' => array(
            'name'               => 'Galeri Foto',
            'singular_name'      => 'Galeri',
            'add_new'            => 'Tambah Baru',
            'add_new_item'       => 'Tambah Foto Baru',
            'edit_item'          => 'Edit Foto',
            'new_item'           => 'Foto Baru',
            'view_item'          => 'Lihat Foto',
            'search_items'       => 'Cari Foto',
            'not_found'          => 'Foto tidak ditemukan',
        ),
        'public'              => true,
        'has_archive'         => false,
        'menu_icon'           => 'dashicons-format-image',
        'supports'            => array( 'title', 'thumbnail' ),
        'show_in_rest'        => true,
    ) );

    // Pengaturan Dewiji (Strictly Private CPT Option Fallback)
    register_post_type( 'pengaturan_dewiji', array(
        'labels' => array(
            'name'               => 'Pengaturan Dewiji',
            'singular_name'      => 'Pengaturan',
            'edit_item'          => 'Edit Pengaturan Global',
            'view_item'          => 'Lihat Pengaturan',
        ),
        'public'              => false, // Privat
        'publicly_queryable'  => false, // Privat
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => false, // Hide from REST API
        'has_archive'         => false,
        'exclude_from_search' => true,
        'rewrite'             => false,
        'menu_icon'           => 'dashicons-admin-generic',
        'supports'            => array( 'title' ),
    ) );
}
