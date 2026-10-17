<?php
session_start();

if (!isset($_SESSION['supplier'])) {
    $_SESSION['supplier'] = [];
}

if (isset($_POST['simpan'])) {

    $data = [
        "kode" => $_POST['kode'],
        "nama" => $_POST['nama'],
        "alamat" => $_POST['alamat'],
        "nib" => $_POST['nib'],
        "npwp" => $_POST['npwp'],
        "pic" => $_POST['pic'],
        "kontak" => $_POST['kontak']
    ];

    $_SESSION['supplier'][] = $data;
}


if (isset($_POST['hapus'])) {
    $_SESSION['supplier'] = [];
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Inventaris Gudang</title>

    <style>
        body{
            font-family: Arial;
            margin:0;
            background:#f2f2f2;
        }

        header{
            background:#1e3a8a;
            color:white;
            padding:20px;
            text-align:center;
        }

        nav{
            background:#333;
            padding:10px;
            text-align:center;
        }

        nav a{
            color:white;
            margin:20px;
            text-decoration:none;
        }

        .container{
            width:90%;
            margin:auto;
            background:white;
            padding:20px;
        }

        form{
            width:60%;
        }

        input,textarea{
            width:100%;
            padding:10px;
            margin:8px 0;
        }

        button{
            padding:10px 20px;
            border:none;
            cursor:pointer;
        }

        .simpan{
            background:green;
            color:white;
        }

        .hapus{
            background:red;
            color:white;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table,th,td{
            border:1px solid black;
        }

        th{
            background:#1e3a8a;
            color:white;
        }

        td,th{
            padding:10px;
            text-align:center;
        }

        footer{
            background:#333;
            color:white;
            text-align:center;
            padding:15px;
            margin-top:30px;
        }

    </style>

</head>

<body>


<header>
    <h1>Sistem Informasi Inventaris Gudang</h1>
</header>


<nav>
    <a href="#">Beranda</a>
    <a href="#form">Tambah Supplier</a>
    <a href="#data">Data Supplier</a>
</nav>



<div class="container">


<h2>Manajemen Supplier</h2>

<p>
Website ini digunakan untuk mengelola data vendor atau supplier
pada sistem inventaris gudang.
</p>



<section id="form">

<h2>Tambah Data Supplier</h2>


<form method="POST">


<label>Kode Supplier</label>
<input type="text" name="kode" required>



<label>Nama Perusahaan</label>
<input type="text" name="nama" required>



<label>Alamat Kantor</label>
<textarea name="alamat"></textarea>



<h3>Legalitas Perusahaan</h3>


<label>NIB</label>
<input type="text" name="nib">



<label>NPWP</label>
<input type="text" name="npwp">



<h3>Kontak PIC Vendor</h3>


<label>Nama PIC</label>
<input type="text" name="pic">



<label>Nomor HP</label>
<input type="text" name="kontak">



<button class="simpan" name="simpan">
Simpan Data
</button>


<button class="hapus" name="hapus">
Hapus Semua
</button>


</form>

</section>



<section id="data">


<h2>Daftar Supplier</h2>


<table>

<tr>
<th>No</th>
<th>Kode</th>
<th>Nama Perusahaan</th>
<th>Alamat</th>
<th>NIB</th>
<th>NPWP</th>
<th>PIC</th>
<th>Kontak</th>
</tr>


<?php

$no=1;

foreach($_SESSION['supplier'] as $supplier){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $supplier['kode']; ?></td>

<td><?= $supplier['nama']; ?></td>

<td><?= $supplier['alamat']; ?></td>

<td><?= $supplier['nib']; ?></td>

<td><?= $supplier['npwp']; ?></td>

<td><?= $supplier['pic']; ?></td>

<td><?= $supplier['kontak']; ?></td>

</tr>


<?php } ?>


</table>


</section>


</div>



<footer>

Sistem Informasi Inventaris Gudang

</footer>


</body>
</html>