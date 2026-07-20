<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Input Data Penduduk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

body{
    background:#f4f7fb;
}

.card{
    border:none;
    border-radius:15px;
}

.card-header{
    border-radius:15px 15px 0 0 !important;
}

.form-control,
.form-select{
    border-radius:10px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>
<i class="bi bi-person-plus-fill"></i>
Input Data Penduduk
</h3>

</div>

<div class="card-body">

<div class="mb-3">

<label>NIK</label>

<input
type="text"
id="nik"
class="form-control"
maxlength="16"
placeholder="Masukkan NIK">

</div>

<div class="mb-3">

<label>Nama</label>

<input
type="text"
id="nama"
class="form-control">

</div>

<div class="mb-3">

<label>Tempat Lahir</label>

<input
type="text"
id="tempat"
class="form-control">

</div>

<div class="mb-3">

<label>Tanggal Lahir</label>

<input
type="date"
id="tgl"
class="form-control">

</div>

<div class="mb-3">

<label>Jenis Kelamin</label>

<select
id="jk"
class="form-select">

<option value="Laki-laki">
Laki-laki
</option>

<option value="Perempuan">
Perempuan
</option>

</select>

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea
id="alamat"
class="form-control"></textarea>

</div>

<button
class="btn btn-success"
onclick="simpan()">

<i class="bi bi-save"></i>

Simpan Data

</button>

<a
href="index.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

</div>

</div>

</div>

<script>

function simpan(){

let nik=document.getElementById("nik").value;

if(nik.length!=16){

Swal.fire({

icon:'warning',

title:'NIK Tidak Valid',

text:'NIK harus terdiri dari 16 digit.'

});

return;

}

let data={

nik:nik,
nama:document.getElementById("nama").value,
tempat_lahir:document.getElementById("tempat").value,
tanggal_lahir:document.getElementById("tgl").value,
jenis_kelamin:document.getElementById("jk").value,
alamat:document.getElementById("alamat").value

};

fetch("simpan.php",{

method:"POST",

headers:{
"Content-Type":"application/json"
},

body:JSON.stringify(data)

})

.then(res=>res.json())

.then(result=>{

if(result.status){

Swal.fire({

icon:'success',

title:'Berhasil',

text:result.message

});

document.getElementById("nik").value="";
document.getElementById("nama").value="";
document.getElementById("tempat").value="";
document.getElementById("tgl").value="";
document.getElementById("alamat").value="";

}else{

Swal.fire({

icon:'error',

title:'Gagal',

text:result.message

});

}

});

}

</script>

</body>
</html>