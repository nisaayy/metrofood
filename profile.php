<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['user'];
$query = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($koneksi, $query);
$user = mysqli_fetch_assoc($result);

// Ambil user_id dari hasil query
$user_id = $user['id'] ?? 0;

// Logic hapus keranjang
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_keranjang'])) {
    mysqli_query($koneksi, "DELETE FROM keranjang WHERE user_id = $user_id");
    unset($_SESSION['cart']);
    $notif = "✅ Semua isi keranjang berhasil dihapus!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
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

        {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f0f8e8 0%, #e8f5d8 50%, #d4edda 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 20%, var(--light-green) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, var(--accent-green) 0%, transparent 50%),
                radial-gradient(circle at 60% 40%, var(--light-green) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        .container {
            position: relative;
            z-index: 1;
            max-width: 700px;
            margin: auto;
            padding: 16px;
        }

        .back-btn {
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

        .back-btn:hover {
            background: var(--primary-green);
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-medium);
        }

        .profile-card {
            background: var(--glass-white);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 24px;
            padding: clamp(20px, 5vw, 40px);
            text-align: center;
            box-shadow: var(--shadow-medium);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease;
        }

        .profile-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--light-green) 0%, transparent 100%);
            pointer-events: none;
        }

        .profile-avatar {
            width: clamp(80px, 20vw, 120px);
            height: clamp(80px, 20vw, 120px);
            background: linear-gradient(135deg, var(--primary-green) 0%, #4a7c59 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            box-shadow: var(--shadow-medium);
            position: relative;
            overflow: hidden;
        }

        .profile-avatar::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            width: calc(100% + 4px);
            height: calc(100% + 4px);
            background: linear-gradient(45deg, var(--primary-green), #4a7c59, var(--primary-green));
            border-radius: 50%;
            z-index: -1;
        }

        .profile-avatar i {
            color: white;
            font-size: clamp(32px, 5vw, 48px);
        }

        .profile-name {
            color: var(--primary-green);
            font-size: clamp(20px, 6vw, 28px);
            font-weight: 700;
            margin-bottom: 8px;
            text-shadow: 0 2px 8px rgba(45, 80, 22, 0.1);
        }

        .profile-email {
            font-size: clamp(13px, 3vw, 16px);
            color: #666;
        }

        .section-box {
            background: var(--glass-white);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 24px;
            padding: clamp(16px, 5vw, 32px);
            margin-top: 32px;
            box-shadow: var(--shadow-medium);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease 0.2s both;
        }

        .section-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--accent-green) 0%, transparent 100%);
            pointer-events: none;
        }

        .section-item {
            background: var(--glass-white);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(45, 80, 22, 0.1);
            color: var(--primary-green);
            border-radius: 16px;
            padding: clamp(12px, 4vw, 20px) clamp(16px, 5vw, 24px);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: var(--shadow-soft);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .section-item i {
            margin-right: 16px;
            font-size: clamp(13px, 4vw, 20px);
            width: 24px;
            text-align: center;
        }

        .section-item span {
            font-size: clamp(12px, 4vw, 16px);
        }

        .section-item:hover {
            background: var(--primary-green);
            color: white;
            transform: translateY(-4px);
            border-color: var(--primary-green);
            box-shadow: var(--shadow-strong);
        }

        .section-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(45, 80, 22, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .section-item:hover::before {
            left: 100%;
        }

        .logout-form {
            margin-top: 40px;
            animation: fadeInUp 0.8s ease 0.4s both;
        }

        .logout-btn {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            color: white;
            width: 100%;
            padding: 16px;
            border-radius: 16px;
            font-weight: 700;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            box-shadow: var(--shadow-medium);
            position: relative;
            overflow: hidden;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
            transform: translateY(-2px);
            box-shadow: var(--shadow-strong);
        }

        .logout-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .logout-btn:hover::before {
            left: 100%;
        }

        .logout-btn:active {
            transform: translateY(0);
        }

        /* Animation Keyframes */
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

    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<body>
    <?php if (!empty($notif)): ?>
        <div class="alert alert-success text-center"><?= $notif ?></div>
    <?php endif; ?>
<div class="container mt-5">
    <!-- Tombol Kembali -->
    <a href="index.php" class="back-btn mb-4">
        <i class="fas fa-arrow-left"></i>
        Kembali
    </a>

    <!-- Profile info -->
    <div class="profile-card">
        <div class="profile-avatar">
            <i class="fa-solid fa-user"></i>
        </div>
        <h4 class="profile-name"><?= htmlspecialchars($user['username']) ?></h4>
        <div class="profile-email"><?= htmlspecialchars($user['email'] ?? 'Unknown') ?></div>
    </div>

    <!-- Section: Menu -->
    <div class="section-box">
        <a href="profile_update.php" style="text-decoration: none; color: inherit;">
        <div class="section-item">
            <i class="fa-solid fa-lock"></i> 
            <span>Privasi (Ganti Password, Username)</span>
        </div>
        </a>
        <a href="profile_update2.php" style="text-decoration: none; color: inherit;">
            <div class="section-item">
                <i class="fa-solid fa-gear"></i> 
                <span>Alamat, no Telepon</span>
            </div>
        </a>
        <form method="POST" onsubmit="return konfirmasiHapus();" style="margin: 0;">
            <input type="hidden" name="hapus_keranjang" value="1">
            <div class="section-item" onclick="this.closest('form').submit();" style="cursor: pointer;">
                <i class="fa-solid fa-trash"></i> 
                <span>Bersihkan Semua Keranjang</span>
            </div>
        </form>

        <script>
        function konfirmasiHapus() {
            return confirm('Yakin ingin menghapus semua isi keranjang?');
        }
        </script>
    </div>

    <!-- Logout button dengan konfirmasi -->
    <form id="logoutForm" class="logout-form" action="logout.php" method="post" onsubmit="return confirmLogout();">
        <button type="submit" class="logout-btn">
            <i class="fas fa-sign-out-alt me-2"></i>
            Log Out
        </button>
    </form>

    <script>
    function confirmLogout() {
        return confirm("Yakin ingin logout?");
    }
    </script>
</div>
</body>
</html>