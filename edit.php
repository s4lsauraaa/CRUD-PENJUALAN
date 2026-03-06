<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM penjualan WHERE id='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

$tanggal = $_POST['tanggal'];
$barang  = $_POST['barang'];
$jumlah  = $_POST['jumlah'];
$harga   = $_POST['harga'];

$total = $jumlah * $harga;

mysqli_query($conn,"UPDATE penjualan SET
tanggal='$tanggal',
nama_barang='$barang',
jumlah='$jumlah',
harga='$harga',
total='$total'
WHERE id='$id'");

header("location:index.php");

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Data</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-warning">
<h3>Edit Penjualan</h3>
</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">
<label>Tanggal</label>
<input type="date" name="tanggal" value="<?php echo $d['tanggal']; ?>" class="form-control">
</div>

<div class="mb-3">
<label>Nama Barang</label>
<input type="text" name="barang" value="<?php echo $d['nama_barang']; ?>" class="form-control">
</div>

<div class="mb-3">
<label>Jumlah</label>
<input type="number" name="jumlah" value="<?php echo $d['jumlah']; ?>" class="form-control">
</div>

<div class="mb-3">
<label>Harga</label>
<input type="number" name="harga" value="<?php echo $d['harga']; ?>" class="form-control">
</div>

<button type="submit" name="update" class="btn btn-primary">Update</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

</div>
</div>

</div>

</body>
</html>