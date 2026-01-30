<?php
include 'config.php';
$query = "SELECT * FROM produk_minuman";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Semua Menu | Metro Food</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <style>
  :root {
    --primary-green: #2d5016;
    --glass-white: rgba(255, 255, 255, 0.9);
    --light-green: rgba(165, 205, 130, 0.1);
    --accent-green: rgba(45, 80, 22, 0.1);
    --shadow-soft: 0 8px 32px rgba(0, 0, 0, 0.1);
    --shadow-medium: 0 12px 40px rgba(45, 80, 22, 0.15);
    --bg-gradient: linear-gradient(135deg, #2d5016, #a5cd82);
  }

  * {
    font-family: 'Poppins', sans-serif;
  }

  body {
    background: linear-gradient(135deg, #f0f5e4 0%, #e8f5e8 50%, #e0f0c8 100%);
    min-height: 100vh;
    padding-top: 95px;
    position: relative;
    overflow: hidden;
  }

  body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image:
      radial-gradient(circle at 20% 80%, var(--light-green) 0%, transparent 50%),
      radial-gradient(circle at 80% 20%, rgba(255, 99, 132, 0.1) 0%, transparent 50%),
      radial-gradient(circle at 40% 40%, rgba(54, 162, 235, 0.1) 0%, transparent 50%);
    pointer-events: none;
    z-index: -1;
  }

  .container {
    position: relative;
    z-index: 1;
  }

  .header-section {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 10;
    background: rgba(240, 245, 228, 0.8);
    backdrop-filter: blur(10px);
    padding: 1rem 1.5rem;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
  }

  .back-btn {
    border: 2px solid var(--primary-green);
    padding: 0.7rem 1.5rem;
    font-weight: 500;
    transition: all 0.3s ease;
    border-radius: 50px;
    background: var(--glass-white);
  }

  .back-btn:hover {
    background: var(--primary-green);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(45, 80, 22, 0.3);
  }

  .page-title {
    background: var(--bg-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 700;
    text-align: center;
    font-size: 2.5rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    margin: 0;
    margin-left: 1rem;
  }

  .menu-container {
    background: var(--glass-white);
    backdrop-filter: blur(20px);
    border-radius: 25px;
    padding: 1.5rem;
    box-shadow: var(--shadow-soft), 0 4px 12px rgba(0, 0, 0, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: none;
    height: calc(100vh - 95px - 2rem);
    overflow-y: auto;
    margin-bottom: 2rem;
  }

  .menu-container:hover {
    transform: none;
    box-shadow: var(--shadow-soft), 0 4px 12px rgba(0, 0, 0, 0.05);
  }

  .product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1.2rem;
    padding: 0;
    transition: none;
  }

  .product-grid:hover {
    transform: none;
  }

  .product-card {
    background: var(--glass-white);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 1rem;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08),
                0 2px 6px rgba(0, 0, 0, 0.04);
    text-align: center;
    border: 1px solid rgba(255, 255, 255, 0.3);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
    transform: translateY(30px);
  }

  .product-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
    transition: left 0.5s;
  }

  .product-card:hover::before {
    left: 100%;
  }

  .product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px var(--shadow-medium);
    border-color: var(--accent-green);
  }

  .product-image-container {
    position: relative;
    margin-bottom: 0.8rem;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  }

  .product-card img {
    width: 100%;
    height: 120px;
    object-fit: cover;
    transition: transform 0.3s ease;
    border-radius: 12px;
  }

  .product-card:hover img {
    transform: scale(1.1);
  }

  .product-name {
    font-weight: 600;
    font-size: 0.95rem;
    margin-bottom: 0.4rem;
    color: #2d3436;
    line-height: 1.3;
  }

  .product-price {
    font-weight: 700;
    font-size: 1rem;
    color: var(--primary-green);
    margin-bottom: 0.4rem;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
  }

  .product-time {
    color: #6c757d;
    font-size: 0.8rem;
    margin-bottom: 0.8rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.3rem;
    font-weight: 500;
  }

  .add-to-cart-btn {
    background: var(--bg-gradient);
    border: none;
    border-radius: 25px;
    padding: 0.6rem 1rem;
    font-weight: 600;
    font-size: 0.85rem;
    color: white;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    box-shadow: 0 3px 10px var(--shadow-medium);
    width: 100%;
  }

  .add-to-cart-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
  }

  .add-to-cart-btn:hover::before {
    left: 100%;
  }

  .add-to-cart-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px var(--shadow-medium);
    background: var(--bg-gradient);
  }

  .add-to-cart-btn:active {
    transform: translateY(0);
  }

  .cart-icon {
    transition: transform 0.3s ease;
  }

  .add-to-cart-btn:hover .cart-icon {
    transform: scale(1.2);
  }

  @media (max-width: 768px) {
    .product-grid {
      grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
      gap: 1rem;
    }

    .page-title {
      font-size: 2rem;
    }

    .product-card {
      padding: 0.8rem;
    }

    .menu-container {
      padding: 1rem;
      margin-bottom: 1rem;
    }

    .header-section {
      padding: 0.8rem 1rem;
    }
  }

  @media (max-width: 480px) {
    body {
      padding-top: 80px;
    }

    .header-section {
      padding: 0.6rem 0.8rem;
    }

    .menu-container {
      height: calc(100vh - 80px - 1rem);
    }

    .product-grid {
      grid-template-columns: repeat(2, 1fr);
    }

    .page-title {
      font-size: 1.8rem;
      margin-left: 0.5rem;
    }

    .back-btn {
      padding: 0.5rem 1rem;
      font-size: 0.9rem;
    }
  }

  .product-card:nth-child(1) { animation-delay: 0.1s; }
  .product-card:nth-child(2) { animation-delay: 0.2s; }
  .product-card:nth-child(3) { animation-delay: 0.3s; }
  .product-card:nth-child(4) { animation-delay: 0.4s; }
  .product-card:nth-child(5) { animation-delay: 0.5s; }
  .product-card:nth-child(6) { animation-delay: 0.6s; }

  @keyframes fadeInUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .notification {
    position: fixed;
    top: 20px;
    right: 20px;
    background: var(--bg-gradient);
    color: white;
    padding: 1rem 1.5rem;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    z-index: 1000;
    transform: translateX(100%);
    transition: transform 0.3s ease;
  }

  .notification.show {
    transform: translateX(0);
  }
</style>

</head>
<body>
  <div class="header-section">
    <div class="d-flex align-items-center justify-content-between">
      <a href="index.php" class="btn btn-outline-success back-btn">
        <i class="fas fa-arrow-left me-2"></i>Kembali
      </a>
      <h1 class="page-title">🍽️ Ayo Makan Siang!</h1>
      <div style="width: 120px;"></div> </div>
  </div>

  <div class="container-fluid px-3 px-md-4">
      <div class="menu-container">
        <div class="product-grid">
          <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="product-card">
              <div class="product-image-container">
                <img src="<?php echo $row['gambar']; ?>" alt="<?php echo $row['nama_produk']; ?>">
              </div>
              
              <h5 class="product-name"><?php echo $row['nama_produk']; ?></h5>
              
              <p class="product-price">Rp. <?php echo number_format($row['harga'], 0, ',', '.'); ?></p>
              
              <p class="product-time">
                <i class="fas fa-clock"></i>
                <?php echo $row['waktu']; ?> menit
              </p>
              
              <form action="custom_pesanan.php" method="POST">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <input type="hidden" name="nama_produk" value="<?= htmlspecialchars($row['nama_produk']) ?>">
                <button type="submit" class="btn add-to-cart-btn">
                  <i class="fas fa-shopping-cart cart-icon me-1"></i>
                  Keranjang
                </button>
              </form>
            </div>
          <?php endwhile; ?>
        </div>
      </div>
  </div>

  <script>
    // Tidak ada perubahan pada JavaScript, semua fungsi tetap sama.
    let cart = [];

    function addToCart(item) {
      cart.push(item);
      showNotification(item + ' ditambahkan ke keranjang!');
    }

    function showNotification(message) {
      const existingNotification = document.querySelector('.notification');
      if (existingNotification) {
        existingNotification.remove();
      }

      const notification = document.createElement('div');
      notification.className = 'notification';
      notification.innerHTML = `
        <i class="fas fa-check-circle me-2"></i>
        ${message}
      `;
      
      document.body.appendChild(notification);
      
      setTimeout(() => {
        notification.classList.add('show');
      }, 100);
      
      setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
          notification.remove();
        }, 300);
      }, 3000);
    }

    document.documentElement.style.scrollBehavior = 'smooth';
  </script>
</body>
</html>