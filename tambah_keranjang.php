<?php
session_start();
include 'config.php';

session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    // Kalau belum login, redirect ke login atau kirim pesan
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['nama_produk'])) {
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);

    // Ambil ID produk dari tabel produk_menu
    $produk = mysqli_query($koneksi, "SELECT id FROM produk_menu WHERE nama_produk = '$nama_produk'");
    $data_produk = mysqli_fetch_assoc($produk);
    $id_menu = $data_produk['id'] ?? 0;

    if ($id_menu == 0) {
        // Produk tidak ditemukan
        echo "Produk tidak ditemukan";
        exit;
    }

    // Cek apakah sudah ada di keranjang
    $cek = mysqli_query($koneksi, "SELECT * FROM keranjang WHERE user_id = $user_id AND id_menu = $id_menu");
    if (mysqli_num_rows($cek) > 0) {
        mysqli_query($koneksi, "UPDATE keranjang SET qty = qty + 1 WHERE user_id = $user_id AND id_menu = $id_menu");
    } else {
        mysqli_query($koneksi, "INSERT INTO keranjang (user_id, id_menu, nama_produk, qty) 
                                VALUES ($user_id, $id_menu, '$nama_produk', 1)");
    }

    header("Location: keranjang.php");
    exit;
}

