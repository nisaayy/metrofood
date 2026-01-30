<?php
session_start();
include 'config.php';

$username = $_SESSION['user'] ?? '';

$query_user = "SELECT id FROM users WHERE username = '$username'";
$result_user = mysqli_query($koneksi, $query_user);
$user = mysqli_fetch_assoc($result_user);
$user_id = $user['id'] ?? 0;

// Ambil data pesanan dengan JOIN ke produk_menu berdasarkan id_menu
$query = "SELECT 
    d.*, 
    p.nama_produk, 
    p.gambar, 
    ps.id AS pesanan_id, 
    ps.tanggal_pesanan
FROM detail_pesanan d
JOIN pesanan ps ON d.pesanan_id = ps.id
LEFT JOIN produk_menu p ON d.id_menu = p.id
WHERE ps.user_id = $user_id
ORDER BY d.id DESC";

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--bg-gradient);
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
            min-height: 100vh;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%23ffffff" opacity="0.05"/><circle cx="75" cy="75" r="1" fill="%23ffffff" opacity="0.05"/><circle cx="50" cy="10" r="0.5" fill="%23ffffff" opacity="0.03"/><circle cx="10" cy="60" r="0.5" fill="%23ffffff" opacity="0.03"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
            z-index: -1;
        }

        .container-custom {
            max-width: 750px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .page-header {
            text-align: center;
            margin-bottom: 40px;
            padding: 30px 20px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 25px;
            box-shadow: var(--card-shadow);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(40, 167, 69, 0.05), transparent);
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {
            0%, 100% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            50% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        .page-title {
            color: var(--text-dark);
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 10px;
            position: relative;
            z-index: 2;
        }

        .page-subtitle {
            color: var(--text-light);
            font-size: 1.1rem;
            font-weight: 400;
            position: relative;
            z-index: 2;
        }

        .transaksi-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            padding: 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            animation: fadeInUp 0.6s ease both;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }

        .transaksi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.5s ease;
        }

        .transaksi-card:hover::before {
            left: 100%;
        }

        .transaksi-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: var(--card-shadow-hover);
            border-color: rgba(40, 167, 69, 0.2);
        }

        .produk-img {
            width: 85px;
            height: 85px;
            border-radius: 18px;
            object-fit: cover;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            border: 3px solid rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
            position: relative;
            z-index: 2;
        }

        .transaksi-card:hover .produk-img {
            transform: scale(1.1) rotate(2deg);
            box-shadow: 0 12px 35px rgba(0,0,0,0.2);
        }

        .transaksi-info {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            z-index: 2;
        }

        .nama-produk {
            font-weight: 600;
            font-size: 1.25rem;
            color: var(--text-dark);
            line-height: 1.4;
            margin-bottom: 8px;
            position: relative;
        }

        .nama-produk::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary-green), var(--accent-green));
            transition: width 0.3s ease;
        }

        .transaksi-card:hover .nama-produk::after {
            width: 100%;
        }

        .tanggal-jam {
            font-size: 0.9rem;
            color: var(--text-light);
            font-weight: 400;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tanggal-jam i {
            color: var(--accent-green);
            font-size: 0.85rem;
        }

        .harga-total {
            font-weight: 700;
            font-size: 1.3rem;
            color: #dc3545;
            white-space: nowrap;
            text-align: right;
            margin-left: auto;
            position: relative;
            z-index: 2;
            padding: 8px 16px;
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.1), rgba(220, 53, 69, 0.05));
            border-radius: 12px;
            border: 1px solid rgba(220, 53, 69, 0.2);
        }

        .btn-kembali {
            background: var(--glass-white);
            border: 1px solid rgba(45, 80, 22, 0.2);
            color: var(--primary-green);
            padding: 12px 24px;
            border-radius: 16px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow-soft);
        }

        .btn-kembali:hover {
            background: var(--primary-green);
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-medium);
        }

        .empty-state {
            text-align: center;
            padding: 60px 30px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 25px;
            box-shadow: var(--card-shadow);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .empty-icon {
            font-size: 4rem;
            color: var(--text-light);
            margin-bottom: 20px;
            opacity: 0.7;
        }

        .empty-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 15px;
        }

        .empty-text {
            color: var(--text-light);
            font-size: 1.1rem;
            line-height: 1.6;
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

        .qty-indicator {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--primary-green);
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .container-custom {
                padding: 0 10px;
            }
            
            .page-title {
                font-size: 1.8rem;
            }
            
            .transaksi-card {
                padding: 16px;
                gap: 15px;
            }
            
            .produk-img {
                width: 70px;
                height: 70px;
            }
            
            .nama-produk {
                font-size: 1.1rem;
            }
            
            .harga-total {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 15px 10px;
            }
            
            .transaksi-card {
                flex-direction: column;
                align-items: flex-start;
                padding: 16px;
                gap: 15px;
                text-align: center;
            }
            
            .produk-img {
                align-self: center;
                width: 80px;
                height: 80px;
            }
            
            .transaksi-info {
                width: 100%;
                text-align: center;
            }
            
            .harga-total {
                align-self: center;
                text-align: center;
                margin: 0;
            }
            
            .nama-produk {
                font-size: 1.1rem;
            }
            
            .tanggal-jam {
                justify-content: center;
                font-size: 0.85rem;
            }
            
            .btn-kembali {
                padding: 12px 25px;
                font-size: 1rem;
            }
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary-green), var(--accent-green));
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-green));
        }
    </style>
</head>
<body>

<h2 class="mb-4">Riwayat Pesanan Anda</h2>

<a href="index.php" class="btn btn-success mb-4">← Kembali ke Beranda</a>

<?php if (mysqli_num_rows($result) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="pesanan-card">
            <img src="uploads/<?= htmlspecialchars($row['gambar'] ?: 'default.jpg') ?>" 
                 onerror="this.src='uploads/default.jpg'" 
                 alt="<?= htmlspecialchars($row['nama_produk'] ?: 'Produk') ?>">
            <div class="pesanan-info">
                <h5><?= htmlspecialchars($row['nama_produk'] ?: 'Produk Tidak Dikenal') ?></h5>
                <small><?= date('d M Y • H:i', strtotime($row['tanggal_pesanan'])) ?></small><br>
                <small>Qty: <?= (int)$row['qty'] ?></small>
            </div>
            <div class="pesanan-harga">
                Rp<?= number_format($row['harga'] * $row['qty'], 0, ',', '.') ?>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <div class="empty">
        <h4>Belum ada pesanan.</h4>
        <p>Yuk mulai pesan makanan favoritmu sekarang!</p>
    </div>
<?php endif; ?>

</body>
</html>