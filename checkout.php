<?php
session_start();
include 'config.php';

echo '<pre>';
print_r($_SESSION['cart']);
echo '</pre>';

// Cek jika user belum login, redirect ke halaman login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil informasi pengguna dari database
$user_id = $_SESSION['user_id'];
$result_user = mysqli_query($koneksi, "SELECT username, alamat, no_hp FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($result_user);

// Tetapkan nilai default untuk data pengguna
$nama   = $user['username'] ?? '';
$alamat = $user['alamat'] ?? '';
$no_hp  = $user['no_hp'] ?? '';

// Ambil isi keranjang dari session
$cart = $_SESSION['cart'] ?? [];

// --- LOGIKA PERHITUNGAN TOTAL YANG DIPERBAIKI ---
$subtotal = 0;
foreach ($cart as $item) {
    // Akumulasi subtotal dari harga setiap item (diasumsikan item['price'] adalah total harga per item = harga_satuan * qty)
    $subtotal += $item['price'] ?? 0;
}

// Tetapkan ongkos kirim tetap
$ongkir = 5000;

// Hitung total akhir (hanya jika ada barang di keranjang)
$total = !empty($cart) ? $subtotal + $ongkir : 0;

$error = '';

// Proses form saat tombol "Pesan Sekarang" diklik
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_order'])) {
    
    // Ambil data dari form
    $metode = $_POST['metode'];
    $alamat_input = mysqli_real_escape_string($koneksi, $_POST['alamat'] ?? $alamat);
    $no_hp_input  = mysqli_real_escape_string($koneksi, $_POST['no_hp'] ?? $no_hp);

    // Validasi bahwa data yang diperlukan tidak kosong
    if ($nama && $alamat_input && $no_hp_input && $metode && !empty($cart)) {
        // --- PERHITUNGAN ULANG TOTAL DI SERVER (PENTING UNTUK KEAMANAN) ---
        // Ini memastikan total yang disimpan adalah total yang benar, bukan dari nilai yang mungkin dimanipulasi di frontend.
        $final_subtotal = 0;
        foreach ($cart as $item) {
            $final_subtotal += $item['price'] ?? 0;
        }
        $final_total = $final_subtotal + $ongkir;

        // Simpan pesanan utama ke tabel 'pesanan'
        $query = "INSERT INTO pesanan (user_id, nama, alamat, no_hp, metode, total)
                  VALUES ($user_id, '$nama', '$alamat_input', '$no_hp_input', '$metode', $final_total)";
        mysqli_query($koneksi, $query);

        // Ambil ID pesanan yang baru saja dibuat
        $pesanan_id = mysqli_insert_id($koneksi);

        foreach ($cart as $item) {
            $id_menu = (int) ($item['id'] ?? 0);   // <-- fix di sini
            $harga   = (int) ($item['price'] ?? 0);
            $qty     = (int) ($item['qty'] ?? 1);

            mysqli_query($koneksi, "INSERT INTO detail_pesanan (pesanan_id, id_menu, harga, qty)
                                    VALUES ($pesanan_id, $id_menu, $harga, $qty)");
        }

        // Buat dan simpan notifikasi untuk pengguna
        $pesan = "✅ Kamu berhasil melakukan checkout. Total: Rp" . number_format($final_total, 0, ',', '.');
        $pesan = mysqli_real_escape_string($koneksi, $pesan);
        mysqli_query($koneksi, "INSERT INTO notifikasi (user_id, pesan) VALUES ($user_id, '$pesan')");

        // Kosongkan keranjang setelah checkout berhasil
        mysqli_query($koneksi, "DELETE FROM keranjang WHERE user_id = $user_id"); // Jika ada keranjang di DB
        unset($_SESSION['cart']);

        // Arahkan ke halaman konfirmasi berhasil
        header("Location: berhasil.php");
        exit;
    } else {
        // Tampilkan error jika ada data yang kurang atau keranjang kosong
        $error = "Alamat, Nomor HP, atau Metode Pembayaran tidak boleh kosong! Pastikan profil Anda sudah lengkap.";
        if (empty($cart)) {
            $error = "Keranjang Anda kosong. Tidak dapat melanjutkan checkout.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Pesanan Anda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-green: #2d5016;
            --light-green: rgba(165, 205, 130, 0.1);
            --white-overlay: rgba(255, 255, 255, 0.9);
            --soft-green: #a5cd82;
            --darker-green: #1a3009;
        }
        body { 
            background: linear-gradient(135deg, var(--light-green) 0%, rgba(45, 80, 22, 0.05) 100%); 
            min-height: 100vh; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }

        .checkout-container { 
            max-width: 900px; 
            margin: 2rem auto; 
            padding: 0 1rem; 
        }

        .checkout-card { 
            background: var(--white-overlay); 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(45, 80, 22, 0.1); 
            overflow: hidden; 
            border: 1px solid rgba(165, 205, 130, 0.3); 
        }

        .checkout-header { 
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--darker-green) 100%); 
            color: white; 
            padding: 2rem; 
            text-align: center; 
            position: relative; 
        }

        .checkout-header::before { 
            content: ''; 
            position: absolute; 
            top: 0; 
            left: 0; 
            right: 0; 
            bottom: 0; 
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>'); 
            opacity: 0.3; 
        }

        .checkout-header h2 { 
            margin: 0; 
            font-size: 2.2rem; 
            font-weight: 700; 
            position: relative; 
            z-index: 1; 
        }

        .checkout-header .subtitle { 
            margin-top: 0.5rem; 
            opacity: 0.9; 
            font-size: 1.1rem; 
            position: relative; 
            z-index: 1; 
        }

        .checkout-body { 
            padding: 2.5rem; 
        }

        .alert-danger { 
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a5a 100%); 
            border: none; 
            border-radius: 12px; 
            color: white; 
            font-weight: 500; 
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3); 
        }

        .total-section { 
            background: var(--light-green); 
            border: 2px solid var(--soft-green); 
            border-radius: 15px; 
            padding: 1.5rem; 
            margin-bottom: 2rem; 
            text-align: center; 
        }
        
        .total-amount { font-size: 2rem; font-weight: 700; color: var(--primary-green); margin: 0; }
        .order-details { background: white; border-radius: 15px; padding: 1.5rem; margin-bottom: 2rem; border: 1px solid rgba(165, 205, 130, 0.3); box-shadow: 0 5px 15px rgba(45, 80, 22, 0.05); }
        .order-details h5 { color: var(--primary-green); font-weight: 600; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem; }
        .order-item { display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(165, 205, 130, 0.2); }
        .order-item:last-child { border-bottom: none; }
        .item-info { flex: 1; }
        .item-name { font-weight: 600; color: var(--primary-green); }
        .item-price-detail { color: #555; font-size: 0.9rem; }
        .form-section { background: white; border-radius: 15px; padding: 2rem; margin-bottom: 1.5rem; border: 1px solid rgba(165, 205, 130, 0.3); box-shadow: 0 5px 15px rgba(45, 80, 22, 0.05); }
        .form-label { color: var(--primary-green); font-weight: 600; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem; }
        .form-control { border: 2px solid rgba(165, 205, 130, 0.3); border-radius: 10px; padding: 0.75rem 1rem; transition: all 0.3s ease; background: rgba(255, 255, 255, 0.8); }
        .form-control:focus { border-color: var(--soft-green); box-shadow: 0 0 0 0.2rem rgba(165, 205, 130, 0.25); background: white; }
        .form-control[readonly] { background: var(--light-green); border-color: var(--soft-green); color: var(--primary-green); font-weight: 600; }
        .payment-methods { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1rem; }
        .payment-option { background: white; border: 2px solid rgba(165, 205, 130, 0.3); border-radius: 12px; padding: 1rem; transition: all 0.3s ease; cursor: pointer; position: relative; }
        .payment-option:hover { border-color: var(--soft-green); transform: translateY(-2px); box-shadow: 0 5px 15px rgba(45, 80, 22, 0.1); }
        .payment-option input[type="radio"] { position: absolute; opacity: 0; }
        .payment-option input[type="radio"]:checked + .payment-content { border-color: var(--primary-green); background: var(--light-green); }
        .payment-content { display: flex; align-items: center; gap: 0.75rem; font-weight: 500; color: var(--primary-green); }
        .payment-icon { font-size: 1.2rem; color: var(--soft-green); }
        .btn-success { background: linear-gradient(135deg, var(--primary-green) 0%, var(--darker-green) 100%); border: none; border-radius: 12px; padding: 1rem 2rem; font-size: 1.1rem; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(45, 80, 22, 0.3); }
        .btn-success:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(45, 80, 22, 0.4); background: linear-gradient(135deg, var(--darker-green) 0%, var(--primary-green) 100%); }
        .btn-secondary { background: var(--white-overlay); border: 2px solid var(--soft-green); color: var(--primary-green); border-radius: 12px; padding: 1rem 2rem; font-weight: 600; transition: all 0.3s ease; }
        .btn-secondary:hover { background: var(--light-green); border-color: var(--primary-green); color: var(--primary-green); transform: translateY(-1px); }
        .action-buttons { display: flex; flex-direction: column; gap: 1rem; }
        @media (min-width: 768px) { .action-buttons { flex-direction: column-reverse; } }
        .step-indicator { display: flex; align-items: center; justify-content: center; gap: 1rem; margin-bottom: 1rem; color: rgba(255, 255, 255, 0.8); }
        .step { display: flex; align-items: center; gap: 0.5rem; }
        .step-number { background: rgba(255, 255, 255, 0.2); border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-weight: 600; }
        .step.active .step-number { background: white; color: var(--primary-green); }
    </style>
</head>
<body>
    <div class="checkout-container">
        <div class="checkout-card">
            <div class="checkout-header">
                 <div class="step-indicator">
                    <div class="step"><div class="step-number">1</div><span>Keranjang</span></div>
                    <i class="fas fa-chevron-right"></i>
                    <div class="step active"><div class="step-number">2</div><span>Checkout</span></div>
                    <i class="fas fa-chevron-right"></i>
                    <div class="step"><div class="step-number">3</div><span>Selesai</span></div>
                </div>
                <h2><i class="fas fa-shopping-cart me-2"></i>Checkout</h2>
                <p class="subtitle">Lengkapi data pesanan Anda</p>
            </div>

            <div class="checkout-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <div class="total-section">
                    <p class="mb-2" style="color: var(--primary-green); font-weight: 600;">Total Pembayaran</p>
                    <p class="total-amount">Rp <?= number_format($total, 0, ',', '.') ?></p>
                </div>

                <div class="order-details">
                    <h5><i class="fas fa-list-ul me-2"></i>Detail Pesanan</h5>
                    <?php if (!empty($cart)): ?>
                        <?php foreach ($cart as $item): 
                            // Hitung harga satuan untuk display
                            $qty = $item['qty'] ?? 1;
                            $price_per_item = ($qty > 0) ? ($item['price'] / $qty) : 0;
                        ?>
                            <div class="order-item">
                                <div class="item-info">
                                    <div class="item-name"><?= htmlspecialchars($item['nama']) ?></div>
                                    <div class="item-price-detail">
                                        <?= $qty ?> x Rp <?= number_format($price_per_item, 0, ',', '.') ?>
                                    </div>
                                </div>
                                <div class="item-total" style="font-weight: 600; color: var(--primary-green);">
                                    Rp <?= number_format($item['price'], 0, ',', '.') ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="order-item">
                            <div class="item-info">
                                <div class="item-name">Ongkos Kirim</div>
                            </div>
                            <div class="item-total" style="font-weight: 600; color: var(--primary-green);">
                                Rp <?= number_format($ongkir, 0, ',', '.') ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="text-center text-muted">Keranjang Anda kosong.</p>
                    <?php endif; ?>
                </div>

                <form method="POST">
                    <div class="form-section">
                        <label class="form-label"><i class="fas fa-user"></i> Nama Penerima</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($nama) ?>" readonly>
                    </div>

                    <div class="form-section">
                        <label for="alamat" class="form-label"><i class="fas fa-map-marker-alt"></i> Alamat Pengiriman</label>
                        <textarea class="form-control" name="alamat" id="alamat" rows="3" required><?= htmlspecialchars($_POST['alamat'] ?? $alamat) ?></textarea>
                    </div>

                    <div class="form-section">
                        <label for="no_hp" class="form-label"><i class="fas fa-phone"></i> Nomor HP</label>
                        <input type="text" name="no_hp" id="no_hp" class="form-control" value="<?= htmlspecialchars($_POST['no_hp'] ?? $no_hp) ?>" required>
                    </div>

                    <div class="form-section">
                        <label class="form-label"><i class="fas fa-credit-card"></i> Metode Pembayaran</label>
                        <div class="payment-methods">
                            <?php
                            $metodes = [
                                'COD' => ['icon' => 'fas fa-hand-holding-usd', 'label' => 'COD (Bayar di Tempat)'],
                                'Paylater' => ['icon' => 'fas fa-clock', 'label' => 'Paylater'],
                                'BCA' => ['icon' => 'fas fa-university', 'label' => 'Transfer Bank BCA'],
                                'BNI' => ['icon' => 'fas fa-university', 'label' => 'Transfer Bank BNI'],
                                'Mandiri' => ['icon' => 'fas fa-university', 'label' => 'Transfer Bank Mandiri']
                            ];
                            foreach ($metodes as $key => $data):
                            ?>
                                <label class="payment-option" for="<?= $key ?>">
                                    <input type="radio" name="metode" id="<?= $key ?>" value="<?= $key ?>" required>
                                    <div class="payment-content">
                                        <i class="payment-icon <?= $data['icon'] ?>"></i>
                                        <span><?= $data['label'] ?></span>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="action-buttons mt-4">
                        <button type="submit" name="submit_order" class="btn btn-success w-100" <?= empty($cart) ? 'disabled' : '' ?>>
                            <i class="fas fa-check-circle me-2"></i>Pesan Sekarang
                        </button>
                        <a href="keranjang.php" class="btn btn-secondary w-100">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Keranjang
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const alamat = document.getElementById('alamat').value.trim();
                    const noHp = document.getElementById('no_hp').value.trim();
                    const metode = document.querySelector('input[name="metode"]:checked');
                    
                    if (!alamat || !noHp || !metode) {
                        e.preventDefault();
                        alert('Mohon lengkapi semua data yang diperlukan: Alamat, Nomor HP, dan Metode Pembayaran.');
                        return false;
                    }
                    
                    const phoneRegex = /^(\+62|62|0)8[0-9]{8,12}$/;
                    if (!phoneRegex.test(noHp)) {
                        e.preventDefault();
                        alert('Format nomor HP tidak valid. Contoh: 081234567890');
                        document.getElementById('no_hp').focus();
                        return false;
                    }
                });
            }

            const noHpInput = document.getElementById('no_hp');
            if (noHpInput) {
                noHpInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/[^0-9]/g, '');
                    e.target.value = value;
                });
            }

            document.querySelectorAll('input[name="metode"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    document.querySelectorAll('.payment-option').forEach(option => {
                        option.style.boxShadow = '';
                        option.style.borderColor = 'rgba(165, 205, 130, 0.3)';
                    });
                    
                    if (this.checked) {
                        const parentOption = this.closest('.payment-option');
                        parentOption.style.borderColor = 'var(--primary-green)';
                        parentOption.style.boxShadow = '0 5px 15px rgba(45, 80, 22, 0.1)';
                    }
                });
            });
        });
    </script>
</body>
</html>
