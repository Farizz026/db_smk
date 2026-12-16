<?php
// Memanggil file koneksi agar jembatannya bisa dipakai di halaman ini
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pengguna Sistem</title>
    <style>
        /* Bebas hias tabelmu menggunakan ilmu CSS dari Minggu ke-4 */
        table {
            width: 50%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #1a237e;
            color: white;
        }
    </style>
</head>
<body>
    <h2>Daftar Pengguna Sistem RPL</h2>

    <table>
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Role</th>
    </tr>
    <?php
    // 1. Tulis perintah SQL untuk mengambil semua data dari tabel 'users'
    $query = "SELECT * FROM users";

    // 2. Jalankan perintahnya lewat jembatan koneksi
    $hasil = mysqli_query($koneksi, $query);

    // 3. Bongkar datanya satu per satu menggunakan WHILE loop
    while ($baris = mysqli_fetch_assoc($hasil)) {
    ?>
        <!-- BAGIAN INI AKAN DIULANG-ULANG OLEH WHILE! -->
        <!-- Perhatikan bahwa nama di dalam ['...'] HARUS SAMA PERSIS dengan nama kolom di database! -->
        <tr>
            <td><?php echo $baris['id_user']; ?></td>
            <td><?php echo $baris['username']; ?></td>
            <td><?php echo $baris['role']; ?></td>
        </tr>
    <?php
    } // Menutup kurung kurawal while
    ?>
</table>
</body>
</html>