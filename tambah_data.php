<!doctype html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Tamu</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main class="kartu">
  <h1>Buku Tamu Kampus</h1>
  <p class="deskripsi">Semua kolom wajib diisi. Data disimpan ke database.</p>
  <form action="proses_simpan.php" method="post">
    <label for="nama">Nama</label>
    <input id="nama" name="nama" type="text" required maxlength="80">

    <label for="email">Email</label>
    <input id="email" name="email" type="email" required maxlength="120">

    <label for="pesan">Pesan maksimal 500 karakter</label>
    <textarea id="pesan" name="pesan" rows="5" required maxlength="500"></textarea>

    <button type="submit" class="tombol utama penuh">Kirim</button>
  </form>
  <a class="tautan" href="data_tamu.php">Lihat data tamu</a>
</main>
<script src="script.js"></script>
</body>
</html>
