Aplikasi Antrian (PHP + MySQL + Bootstrap)

Ringkasan singkat dan petunjuk cepat kustomisasi Bootstrap.

Setup:

1. Impor `schema.sql` ke database MySQL.
2. Update koneksi di `config/koneksi.php` sesuai environment Anda.
3. Letakkan folder `antrian` di webroot (contoh: `c:/xampp/htdocs/webpro/antrian`).

Files penting:
- `config/koneksi.php` — koneksi DB
- `pengunjung/ambil_antrian.php` — pengunjung ambil nomor
- `petugas/panggil.php` — petugas memanggil/selesai/lewati
- `display/index.php` — tampilan publik (auto-refresh)
- `admin/loket.php` — kelola loket

Customizing Bootstrap — highlight
- Cara cepat (tanpa build tools): override CSS rules di `assets/css/custom.css`.
  - Urutan: masukkan CDN Bootstrap di `<head>`, lalu `custom.css` setelahnya.
  - Contoh: ganti warna primer:
    - Tambahkan `:root { --bs-primary: #2b8a3e; }` di `custom.css` — modern Bootstrap memakai CSS variables.
  - Tip tombol: `.btn-primary { background-color:#2b8a3e; border-color:#276f33; }`

- Cara lebih kuat (direkomendasikan): gunakan SCSS Bootstrap.
  - Install Bootstrap source, edit `_variables.scss`, compile SCSS menjadi CSS.
  - Jika ingin saya tambahkan contoh SCSS + npm workflow, beritahu saya.

Catatan keamanan & production:
- Gunakan `password_hash()` / `password_verify()` untuk password.
- Tutup akses file config yang tidak perlu.

Selanjutnya saya bisa: menjalankan migrasi SQL, menambahkan user default, atau menambahkan voice/TTS.
