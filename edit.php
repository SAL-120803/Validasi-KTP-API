<?php
include "koneksi.php";

$nik = $_GET['nik'];

$query = mysqli_query($conn, "SELECT * FROM penduduk WHERE nik='$nik'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Data Penduduk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">
<h3>Edit Data Penduduk</h3>
</div>

<div class="card-body">

<form action="update.php" method="POST">

<div class="mb-3">
<label>NIK</label>
<input type="text"
name="nik"
class="form-control"
value="<?= $data['nik']; ?>"
readonly>
</div>

<div class="mb-3">
<label>Nama</label>
<input type="text"
name="nama"
class="form-control"
value="<?= $data['nama']; ?>">
</div>

<div class="mb-3">
<label>Tempat Lahir</label>
<input type="text"
name="tempat_lahir"
class="form-control"
value="<?= $data['tempat_lahir']; ?>">
</div>

<div class="mb-3">
<label>Tanggal Lahir</label>
<input type="date"
name="tanggal_lahir"
class="form-control"
value="<?= $data['tanggal_lahir']; ?>">
</div>

<div class="mb-3">
<label>Jenis Kelamin</label>

<select name="jenis_kelamin" class="form-select">

<option value="Laki-laki"
<?= ($data['jenis_kelamin']=="Laki-laki")?"selected":"";?>>
Laki-laki
</option>

<option value="Perempuan"
<?= ($data['jenis_kelamin']=="Perempuan")?"selected":"";?>>
Perempuan
</option>

</select>

</div>

<div class="mb-3">
<label>Alamat</label>

<textarea
name="alamat"
class="form-control"><?= $data['alamat']; ?></textarea>

</div>

<button class="btn btn-success">
Update Data
</button>

<a href="data.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

</div>

</body>
</html>