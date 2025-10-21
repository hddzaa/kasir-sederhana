<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    mysqli_query($koneksi, "INSERT INTO produk (nama_produk, harga, stok) VALUES ('$nama', '$harga', '$stok')");
    echo "<script>alert('Produk berhasil ditambahkan'); window.location='produk.php';</script>";
}

$data = mysqli_query($koneksi, "SELECT * FROM produk");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Tambah Produk</h2>
    <form method="POST">
        <input type="text" name="nama_produk" placeholder="Nama Produk" required><br>
        <input type="number" name="harga" placeholder="Harga" required><br>
        <input type="number" name="stok" placeholder="Stok" required><br>
        <button type="submit" name="tambah">Simpan</button>
    </form>
    <h2>Daftar Produk</h2>
    <table border="1">
        <tr><th>ID</th><th>Nama</th><th>Harga</th><th>Stok</th></tr>
        <?php while($row = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $row['id_produk'] ?></td>
            <td><?= $row['nama_produk'] ?></td>
            <td><?= $row['harga'] ?></td>
            <td><?= $row['stok'] ?></td>
        </tr>
        <?php } ?>
    </table>
    <br><a href="index.php"><button>Kembali</button></a>
</div>
</body>
</html>
