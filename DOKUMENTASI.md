# Dokumentasi Pengembangan Child Theme Dewiji Yogyakarta (Revisi Final)

Dokumen ini ditujukan bagi developer dan administrator untuk memahami struktur, arsitektur, standar aksesibilitas, performa kecepatan, dan cara pemeliharaan child theme **Kadence Child Dewiji** pada situs WordPress Studio.

---

## 📂 1. Arsitektur Folder & Berkas Child Theme

Seluruh kode kustom dipisah secara modular di dalam child theme `wp-content/themes/kadence-child-dewiji/`:

```text
kadence-child-dewiji/
├── assets/
│   ├── css/
│   │   └── dewiji-components.css   <-- File CSS utama untuk gaya komponen kustom
│   ├── js/
│   └── images/                     <-- Fallback gambar format .webp lokal
│       ├── default-destinasi.webp
│       ├── default-mobil.webp
│       ├── default-paket.webp
│       ├── default-testimoni.webp
│       └── default-galeri.webp
├── template-parts/                 <-- Loop markup visual kartu & section HTML
│   ├── card-destinasi.php
│   ├── card-mobil.php
│   ├── card-paket.php
│   ├── card-testimoni.php
│   └── footer-cta.php
├── inc/                            <-- Logika dan fungsi PHP
│   ├── setup.php                   <-- Theme support & inisialisasi/pengalihan post Pengaturan tunggal
│   ├── enqueue.php                 <-- Registrasi & load CSS/JS dengan cache busting filemtime
│   ├── cpt.php                     <-- Registrasi Custom Post Types (100% Code-based)
│   ├── acf.php                     <-- Registrasi ACF Local Fields dengan check conditional plugin
│   ├── helpers.php                 <-- Helper harga (dewiji_format_price) & hitung post dinamis
│   ├── whatsapp.php                <-- Logika generator tautan WhatsApp
│   └── shortcodes.php              <-- Registrasi shortcode Gutenberg halaman utama
├── screenshot.png                  <-- Sampul tema untuk dashboard WordPress
├── README.md                       <-- Catatan instalasi & info dependensi ACF
├── style.css                       <-- Child theme header metadata
└── functions.php                   <-- Bootstrapper (hanya memuat inc/*.php)
```

---

## 🗄️ 2. Referensi Custom Post Types (CPT)

Child theme mendefinisikan 7 Custom Post Types yang dideklarasikan murni melalui kode di `inc/cpt.php`:

| CPT Key | Label Menu | Sifat (Public) | REST API | Deskripsi |
| :--- | :--- | :---: | :---: | :--- |
| `destinasi` | Destinasi | Ya | Ya | Menampung data objek wisata Jogja. |
| `mobil` | Armada Mobil | Ya | Ya | Menampung armada sewa mobil. |
| `paket` | Paket Wisata | Ya | Ya | Menampung paket wisata relasional. |
| `testimoni` | Testimoni | Ya | Ya | Menampung ulasan & rating bintang. |
| `faq` | FAQ | Ya | Ya | Menampung tanya jawab (order urut menu). |
| `galeri` | Galeri Foto | Ya | Ya | Menampung momen wisata liburan pelanggan. |
| `pengaturan_dewiji`| Pengaturan Dewiji | Tidak | Tidak | **Privat**. Halaman pengaturan global kontak & sosial media. |

> **Catatan Penting Pengaturan Dewiji:**
> CPT `pengaturan_dewiji` dikonfigurasi sebagai **Privat** (`public => false`).
> Sistem secara otomatis membuat **satu post tunggal** saat tema diaktifkan, mengunci ID-nya di database option `dewiji_settings_post_id`, dan mengalihkan admin ke halaman edit post tunggal tersebut saat menu diklik di dashboard.

---

## 📋 3. Dokumentasi Kelompok Bidang ACF (Field Groups)

ACF Local Field Groups didaftarkan di `inc/acf.php` dengan pengaman `function_exists( 'acf_add_local_field_group' )` untuk menghindari *Fatal Error PHP* jika plugin Advanced Custom Fields tidak aktif.

### A. Detail Destinasi Wisata (`destinasi`)
* **lokasi_label** (`text`): Lokasi singkat (contoh: *Sleman, Yogyakarta*).
* **lokasi_link** (`url`): Tautan berbagi Google Maps objek.
* **jam_operasional** (`text`): Jam buka-tutup (contoh: *08:00 - 17:00 WIB*).
* **harga_tiket** (`number`): Nominal harga tiket masuk (contoh: *15000*). Kosong/0 berarti Gratis.

### B. Spesifikasi & Tarif Mobil (`mobil`)
* **kapasitas_penumpang** (`number`): Kapasitas maksimal (contoh: *6*).
* **transmisi** (`select`): Tipe transmisi/layanan (`Manual`, `Matic`, `All-In`).
* **fasilitas_layanan** (`text`): Daftar fasilitas (contoh: *AC, Driver, BBM, Air Mineral*).
* **harga_12_jam** (`number`): Nominal tarif sewa 12 Jam (contoh: *450000*).
* **harga_full_day** (`number`): Nominal tarif sewa Full Day (contoh: *600000*).

### C. Detail Paket Liburan (`paket`)
* **durasi_wisata** (`text`): Durasi wisata (contoh: *1 Hari (One Day Tour)*).
* **harga_paket** (`number`): Nominal tarif mulai dari per pax (contoh: *350000*).
* **fasilitas_termasuk** (`text`): Fasilitas inklusi (contoh: *Mobil, Driver, BBM, Tiket Masuk*).
* **destinasi_terhubung** (`relationship`): Relasi ke objek CPT `destinasi` yang dikunjungi.

### D. Detail Testimoni Pelanggan (`testimoni`)
* **rating_bintang** (`select`): Rating (`5`, `4`, `3`).
* **ulasan_lengkap** (`textarea`): Teks ulasan/review tertulis pelanggan.

### E. Konten FAQ (`faq`)
* **jawaban_faq** (`textarea`): Teks penjelasan jawaban FAQ.

### F. Pengaturan Kontak & Media Sosial Dewiji (`pengaturan_dewiji`)
* **nomor_whatsapp_admin** (`text`): Nomor WA format internasional tanpa karakter khusus (contoh: *6281348680937*).
* **alamat_kantor** (`textarea`): Detail alamat kantor fisik travel.
* **email_resmi** (`text`): Alamat email resmi bisnis.
* **instagram_url** (`url`): Link profil Instagram.
* **tiktok_url** (`url`): Link profil TikTok.
* **facebook_url** (`url`): Link profil Facebook.
* **jumlah_pelanggan_puas** (`text`): Angka data pelanggan puas untuk Trust Bar (contoh: *15.000+*).
* **google_maps_iframe_url** (`textarea`): URL Iframe embed Google Maps (hanya string src-nya, contoh: *https://www.google.com/maps/embed?...*).

---

## 🔌 4. Panduan Shortcode Gutenberg

Shortcode digunakan untuk memanggil data dinamis langsung dari editor Gutenberg tanpa koding HTML:

### `[dewiji_whatsapp_float]`
* **Fungsi**: Tombol WhatsApp melayang di sudut kanan bawah layar peramban.

### `[dewiji_trust_bar]`
* **Fungsi**: Menampilkan bar statistik Dewiji (Destinasi, Mobil, Paket, dan Pelanggan Puas).
* **Fitur**: 
  - Destinasi, Mobil, dan Paket dihitung dinamis dari total post yang terbit.
  - Pelanggan puas diambil dari Pengaturan Dewiji.
  - **Zero Fallback**: Jika data masih kosong, angka `0` akan digantikan secara elegan dengan teks fallback seperti *"Paket Segera Hadir"*, *"Armada dalam Persiapan"*, dll.

### `[dewiji_destinasi_grid limit="3"]`
* **Fungsi**: Menampilkan grid kartu objek wisata Jogja.
* **Parameter**: `limit` (jumlah destinasi yang ditampilkan, default: `3`).

### `[dewiji_mobil_grid limit="3"]`
* **Fungsi**: Menampilkan grid sewa armada mobil.
* **Parameter**: `limit` (default: `3`).

### `[dewiji_paket_grid limit="6"]`
* **Fungsi**: Menampilkan grid paket liburan beserta daftar destinasi kunjungan.
* **Parameter**: `limit` (default: `6`).

### `[dewiji_faq_accordion]`
* **Fungsi**: Menampilkan daftar akordion tanya-jawab interaktif.
* **Keunggulan**: Menggunakan HTML5 tag native `<details>` dan `<summary>` (100% tanpa JavaScript, ramah SEO, performa instan, dan ramah aksesibilitas/A11y).

### `[dewiji_testimoni_grid limit="3"]`
* **Fungsi**: Menampilkan grid kartu review testimoni bintang dari pelanggan.
* **Parameter**: `limit` (default: `3`).

### `[dewiji_gallery]`
* **Fungsi**: Menampilkan galeri foto momen wisata responsif.
* **Fitur**: Mengambil featured image dari post CPT `galeri`. Jika kosong, meload gambar placeholder estetis.

### `[dewiji_instagram_feed]`
* **Fungsi**: Menampilkan grid statis representasi feed instagram yang teroptimasi tanpa API token yang rumit.
* **Fitur**: Ditambah tombol CTA "Ikuti Instagram Kami" yang mengarah dinamis ke URL profil Instagram di Pengaturan.

### `[dewiji_google_maps]`
* **Fungsi**: Menampilkan iframe peta lokasi kantor dengan optimasi `loading="lazy"` serta tombol tautan mobile "Buka Google Maps".

### `[dewiji_footer_cta]`
* **Fungsi**: Banner penawaran besar / call to action di bagian bawah halaman.

---

## 🔒 5. Standar Keamanan & Performa Kode

Dalam mengembangkan child theme ini, developer wajib mematuhi standar berikut:

### A. Sanitasi dan Escaping Output Wajib
Seluruh data dinamis wajib difilter sebelum dicetak ke browser:
* `esc_html()`: Digunakan untuk mencetak teks biasa yang bebas tag HTML (nama post, nilai teks singkat).
* `esc_url()`: Digunakan untuk semua atribut URL (src gambar, tautan tombol WA, tautan maps, href).
* `esc_attr()`: Digunakan untuk nilai atribut HTML (aria-label, alt tag gambar, id, class).
* `wp_kses_post()`: Digunakan untuk data kaya teks yang memperbolehkan format HTML dasar (isi konten artikel, detail jawaban FAQ).

### B. Responsive Images Nativ
Untuk menampilkan featured image postingan, dilarang mencetak tag `<img>` dengan URL langsung secara manual. Wajib menggunakan fungsi:
```php
echo wp_get_attachment_image( $attachment_id, 'medium_large', false, array(
    'loading' => 'lazy',
    'alt'     => esc_attr( $title )
) );
```
WordPress akan secara otomatis menghasilkan atribut `srcset` dan `sizes` sehingga browser mengunduh resolusi gambar yang sesuai dengan ukuran layar peramban (efisien bandwidth).

### C. Cache Busting untuk CSS/JS
Pemuatan berkas aset di `inc/enqueue.php` harus memanfaatkan fungsi versi berbasis modifikasi berkas:
```php
$version = filemtime( get_stylesheet_directory() . '/assets/css/dewiji-components.css' );
wp_enqueue_style( 'dewiji-components', '...', array(), $version );
```
Ini memastikan browser klien akan langsung meload gaya CSS terbaru saat developer mengupdate file CSS, tanpa perlu meminta user melakukan hard-refresh browser.

### D. Keamanan Validasi Domain Google Maps
* Iframe Google Maps wajib melalui validasi whitelist host untuk meminimalkan injeksi link phising/spam. Ekstraksi host menggunakan fungsi `wp_parse_url()` sebelum mencocokkannya ke whitelist domain (`*.google.com`, `*.googleusercontent.com`).
* Jika validasi gagal, area peta disembunyikan otomatis untuk memastikan tidak ada pemuatan area kosong yang rusak.

### E. Optimasi LCP & CLS
* Gambar Cover Hero (di atas lipatan layar) dimuat langsung dengan `loading="eager"` dan diberikan atribut `fetchpriority="high"` untuk meningkatkan performa prioritas rendering peramban.
* Seluruh fallback image lokal wajib menggunakan dimensi eksplisit `width="400" height="300"` agar peramban dapat menghitung aspek rasio layout (4:3) sejak awal, mengurangi isu Cumulative Layout Shift (CLS).

---

## 🚀 6. Catatan Handover Produksi
* Seluruh berkas pembantu pengisian data otomatis di luar child theme (`create_homepage.php`, `cleanup_old_pages.php`, `verify_project.php`, serta direktori `scratch/`) adalah alat bantu pengembangan lokal.
* Saat melakukan handover atau deploy ke server produksi, **hanya direktori `wp-content/themes/kadence-child-dewiji/` yang dipindahkan**. 
* Isi konten halaman utama serta entri CPT diunggah manual melalui dashboard admin WordPress produksi.
