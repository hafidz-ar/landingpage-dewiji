# Kadence Child Theme - Dewiji Yogyakarta

Child theme resmi untuk situs Tour & Travel **Dewiji Yogyakarta** berbasis tema induk Kadence.

## 🛠️ Persyaratan & Dependensi
1. **Kadence Theme** (Tema Induk - Aktif)
2. **Advanced Custom Fields (ACF)** (Plugin - Aktif)

## 📂 Struktur Modular
Seluruh konfigurasi programmatis berada di dalam folder `inc/`:
* `setup.php`: Registrasi support & inisialisasi post Pengaturan Dewiji tunggal.
* `enqueue.php`: Pemuatan CSS kustom dengan cache-busting `filemtime()`.
* `cpt.php`: Registrasi 7 Custom Post Types (Destinasi, Mobil, Paket, Testimoni, FAQ, Galeri, Pengaturan).
* `acf.php`: Registrasi Local Fields ACF teramankan.
* `helpers.php`: Helper formatter harga rupiah, WhatsApp generator, & fallback image.
* `shortcodes.php`: Registrasi 11 shortcode Gutenberg halaman utama (termasuk validasi host maps `wp_parse_url()` & alert empty-state netral).

## 🎨 Komponen Visual & Aksesibilitas
* **`assets/css/dewiji-components.css`**: Styling tata letak grid responsif, detail FAQ akordion native, safe area mobile bottom, kontras tinggi WCAG AA, dan penanda fokus keyboard tab (`:focus`).
* **`template-parts/`**: Templating kartu visual dengan sanitasi escaping ketat (`esc_html`, `esc_url`, `wp_get_attachment_image()`) dan penentuan dimensi gambar eksplisit untuk mencegah Cumulative Layout Shift (CLS).

## 🚀 Penggunaan Produksi
1. Salin folder `kadence-child-dewiji` ke direktori `wp-content/themes/` di server produksi Anda.
2. Aktifkan tema via dashboard WordPress (**Tampilan > Tema**).
3. Isi informasi kontak travel melalui menu **Pengaturan Dewiji** di sidebar admin.
4. Buat entri konten untuk Destinasi, Mobil, Paket, Galeri, Testimoni, dan FAQ.
5. Susun halaman landing menggunakan blok Gutenberg dan panggil shortcode dinamis (misal: `[dewiji_paket_grid limit="6"]`).

*Catatan: File-file developer pengisi data uji lokal di folder scratch Gemini ditiadakan pada direktori child theme ini.*
