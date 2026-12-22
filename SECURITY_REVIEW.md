# Catatan Pemeriksaan dan Perbaikan Keamanan

## Hasil pemeriksaan awal

- Tidak ditemukan pola backdoor PHP umum pada kode awal, seperti `eval`, `base64_decode`, `gzinflate`, atau pemanggilan perintah shell.
- `assets/adhoy.gif` teridentifikasi sebagai gambar GIF89a berukuran 600 × 470. Pemeriksaan statis ini bukan jaminan bahwa file tidak mengandung steganografi atau konten berbahaya lain.
- ZIP berisi source PHP dan satu aset GIF; tidak ada file installer atau executable terpisah yang terlihat pada daftar arsip.

## Perbaikan yang diterapkan

1. Prepared statements pada proses login, pengambilan komponen, penyimpanan hasil, edit, dan hapus untuk mengurangi risiko SQL injection.
2. HTML escaping untuk data dari database/user agar karakter HTML tidak dieksekusi sebagai markup/script (XSS).
3. Token CSRF pada login, analisis, edit, hapus, dan logout.
4. Penghapusan data dan logout tidak lagi menggunakan tautan GET.
5. Session ID diperbarui sesudah login; cookie sesi menggunakan HttpOnly, SameSite, dan Secure saat HTTPS; sesi idle berakhir setelah 30 menit.
6. Password lama plain-text tetap bisa dipakai sekali untuk login dan akan dicoba ditingkatkan ke `password_hash`. Kolom `users.password` perlu `VARCHAR(255)`.
7. Kredensial database dapat diatur melalui environment variables, dan aturan Apache ditambahkan untuk mengurangi akses langsung ke file konfigurasi/sensitif.
8. Tombol `Save Changes` pada halaman edit diperbaiki menjadi tombol submit form.

## Hasil verifikasi

- Seluruh file PHP lolos `php -l` (tidak ada syntax error).
- Helper token CSRF dan escaping diuji secara lokal.
- Pemeriksaan statis tidak menemukan query DML yang menggabungkan input pengguna secara langsung; nama tabel dinamis pada `hasil.php` dibatasi oleh allowlist tetap.
- Pengujian HTTP/login/CRUD belum dapat dilakukan di lingkungan pemeriksaan karena ekstensi PHP `mysqli` dan database proyek tidak tersedia. Jalankan pengujian akhir di server lokal yang terhubung ke database `analisis`.

## Sebelum dipakai di server publik

- Pastikan skema database cocok dengan query proyek dan `users.password` berukuran `VARCHAR(255)`.
- Backup database sebelum login pertama (karena password legacy mungkin diubah menjadi hash).
- Ganti akun database root/password kosong dengan user database khusus dan password kuat.
- Aktifkan HTTPS serta terapkan aturan akses setara jika server bukan Apache.
