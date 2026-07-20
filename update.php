<?php

include "koneksi.php";

$nik = $_POST['nik'];
$nama = $_POST['nama'];
$tempat = $_POST['tempat_lahir'];
$tgl = $_POST['tanggal_lahir'];
$jk = $_POST['jenis_kelamin'];
$alamat = $_POST['alamat'];

$sql = "UPDATE penduduk SET

nama='$nama',
tempat_lahir='$tempat',
tanggal_lahir='$tgl',
jenis_kelamin='$jk',
alamat='$alamat'

WHERE nik='$nik'";

if(mysqli_query($conn,$sql)){

header("Location:data.php");

}else{

echo "Gagal update";

}

?>