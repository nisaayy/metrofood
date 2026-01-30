<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM notifikasi WHERE user_id = $user_id ORDER BY waktu DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - Riwayat Aktivitas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-green: #2d5016;
            --primary-green-light: #a5cd82;
            --primary-green-dark: #1a3009;
            --glass-white: rgba(255, 255, 255, 0.9);
            --light-green: rgba(165, 205, 130, 0.1);
            --accent-green: rgba(45, 80, 22, 0.1);
            --bg-light: #f8f9fc;
            --bg-white: #ffffff;
            --text-dark: #2c3e50;
            --text-muted: #6c757d;
            --border-light: #e3e6f0;
            --shadow-soft: 0 8px 32px rgba(0, 0, 0, 0.1);
            --shadow-medium: 0 12px 40px rgba(45, 80, 22, 0.15);
            --shadow-strong: 0 16px 48px rgba(45, 80, 22, 0.2);
            --border-radius: 12px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #a5cd82 0%, #2d5016 100%);
            min-height: 100vh;
            color: var(--text-dark);
            line-height: 1.6;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        /* Header Section */
        .header-section {
            background: var(--glass-white);
            border-radius: var(--border-radius);
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-medium);
            backdrop-filter: blur(10px);
            border: 1px solid var(--accent-green);
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: linear-gradient(135deg, var(--primary-green), var(--primary-green-light));
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 500;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
            border: none;
            font-size: 0.9rem;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            color: white;
            background: linear-gradient(135deg, var(--primary-green-dark), var(--primary-green));
        }

        .page-title {
            margin: 1.5rem 0 0.5rem 0;
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-green), var(--primary-green-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-subtitle {
            color: var(--text-muted);
            font-size: 1rem;
            margin-bottom: 0;
        }

        /* Notification Stats */
        .notification-stats {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }

        .stat-item {
            background: var(--light-green);
            padding: 0.75rem 1rem;
            border-radius: 8px;
            flex: 1;
            min-width: 120px;
            text-align: center;
            border: 1px solid var(--accent-green);
            backdrop-filter: blur(10px);
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-green);
            display: block;
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Notification Cards */
        .notifications-section {
            margin-top: 2rem;
        }

        .notif-card {
            background: var(--glass-white);
            border: none;
            border-radius: var(--border-radius);
            margin-bottom: 1rem;
            transition: var(--transition);
            box-shadow: var(--shadow-soft);
            overflow: hidden;
            position: relative;
            backdrop-filter: blur(10px);
            border: 1px solid var(--accent-green);
        }

        .notif-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-medium);
        }

        .notif-card.new-notif {
            border-left: 4px solid var(--primary-green);
            background: linear-gradient(135deg, var(--light-green), var(--glass-white));
        }

        .notif-card.new-notif::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 0;
            height: 0;
            border-style: solid;
            border-width: 0 20px 20px 0;
            border-color: transparent var(--primary-green) transparent transparent;
        }

        .notif-card.new-notif::after {
            content: 'Baru';
            position: absolute;
            top: 2px;
            right: 2px;
            color: white;
            font-size: 0.6rem;
            font-weight: 600;
            text-transform: uppercase;
            z-index: 1;
        }

        .card-body {
            padding: 1.5rem;
        }

        .notif-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-green), var(--primary-green-light));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .notif-content {
            flex: 1;
        }

        .notif-message {
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text-dark);
            line-height: 1.5;
        }

        .notif-time {
            color: var(--text-muted);
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .notif-layout {
            display: flex;
            align-items: flex-start;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            background: var(--glass-white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-soft);
            backdrop-filter: blur(10px);
            border: 1px solid var(--accent-green);
        }

        .empty-icon {
            font-size: 4rem;
            color: var(--text-muted);
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .empty-message {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .header-section {
                padding: 1.5rem;
            }

            .page-title {
                font-size: 1.5rem;
            }

            .notification-stats {
                flex-direction: column;
            }

            .stat-item {
                text-align: left;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .notif-layout {
                flex-direction: column;
                gap: 1rem;
            }

            .notif-icon {
                margin-right: 0;
                align-self: flex-start;
            }
        }

        /* Animation */
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .notif-card {
            animation: slideInUp 0.4s ease-out;
        }

        .notif-card:nth-child(even) {
            animation-delay: 0.1s;
        }

        .notif-card:nth-child(odd) {
            animation-delay: 0.2s;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header-section">
            <a href="index.php" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Beranda
            </a>
            
            <h1 class="page-title">
                <i class="fas fa-bell"></i>
                Riwayat Aktivitas
            </h1>
            <p class="page-subtitle">Pantau semua aktivitas dan notifikasi terbaru Anda</p>

            <!-- Notification Stats -->
            <div class="notification-stats">
                <?php
                $total_notif = mysqli_num_rows($result);
                mysqli_data_seek($result, 0); // Reset pointer
                $new_count = 0;
                while ($count_row = mysqli_fetch_assoc($result)) {
                    if ($count_row['status'] == 'baru') $new_count++;
                }
                mysqli_data_seek($result, 0); // Reset pointer again
                ?>
            </div>
        </div>

        <!-- Notifications Section -->
        <div class="notifications-section">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="card notif-card <?= $row['status'] == 'baru' ? 'new-notif' : '' ?>">
                        <div class="card-body">
                            <div class="notif-layout">
                                <div class="notif-icon">
                                    <i class="fas fa-<?= $row['status'] == 'baru' ? 'bell' : 'check-circle' ?>"></i>
                                </div>
                                <div class="notif-content">
                                    <div class="notif-message">
                                        <?= htmlspecialchars($row['pesan']) ?>
                                    </div>
                                    <div class="notif-time">
                                        <i class="fas fa-clock"></i>
                                        <?= date("d M Y, H:i", strtotime($row['waktu'])) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-bell-slash"></i>
                    </div>
                    <h3 class="empty-title">Belum Ada Notifikasi</h3>
                    <p class="empty-message">
                        Notifikasi akan muncul di sini ketika ada aktivitas baru pada akun Anda.
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mark notifications as read when viewed (optional)
        document.addEventListener('DOMContentLoaded', function() {
            // Add click handler to mark notifications as read
            const newNotifications = document.querySelectorAll('.new-notif');
            newNotifications.forEach(notif => {
                notif.addEventListener('click', function() {
                    // You can add AJAX call here to mark notification as read
                    this.classList.remove('new-notif');
                });
            });
        });
    </script>
</body>
</html>