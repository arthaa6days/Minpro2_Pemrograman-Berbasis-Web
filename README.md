# 🚀 Modern Portfolio MVC - Dynamic System

Sebuah aplikasi web portofolio profesional yang dibangun dengan arsitektur **MVC (Model-View-Controller)**, sistem manajemen data dinamis, dan antarmuka yang modern serta responsif.

## 📌 Deskripsi Umum
Project ini merupakan transformasi dari website statis menjadi platform dinamis yang memungkinkan pengguna (admin) mengelola konten portofolio seperti profil, keahlian, pengalaman kerja, dan sertifikat melalui dashboard admin khusus tanpa menyentuh kode program.

---

## ✨ Fitur Unggulan

### 🛡️ 1. Arsitektur MVC yang Terstruktur
Proyek ini diorganisir menggunakan pola desain MVC untuk pemisahan logika yang bersih:
- **Models**: Menangani semua interaksi database (CRUD).
- **Views**: Terbagi menjadi `landingpage` untuk pengunjung dan `adminpage` untuk manajemen data.
- **Controllers**: Otak aplikasi yang menjembatani data dari Model ke tampilan View.

### 🔐 2. Custom Admin URL (Obscurity)
Keamanan melalui jalur akses unik. Halaman admin tidak diakses melalui `admin.php`, melainkan melalui URL kustom:
- **Akses Admin**: `yourdomain.com/arthaa`
- Fitur ini diimplementasikan menggunakan **URL Rewriting (.htaccess)**.

### 📊 3. Dashboard Admin Modern
Antarmuka admin dirancang dengan palet warna yang selaras dengan landing page:
- **Manajemen Profil**: Ubah nama, headline, "About Me", hingga foto profil secara real-time.
- **Skill Management**: Tambah dan hapus keahlian dengan indikator bar progres.
- **Experience Timeline**: Kelola riwayat karir dan organisasi.
- **Certificate Gallery**: Unggah dan kelola sertifikat dengan sistem manajemen file otomatis.

### 🖼️ 4. Intelligent File Handling
Sistem manajemen file yang cerdas dan aman:
- **Limitasi Ekstensi**: Membatasi unggahan hanya untuk format `PNG`, `JPG/JPEG`, `HEIC`, dan `WEBP`.
- **Auto-Cleanup**: Sistem otomatis menghapus file lama dari server saat foto profil diganti atau sertifikat dihapus untuk menghemat ruang penyimpanan.

### 🔔 5. Notifikasi SweetAlert2
Interaksi pengguna yang lebih baik dengan pop-up modern:
- Notifikasi sukses/gagal yang elegan saat melakukan manipulasi data (Tambah/Update/Hapus).
- Pesan kesalahan yang informatif (misal: "Format file tidak didukung").

### 🖱️ 6. Smart Navbar Interaction
Logika navigasi yang intuitif:
- **Hide on Scroll Down**: Navbar otomatis tersembunyi saat pengguna membaca konten ke bawah.
- **Show on Scroll Up**: Navbar muncul kembali secara halus saat pengguna ingin berpindah menu.

---

## 🛠️ Stack Teknologi
- **Core**: PHP 8.x (Procedural to OOP Hybrid)
- **Database**: MySQLi
- **Frontend Framework**: Vue.js 3 (Progressive Enhancement)
- **Styling**: Bootstrap 5, Custom CSS, Google Fonts (Poppins & Plus Jakarta Sans)
- **Icons**: Font Awesome 6
- **Pop-up**: SweetAlert2
- **Server Configuration**: Apache (.htaccess)

---

## 📅 Progres Pengerjaan Hari Ini
1.  **Migrasi Database**: Mengubah data *hardcoded* menjadi data dinamis dari MySQL.
2.  **Refactoring MVC**: Memisahkan kode menjadi struktur Model-View-Controller.
3.  **UI/UX Admin**: Redesain total dashboard admin agar selaras dengan branding website.
4.  **Routing & Security**: Implementasi URL `/arthaa` dan pembersihan link navigasi admin di frontend.
5.  **Validasi & Error Handling**: Penambahan limitasi format file dan integrasi notifikasi pop-up.
6.  **Optimasi Navigasi**: Implementasi logika JavaScript untuk *scroll-to-hide* pada navbar.

---

## 🚀 Cara Instalasi
1.  Clone repository ke folder `htdocs` atau `www`.
2.  Import file `database.sql` menggunakan phpMyAdmin.
3.  Sesuaikan kredensial database di file `koneksi.php`.
4.  Pastikan modul `mod_rewrite` di Apache Anda aktif.
5.  Akses website di `localhost/Minpro 1`.

---
© 2026 Muhammad Rifqi Jastiartha.
