<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Validasi KTP</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

body{
    background:#eef3f9;
}

.card{
    border:none;
    border-radius:15px;
}

#hasil{
    display:none;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>

<i class="bi bi-search"></i>

Validasi Data KTP

</h3>

</div>

<div class="card-body">

<label>Masukkan Nomor Induk Kependudukan (NIK)</label>

<div class="input-group mb-3">

<input
type="text"
id="nik"
class="form-control"
placeholder="Contoh : 6474015208030001">

<button
class="btn btn-primary"
onclick="cari()">

<i class="bi bi-search"></i>

Validasi

</button>

</div>

<div id="loading" class="text-center" style="display:none;">

<div class="spinner-border text-primary"></div>

<p>Memvalidasi data...</p>

</div>

<div id="hasil"></div>

<br>

<a href="index.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Dashboard

</a>

</div>

</div>

</div>

<script>

function cari(){

let nik=document.getElementById("nik").value;

if(nik==""){

Swal.fire({

icon:'warning',

title:'Oops',

text:'Masukkan NIK terlebih dahulu.'

});

return;

}

document.getElementById("loading").style.display="block";

document.getElementById("hasil").style.display="none";

fetch("api.php",{

method:"POST",

headers:{
"Content-Type":"application/json"
},

body:JSON.stringify({

nik:nik

})

})

.then(res=>res.json())

.then(result=>{

document.getElementById("loading").style.display="none";

if(result.status){

let d=result.data;

document.getElementById("hasil").style.display="block";

document.getElementById("hasil").innerHTML=`

<div class="card border-success shadow">

<div class="card-header bg-success text-white">

<h4>

<i class="bi bi-patch-check-fill"></i>

DATA VALID

</h4>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th width="220">NIK</th>

<td>${d.nik}</td>

</tr>

<tr>

<th>Nama</th>

<td>${d.nama}</td>

</tr>

<tr>

<th>Tempat Lahir</th>

<td>${d.tempat_lahir}</td>

</tr>

<tr>

<th>Tanggal Lahir</th>

<td>${d.tanggal_lahir}</td>

</tr>

<tr>

<th>Jenis Kelamin</th>

<td>${d.jenis_kelamin}</td>

</tr>

<tr>

<th>Alamat</th>

<td>${d.alamat}</td>

</tr>

<tr>

<th>Status</th>

<td>

<span class="badge bg-success">

VALID

</span>

</td>

</tr>

</table>

<button onclick="window.print()" class="btn btn-primary">

<i class="bi bi-printer"></i>

Cetak

</button>

</div>

</div>

`;

}else{

Swal.fire({

icon:'error',

title:'Data Tidak Ditemukan',

text:'NIK tidak terdaftar.'

});

}

});

}

</script>

</body>
</html>