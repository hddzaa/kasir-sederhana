<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$produk = mysqli_query($koneksi, "SELECT * FROM produk");
$pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");

if (isset($_POST['jual'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_produk = $_POST['id_produk'];
    $jumlah = $_POST['jumlah'];

    $produk_data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id_produk'"));
    $subtotal = $produk_data['harga'] * $jumlah;
    $tgl = date('Y-m-d');

    mysqli_query($koneksi, "INSERT INTO penjualan (tgl_penjualan, total_harga, id_pelanggan) VALUES ('$tgl', '$subtotal', '$id_pelanggan')");
    $id_penjualan = mysqli_insert_id($koneksi);

    mysqli_query($koneksi, "INSERT INTO detail_penjualan (id_penjualan, id_produk, jumlah_produk, subtotal) VALUES ('$id_penjualan', '$id_produk', '$jumlah', '$subtotal')");
    mysqli_query($koneksi, "UPDATE produk SET stok = stok - $jumlah WHERE id_produk = '$id_produk'");

    echo "<script>alert('Transaksi berhasil disimpan!'); window.location='penjualan.php';</script>";
}

$transaksi = mysqli_query($koneksi, "SELECT p.id_penjualan, pl.nama_pelanggan, pr.nama_produk, d.jumlah_produk, d.subtotal 
FROM detail_penjualan d 
JOIN penjualan p ON d.id_penjualan=p.id_penjualan 
JOIN produk pr ON d.id_produk=pr.id_produk 
JOIN pelanggan pl ON p.id_pelanggan=pl.id_pelanggan");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Penjualan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Tambah Penjualan</h2>
    <form method="POST">
        <label>Pelanggan:</label><br>
        <select name="id_pelanggan" required>
            <option value="">-- Pilih Pelanggan --</option>
            <?php while($p = mysqli_fetch_assoc($pelanggan)) { ?>
                <option value="<?= $p['id_pelanggan'] ?>"><?= $p['nama_pelanggan'] ?></option>
            <?php } ?>
        </select><br><br>

        <label>Produk:</label><br>
        <select name="id_produk" required>
            <option value="">-- Pilih Produk --</option>
            <?php while($pr = mysqli_fetch_assoc($produk)) { ?>
                <option value="<?= $pr['id_produk'] ?>"><?= $pr['nama_produk'] ?> (Stok: <?= $pr['stok'] ?>)</option>
            <?php } ?>
        </select><br><br>

        <input type="number" name="jumlah" placeholder="Jumlah Produk" required><br>
        <button type="submit" name="jual">Simpan Penjualan</button>
    </form>

    <h2>Data Penjualan</h2>
    <table border="1">
        <tr><th>ID</th><th>Pelanggan</th><th>Produk</th><th>Jumlah</th><th>Subtotal</th></tr>
        <?php while($row = mysqli_fetch_assoc($transaksi)) { ?>
        <tr>
            <td><?= $row['id_penjualan'] ?></td>
            <td><?= $row['nama_pelanggan'] ?></td>
            <td><?= $row['nama_produk'] ?></td>
            <td><?= $row['jumlah_produk'] ?></td>
            <td><?= $row['subtotal'] ?></td>
        </tr>
        <?php } ?>
    </table>
    <br><a href="index.php"><button>Kembali</button></a>
</div>
</body>
</html>
