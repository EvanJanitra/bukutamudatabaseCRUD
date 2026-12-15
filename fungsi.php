<?php
// Encode teks sebelum masuk ke HTML
function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

// Ambil isian POST: null kalau bukan teks (misalnya nama[]), selain itu di-trim
function ambil_teks($kunci) {
    $nilai = $_POST[$kunci] ?? "";
    return is_string($nilai) ? trim($nilai) : null;
}

// Validasi server (dipakai tambah dan koreksi)
function validasi_tamu($nama, $email, $pesan) {
    $errors = [];
    if ($nama === "" || mb_strlen($nama, "UTF-8") > 80) {
        $errors[] = "Nama wajib diisi, maksimal 80 karakter.";
    }
    if (mb_strlen($email, "UTF-8") > 120 ||
        filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = "Email belum valid atau terlalu panjang.";
    }
    if ($pesan === "" || mb_strlen($pesan, "UTF-8") > 500) {
        $errors[] = "Pesan wajib diisi, maksimal 500 karakter.";
    }
    return $errors;
}
