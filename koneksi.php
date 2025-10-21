<?php
$koneksi = mysqli_connect("localhost", "root", "", "kasir_sederhana");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
