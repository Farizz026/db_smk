<?php
// 1. Panggil koneksi database
include 'koneksi.php';

// Pastikan request berasal dari metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tambah_user.php');
    exit;
}

// 2. Tangkap dan bersihkan data dari form
$user = trim($_POST['input_username'] ?? '');
$pass = $_POST['input_password'] ?? '';
$role = $_POST['input_role'] ?? 'siswa';

// Validasi role agar hanya nilai yang diizinkan
$allowedRoles = ['siswa', 'guru'];
if (!in_array($role, $allowedRoles, true)) {
    die('Role tidak valid!');
}

// Validasi input kosong
if ($user === '' || $pass === '') {
    die('Username dan password wajib diisi!');
}

// 3. Hash password sebelum disimpan ke database
$passwordHash = password_hash($pass, PASSWORD_DEFAULT);

// 4. Siapkan dan eksekusi prepared statement (aman dari SQL Injection)
$query = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $query);

if (!$stmt) {
    die('Gagal menyiapkan kueri: ' . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt, "sss", $user, $passwordHash, $role);
$eksekusi = mysqli_stmt_execute($stmt);

// 5. Cek hasil eksekusi lalu alihkan halaman
if ($eksekusi) {
    mysqli_stmt_close($stmt);
    header('Location: data_users.php');
    exit;
} else {
    $errorMsg = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    echo "Gagal menyimpan data ke MySQL: " . htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8');
}
