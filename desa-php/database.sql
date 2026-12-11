-- =====================================================================
-- DATABASE WEBSITE PROFIL DESA
-- Cara pakai di XAMPP:
--   1. Nyalakan Apache dan MySQL di XAMPP Control Panel
--   2. Buka http://localhost/phpmyadmin
--   3. Pilih tab "Import", pilih file ini, lalu klik "Import"
-- Login admin awal:  username: admin   |   kata sandi: admin123
-- WAJIB ganti kata sandi setelah login pertama (menu Ganti Kata Sandi).
-- =====================================================================

CREATE DATABASE IF NOT EXISTS db_desa
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_desa;

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- Pengguna admin
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS pengguna;
CREATE TABLE pengguna (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(50)  NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  nama          VARCHAR(100) NOT NULL,
  dibuat        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Pengaturan umum desa (pasangan kunci - nilai)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS pengaturan;
CREATE TABLE pengaturan (
  kunci VARCHAR(60) NOT NULL,
  nilai TEXT NULL,
  PRIMARY KEY (kunci)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Perangkat desa
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS perangkat;
CREATE TABLE perangkat (
  id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama    VARCHAR(120) NOT NULL,
  jabatan VARCHAR(120) NOT NULL,
  foto    VARCHAR(120) NULL,
  urutan  INT NOT NULL DEFAULT 0,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Layanan desa
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS layanan;
CREATE TABLE layanan (
  id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  judul     VARCHAR(150) NOT NULL,
  slug      VARCHAR(170) NOT NULL,
  ikon      VARCHAR(10)  NULL,
  ringkasan VARCHAR(255) NULL,
  isi       TEXT NULL,
  syarat    TEXT NULL,
  aktif     TINYINT(1) NOT NULL DEFAULT 1,
  urutan    INT NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_layanan_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Potensi desa
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS potensi;
CREATE TABLE potensi (
  id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  judul     VARCHAR(150) NOT NULL,
  slug      VARCHAR(170) NOT NULL,
  kategori  VARCHAR(60)  NULL,
  deskripsi TEXT NULL,
  foto      VARCHAR(120) NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_potensi_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Berita dan kegiatan
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS berita;
CREATE TABLE berita (
  id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  judul     VARCHAR(200) NOT NULL,
  slug      VARCHAR(220) NOT NULL,
  ringkasan VARCHAR(300) NULL,
  isi       MEDIUMTEXT NULL,
  foto      VARCHAR(120) NULL,
  tanggal   DATE NOT NULL,
  status    ENUM('terbit','draft') NOT NULL DEFAULT 'terbit',
  dibuat    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_berita_slug (slug),
  KEY idx_berita_status_tanggal (status, tanggal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Pesan dari pengunjung (formulir Kontak)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS pesan;
CREATE TABLE pesan (
  id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama   VARCHAR(100) NOT NULL,
  kontak VARCHAR(100) NULL,
  isi    TEXT NOT NULL,
  dibaca TINYINT(1) NOT NULL DEFAULT 0,
  dibuat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- DATA AWAL (contoh). Semua bisa diubah lewat panel admin.
-- =====================================================================

-- Admin awal: admin / admin123  (hash bcrypt)
INSERT INTO pengguna (username, password_hash, nama) VALUES
('admin', '$2y$10$PjVx51I0z6w8NvIuuzeaoOFkD4tP9QbhzDgdzMioFoBsGmVVK/5Sq', 'Administrator');

INSERT INTO pengaturan (kunci, nilai) VALUES
('nama_desa',       'Desa Wusa'),
('kecamatan',       '[Nama Kecamatan]'),
('kabupaten',       '[Nama Kabupaten/Kota]'),
('provinsi',        'Sulawesi Utara'),
('tagline',         'Terwujudnya desa yang maju, mandiri, dan sejahtera.'),
('sejarah',         'Tulis sejarah singkat desa di sini. Minta bahan dari perangkat desa atau tokoh masyarakat.'),
('visi',            'Terwujudnya desa yang maju, mandiri, dan sejahtera.'),
('misi',            'Meningkatkan kualitas pelayanan publik kepada masyarakat.\nMengembangkan potensi ekonomi dan UMKM desa.\nMemperkuat kebersamaan dan gotong royong warga.'),
('batas_utara',     '[Berbatasan dengan ...]'),
('batas_selatan',   '[Berbatasan dengan ...]'),
('batas_timur',     '[Berbatasan dengan ...]'),
('batas_barat',     '[Berbatasan dengan ...]'),
('penduduk',        '0'),
('laki_laki',       '0'),
('perempuan',       '0'),
('kepala_keluarga', '0'),
('jumlah_dusun',    '0'),
('luas_wilayah',    ''),
('alamat',          '[Alamat kantor desa]'),
('telepon',         ''),
('email',           ''),
('whatsapp',        ''),
('jam_pelayanan',   'Senin - Jumat, 08.00 - 15.00 WITA'),
('facebook',        ''),
('instagram',       ''),
('peta_embed',      ''),
('logo',            ''),
('hero_gambar',     '');

INSERT INTO perangkat (nama, jabatan, foto, urutan) VALUES
('[Nama Kepala Desa/Hukum Tua]', 'Kepala Desa / Hukum Tua', NULL, 1),
('[Nama Sekretaris Desa]',       'Sekretaris Desa',          NULL, 2),
('[Nama Kaur/Kasi]',             'Kepala Urusan / Kepala Seksi', NULL, 3);

INSERT INTO layanan (judul, slug, ikon, ringkasan, isi, syarat, aktif, urutan) VALUES
('Surat Keterangan Domisili', 'surat-keterangan-domisili', '🏠',
 'Surat yang menerangkan tempat tinggal warga.',
 'Surat keterangan domisili diterbitkan oleh pemerintah desa bagi warga yang tinggal di wilayah desa.',
 'Surat pengantar dari ketua jaga/RT\nFotokopi KTP\nFotokopi Kartu Keluarga', 1, 1),
('Surat Keterangan Tidak Mampu', 'surat-keterangan-tidak-mampu', '❤️',
 'Surat untuk warga yang membutuhkan keterangan kondisi ekonomi.',
 'Surat keterangan ini digunakan, misalnya, untuk keperluan bantuan pendidikan atau kesehatan.',
 'Surat pengantar dari ketua jaga/RT\nFotokopi KTP\nFotokopi Kartu Keluarga', 1, 2),
('Surat Pengantar KTP/KK', 'surat-pengantar-ktp-kk', '👥',
 'Pengantar pengurusan KTP atau Kartu Keluarga.',
 'Surat pengantar dari desa untuk mengurus KTP atau KK di kantor kependudukan.',
 'Fotokopi dokumen pendukung yang relevan\nSurat pengantar dari ketua jaga/RT', 1, 3),
('Posyandu', 'posyandu', '❤️',
 'Informasi jadwal dan kegiatan posyandu desa.',
 'Posyandu melayani kesehatan ibu dan anak. Isi jadwal dan lokasi posyandu desa di sini.',
 'Membawa buku KIA/KMS\nMembawa anak balita', 1, 4);

INSERT INTO potensi (judul, slug, kategori, deskripsi, foto) VALUES
('Pertanian', 'pertanian', 'Pertanian', 'Contoh: kelapa, cengkih, padi, sayuran. Isi dengan potensi pertanian desa.', NULL),
('Perikanan', 'perikanan', 'Perikanan', 'Contoh: ikan tangkap dan budidaya. Isi dengan potensi perikanan desa.', NULL),
('Wisata dan Budaya', 'wisata-dan-budaya', 'Wisata', 'Contoh: pantai, kuliner khas, tradisi. Isi dengan potensi wisata dan budaya desa.', NULL);

INSERT INTO berita (judul, slug, ringkasan, isi, foto, tanggal, status) VALUES
('Posko KKT 150 Universitas Sam Ratulangi', 'posko-kkt-150',
 'Mahasiswa KKT 150 Unsrat mulai menjalankan program kerja di desa.',
 'Mahasiswa KKT 150 Universitas Sam Ratulangi mulai menjalankan program kerja di desa.\n\nGanti teks ini dengan isi berita yang sebenarnya.',
 NULL, '2026-11-23', 'terbit'),
('Sensus Desa oleh Mahasiswa KKT 150', 'sensus-desa-kkt-150',
 'Kegiatan pendataan desa bersama masyarakat.',
 'Kegiatan sensus desa dilakukan bersama masyarakat.\n\nGanti teks ini dengan isi berita yang sebenarnya.',
 NULL, '2026-11-26', 'terbit');
