<?php
include "koneksi.php";
include "fungsi.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$stmt = mysqli_prepare($koneksi, "SELECT * FROM tamu WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$tamu = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$tamu) {
    http_response_code(404);
    die("Data tamu tidak ditemukan. <a href='data_tamu.php'>Kembali</a>");
}

$nilai  = $tamu;
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = ambil_teks("nama");
    $email = ambil_teks("email");
    $pesan = ambil_teks("pesan");
    if ($nama === null || $email === null || $pesan === null) {
        http_response_code(400);
        exit("Semua isian harus berupa teks.");
    }
    $nilai  = ["nama" => $nama, "email" => $email, "pesan" => $pesan];
    $errors = validasi_tamu($nama, $email, $pesan);

    if ($errors) {
        http_response_code(422);
    } else {
        $query = mysqli_prepare($koneksi,
            "UPDATE tamu SET nama = ?, email = ?, pesan = ? WHERE id = ?");
        $ok = false;
        if ($query) {
            mysqli_stmt_bind_param($query, "sssi", $nama, $email, $pesan, $id);
            $ok = mysqli_stmt_execute($query);
            mysqli_stmt_close($query);
        }
        header("Location: data_tamu.php?status=" . ($ok ? "diubah" : "gagal"));
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Koreksi Tamu</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main class="kartu">
  <h1>Koreksi data tamu</h1>
  <?php if ($errors): ?>
  <ul class="daftar-error">
    <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
  </ul>
  <?php endif; ?>
  <form method="post">
    <label for="nama">Nama</label>
    <input id="nama" name="nama" type="text" required maxlength="80" value="<?= e($nilai["nama"]) ?>">

    <label for="email">Email</label>
    <input id="email" name="email" type="email" required maxlength="120" value="<?= e($nilai["email"]) ?>">

    <label for="pesan">Pesan maksimal 500 karakter</label>
    <textarea id="pesan" name="pesan" rows="5" required maxlength="500"><?= e($nilai["pesan"]) ?></textarea>

    <button type="submit" class="tombol utama penuh">Simpan perubahan</button>
  </form>
  <a class="tautan" href="data_tamu.php">Kembali ke data tamu</a>
</main>
<script src="script.js"></script>
</body>
</html>
