<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_smkm3_rpl");

// Hanya untuk testing: Hapus baris echo ini jika koneksi sudah berhasil!
if ($koneksi) {
    echo "Hore! Jembatan PHP ke MySQL Berhasil Tersambung!";
}
?>