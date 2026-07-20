<?php

$conn = mysqli_connect("localhost", "root", "1234", "db_validasi_ktp");

if (!$conn) {
    die("Koneksi gagal : " . mysqli_connect_error());
}

?>