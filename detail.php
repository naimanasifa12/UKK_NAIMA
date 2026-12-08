<?php // Awal kode PHP
require 'fungsi.php'; // Memanggil file fungsi
$index = filter_input(INPUT_GET, 'index', FILTER_VALIDATE_INT); // Ambil nomor index dari URL
if (!is_int($index) || !isset($_SESSION['siswa'][$index])) { // Jika data tidak ditemukan
    header('Location: index.php'); // Kembali ke halaman utama
    exit; // Hentikan program
} // Akhir pengecekan
$s = $_SESSION['siswa'][$index]; // Ambil data siswa terpilih
?>
<!DOCTYPE html> <!-- Dokumen HTML5 -->
<html lang="id"> <!-- Bahasa Indonesia -->
<head> <!-- Awal head -->
    <meta charset="UTF-8"> <!-- Format karakter -->
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Responsif -->
    <title>Detail Nilai Siswa</title> <!-- Judul tab -->
    <link rel="stylesheet" href="style.css"> <!-- Memanggil CSS -->
</head> <!-- Akhir head -->
<body> <!-- Awal body -->
    <h2>Detail Nilai Siswa</h2> <!-- Judul halaman -->
    <div class="tabel"> <!-- Pembungkus tabel -->
    <table> <!-- Awal tabel -->
        <tr><th>Nama</th><th>Matematika</th><th>Bahasa</th><th>IPA</th><th>Total</th><th>Tertinggi</th><th>Terendah</th><th>Rata-rata</th><th>Keterangan</th></tr> <!-- Kepala tabel -->
        <tr> <!-- Baris data -->
            <td><?= htmlspecialchars($s['nama']) ?></td> <!-- Nama -->
            <td><?= $s['mtk'] ?></td> <!-- Nilai MTK -->
            <td><?= $s['bahasa'] ?></td> <!-- Nilai Bahasa -->
            <td><?= $s['ipa'] ?></td> <!-- Nilai IPA -->
            <td><?= hitungTotal($s) ?></td> <!-- Total -->
            <td><?= nilaiTertinggi($s) ?></td> <!-- Tertinggi -->
            <td><?= nilaiTerendah($s) ?></td> <!-- Terendah -->
            <td><?= number_format(hitungRata($s), 2) ?></td> <!-- Rata-rata -->
            <td class="<?= warna($s) ?>"><?= keterangan($s) ?></td> <!-- Keterangan -->
        </tr> <!-- Akhir baris -->
    </table> <!-- Akhir tabel -->
    </div> <!-- Akhir pembungkus -->
    <p><a href="index.php">Kembali</a></p> <!-- Link kembali -->
</body> <!-- Akhir body -->
</html> <!-- Akhir HTML -->
