# Panduan Website Desa (PHP + MySQL)

## A. Menjalankan di XAMPP (komputer sendiri)
1. Salin folder `desa-php` ke `C:\xampp\htdocs\`.
2. Buka XAMPP Control Panel, nyalakan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, pilih `database.sql`, klik **Import**.
   (Berkas ini otomatis membuat database `db_desa`.)
4. Buka `http://localhost/desa-php/`.
5. Login admin di `http://localhost/desa-php/login.php`
   - username: `admin`
   - kata sandi: `admin123`
6. **Segera ganti kata sandi** lewat menu *Ganti Kata Sandi*.
7. Isi *Pengaturan Desa*, *Perangkat Desa*, *Layanan*, *Potensi*, dan *Berita*.

Jika muncul "Koneksi database gagal", periksa MySQL sudah menyala dan isi `config.php`.

## B. Memasang di hosting (cPanel)
1. Di cPanel > **MySQL Databases**: buat database, buat pengguna dengan kata sandi kuat, lalu hubungkan pengguna ke database (semua hak akses).
2. Di phpMyAdmin hosting: pilih database tersebut, lalu **Import** `database.sql`.
   Sebelum import, hapus dua baris paling atas yang berisi `CREATE DATABASE` dan `USE db_desa;`
   karena di hosting nama database sudah ditentukan oleh cPanel.
3. Edit `config.php`: isi `DB_NAME`, `DB_USER`, `DB_PASS` sesuai cPanel, dan ubah `DEBUG` menjadi `false`.
4. Unggah seluruh isi folder `desa-php` ke `public_html` (File Manager atau FTP).
5. Pastikan folder `uploads` bisa ditulis (izin 755, atau 775 jika unggah gagal).
6. Arahkan domain `desawusa.my.id` ke hosting, aktifkan SSL, lalu uji.

## C. Keamanan (wajib)
- Ganti kata sandi `admin123` di hari pertama.
- Jangan masukkan data pribadi warga (NIK, nomor KK) ke website.
- Buat cadangan database (Export di phpMyAdmin) secara berkala.
- Setelah tayang, `DEBUG` di `config.php` harus `false`.

## D. Struktur berkas
- `index.php`, `profil.php`, `pemerintahan.php`, `data-desa.php`, `layanan.php`, `potensi.php`, `berita.php`, `kontak.php`: halaman publik.
- `login.php`, `logout.php`, folder `admin/`: panel admin.
- `includes/`: fungsi dan tampilan bersama. `includes/modul.php` menentukan kolom formulir admin.
- `assets/`: CSS dan JavaScript. `uploads/`: foto unggahan.
