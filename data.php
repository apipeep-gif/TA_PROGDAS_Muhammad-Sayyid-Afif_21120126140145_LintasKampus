<?php
/* ===== MODUL 1: VARIABEL, KONSTANTA, ARRAY ===== */
const BATAS = 5;   // maksimal isi riwayat dan agenda

// nama lokasi => [nama class, deskripsi]
$dataLokasi = [
    'Gerbang Utama'               => ['Fasilitas', 'Pintu masuk utama kampus Undip Tembalang.'],
    'Rektorat'                    => ['Fasilitas', 'Gedung Widya Puraya, pusat administrasi.'],
    'Perpustakaan Pusat'          => ['Fasilitas', 'Koleksi buku dan ruang baca mahasiswa.'],
    'Masjid Kampus'               => ['Fasilitas', 'Pusat kegiatan ibadah di kampus.'],
    'Stadion Undip'               => ['Fasilitas', 'Fasilitas olahraga dan lapangan atletik.'],
    'Fakultas Teknik'             => ['Fakultas',  'Kawasan perkuliahan dan laboratorium teknik.'],
    'Departemen Teknik Komputer'  => ['Fakultas',  'Tempat praktikum Pemrograman Dasar berlangsung.'],
    'Fakultas Ekonomika & Bisnis' => ['Fakultas',  'Gedung perkuliahan FEB Undip.'],
];
// [lokasi A, lokasi B, jarak meter]. Jarak ini perkiraan, ganti dengan data Google Maps.
$dataJalan = [
    ['Gerbang Utama', 'Rektorat', 300], ['Rektorat', 'Perpustakaan Pusat', 250],
    ['Rektorat', 'Masjid Kampus', 400], ['Perpustakaan Pusat', 'Fakultas Teknik', 500],
    ['Perpustakaan Pusat', 'Fakultas Ekonomika & Bisnis', 350], ['Masjid Kampus', 'Stadion Undip', 450],
    ['Fakultas Teknik', 'Stadion Undip', 600], ['Fakultas Ekonomika & Bisnis', 'Masjid Kampus', 300],
    ['Fakultas Teknik', 'Departemen Teknik Komputer', 150],
];