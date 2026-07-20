<?php

include "koneksi.php";

$nik = $_GET['nik'];

mysqli_query($conn,"DELETE FROM penduduk WHERE nik='$nik'");

header("Location:data.php");

?>