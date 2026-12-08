<?php // Awal kode PHP
require 'fungsi.php'; // Memanggil file fungsi

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Jika form dikirim
    $nama = trim($_POST['nama'] ?? ''); // Ambil nama tanpa spasi berlebih
    $data = ['nama' => $nama]; // Siapkan data siswa baru
    $valid = $nama !== ''; // Nama tidak boleh kosong
    foreach (['mtk', 'bahasa', 'ipa'] as $mapel) { // Periksa setiap mapel
        $nilai = filter_input(INPUT_POST, $mapel, FILTER_VALIDATE_FLOAT); // Ambil nilai berupa angka
        if (!is_float($nilai) || $nilai < 0 || $nilai > 100) { // Nilai harus 0 sampai 100
            $valid = false; // Tandai tidak valid
        } // Akhir pengecekan nilai
        $data[$mapel] = $nilai; // Masukkan nilai ke data
    } // Akhir perulangan
    if ($valid) { // Jika semua input benar
        $_SESSION['siswa'][] = $data; // Simpan data ke session
    } // Akhir penyimpanan
    header('Location: index.php'); // Muat ulang agar data tidak terkirim dua kali
    exit; // Hentikan program
} // Akhir proses form

$siswa = $_SESSION['siswa']; // Ambil semua data siswa
?>
<!DOCTYPE html> <!-- Dokumen HTML5 -->
<html lang="id"> <!-- Bahasa Indonesia -->
<head> <!-- Awal head -->
    <meta charset="UTF-8"> <!-- Format karakter -->
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Responsif -->
    <title>Aplikasi Pengolahan Nilai Ujian</title> <!-- Judul tab -->
    <link rel="stylesheet" href="style.css"> <!-- Memanggil CSS -->
</head> <!-- Akhir head -->
<body> <!-- Awal body -->
    <header> <!-- Kop aplikasi -->
        <img src="logo smk.png" alt="logo smk.png"> <!-- Logo sekolah -->
        <h1>Aplikasi Pengolahan Nilai Ujian<br>SMK Negeri 1 Tengaran</h1> <!-- Judul -->
        <p>Jl. Darun Na'im Desa Karangduren Kec. Tengaran Kab. Semarang</p> <!-- Alamat -->
    </header> <!-- Akhir kop -->
    <form method="post"> <!-- Form input nilai -->
        <label>Nama Siswa: <input type="text" name="nama" required></label> <!-- Input nama -->
        <label>Nilai Matematika: <input type="number" name="mtk" min="0" max="100" step="any" required></label> <!-- Input MTK -->
        <label>Nilai Bahasa: <input type="number" name="bahasa" min="0" max="100" step="any" required></label> <!-- Input Bahasa -->
        <label>Nilai IPA: <input type="number" name="ipa" min="0" max="100" step="any" required></label> <!-- Input IPA -->
        <button type="submit">Tambah Data</button> <!-- Tombol simpan -->
    </form> <!-- Akhir form -->
<?php if (!empty($siswa)): // Daftar hanya tampil jika sudah ada data ?>
    <h2>Daftar Nilai Siswa</h2> <!-- Judul tabel -->
    <div class="tabel"> <!-- Pembungkus tabel -->
    <table> <!-- Awal tabel -->
        <tr><th>No</th><th>Nama</th><th>Matematika</th><th>Bahasa</th><th>IPA</th><th>Rata-rata</th><th>Keterangan</th><th>Detail</th></tr> <!-- Kepala tabel -->
        <?php foreach ($siswa as $i => $s): // Ulangi setiap siswa ?>
        <tr> <!-- Baris data -->
            <td><?= $i + 1 ?></td> <!-- Nomor -->
            <td><?= htmlspecialchars($s['nama']) ?></td> <!-- Nama (aman dari XSS) -->
            <td><?= $s['mtk'] ?></td> <!-- Nilai MTK -->
            <td><?= $s['bahasa'] ?></td> <!-- Nilai Bahasa -->
            <td><?= $s['ipa'] ?></td> <!-- Nilai IPA -->
            <td><?= number_format(hitungRata($s), 2) ?></td> <!-- Rata-rata -->
            <td class="<?= warna($s) ?>"><?= keterangan($s) ?></td> <!-- Keterangan -->
            <td><a href="detail.php?index=<?= $i ?>">Detail</a></td> <!-- Link detail -->
        </tr> <!-- Akhir baris -->
        <?php endforeach; // Akhir perulangan ?>
    </table> <!-- Akhir tabel -->
    </div> <!-- Akhir pembungkus -->
    <?php $rata = array_map('hitungRata', $siswa); // Kumpulkan semua rata-rata ?>
    <p>Rata-rata tertinggi: <b><?= number_format(max($rata), 2) ?></b></p> <!-- Tertinggi di kelas -->
    <p>Rata-rata terendah: <b><?= number_format(min($rata), 2) ?></b></p> <!-- Terendah di kelas -->
<?php endif; // Akhir pengecekan data ?>
</body> <!-- Akhir body -->
</html> <!-- Akhir HTML -->
