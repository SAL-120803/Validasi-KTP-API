<?php

header("Content-Type: application/json");

include "koneksi.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode([
        "status" => false,
        "message" => "Data tidak diterima"
    ]);
    exit;
}

$nik = mysqli_real_escape_string($conn, $data['nik']);
$nama = mysqli_real_escape_string($conn, $data['nama']);
$tempat = mysqli_real_escape_string($conn, $data['tempat_lahir']);
$tgl = mysqli_real_escape_string($conn, $data['tanggal_lahir']);
$jk = mysqli_real_escape_string($conn, $data['jenis_kelamin']);
$alamat = mysqli_real_escape_string($conn, $data['alamat']);

if (!preg_match('/^[0-9]{16}$/', $nik)) {

    echo json_encode([
        "status" => false,
        "message" => "NIK harus terdiri dari 16 digit angka"
    ]);

    exit;
}

$cek = mysqli_query($conn,"SELECT * FROM penduduk WHERE nik='$nik'");

if(mysqli_num_rows($cek)>0){

    echo json_encode([
        "status"=>false,
        "message"=>"NIK sudah terdaftar"
    ]);

    exit;

}

$sql = "INSERT INTO penduduk
(nik,nama,tempat_lahir,tanggal_lahir,jenis_kelamin,alamat)
VALUES
('$nik','$nama','$tempat','$tgl','$jk','$alamat')";

if(mysqli_query($conn,$sql)){

    echo json_encode([
        "status"=>true,
        "message"=>"Data berhasil disimpan"
    ]);

}else{

    echo json_encode([
        "status"=>false,
        "message"=>mysqli_error($conn)
    ]);

}

?>