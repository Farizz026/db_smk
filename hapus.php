<?php
include 'koneksi.php';

// Validasi parameter ID dari URL
$id_yang_dihapus = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id_yang_dihapus || $id_yang_dihapus <= 0) {
    header("Location: data_users.php?status=invalid_id");
    exit();
}

// Menyiapkan perintah DELETE dengan prepared statement
$query_hapus = "DELETE FROM users WHERE id_user = ?";
$stmt = mysqli_prepare($koneksi, $query_hapus);

if (!$stmt) {
    die("Gagal menyiapkan kueri hapus: " . htmlspecialchars(mysqli_error($koneksi), ENT_QUOTES, 'UTF-8'));
}

mysqli_stmt_bind_param($stmt, "i", $id_yang_dihapus);
$berhasil = mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);

if ($berhasil) {
    header("Location: data_users.php?status=deleted");
    exit();
} else {
    die("Gagal menghapus data user.");
}
