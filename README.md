# Project_PWD_Analisis-Spek-Laptop

Speclitic — aplikasi analisis spesifikasi laptop menggunakan PHP dan MySQL.

## Persiapan lokal

1. Gunakan PHP 8.1+ dengan ekstensi `mysqli` aktif.
2. Jalankan MySQL/MariaDB dan siapkan database bernama `analisis` beserta tabel `users`, `processor`, `gpu`, `ram`, `storage`, dan `laptop` seperti skema proyek yang sudah kamu gunakan.
3. Secara default, konfigurasi mempertahankan pengaturan lokal dari versi awal: host `localhost`, port MySQL `8111`, user `root`, password kosong, database `analisis`.
4. Bila konfigurasi server berbeda, atur environment variable `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, dan `DB_NAME`.
5. Letakkan folder proyek di document root web server, lalu buka `front/index.php`.
6. Halaman admin/login ada di `back/login.php`. Gunakan akun admin yang sudah ada pada tabel `users`.

Contoh menjalankan server PHP bawaan dari direktori proyek:

```bash
php -S localhost:8000
```

Kemudian buka `http://localhost:8000/front/index.php`. Pastikan MySQL berjalan dan port database sesuai konfigurasi.

## Catatan keamanan

- Query yang menerima input pengguna telah memakai prepared statements.
- Output dari database ditampilkan dengan HTML escaping untuk mengurangi risiko XSS.
- Form login, analisis, edit, hapus, dan logout dilindungi token CSRF.
- ID sesi diperbarui setelah login, cookie sesi memakai HttpOnly dan SameSite, serta sesi admin berakhir setelah 30 menit tidak aktif.
- Password baru/sebagian akun lama menggunakan `password_hash` / `password_verify`. Jika akun lama masih menyimpan password teks biasa, login pertama akan mencoba mengubahnya menjadi hash. Pastikan kolom `users.password` berukuran `VARCHAR(255)` agar hash dapat disimpan.
- Untuk server publik, jangan memakai user database `root` dengan password kosong. Buat akun database khusus dengan hak akses minimum, gunakan HTTPS, dan isi kredensial melalui environment variable.
- Aturan `.htaccess` membantu Apache menutup akses langsung ke folder konfigurasi dan file sensitif. Jika memakai Nginx atau server lain, terapkan aturan yang setara di konfigurasi server.

## Batas pemeriksaan

Versi ZIP yang diperbaiki tidak menyertakan dump database, sehingga kompatibilitas nama kolom dan pengujian alur login/CRUD secara langsung tetap perlu dicocokkan dengan database lokalmu. File PHP sudah diperiksa sintaksnya; uji runtime penuh membutuhkan ekstensi `mysqli` dan database proyek.
