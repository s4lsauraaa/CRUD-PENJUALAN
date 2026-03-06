<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Penjualan Pink</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>

body{
background: linear-gradient(135deg,#ffd6e7,#ffeaf3);
font-family:'Poppins',sans-serif;
}

.card{
border-radius:15px;
border:none;
}

.card-header{
background: linear-gradient(90deg,#ff4f87,#ff7aa8);
color:white;
font-weight:bold;
text-align:center;
}

.btn-pink{
background:#ff6f9f;
color:white;
border:none;
}

.btn-pink:hover{
background:#ff3b7d;
}

.table thead{
background:#ff6f9f;
color:white;
}

.table tbody tr:hover{
background:#ffe3ee;
transition:0.3s;
}

.stats{
display:flex;
gap:20px;
margin-bottom:20px;
}

.stat-box{
background:white;
padding:15px;
border-radius:12px;
box-shadow:0 5px 10px rgba(0,0,0,0.1);
flex:1;
text-align:center;
}

.stat-box i{
font-size:25px;
color:#ff4f87;
}

</style>
</head>

<body>

<div class="container mt-5">

<?php
$produk=mysqli_query($conn,"SELECT COUNT(*) as total FROM penjualan");
$p=mysqli_fetch_assoc($produk);

$barang=mysqli_query($conn,"SELECT SUM(jumlah) as total FROM penjualan");
$b=mysqli_fetch_assoc($barang);

$total=mysqli_query($conn,"SELECT SUM(total) as total FROM penjualan");
$t=mysqli_fetch_assoc($total);
?>

<div class="stats">

<div class="stat-box">
<i class="bi bi-box"></i>
<h5>Total Produk</h5>
<p><?php echo $p['total']; ?></p>
</div>

<div class="stat-box">
<i class="bi bi-cart"></i>
<h5>Total Barang</h5>
<p><?php echo $b['total']; ?></p>
</div>

<div class="stat-box">
<i class="bi bi-cash-stack"></i>
<h5>Total Penjualan</h5>
<p>Rp <?php echo number_format($t['total']); ?></p>
</div>

</div>

<div class="card shadow">

<div class="card-header">
<h3><i class="bi bi-graph-up"></i> Data Penjualan</h3>
</div>

<div class="card-body">

<div class="d-flex justify-content-between mb-3">

<a href="tambah.php" class="btn btn-pink">
<i class="bi bi-plus-circle"></i> Tambah Data
</a>

<input type="text" class="form-control w-25" placeholder="Cari barang...">

</div>

<table class="table table-bordered table-striped">

<thead>
<tr>
<th>No</th>
<th>Nama Barang</th>
<th>Jumlah</th>
<th>Harga</th>
<th>Total</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;
$data = mysqli_query($conn,"SELECT * FROM penjualan");

while($d = mysqli_fetch_array($data)){
?>

<tr>

<td><?php echo $no++; ?></td>

<td><?php echo $d['nama_barang']; ?></td>

<td><?php echo $d['jumlah']; ?></td>

<td>Rp <?php echo number_format($d['harga']); ?></td>

<td>Rp <?php echo number_format($d['total']); ?></td>

<td>

<a href="edit.php?id=<?php echo $d['id']; ?>" class="btn btn-warning btn-sm">
<i class="bi bi-pencil"></i>
</a>

<a href="hapus.php?id=<?php echo $d['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">
<i class="bi bi-trash"></i>
</a>

</td>

</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</div>

</body>
</html>