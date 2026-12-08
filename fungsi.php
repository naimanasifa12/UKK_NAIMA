<?php // Awal kode PHP
session_start(); // Memulai session untuk menyimpan data siswa

if (!isset($_SESSION['siswa'])) { // Jika data siswa belum ada
    $_SESSION['siswa'] = []; // Buat array kosong (tanpa data contoh)
} // Akhir pengecekan

function hitungTotal($s) { // Fungsi menghitung nilai total
    return $s['mtk'] + $s['bahasa'] + $s['ipa']; // Jumlahkan tiga nilai
} // Akhir fungsi

function hitungRata($s) { // Fungsi menghitung rata-rata
    return hitungTotal($s) / 3; // Total dibagi 3 mapel
} // Akhir fungsi

function nilaiTertinggi($s) { // Fungsi mencari nilai tertinggi siswa
    return max($s['mtk'], $s['bahasa'], $s['ipa']); // Ambil nilai terbesar
} // Akhir fungsi

function nilaiTerendah($s) { // Fungsi mencari nilai terendah siswa
    return min($s['mtk'], $s['bahasa'], $s['ipa']); // Ambil nilai terkecil
} // Akhir fungsi

function keterangan($s) { // Fungsi menentukan kelulusan
    return hitungRata($s) >= 70 ? 'Lulus' : 'Tidak Lulus'; // Lulus jika rata-rata >= 70
} // Akhir fungsi

function warna($s) { // Fungsi menentukan class warna keterangan
    return hitungRata($s) >= 70 ? 'lulus' : 'gagal'; // Hijau atau merah
} // Akhir fungsi
