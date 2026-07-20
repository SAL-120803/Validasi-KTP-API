<?php

header("Content-Type: application/json");

include "koneksi.php";

$data = json_decode(file_get_contents("php://input"), true);

if(!$data){

    echo json_encode([
        "status"=>false,
        "message"=>"Data tidak diterima"
    ]);

    exit;
}

$nik = mysqli_real_escape_string($conn,$data['nik']);

$query = mysqli_query($conn,"SELECT * FROM penduduk WHERE nik='$nik'");

if(mysqli_num_rows($query)>0){

    $hasil = mysqli_fetch_assoc($query);

    echo json_encode([
        "status"=>true,
        "data"=>$hasil
    ]);

}else{

    echo json_encode([
        "status"=>false,
        "message"=>"NIK tidak ditemukan"
    ]);

}

?>