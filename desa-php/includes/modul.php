<?php
/**
 * Konfigurasi modul admin (berita, perangkat, layanan, potensi).
 * Nama tabel dan kolom HANYA diambil dari daftar ini, bukan dari input pengguna,
 * sehingga aman dari SQL injection lewat nama kolom.
 *
 * Jenis field: text, textarea, textarea_besar, date, number, image, select, checkbox
 */
return [
    'berita' => [
        'tabel'  => 'berita',
        'judul'  => 'Berita',
        'urut'   => 'tanggal DESC, id DESC',
        'slug'   => 'judul',
        'kolom'  => ['judul' => 'Judul', 'tanggal' => 'Tanggal', 'status' => 'Status'],
        'field'  => [
            ['name' => 'judul',     'label' => 'Judul',     'type' => 'text', 'required' => true, 'max' => 200],
            ['name' => 'tanggal',   'label' => 'Tanggal',   'type' => 'date', 'required' => true],
            ['name' => 'ringkasan', 'label' => 'Ringkasan singkat', 'type' => 'textarea', 'max' => 300],
            ['name' => 'isi',       'label' => 'Isi berita (pisahkan paragraf dengan baris kosong)', 'type' => 'textarea_besar'],
            ['name' => 'foto',      'label' => 'Foto',      'type' => 'image'],
            ['name' => 'status',    'label' => 'Status',    'type' => 'select',
             'options' => ['terbit' => 'Terbit', 'draft' => 'Draft (disembunyikan)']],
        ],
    ],
    'perangkat' => [
        'tabel'  => 'perangkat',
        'judul'  => 'Perangkat Desa',
        'urut'   => 'urutan, id',
        'kolom'  => ['nama' => 'Nama', 'jabatan' => 'Jabatan', 'urutan' => 'Urutan'],
        'field'  => [
            ['name' => 'nama',    'label' => 'Nama',    'type' => 'text', 'required' => true, 'max' => 120],
            ['name' => 'jabatan', 'label' => 'Jabatan', 'type' => 'text', 'required' => true, 'max' => 120],
            ['name' => 'foto',    'label' => 'Foto',    'type' => 'image'],
            ['name' => 'urutan',  'label' => 'Urutan tampil (angka kecil tampil lebih dulu)', 'type' => 'number'],
        ],
    ],
    'layanan' => [
        'tabel'  => 'layanan',
        'judul'  => 'Layanan',
        'urut'   => 'urutan, id',
        'slug'   => 'judul',
        'kolom'  => ['judul' => 'Judul', 'aktif' => 'Aktif', 'urutan' => 'Urutan'],
        'field'  => [
            ['name' => 'judul',     'label' => 'Nama layanan', 'type' => 'text', 'required' => true, 'max' => 150],
            ['name' => 'ikon',      'label' => 'Ikon (satu emoji, contoh: 🏠)', 'type' => 'text', 'max' => 10],
            ['name' => 'ringkasan', 'label' => 'Ringkasan singkat', 'type' => 'text', 'max' => 255],
            ['name' => 'isi',       'label' => 'Penjelasan layanan', 'type' => 'textarea_besar'],
            ['name' => 'syarat',    'label' => 'Persyaratan (satu baris = satu syarat)', 'type' => 'textarea'],
            ['name' => 'aktif',     'label' => 'Tampilkan di website', 'type' => 'checkbox'],
            ['name' => 'urutan',    'label' => 'Urutan tampil', 'type' => 'number'],
        ],
    ],
    'potensi' => [
        'tabel'  => 'potensi',
        'judul'  => 'Potensi Desa',
        'urut'   => 'id',
        'slug'   => 'judul',
        'kolom'  => ['judul' => 'Judul', 'kategori' => 'Kategori'],
        'field'  => [
            ['name' => 'judul',     'label' => 'Judul', 'type' => 'text', 'required' => true, 'max' => 150],
            ['name' => 'kategori',  'label' => 'Kategori (contoh: Pertanian, Wisata)', 'type' => 'text', 'max' => 60],
            ['name' => 'deskripsi', 'label' => 'Deskripsi', 'type' => 'textarea_besar'],
            ['name' => 'foto',      'label' => 'Foto', 'type' => 'image'],
        ],
    ],
];
