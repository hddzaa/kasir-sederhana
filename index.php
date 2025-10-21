<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$produk = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk"));
$pelanggan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pelanggan"));
$transaksi = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM penjualan"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Kasir</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Dashboard Kasir</h1>
    <div class="summary">
        <div class="card">Produk Terdaftar: <b><?= $produk ?></b></div>
        <div class="card">Pelanggan Terdaftar: <b><?= $pelanggan ?></b></div>
        <div class="card">Total Transaksi: <b><?= $transaksi ?></b></div>
    </div>
    <br>
    <a href="pelanggan.php"><button>Tambah Pelanggan</button></a>
    <a href="produk.php"><button>Produk</button></a>
    <a href="penjualan.php"><button>Penjualan</button></a>
    <a href="logout.php"><button>Logout</button></a>
</div>
</body>
</html>
