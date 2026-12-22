<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("location: data_users.php");
    exit;
}

// 1. Tangkap data dari form
$id_user   = (int) ($_POST['input_id'] ?? 0);
$user_baru = trim($_POST['input_username'] ?? '');
$pass_baru = $_POST['input_password'] ?? '';
$role_baru = trim($_POST['input_role'] ?? '');

if ($id_user <= 0 || $user_baru === '' || $role_baru === '') {
    echo "Data tidak lengkap atau ID tidak valid!";
    exit;
}

// 2. Siapkan query UPDATE (password di-update hanya jika diisi)
if ($pass_baru !== '') {
    $password_hash = password_hash($pass_baru, PASSWORD_DEFAULT);
    $query_update  = "UPDATE users SET username = ?, password = ?, role = ? WHERE id_user = ?";
    $stmt          = mysqli_prepare($koneksi, $query_update);
    mysqli_stmt_bind_param($stmt, "sssi", $user_baru, $password_hash, $role_baru, $id_user);
} else {
    $query_update = "UPDATE users SET username = ?, role = ? WHERE id_user = ?";
    $stmt         = mysqli_prepare($koneksi, $query_update);
    mysqli_stmt_bind_param($stmt, "ssi", $user_baru, $role_baru, $id_user);
}

// 3. Jalankan query
$eksekusi = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// 4. Cek hasil dan alihkan halaman
if ($eksekusi) {
    header("location: data_users.php");
    exit;
}

echo "Data gagal di-update: " . mysqli_error($koneksi);