<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Sistem Validasi KTP Berbasis API</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#f4f7fb;
}

.navbar{
    box-shadow:0 2px 10px rgba(0,0,0,.15);
}

.card-menu{
    transition:.3s;
    border:none;
    border-radius:15px;
}

.card-menu:hover{
    transform:translateY(-8px);
    box-shadow:0 10px 25px rgba(0,0,0,.2);
}

.icon{
    font-size:60px;
}

footer{
    margin-top:100px;
    background:#0d6efd;
    color:white;
    padding:15px;
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand" href="#">
<i class="bi bi-person-vcard-fill"></i>
Sistem Validasi KTP
</a>

</div>

</nav>

<div class="container mt-5">

<div class="text-center mb-5">

<h2>
SISTEM VALIDASI KTP BERBASIS API
</h2>

</div>

<div class="row">

<div class="col-md-4">

<div class="card card-menu shadow">

<div class="card-body text-center">

<i class="bi bi-person-plus-fill icon text-success"></i>

<h4 class="mt-3">Input Data</h4>

<p>Tambah data penduduk baru</p>

<a href="input.php" class="btn btn-success w-100">
Masuk
</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card card-menu shadow">

<div class="card-body text-center">

<i class="bi bi-search icon text-primary"></i>

<h4 class="mt-3">Validasi NIK</h4>

<p>Cek keaslian data penduduk</p>

<a href="cari.php" class="btn btn-primary w-100">
Validasi
</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card card-menu shadow">

<div class="card-body text-center">

<i class="bi bi-table icon text-warning"></i>

<h4 class="mt-3">Data Penduduk</h4>

<p>Lihat seluruh data</p>

<a href="data.php" class="btn btn-warning w-100">
Lihat
</a>

</div>

</div>

</div>

</div>

</div>

<footer class="text-center">

<b>Sistem Validasi KTP Berbasis REST API</b><br>

STITEK Bontang © 2026

</footer>

</body>
</html>