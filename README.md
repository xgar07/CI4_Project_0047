# CI4_Project_0047 - Integrasi CodeIgniter 4 & AdminLTE v4

Tugas Praktikum Pemrograman Web — Integrasi framework **CodeIgniter 4** dengan template **AdminLTE v4 (Bootstrap 5)** menggunakan arsitektur View Layouts modular dan clean routing tanpa `index.php`.

## Informasi Mahasiswa
- **Nama:** Muhammad Figar
- **NIM:** 25.230.0047
- **Kelas:** 3P51A — Sistem Informasi (Institut Widya Pratama)

## Struktur View Modular (`app/Views/`)
- `layout/header.php` — Tag `<head>` dan pemanggilan CSS AdminLTE v4
- `layout/topbar.php` — Navbar atas, tombol toggle sidebar responsif, dan profil user
- `layout/sidebar.php` — Menu navigasi samping dinamis
- `layout/footer.php` — Copyright dan pemanggilan bundle JavaScript
- `layout/main.php` — Kerangka utama dengan `$this->include()` dan `$this->renderSection('content')`
- `dashboard.php` & `profil.php` — Halaman dinamis yang mewarisi `layout/main`

