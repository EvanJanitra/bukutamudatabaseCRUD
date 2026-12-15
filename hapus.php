<?php
include "koneksi.php";

// Hapus hanya lewat POST (dari tombol di data_tamu.php)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_tamu.php");
    exit;
}

$id = (int)($_POST["id"] ?? 0);
$ok = false;
$query = mysqli_prepare($koneksi, "DELETE FROM tamu WHERE id = ?");
if ($query) {
    mysqli_stmt_bind_param($query, "i", $id);
    $ok = mysqli_stmt_execute($query);
    mysqli_stmt_close($query);
}
header("Location: data_tamu.php?status=" . ($ok ? "dihapus" : "gagal"));
exit;
