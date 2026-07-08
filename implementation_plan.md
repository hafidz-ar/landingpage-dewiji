# Rencana Implementasi Final: Pembangunan Landing Page Dewiji di WordPress (Revisi Akhir)

Rencana ini menetapkan langkah-langkah implementasi akhir untuk membangun landing page **Dewiji Yogyakarta** sebagai proyek terpisah berbasis **WordPress (Kadence Theme + Gutenberg Editor)**. Dokumen ini mendefinisikan pembagian tanggung jawab (scope), konfigurasi database/content, integrasi dinamis WhatsApp CTA, serta rencana serah terima (handover) kepada tim deployment.

---

## 🏗️ 1. Keputusan Arsitektur & Pilihan Tema

Untuk menjamin performa (skor PageSpeed tinggi), keandalan jangka panjang, serta kemudahan dalam penyesuaian data, kita akan menggunakan pendekatan:
* **Tema Utama**: **Kadence Theme** (Versi gratis) dipadukan dengan **Gutenberg Block Editor** bawaan WordPress.
* **Wajib Menggunakan Child Theme**: Kita akan membuat **Child Theme dari awal** (misal: `kadence-child-dewiji`). **Dilarang keras** mengubah berkas asli tema Kadence langsung agar perubahan PHP, CSS tambahan, template kartu, serta fungsi kustom tidak hilang saat tema utama diperbarui. Semua kode kustom akan ditempatkan di dalam folder child theme ini.

---

## 🗄️ 2. Desain Struktur Data & Relasi Konten (ACF & CPT)

Struktur konten diatur agar saling terhubung secara otomatis menggunakan **Custom Post Type UI (CPT UI)** dan **Advanced Custom Fields (ACF)**:

| Custom Post Type (CPT) | Field Utama (ACF) | Hubungan / Relasi Konten |
| :--- | :--- | :--- |
| **Destinasi** | Harga tiket, lokasi (link maps/koordinat), jam operasional, galeri foto. | Dipilih oleh banyak `Paket` via *Relationship*. |
| **Mobil** | Kapasitas, transmisi, fasilitas, harga 12 jam, harga full day. | Dipilih oleh banyak `Paket` jika diperlukan. |
| **Paket** | Harga paket, durasi, fasilitas (inklusi/eksklusi), itinerary, thumbnail. | **Post Object / Relationship** ke CPT `Destinasi` dan `Mobil`. |
| **Testimoni** | Nama pengulas, rating (1-5), ulasan, foto (opsional). | Ditampilkan dinamis di halaman utama. |
| **FAQ** | Pertanyaan, jawaban, urutan tampil. | Ditampilkan dinamis di halaman utama. |

### Fallback Pengaturan Global (ACF Options Page)
* **Skenario Premium (ACF Pro)**: Menggunakan fitur *Options Page* bawaan ACF Pro untuk menampung data kontak global.
* **Skenario Fallback (ACF Gratis)**: Jika menggunakan versi gratis, kita akan membuat CPT tambahan bernama **Pengaturan Dewiji** dengan **satu post tunggal** (ID tetap) untuk menyimpan data global berikut agar tidak perlu ditulis ulang secara manual di setiap halaman:
  * Nomor WhatsApp admin (format internasional tanpa spasi/tanda hubung, misal: `6281348680937`).
  * Alamat kantor, email resmi, dan jam layanan operasional.
  * Tautan media sosial (Facebook, Instagram, TikTok).
  * Teks CTA global.

---

## 🎨 3. Desain & Tata Letak Halaman Utama (Landing Page Layout)

Layout disusun dalam bentuk grid responsif yang aksesibel dan stabil secara performa:

1. **Hero Section**:
   * Gambar latar wajib menggunakan format **WebP** yang dioptimalkan. Format **AVIF** hanya digunakan sebagai opsi tambahan jika server produksi mendukung pengunggahan dan pemrosesan jenis berkas tersebut.
   * Memberikan dimensi ukuran eksplisit (lebar dan tinggi) pada gambar Hero guna menjaga nilai CLS (Cumulative Layout Shift) tetap rendah.
   * Lapisan overlay gradien gelap untuk memastikan teks heading putih kontras dan mudah dibaca.
   * Tanpa video latar belakang pada versi pertama (untuk performa mobile terbaik).
2. **Trust Bar**:
   * Statistik ringkas: Jumlah paket wisata, jumlah armada mobil, dan jumlah pelanggan yang puas.
3. **Keunggulan Layanan**:
   * Kolom berisi poin keunggulan utama (contoh: "Harga Transparan", "Driver Ramah & Berpengalaman", "Rute Fleksibel").
4. **Section Destinasi Populer**:
   * Grid responsif (3 kolom desktop, 2 kolom tablet, 1 kolom mobile).
5. **Section Rental Mobil**:
   * Grid penawaran mobil terbaik dengan informasi kapasitas dan harga rental.
6. **Section Paket Liburan**:
   * Kartu paket wisata dinamis yang otomatis menampilkan destinasi terkait yang terhubung secara relasional.
7. **Alur Pemesanan**:
   * Langkah pemesanan sederhana (Pilih Paket -> Konsultasi WA -> Konfirmasi Jadwal -> Liburan).
8. **Section Testimoni**:
   * Grid ulasan pelanggan nyata untuk meningkatkan kepercayaan pengunjung.
9. **FAQ & Footer**:
   * Accordion tanya jawab terurut dan footer 4 kolom terhubung dengan data kontak global.

---

## 💬 4. Integrasi WhatsApp CTA

* **Tombol Global**: Tombol melayang di pojok kanan bawah yang terhubung ke nomor admin di pengaturan global.
* **Tombol Per Kartu (Kontekstual)**: Dibuat menggunakan template PHP custom pada child theme untuk mengekstrak judul paket/mobil secara otomatis menggunakan fungsi `rawurlencode()` agar aman dari karakter khusus, spasi, dan tanda baca bahasa Indonesia.
* **Pemberian Atribut Tautan**: Agar aman secara keamanan dan aksesibilitas, gunakan format berikut:
  ```php
  <?php
  // Contoh implementasi di dalam loop CPT Paket
  $message = sprintf(
      'Halo Dewiji, saya tertarik dengan %s. Mohon informasi jadwal, harga terbaru, dan ketersediaannya.',
      get_the_title()
  );
  $whatsapp_url = 'https://wa.me/' . $whatsapp_number . '?text=' . rawurlencode($message);
  ?>
  <a 
      href="<?php echo esc_url($whatsapp_url); ?>" 
      class="btn btn-whatsapp"
      target="_blank"
      rel="noopener noreferrer"
      aria-label="<?php echo esc_attr('Pesan Dewiji via WhatsApp tentang ' . get_the_title()); ?>"
  >
      Pesan Sekarang
  </a>
  ```

---

## 🔍 5. SEO & Skema Data Terstruktur

* **Plugin SEO**: Menggunakan satu plugin SEO saja (contoh: **Rank Math SEO** atau **Yoast SEO**).
* **Optimasi On-Page**: Wajib mengisi meta title, meta description, Open Graph image (untuk thumbnail media sosial), serta atribut *alt text* untuk semua gambar di Media Library.
* **Skema Struktur Data (Schema Markup)**:
  * Skema `LocalBusiness` diimplementasikan untuk informasi kantor Dewiji.
  * Skema `TouristTrip` dipasang pada detail paket wisata yang memiliki data lengkap (nama, deskripsi, harga, durasi, gambar).
  * Skema `FAQPage` diterapkan pada bagian FAQ yang benar-benar tampil di halaman untuk **membantu mesin pencari memahami struktur FAQ** (tidak menjamin rich snippets otomatis muncul di Google).

---

## 📌 6. Pembagian Ruang Lingkup Proyek (Project Scope)

### Termasuk dalam Scope Pekerjaan Ini:
* Setup awal WordPress di localhost Laragon.
* Instalasi Kadence Theme, pembuatan **Kadence Child Theme**, dan plugin pendukung (ACF, CPT UI, Rank Math).
* Pembuatan struktur CPT, ACF fields, relasi konten, dan panel pengaturan global (atau CPT Pengaturan).
* Pembuatan seluruh section halaman utama (landing page) berdasarkan layout di atas.
* Pembuatan template kartu dinamis (destinasi, mobil, paket, faq) menggunakan PHP di dalam child theme.
* Integrasi tombol WhatsApp global dan dinamis per kartu dengan tag HTML yang aksesibel.
* Optimasi responsivitas mobile (lebar layar minimal 320px), aksesibilitas dasar (navigasi keyboard), dan konversi gambar ke WebP (AVIF opsional).
* Pengujian fungsionalitas dan performa pada localhost.
* Pembuatan dokumentasi serah terima (handover) dalam file `README.md` di folder proyek.

### Di Luar Scope Pekerjaan Ini (Dependency / Tim Deployment):
* Pembelian domain publik dan paket web hosting.
* Konfigurasi DNS, instalasi SSL/HTTPS, setting email domain, CDN, cache server, dan firewall hosting.
* Migrasi fisik file dan database WordPress dari localhost Laragon ke web hosting produksi.
* Setting backup terjadwal di hosting produksi dan pemeliharaan server pasca-peluncuran.

---

## 📋 7. Persyaratan Serah Terima (Handover Requirements)

Setelah proses pembuatan landing page selesai di localhost Laragon, tim deployment akan menerima berkas terkompresi (.zip) atau folder lengkap untuk mengurangi risiko kehilangan gambar atau konfigurasi, yang berisi:
* **Folder Proyek WordPress Lengkap**: Terutama seluruh folder `wp-content` yang memuat folder `themes/kadence-child-dewiji` (template PHP custom dan file styling), folder `uploads/` (aset gambar teroptimasi), serta daftar plugin aktif beserta versinya.
* **Database SQL**: Berkas export `.sql` bersih dari localhost.
* **Berkas Dokumentasi `README.md`** di root folder berisi:
  * Daftar plugin wajib aktif (ACF, CPT UI, Rank Math, dll.).
  * Petunjuk cara menjalankan proyek di localhost menggunakan Laragon.
  * Checklist langkah setelah migrasi hosting (pembaruan URL lokal ke produksi menggunakan pencarian database yang aman, pengaturan ulang permalink, aktivasi SSL, pengujian formulir & WhatsApp link, konfigurasi static homepage).
  * Dimensi aset gambar utama (Hero, logo, favicon, Open Graph).

---

## 🧪 8. Rencana Pengujian & Verifikasi (Verification Plan)

* **Uji Konten Kosong**: Memastikan halaman tidak menampilkan pesan error PHP atau layar kosong jika database CPT atau data ACF belum terisi.
* **Uji Responsivitas & Aksesibilitas**: Pengujian tampilan pada berbagai simulasi resolusi layar (lebar 320px hingga desktop lebar) serta uji fungsionalitas tombol menggunakan navigasi keyboard.
* **Uji Tautan WhatsApp**: Memastikan URL dinamis dengan parameter pesan tersandi (`rawurlencode`) berhasil membuka aplikasi WhatsApp di mobile (aplikasi langsung) dan desktop (WhatsApp Web / Aplikasi Desktop) serta aman (`rel="noopener noreferrer"`).
* **Uji Lighthouse & Core Web Vitals (Lokal)**:
  * Skor Lighthouse minimal **85** untuk aspek Mobile.
  * **Target Kecepatan Pemuatan**: LCP < 2,5 detik, CLS < 0,1, dan INP < 200 ms.
