<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_pelanggan'];
    $alamat = $_POST['alamat'];
    $no_tlp = $_POST['no_tlp'];
    mysqli_query($koneksi, "INSERT INTO pelanggan (nama_pelanggan, alamat, no_tlp) VALUES ('$nama', '$alamat', '$no_tlp')");
    echo "<script>alert('Pelanggan berhasil ditambahkan'); window.location='pelanggan.php';</script>";
}

$data = mysqli_query($koneksi, "SELECT * FROM pelanggan");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Tambah Pelanggan</h2>
    <form method="POST">
        <input type="text" name="nama_pelanggan" placeholder="Nama Pelanggan" required><br>
        <textarea name="alamat" placeholder="Alamat" required></textarea><br>
        <input type="text" name="no_tlp" placeholder="No Telepon" required><br>
        <button type="submit" name="tambah">Simpan</button>
    </form>
    <h2>Daftar Pelanggan</h2>
    <table border="1">
        <tr><th>ID</th><th>Nama</th><th>Alamat</th><th>No Tlp</th></tr>
        <?php while($row = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $row['id_pelanggan'] ?></td>
            <td><?= $row['nama_pelanggan'] ?></td>
            <td><?= $row['alamat'] ?></td>
            <td><?= $row['no_tlp'] ?></td>
        </tr>
        <?php } ?>
    </table>
    <br><a href="index.php"><button>Kembali</button></a>
</div>
</body>
</html>
