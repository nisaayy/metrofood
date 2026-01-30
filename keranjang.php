<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$query = "SELECT id_menu, nama_produk, qty, harga FROM keranjang WHERE user_id = $user_id";
$result = mysqli_query($koneksi, $query);

$cart = [];
$total = 0;

// Hapus keranjang kalau tombol ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_keranjang'])) {
    mysqli_query($koneksi, "DELETE FROM keranjang WHERE user_id = $user_id");
    unset($_SESSION['cart']);
    header("Location: keranjang.php");
    exit;
}

// Ambil data keranjang dan hitung total
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $cart[] = $row;
        $total += $row['harga'];
    }

    // Simpan ke session (✅ lengkap dengan id_menu)
    $_SESSION['cart'] = [];
    foreach ($cart as $item) {
        $_SESSION['cart'][] = [
            'id' => $item['id_menu'],
            'nama' => $item['nama_produk'],
            'price' => $item['harga'],
            'qty' => $item['qty']
        ];
    }

} else {
    $_SESSION['cart'] = []; // Kalau kosong, tetap inisialisasi session
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-green: #2d5016;
            --glass-white: rgba(255, 255, 255, 0.9);
            --light-green: rgba(165, 205, 130, 0.1);
            --accent-green: rgba(45, 80, 22, 0.1);
            --shadow-soft: 0 8px 32px rgba(0, 0, 0, 0.1);
            --shadow-medium: 0 12px 40px rgba(45, 80, 22, 0.15);
            --shadow-strong: 0 16px 48px rgba(45, 80, 22, 0.2);
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f8fff0 0%, #e8f5e8 50%, #d4edda 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 1rem;
        }

        .page-header {
            background: var(--glass-white);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            padding: 2rem 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-medium);
            text-align: center;
            animation: fadeInDown 0.6s ease-out;
        }

        .page-title {
            color: var(--primary-green);
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .page-subtitle {
            color: #6c757d;
            font-size: 1rem;
            margin-top: 0.5rem;
            opacity: 0.8;
        }

        .btn-back {
            background: linear-gradient(135deg, var(--glass-white), rgba(255, 255, 255, 0.7));
            border: 2px solid var(--accent-green);
            color: var(--primary-green);
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 16px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-soft);
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
        }

        .btn-back:hover {
            background: var(--light-green);
            border-color: var(--primary-green);
            color: var(--primary-green);
            transform: translateY(-2px);
            box-shadow: var(--shadow-medium);
            text-decoration: none;
        }

        .cart-container {
            background: var(--glass-white);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 24px;
            padding: 2rem;
            box-shadow: var(--shadow-medium);
            animation: fadeInUp 0.6s ease-out;
        }

        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .btn-clear-cart {
            background-color:rgb(215, 48, 48);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(255, 107, 107, 0.3);
            transition: background-color 0.3s, transform 0.2s;
        }

        .btn-clear-cart:hover {
            background-color: #e55353;
            transform: scale(1.03);
        }

        .btn-clear-cart i {
            margin-right: 4px;
        }

        .cart-item {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.8), rgba(255, 255, 255, 0.6));
            border: 1px solid rgba(165, 205, 130, 0.3);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-soft);
            position: relative;
            overflow: hidden;
        }

        .cart-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-green), rgba(45, 80, 22, 0.7));
            border-radius: 16px 16px 0 0;
        }

        .cart-item:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-medium);
            border-color: var(--primary-green);
        }

        .cart-item-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        .cart-item-info {
            flex: 1;
        }

        .product-name {
            color: var(--primary-green);
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .product-details {
            color: #6c757d;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .product-details span {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-right: 1rem;
        }

        .subtotal-badge {
            background: linear-gradient(135deg, var(--primary-green), rgba(45, 80, 22, 0.8));
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(45, 80, 22, 0.3);
            white-space: nowrap;
        }

        .cart-total {
            background: linear-gradient(135deg, var(--glass-white), rgba(255, 255, 255, 0.8));
            border: 2px solid rgba(165, 205, 130, 0.3);
            border-radius: 20px;
            padding: 2rem;
            margin-top: 2rem;
            box-shadow: var(--shadow-medium);
            position: relative;
            overflow: hidden;
        }

        .cart-total::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--primary-green), rgba(45, 80, 22, 0.7));
            border-radius: 20px 20px 0 0;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding: 0.5rem 0;
            color: var(--primary-green);
            font-weight: 500;
        }

        .total-row.final {
            border-top: 2px solid var(--accent-green);
            padding-top: 1rem;
            margin-top: 1rem;
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary-green);
        }

        .total-label {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .total-value {
            font-weight: 600;
            color: var(--primary-green);
        }

        .btn-pesan {
            background: linear-gradient(135deg, var(--primary-green), rgba(45, 80, 22, 0.9));
            border: none;
            color: white;
            font-size: 1.1rem;
            font-weight: 700;
            padding: 16px 24px;
            border-radius: 16px;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-medium);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 1rem;
        }

        .btn-pesan:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-strong);
            background: linear-gradient(135deg, rgba(45, 80, 22, 0.9), var(--primary-green));
            color: white;
            text-decoration: none;
        }

        .btn-pesan:active {
            transform: translateY(-1px);
        }

        .empty-cart {
            text-align: center;
            padding: 3rem 2rem;
            color: #6c757d;
        }

        .empty-cart-icon {
            font-size: 4rem;
            color: var(--accent-green);
            margin-bottom: 1rem;
            opacity: 0.6;
        }

        .empty-cart-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-green);
            margin-bottom: 0.5rem;
        }

        .empty-cart-text {
            font-size: 1rem;
            opacity: 0.8;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--accent-green), transparent);
            margin: 1rem 0;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .cart-item {
            animation: fadeInUp 0.6s ease-out;
            animation-fill-mode: both;
        }

        .cart-item:nth-child(1) { animation-delay: 0.1s; }
        .cart-item:nth-child(2) { animation-delay: 0.2s; }
        .cart-item:nth-child(3) { animation-delay: 0.3s; }
        .cart-item:nth-child(4) { animation-delay: 0.4s; }
        .cart-item:nth-child(5) { animation-delay: 0.5s; }

        @media (max-width: 576px) {
            .container {
                padding: 0.5rem;
            }
            
            .page-header {
                padding: 1.5rem 1rem;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .cart-container {
                padding: 1.5rem;
            }
            
            .cart-item {
                padding: 1rem;
            }
            
            .cart-item-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .subtotal-badge {
                align-self: flex-end;
            }
            
            .cart-total {
                padding: 1.5rem;
            }
            
            .total-row {
                font-size: 0.9rem;
            }
            
            .total-row.final {
                font-size: 1.1rem;
            }
        }

        .loading-shimmer {
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-shopping-cart me-2"></i>
                Keranjang Belanja
            </h1>
            <p class="page-subtitle">Review pesanan Anda sebelum checkout</p>
        </div>

        <!-- Back Button -->
        <a href="index.php" class="btn-back">
            <i class="fas fa-arrow-left"></i>
            Lanjut Belanja
        </a>

        <!-- Cart Content -->
        <div class="cart-container">
            <div class="cart-header">
                <h3>Keranjang Kamu</h3>
                <form method="POST" onsubmit="return confirm('Yakin ingin menghapus semua isi keranjang?');">
                    <input type="hidden" name="hapus_keranjang" value="1">
                    <button type="submit" class="btn-clear-cart">
                        <i class="fa-solid fa-trash me-1"></i> Bersihkan Semua
                    </button>
                </form>
            </div>
                        <?php if (count($cart) === 0): ?>
                <div class="empty-cart">
                    <div class="empty-cart-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h3 class="empty-cart-title">Keranjang Masih Kosong</h3>
                    <p class="empty-cart-text">Yuk, mulai belanja dan tambahkan produk favorit Anda!</p>
                </div>
            <?php else: ?>
                <!-- Cart Items -->
                <div class="cart-items">
                    <?php foreach ($cart as $index => $item): ?>
                        <div class="cart-item" style="animation-delay: <?= ($index * 0.1) ?>s;">
                            <div class="cart-item-content">
                                <div class="cart-item-info">
                                    <div class="product-name">
                                        <i class="fas fa-coffee"></i>
                                        <?= htmlspecialchars($item['nama_produk']) ?>
                                    </div>
                                    <div class="product-details">
                                        <span>
                                            <i class="fas fa-sort-numeric-up"></i>
                                            Qty: <?= $item['qty'] ?>
                                        </span>
                                        <span>
                                            <i class="fas fa-tag"></i>
                                            @Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="subtotal-badge">
                                    <i class="fas fa-calculator me-1"></i>
                                    Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Cart Total -->
                <div class="cart-total">
                    <div class="total-row">
                        <span class="total-label">
                            <i class="fas fa-receipt"></i>
                            Subtotal
                        </span>
                        <span class="total-value">Rp <?= number_format($total, 0, ',', '.') ?></span>
                    </div>
                    
                    <div class="total-row">
                        <span class="total-label">
                            <i class="fas fa-shipping-fast"></i>
                            Ongkos Kirim
                        </span>
                        <span class="total-value">Rp 5.000</span>
                    </div>
                    
                    <div class="divider"></div>
                    
                    <div class="total-row final">
                        <span class="total-label">
                            <i class="fas fa-money-bill-wave"></i>
                            Total Bayar
                        </span>
                        <span class="total-value">Rp <?= number_format($total + 5000, 0, ',', '.') ?></span>
                    </div>
                    
                    <a href="checkout.php" class="btn-pesan">
                        <i class="fas fa-credit-card"></i>
                        Pesan Sekarang
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php
    // Simpan data ke session supaya bisa dipakai di checkout
    $_SESSION['cart'] = []; // Kosongkan dulu
    foreach ($cart as $item) {
        $_SESSION['cart'][] = [
            'nama' => $item['nama_produk'],
            'price' => $item['harga'],
            'qty' => $item['qty']
        ];
    }
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Enhanced animations
        document.addEventListener('DOMContentLoaded', function() {
            // Intersection Observer for scroll animations
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, {
                threshold: 0.1
            });

            // Observe cart items
            document.querySelectorAll('.cart-item').forEach(item => {
                observer.observe(item);
            });

            // Add click effect to cart items
            document.querySelectorAll('.cart-item').forEach(item => {
                item.addEventListener('click', function() {
                    this.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                });
            });

            // Smooth button interactions
            document.querySelectorAll('.btn-pesan, .btn-back').forEach(btn => {
                btn.addEventListener('mousedown', function() {
                    this.style.transform = 'scale(0.95)';
                });
                
                btn.addEventListener('mouseup', function() {
                    this.style.transform = '';
                });
                
                btn.addEventListener('mouseleave', function() {
                    this.style.transform = '';
                });
            });
        });
    </script>
</body>
</html>