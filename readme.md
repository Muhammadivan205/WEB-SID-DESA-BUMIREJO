# Web SID Desa Bumirejo

Portal Sistem Informasi Desa (SID) dan Panel Administrasi **Siteman** berbasis PHP *flat-file JSON* untuk **Pemerintah Desa Bumirejo, Kecamatan Mungkid, Kabupaten Magelang, Jawa Tengah**.

Aplikasi ini dirancang ringan tanpa ketergantungan database SQL maupun *framework* berat, sehingga mudah dijalankan secara lokal maupun di-*hosting* pada layanan *shared hosting* seperti InfinityFree.

---

## Tech Stack

* **Backend**: PHP 8.x (Native / tanpa framework)
* **Database / Penyimpanan Data**: Flat-File JSON (`data/desa_data.json`, `data/penduduk.json`)
* **Frontend**: HTML5, CSS3 (`assets/css/style.css`), Vanilla JavaScript (`assets/js/main.js`)
* **Visualisasi Data**: Chart.js (grafik APBDes & statistik penduduk)
* **Ikon & Tipografi**: Font Awesome 6.5.1, Google Fonts (*Plus Jakarta Sans*)
* **Integrasi Eksternal**: Fonnte API (WhatsApp Gateway) via ekstensi PHP `cURL`
* **Web Server / Hosting**: PHP Built-in Server (`php -S` untuk lokal) & Apache (`.htaccess` di InfinityFree)
* **Version Control**: Git & GitHub

---

## Fitur Utama

### Portal Publik (Warga)

* **Beranda & Informasi Desa**: Profil singkat desa, sejarah, visi & misi, aparatur desa, lembaga desa (BPD/LKD), dan wilayah dusun.
* **Transparansi Anggaran (APBDes)**: Visualisasi data interaktif berbasis **Chart.js** (Ringkasan Postur APBDes, Anggaran vs Realisasi per Bidang, Proporsi Sumber Pendapatan, dan Pembiayaan Desa) lengkap dengan tabel rincian yang dapat ditampilkan/disembunyikan.
* **Statistik Penduduk**: Ringkasan dan grafik demografi penduduk yang dibaca dari `data/penduduk.json`.
* **Layanan Surat Mandiri**: Pengajuan surat pengantar/keterangan secara daring, unduh dokumen (`unduh-dokumen.php`), cetak surat (`cetak-surat.php`), dan verifikasi keaslian surat (`verifikasi-surat.php`).
* **Warta, UMKM & Potensi Desa**: Publikasi berita desa, katalog produk UMKM, serta potensi pertanian.
* **Kontak & Pengaduan Warga**: Kanal aspirasi dan pengaduan yang terhubung langsung ke panel admin.

### Panel Admin (`siteman.php`)

* **Autentikasi Admin**: Gerbang login khusus admin/operator di `login.php` dengan proteksi sesi (`$_SESSION['siteman_admin']`).
* **Navigasi Sidebar Responsif**: Menu tab admin di sisi kiri (*sticky* di desktop dan *drawer* pada layar mobile).
* **Paginasi 15 Baris**: Seluruh tabel data dibatasi maksimal 15 baris per halaman agar ringan dan rapi (Data Penduduk menggunakan paginasi *server-side* PHP).
* **CRUD Lengkap**:
  * Aparatur / Pamong Desa
  * Profil, Visi Misi & Batas Wilayah
  * Lembaga Desa (BPD/LKD)
  * Wilayah Dusun
  * APBDes
  * Produk UMKM
  * Warta / Berita Desa
  * Pengaduan & Aspirasi Warga
  * Permohonan Surat Warga
  * Pengaturan Identitas Desa & Backup/Restore JSON
  * Import Data Penduduk (`.xls`, `.xlsx`, `.csv`)
* **Notifikasi WhatsApp Otomatis (Fonnte API)**: Saat admin mengubah status permohonan surat menjadi **ACC / Disetujui / Siap Diambil / Selesai**, sistem otomatis mengirim pesan WA ke pemohon berisi nama surat, nomor surat, kode tiket, tautan cetak mandiri, dan tautan verifikasi keaslian.

---

## Struktur Direktori

```text
WEB-SID-DESA-BUMIREJO/
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── img/
│   │   ├── avatar-pamong.svg
│   │   ├── kop-surat-desa-bumirejo.jpg
│   │   ├── logo-magelang.png
│   │   ├── logo-magelang.svg
│   │   └── pamong-desa-bumirejo.jpg
│   └── js/
│       └── main.js
├── data/
│   ├── .htaccess
│   ├── db.php
│   ├── desa_data.json
│   ├── fonnte_config.php       # Lokal (.gitignore)
│   ├── fonnte.php
│   ├── penduduk.json
│   └── wa_log.txt              # Lokal (.gitignore)
├── layouts/
│   ├── footer.php
│   ├── header.php
│   └── sidebar.php
├── pages/
│   ├── apbdes.php
│   ├── artikel-detail.php
│   ├── artikel.php
│   ├── index.php
│   ├── kontak.php
│   ├── layanan-surat.php
│   ├── lembaga-desa.php
│   ├── lppd.php
│   ├── potensi-tani.php
│   ├── produk-umkm.php
│   ├── profil-aparatur.php
│   ├── rkpdes.php
│   ├── statistik-penduduk.php
│   ├── tentang-desa.php
│   └── wilayah-dusun.php
├── partials/
│   ├── card-berita.php
│   ├── floating-wa.php
│   ├── popup-welcome.php
│   └── widget-statistik.php
├── .gitignore
├── .htaccess
├── apbdes.php
├── artikel-detail.php
├── artikel.php
├── build_zip.php
├── cetak-surat.php
├── desa-bumirejo-siap-upload.zip
├── index.php
├── JALANKAN_WEB.bat
├── kontak.php
├── layanan-surat.php
├── lembaga-desa.php
├── login.php
├── lppd.php
├── potensi-tani.php
├── produk-umkm.php
├── profil-aparatur.php
├── readme.md
├── rkpdes.php
├── siteman.php
├── statistik-penduduk.php
├── tentang-desa.php
├── unduh-dokumen.php
├── verifikasi-surat.php
└── wilayah-dusun.php
```

---

## Kebutuhan Sistem

* **PHP 8.0+** (disarankan)
* Ekstensi **`php-curl`** (diperlukan untuk integrasi Fonnte API)
* Server lokal bawaan PHP (`php -S`) atau Apache (`.htaccess` aktif untuk proteksi folder `data/`)

---

## Menjalankan di Lokal (Ubuntu / Linux)

1. Masuk ke direktori proyek:

   ```bash
   cd WEB-SID-DESA-BUMIREJO
   ```
2. Pastikan ekstensi `curl` aktif:

   ```bash
   php -m | grep -i curl
   ```

   Jika belum terpasang:

   ```bash
   sudo apt update && sudo apt install php-curl
   ```
3. Jalankan server lokal bawaan PHP (bind ke `localhost` saja agar folder `data/` tidak terekspos ke jaringan):

   ```bash
   php -S localhost:8081
   ```
4. Akses melalui browser:
   * **Portal Publik (Warga):** `http://localhost:8081`
   * **Login Admin:** `http://localhost:8081/login.php?next=index.php`
   * **Panel Admin:** `http://localhost:8081/siteman.php`

*(Untuk pengguna Windows, dapat menggunakan berkas `JALANKAN_WEB.bat`.)*

---

## Konfigurasi Notifikasi WhatsApp (Fonnte)

1. Pastikan file `data/fonnte_config.php` sudah dibuat secara lokal (**jangan di-commit ke Git**; file ini sudah masuk `.gitignore`):

   ```php
   <?php
   defined('BASEPATH') or exit('Akses langsung ditolak.');
   
   return [
       'enabled'  => true,
       'token'    => 'ISI_TOKEN_FONNTE_DI_SINI',
       'base_url' => 'http://localhost:8081',
       'timeout'  => 15,
   ];
   ```
2. Pastikan perangkat WhatsApp pada dashboard Fonnte berstatus **Connected**.
3. Saat admin mengubah status permohonan surat menjadi **Disetujui / Siap Diambil / Selesai** di `siteman.php?tab=surat`, pesan WA akan dikirim otomatis ke field `no_wa` milik pemohon.

---

## Deploy ke Hosting (InfinityFree)

1. Upload seluruh file proyek ke folder `htdocs/` (pastikan **tidak** menimpa perubahan terbaru dengan file arsip lama `desa-bumirejo-siap-upload.zip`).
2. Buat atau upload secara manual `htdocs/data/fonnte_config.php` dengan `base_url` diubah ke domain produksi (tanpa garis miring di akhir):

   ```php
   'base_url' => 'https://desabumirejo.infinityfreeapp.com',
   ```
3. Pastikan izin tulis folder `htdocs/data/` aktif agar `desa_data.json` dan `wa_log.txt` dapat diperbarui oleh PHP.
4. Uji proteksi keamanan dengan membuka langsung di browser:
   * `https://DOMAIN-ANDA/data/fonnte_config.php` → wajib **403 Forbidden**
   * `https://DOMAIN-ANDA/data/penduduk.json` → wajib **403 Forbidden**

---

## Catatan Keamanan

* **Password Admin**: Jangan biarkan `admin_password` kosong di `data/desa_data.json` saat situs sudah online. Gunakan *hash* (`password_hash()`) untuk keamanan lebih baik.
* **Data Sensitif**: File `data/fonnte_config.php` dan `data/wa_log.txt` sudah dikecualikan melalui `.gitignore`. Hindari mempublikasikan data pribadi penduduk (`data/penduduk.json`) pada repositori publik.
* **Paket ZIP**: Sebelum menjalankan `build_zip.php` untuk distribusi, pastikan konfigurasi token dan log WA tidak ikut terbungkus ke dalam arsip.