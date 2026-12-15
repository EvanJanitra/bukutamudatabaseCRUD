<?php
include "koneksi.php";
include "fungsi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan form untuk mengirim data.");
}

$nama  = ambil_teks("nama");
$email = ambil_teks("email");
$pesan = ambil_teks("pesan");
if ($nama === null || $email === null || $pesan === null) {
    http_response_code(400);
    exit("Semua isian harus berupa teks.");
}

$errors = validasi_tamu($nama, $email, $pesan);
$berhasil = false;

if ($errors) {
    http_response_code(422);
} else {
    $query = mysqli_prepare($koneksi,
        "INSERT INTO tamu (nama, email, pesan) VALUES (?, ?, ?)");
    if ($query) {
        mysqli_stmt_bind_param($query, "sss", $nama, $email, $pesan);
        $berhasil = mysqli_stmt_execute($query);
        mysqli_stmt_close($query);
    }
    if (!$berhasil) {
        http_response_code(500);
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Hasil Input</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main class="kartu hasil">
<?php if ($errors): ?>
  <div class="ikon gagal"><svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="24"/><path d="M17 17l18 18M35 17L17 35"/></svg></div>
  <h1>Periksa kembali isian</h1>
  <ul class="daftar-error">
  <?php foreach ($errors as $error): ?>
    <li><?= e($error) ?></li>
  <?php endforeach; ?>
  </ul>
<?php elseif ($berhasil): ?>
  <div class="ikon sukses" data-confetti><svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="24"/><path d="M14 27l8 8 16-17"/></svg></div>
  <h1>Data berhasil disimpan</h1>
  <div class="rincian">
    <p><strong>Nama:</strong> <?= e($nama) ?></p>
    <p><strong>Email:</strong> <?= e($email) ?></p>
    <p><strong>Pesan:</strong></p>
    <p class="pesan"><?= e($pesan) ?></p>
  </div>
<?php else: ?>
  <div class="ikon gagal"><svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="24"/><path d="M17 17l18 18M35 17L17 35"/></svg></div>
  <h1>Data gagal disimpan</h1>
  <p>Periksa apakah MySQL menyala dan nama tabel <code>tamu</code> sudah benar.</p>
<?php endif; ?>
  <div class="aksi-baris">
    <a class="tombol utama" href="tambah_data.php">Tambah lagi</a>
    <a class="tombol sekunder" href="data_tamu.php">Lihat data tamu</a>
  </div>
</main>
<script src="script.js"></script>
</body>
</html>
