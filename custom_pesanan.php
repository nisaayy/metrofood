<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo '
      <div style="text-align:center; 
      margin-top:50px;">
          <h2>Login dulu ya!</h2>
          <a href="login.php" 
          style="display:inline-block; 
          margin-top:20px; 
          padding:10px 20px; 
          background-color:#2d5016; 
          color:white; 
          text-decoration:none; 
          border-radius:5px;">
              Ke Halaman Login
          </a>
      </div>
    ';
    exit;

}

if (!isset($_POST['id'])) {
    die("Produk tidak ditemukan (ID kosong).");
}

$id = intval($_POST['id']);
$query = mysqli_query($koneksi, "SELECT * FROM produk_menu WHERE id = $id");

if (!$query || mysqli_num_rows($query) == 0) {
    die("Produk tidak ditemukan di database.");
}

$data = mysqli_fetch_assoc($query);

// Cek apakah gambar ada di folder menu/
$gambarPath =  $data['gambar'];
if (!file_exists($gambarPath)) {
    $gambarPath = 'menu/default.png'; // fallback jika file tidak ada
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Produk - <?= $data['nama_produk'] ?></title>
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
      max-width: 480px;
      margin: 0 auto;
      padding: 1rem;
    }

    .product-card {
      background: var(--glass-white);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.3);
      border-radius: 24px;
      box-shadow: var(--shadow-medium);
      overflow: hidden;
      margin-bottom: 2rem;
    }

    .product-header {
      padding: 2rem 1.5rem 1rem;
      text-align: center;
      background: linear-gradient(135deg, var(--light-green), rgba(255, 255, 255, 0.05));
    }

    .produk-img {
      width: 200px;
      height: 200px;
      object-fit: cover;
      border-radius: 20px;
      box-shadow: var(--shadow-soft);
      margin-bottom: 1.5rem;
      border: 3px solid rgba(255, 255, 255, 0.8);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .produk-img:hover {
      transform: scale(1.05);
      box-shadow: 0 12px 48px rgba(45, 80, 22, 0.2);
    }

    .product-title {
      color: var(--primary-green);
      font-size: 1.75rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .product-store {
      color: #6c757d;
      font-size: 1rem;
      font-weight: 500;
      opacity: 0.8;
    }

    .form-container {
      padding: 2rem 1.5rem;
    }

    .section-title {
      color: var(--primary-green);
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .btn-ukuran {
      width: 100%;
      margin-bottom: 12px;
      border: 2px solid var(--accent-green);
      background: rgba(255, 255, 255, 0.7);
      color: var(--primary-green);
      font-weight: 500;
      border-radius: 12px;
      padding: 12px;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .btn-ukuran:hover {
      background: var(--light-green);
      border-color: var(--primary-green);
      transform: translateY(-2px);
      box-shadow: var(--shadow-soft);
    }

    .btn-ukuran.active,
    .btn-check:checked + .btn-ukuran {
      background: var(--primary-green);
      color: white;
      border-color: var(--primary-green);
      box-shadow: var(--shadow-soft);
    }

    .btn-topping {
      width: 100%;
      margin-bottom: 12px;
      border: 2px solid var(--accent-green);
      background: rgba(255, 255, 255, 0.7);
      color: var(--primary-green);
      border-radius: 12px;
      padding: 12px 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .btn-topping:hover {
      background: var(--light-green);
      border-color: var(--primary-green);
      transform: translateY(-1px);
      box-shadow: var(--shadow-soft);
    }

    .topping-content {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .form-check-input {
      width: 18px;
      height: 18px;
      border: 2px solid var(--primary-green);
      border-radius: 4px;
    }

    .form-check-input:checked {
      background-color: var(--primary-green);
      border-color: var(--primary-green);
    }

    .price-badge {
      background: linear-gradient(135deg, var(--primary-green), rgba(45, 80, 22, 0.8));
      color: white;
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 0.85rem;
      font-weight: 600;
      box-shadow: 0 2px 8px rgba(45, 80, 22, 0.3);
    }

    .qty-container {
      background: rgba(255, 255, 255, 0.8);
      border: 2px solid var(--accent-green);
      border-radius: 16px;
      overflow: hidden;
      box-shadow: var(--shadow-soft);
    }

    .qty-container .input-group-text {
      background: var(--primary-green);
      color: white;
      border: none;
      font-weight: 600;
      padding: 12px 20px;
    }

    .qty-container .form-control {
      border: none;
      background: transparent;
      font-size: 1.1rem;
      font-weight: 600;
      color: var(--primary-green);
      text-align: center;
      padding: 12px;
    }

    .qty-container .form-control:focus {
      box-shadow: none;
      border: none;
      background: var(--light-green);
    }

    .btn-submit {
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
      position: relative;
      overflow: hidden;
    }

    .btn-submit:hover {
      transform: translateY(-3px);
      box-shadow: 0 16px 48px rgba(45, 80, 22, 0.3);
      background: linear-gradient(135deg, rgba(45, 80, 22, 0.9), var(--primary-green));
    }

    .btn-submit:active {
      transform: translateY(-1px);
    }

    .total-price {
      font-size: 1.2rem;
      font-weight: 800;
      color: #fff;
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
    }

    .divider {
      height: 1px;
      background: linear-gradient(90deg, transparent, var(--accent-green), transparent);
      margin: 1.5rem 0;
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

    .product-card {
      animation: fadeInUp 0.6s ease-out;
    }

    .size-section, .topping-section, .qty-section {
      animation: fadeInUp 0.6s ease-out;
      animation-delay: 0.2s;
      animation-fill-mode: both;
    }

    @media (max-width: 576px) {
      .container {
        padding: 0.5rem;
      }
      
      .product-header {
        padding: 1.5rem 1rem 0.5rem;
      }
      
      .form-container {
        padding: 1.5rem 1rem;
      }
      
      .produk-img {
        width: 180px;
        height: 180px;
      }
      
      .product-title {
        font-size: 1.5rem;
      }
    }

    .btn-check {
      position: absolute;
      clip: rect(0, 0, 0, 0);
      pointer-events: none;
    }
  </style>
</head>
<body>
  
  <div class="container mt-4">
    <div class="product-card">
      <!-- Header Produk -->
      <div class="product-header">
        <img src="<?= $gambarPath ?>" class="produk-img" alt="<?= $data['nama_produk'] ?>">
        <h1 class="product-title"><?= $data['nama_produk'] ?></h1>
        <p class="product-store"><?= 'Metro Food' ?></p>
      </div>

      <!-- Form Container -->
      <div class="form-container">
        <form method="POST" action="simpan_keranjang.php">
          <input type="hidden" name="id_menu" value="<?= $data['id'] ?>">
          <input type="hidden" name="nama_produk" value="<?= htmlspecialchars($data['nama_produk']) ?>">
          <input type="hidden" name="harga_dasar" value="<?= $data['harga'] ?>">

          <!-- Ukuran -->
          <div class="size-section mb-4">
            <div class="section-title">
              <i class="fas fa-expand-arrows-alt"></i>
              Pilih Ukuran
            </div>
            <div class="row g-2">
              <div class="col-4">
                <input type="radio" class="btn-check" name="ukuran" id="uk-kecil" value="kecil" required>
                <label class="btn btn-ukuran" for="uk-kecil">
                  <i class="fas fa-coffee me-1"></i>
                  Kecil
                </label>
              </div>
              <div class="col-4">
                <input type="radio" class="btn-check" name="ukuran" id="uk-sedang" value="sedang">
                <label class="btn btn-ukuran" for="uk-sedang">
                  <i class="fas fa-coffee me-1"></i>
                  Sedang
                </label>
              </div>
              <div class="col-4">
                <input type="radio" class="btn-check" name="ukuran" id="uk-besar" value="besar">
                <label class="btn btn-ukuran" for="uk-besar">
                  <i class="fas fa-coffee me-1"></i>
                  Besar
                </label>
              </div>
            </div>
          </div>

          <div class="divider"></div>

          <!-- Topping -->
          <div class="topping-section mb-4">
            <div class="section-title">
              <i class="fas fa-plus-circle"></i>
              Tambahan
            </div>
            <label class="btn-topping" for="topping-es">
              <div class="topping-content">
                <input class="form-check-input" type="checkbox" name="topping[]" value="alat_makan" id="alat-makan">
                <span>
                  <i class="fas fa-spoon forg me-2"></i>
                  alat makan
                </span>
              </div>
              <span class="price-badge">Rp. 2.000</span>
            </label>
            
            <label class="btn-topping" for="topping-sugar">
              <div class="topping-content">
                <input class="form-check-input" type="checkbox" name="topping[]" value="tanpa_alat_makan" id="tanpa-alat-makan">
                <span>
                  <i class="fas fa-x me-2"></i>
                  tanpa alat makan
                </span>
              </div>
              <span class="price-badge">Gratis</span>
            </label>
          </div>

          <div class="divider"></div>

          <!-- Qty -->
          <div class="qty-section mb-4">
            <div class="section-title">
              <i class="fas fa-shopping-cart"></i>
              Jumlah
            </div>
            <div class="input-group qty-container">
              <span class="input-group-text">
                <i class="fas fa-sort-numeric-up me-2"></i>
                Qty
              </span>
              <input type="number" name="qty" class="form-control" min="1" value="1">
            </div>
          </div>

          <!-- Tombol Submit -->
          <button type="submit" class="btn-submit">
            <i class="fas fa-cart-plus me-2"></i>
            Tambah ke Keranjang
            <div class="total-price mt-1">
              Rp. <span id="totalHarga"><?= number_format($data['harga'], 0, ',', '.') ?></span>
            </div>
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Script harga dinamis -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const basePrice = <?= $data['harga'] ?>;
      const ukuranOptions = {
        kecil: 0,
        sedang: 3000,
        besar: 5000
      };
      const toppingOptions = {
        alat_makan: 2000,
        tanpa_alat_makan: 0
      };

      const ukuranInputs = document.querySelectorAll('input[name="ukuran"]');
      const toppingInputs = document.querySelectorAll('input[name="topping[]"]');
      const qtyInput = document.querySelector('input[name="qty"]');
      const totalHargaSpan = document.getElementById('totalHarga');

      function updateHarga() {
        const ukuran = document.querySelector('input[name="ukuran"]:checked');
        const qty = parseInt(qtyInput.value || 1);
        let tambahan = 0;

        if (ukuran) {
          tambahan += ukuranOptions[ukuran.value];
        }

        toppingInputs.forEach(input => {
          if (input.checked) {
            tambahan += toppingOptions[input.value];
          }
        });

        const total = (basePrice + tambahan) * qty;
        totalHargaSpan.textContent = total.toLocaleString('id-ID');
      }

      // Event listeners
      ukuranInputs.forEach(input => input.addEventListener('change', updateHarga));
      toppingInputs.forEach(input => input.addEventListener('change', updateHarga));
      qtyInput.addEventListener('input', updateHarga);

      // Inisialisasi
      updateHarga();

      // Enhanced interactions
      document.querySelectorAll('.btn-topping').forEach(label => {
        label.addEventListener('click', function(e) {
          if (e.target === this) {
            const checkbox = this.querySelector('input[type="checkbox"]');
            checkbox.checked = !checkbox.checked;
            updateHarga();
          }
        });
      });

      // Smooth scroll animations
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
          }
        });
      });

      document.querySelectorAll('.size-section, .topping-section, .qty-section').forEach(el => {
        observer.observe(el);
      });
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>