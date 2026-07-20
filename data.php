<?php
include "koneksi.php";

$query = mysqli_query($conn,"SELECT * FROM penduduk");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Data Penduduk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-warning">

<h3>
<i class="bi bi-table"></i>
Data Penduduk
</h3>

</div>

<div class="card-body">

<div class="mb-3">

<a href="input.php" class="btn btn-success">
<i class="bi bi-person-plus"></i>
Tambah Data
</a>

<a href="index.php" class="btn btn-secondary">
<i class="bi bi-house"></i>
Dashboard
</a>

</div>

<table id="tabel" class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>No</th>
<th>NIK</th>
<th>Nama</th>
<th>Tempat Lahir</th>
<th>Tanggal Lahir</th>
<th>Jenis Kelamin</th>
<th>Alamat</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($d=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['nik'] ?></td>

<td><?= $d['nama'] ?></td>

<td><?= $d['tempat_lahir'] ?></td>

<td><?= $d['tanggal_lahir'] ?></td>

<td><?= $d['jenis_kelamin'] ?></td>

<td><?= $d['alamat'] ?></td>

<td>

<a href="edit.php?nik=<?= $d['nik'] ?>"
class="btn btn-primary btn-sm">

<i class="bi bi-pencil-square"></i>

</a>

<a href="hapus.php?nik=<?= $d['nik'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus data?')">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>

new DataTable('#tabel');

</script>

</body>
</html>