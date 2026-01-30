<?php
session_start();
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item = $_POST['item'];
    $price = (int) $_POST['price'];
    $_SESSION['cart'][] = ['item' => $item, 'price' => $price];
    header('Location: keranjang.php');
    exit;
}
