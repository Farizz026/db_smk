<?php
include 'koneksi.php';

// 1. Tangkap ID dari URL
$id_edit = $_GET['id'];

// 2. Ambil data berdasarkan ID
$query = "SELECT * FROM users WHERE id_user = $id_edit";
$hasil = mysqli_query($koneksi, $query);

// 3. Ambil data user
$data_lama = mysqli_fetch_assoc($hasil);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data User</title>
</head>

<body style="font-family: Arial; margin: 40px;">

    <h2>Form Edit Pengguna</h2>

    <!-- Data dikirim ke proses_edit.php menggunakan POST -->
    <form action="proses_edit.php" method="POST">

        <!-- Mengirim ID secara tersembunyi -->
        <input
            type="hidden"
            name="input_id"
            value="<?php echo $data_lama['id_user']; ?>"
        >

        <label>Username :</label><br>
        <input
            type="text"
            name="input_username"
            value="<?php echo $data_lama['username']; ?>"
            required
        >
        <br><br>

        <label>Password (Ketik ulang jika ingin diubah) :</label><br>
        <input
            type="text"
            name="input_password"
            value="<?php echo $data_lama['password']; ?>"
            required
        >
        <br><br>

        <label>Role :</label><br>
        <select name="input_role">

            <!-- Menampilkan role lama sebagai patokan -->
            <option value="<?php echo $data_lama['role']; ?>">
                <?php echo $data_lama['role']; ?> (Data Lama)
            </option>

            <option value="siswa">Siswa</option>
            <option value="guru">Guru</option>

        </select>
        <br><br>

        <button type="submit">Update Data</button>
        <a href="data_users.php">Batal</a>

    </form>

</body>
</html>