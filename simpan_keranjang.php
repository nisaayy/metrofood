<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    die("Kamu belum login.");
}

$user_id = $_SESSION['user_id'];
$id_menu = $_POST['id_menu'];
$nama_produk = $_POST['nama_produk'];
$qty = $_POST['qty'];
$ukuran = $_POST['ukuran'];
$topping = isset($_POST['topping']) ? implode(', ', $_POST['topping']) : '';
$harga_dasar = $_POST['harga_dasar'];

// Hitung harga total
$tambahan = 0;
if ($ukuran == 'sedang') {
    $tambahan += 3000;
} elseif ($ukuran == 'besar') {
    $tambahan += 5000;
}

if (strpos($topping, 'ekstra_es') !== false) {
    $tambahan += 2000;
}

$total_harga = ($harga_dasar + $tambahan) * $qty;

// INSERT TANPA KOLOM id!
$query = "INSERT INTO keranjang (user_id, nama_produk, qty, ukuran, topping, harga)
          VALUES ('$user_id', '$nama_produk', '$qty', '$ukuran', '$topping', '$total_harga')";

if (mysqli_query($koneksi, $query)) {
    header("Location: keranjang.php");
    exit;
} else {
    die("Gagal menambahkan ke keranjang: " . mysqli_error($koneksi));
}
?>
