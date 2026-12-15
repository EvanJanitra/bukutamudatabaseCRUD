<?php
include "koneksi.php";
include "fungsi.php";

$data  = mysqli_query($koneksi, "SELECT * FROM tamu ORDER BY id DESC");
$total = $data ? mysqli_num_rows($data) : 0;

$status = is_string($_GET["status"] ?? null) ? $_GET["status"] : "";
$daftarStatus = [
    "diubah"  => "Data berhasil diperbarui.",
    "dihapus" => "Data berhasil dihapus.",
    "gagal"   => "Aksi gagal. Coba lagi.",
];
$notif = $daftarStatus[$status] ?? "";
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Tamu</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php if ($notif): ?>
<div class="toast" role="status"><?= e($notif) ?></div>
<?php endif; ?>

<main class="kartu lebar">
  <h1>Data Tamu</h1>
  <p class="deskripsi"><strong data-nilai="<?= (int)$total ?>">0</strong> pesan masuk</p>
  <a class="tombol utama" href="tambah_data.php">+ Tambah tamu</a>

  <div class="tabel-bungkus">
    <table>
      <thead>
        <tr><th>No</th><th>Nama</th><th>Email</th><th>Pesan</th><th>Aksi</th></tr>
      </thead>
      <tbody>
      <?php $no = 1; while ($data && ($tamu = mysqli_fetch_assoc($data))): ?>
        <tr style="--i:<?= $no ?>">
          <td><?= $no ?></td>
          <td><?= e($tamu["nama"]) ?></td>
          <td><?= e($tamu["email"]) ?></td>
          <td class="pesan-sel"><?= e($tamu["pesan"]) ?></td>
          <td class="aksi">
            <a class="tombol ubah kecil" href="koreksi.php?id=<?= (int)$tamu["id"] ?>">Koreksi</a>
            <form action="hapus.php" method="post" data-hapus="<?= e($tamu["nama"]) ?>">
              <input type="hidden" name="id" value="<?= (int)$tamu["id"] ?>">
              <button type="submit" class="tombol bahaya kecil">Hapus</button>
            </form>
          </td>
        </tr>
      <?php $no++; endwhile; ?>
      <?php if ($total === 0): ?>
        <tr><td colspan="5" class="kosong">Belum ada data tamu. Mulai dengan menambahkan satu.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>

<dialog id="dialogHapus">
  <form method="dialog">
    <h3>Hapus data ini?</h3>
    <p id="dialogTeks"></p>
    <div class="aksi-baris">
      <button value="batal" class="tombol sekunder">Batal</button>
      <button value="ya" class="tombol bahaya">Ya, hapus</button>
    </div>
  </form>
</dialog>
<script src="script.js"></script>
</body>
</html>
