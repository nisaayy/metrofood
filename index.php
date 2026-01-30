<?php
include 'config.php';
session_start();

// Contoh user_id sementara (ganti dengan login user sebenarnya)
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;

$query = "SELECT * FROM produk_menu ORDER BY id DESC LIMIT 7";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Metro Food</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <style>
    :root {
      --primary-green: #2d5016;
      --secondary-green: #4a7c2a;
      --light-green: #a5cd82;
      --lighter-green: #d4e5c7;
      --lightest-green: #f0f7ea;
      --accent-green:rgb(20, 70, 37);
      --light-orange:rgb(9, 94, 31);
      --glass-white: rgba(255, 255, 255, 0.95);
      --glass-light: rgba(255, 255, 255, 0.8);
      --shadow-soft: 0 4px 20px rgba(45, 80, 22, 0.1);
      --shadow-medium: 0 8px 30px rgba(45, 80, 22, 0.15);
      --shadow-strong: 0 12px 40px rgba(45, 80, 22, 0.2);
      --gradient-primary: linear-gradient(135deg, var(--primary-green) 0%, var(--secondary-green) 100%);
      --gradient-light: linear-gradient(135deg, var(--lightest-green) 0%, var(--lighter-green) 100%);
      --gradient-accent: linear-gradient(135deg, var(--accent-orange) 0%, var(--light-orange) 100%);
      --border-radius-sm: 12px;
      --border-radius-md: 16px;
      --border-radius-lg: 20px;
      --border-radius-xl: 24px;
    }

    /* ===== RESET & BASE STYLES ===== */
    * {
      box-sizing: border-box;
    }

    body {
      background: var(--gradient-light);
      font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding-top: 80px;
      padding-bottom: 100px;
      margin: 0;
      overflow-x: hidden;
      color: var(--primary-green);
      line-height: 1.6;
    }

    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: 
        radial-gradient(circle at 20% 20%, rgba(165, 205, 130, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(45, 80, 22, 0.05) 0%, transparent 50%),
        radial-gradient(circle at 40% 60%, rgba(255, 140, 66, 0.05) 0%, transparent 50%);
      pointer-events: none;
      z-index: -1;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 1rem;
    }

    /* ===== NAVBAR STYLES ===== */
    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      background: var(--gradient-primary) !important;
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: var(--shadow-medium);
      z-index: 1000;
      padding: 0.75rem 0;
    }

    .navbar-brand {
      font-size: 1.5rem;
      font-weight: 700;
      color: white !important;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
      transition: all 0.3s ease;
    }

    .navbar-brand:hover {
      transform: scale(1.05);
      color: var(--lighter-green) !important;
    }

    .navbar-brand i {
      color: var(--light-green);
      animation: leafFloat 3s ease-in-out infinite;
    }

    @keyframes leafFloat {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-3px) rotate(5deg); }
    }

    .nav-icon-btn {
      background: rgba(255, 255, 255, 0.15) !important;
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: var(--border-radius-sm);
      color: white !important;
      padding: 0.6rem;
      margin: 0 0.25rem;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
      backdrop-filter: blur(10px);
    }

    .nav-icon-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.6s;
    }

    .nav-icon-btn:hover::before {
      left: 100%;
    }

    .nav-icon-btn:hover {
      background: rgba(255, 255, 255, 0.25) !important;
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
      color: white !important;
    }

    .badge {
      background: var(--gradient-accent) !important;
      border: 2px solid white;
      font-weight: 600;
      font-size: 0.7rem;
      min-width: 18px;
      height: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 2px 8px rgba(255, 140, 66, 0.4);
    }

    /* ===== MAIN CONTENT ===== */
    .main-box {
      background: var(--glass-white);
      border-radius: var(--border-radius-xl);
      box-shadow: var(--shadow-soft);
      border: 1px solid rgba(165, 205, 130, 0.2);
      backdrop-filter: blur(15px);
      overflow: hidden;
      padding: 2rem;
      margin: 1.5rem 0;
      position: relative;
    }

    .main-box::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: 
        linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 100% 0%, rgba(165, 205, 130, 0.05) 0%, transparent 50%);
      pointer-events: none;
    }

    /* ===== HEADER GREETING ===== */
    .header-greeting {
      background: var(--glass-light);
      border-radius: var(--border-radius-lg);
      padding: 1.5rem;
      margin-bottom: 2rem;
      border: 1px solid rgba(165, 205, 130, 0.3);
      position: relative;
      overflow: hidden;
      box-shadow: var(--shadow-soft);
    }

    .header-greeting::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -50%;
      width: 100%;
      height: 100%;
      background: linear-gradient(45deg, transparent, rgba(165, 205, 130, 0.1), transparent);
      transform: rotate(45deg);
      animation: shimmer 4s infinite;
    }

    @keyframes shimmer {
      0% { transform: translateX(-100%) rotate(45deg); }
      100% { transform: translateX(100%) rotate(45deg); }
    }

    .header-greeting h5 {
      margin: 0;
      color: var(--primary-green);
      font-weight: 700;
      font-size: 1.4rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      position: relative;
      z-index: 1;
    }

    .header-greeting h5::before {
      content: '👋';
      animation: wave 2s infinite;
      font-size: 1.2em;
    }

    @keyframes wave {
      0%, 100% { transform: rotate(0deg); }
      25% { transform: rotate(20deg); }
      75% { transform: rotate(-20deg); }
    }

    .kategori-list {
      display: flex;
      gap: 0.75rem;
      overflow-x: auto;
      padding: 0.5rem 0 1rem 0;
      margin-bottom: 2rem;
      scroll-snap-type: x mandatory;
      -webkit-overflow-scrolling: touch;
    }

    .kategori-list::-webkit-scrollbar {
      height: 4px;
    }

    .kategori-list::-webkit-scrollbar-track {
      background: rgba(165, 205, 130, 0.2);
      border-radius: 10px;
    }

    .kategori-list::-webkit-scrollbar-thumb {
      background: linear-gradient(135deg, #066427, #5cd441);
      border-radius: 10px;
    }

    .kategori-item {
      flex: 0 0 auto;
      scroll-snap-align: start;
    }

    .kategori-item a {
      display: block;
      padding: 0.8rem 1.5rem;
      border-radius: var(--border-radius-xl);
      text-decoration: none;
      background: var(--glass-white);
      color: var(--primary-green);
      font-weight: 600;
      font-size: 0.9rem;
      border: 2px solid var(--light-green);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
      white-space: nowrap;
      box-shadow: var(--shadow-soft);
    }

    .kategori-item a::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, #066427, #5cd441);
      transition: left 0.4s ease;
      z-index: -1;
    }

    .kategori-item a:hover::before {
      left: 0;
    }

    .kategori-item a:hover {
      color: white;
      transform: translateY(-3px);
      box-shadow: var(--shadow-medium);
      border-color: var(--primary-green);
    }

    .kategori-item a i {
      color: var(--secondary-green);
      transition: color 0.3s ease;
    }

    .kategori-item a:hover i {
      color: var(--light-green);
    }

    /* ===== PROMO SECTION ===== */
    .promo-list {
      display: flex;
      gap: 1.5rem;
      overflow-x: auto;
      padding: 1rem 0 1.5rem 0;
      margin-bottom: 2rem;
      scroll-snap-type: x mandatory;
      -webkit-overflow-scrolling: touch;
    }

    .promo-list::-webkit-scrollbar {
      height: 6px;
    }

    .promo-list::-webkit-scrollbar-track {
      background: rgba(165, 205, 130, 0.15);
      border-radius: 12px;
    }

    .promo-list::-webkit-scrollbar-thumb {
      background: linear-gradient(135deg, #066427, #5cd441);
      border-radius: 12px;
      transition: background 0.3s ease;
    }

    .promo-list::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(135deg, #096c13, #054a01);
    }

    .promo-item {
      flex: 0 0 auto;
      scroll-snap-align: start;
    }

    .promo-box {
      min-width: 300px;
      background: linear-gradient(135deg, #08580c 0%, #09421d 50%, #07462c 100%);
      border-radius: 20px;
      padding: 2rem;
      color: #2e2e2e;
      box-shadow: 
        0 8px 32px rgba(92, 212, 65, 0.3),
        0 4px 16px rgba(92, 212, 65, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
      cursor: pointer;
      border: 1px solid rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(10px);
    }

    .promo-box::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(
        circle at center,
        rgba(255, 255, 255, 0.4) 0%,
        rgba(255, 255, 255, 0.2) 30%,
        transparent 70%
      );
      opacity: 0;
      transition: all 0.4s ease;
      transform: rotate(0deg);
    }

    .promo-box::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      height: 100%;
      background: linear-gradient(
        180deg,
        transparent 0%,
        rgba(92, 212, 65, 0.1) 100%
      );
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .promo-box:hover::before {
      opacity: 1;
      transform: rotate(180deg);
    }

    .promo-box:hover::after {
      opacity: 1;
    }

    .promo-box:hover {
      transform: translateY(-8px) scale(1.03);
      box-shadow: 
        0 16px 40px rgba(92, 212, 65, 0.4),
        0 8px 24px rgba(92, 212, 65, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.4);
      background: linear-gradient(135deg, #4cb03a 0%, #119249 50%, #37a64b 100%);
    }

    .promo-box:active {
      transform: translateY(-4px) scale(1.01);
      transition: all 0.15s ease;
    }

    .promo-box h5 {
      margin-bottom: 0.75rem;
      font-size: 1.3rem;
      font-weight: 800;
      color: rgb(248, 240, 240);
      text-shadow: 
        0 2px 4px rgba(26, 25, 25, 0.3),
        0 1px 2px rgba(0, 0, 0, 0.1);
      letter-spacing: -0.02em;
      line-height: 1.2;
    }

    .promo-box p {
      margin: 0;
      font-size: 1.1rem;
      font-weight: 600;
      color: #f0f0f0;
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
      line-height: 1.4;
      opacity: 0.9;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .promo-box {
        min-width: 260px;
        padding: 1.5rem;
      }
      
      .promo-box h5 {
        font-size: 1.2rem;
      }
      
      .promo-box p {
        font-size: 1rem;
      }
    }

    /* Variasi warna hijau untuk multiple promo boxes */
    .promo-box.variant-1 {
      background: linear-gradient(135deg, #2e7d32 0%, #388e3c 50%, #43a047 100%);
    }

    .promo-box.variant-1:hover {
      background: linear-gradient(135deg, #4caf50 0%, #66bb6a 50%, #81c784 100%);
    }

    .promo-box.variant-2 {
      background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 50%, #388e3c 100%);
    }

    .promo-box.variant-2:hover {
      background: linear-gradient(135deg, #388e3c 0%, #4caf50 50%, #66bb6a 100%);
    }

    .promo-box.variant-3 {
      background: linear-gradient(135deg, #0d4f14 0%, #1b5e20 50%, #2e7d32 100%);
    }

    .promo-box.variant-3:hover {
      background: linear-gradient(135deg, #2e7d32 0%, #388e3c 50%, #4caf50 100%);
    }
    /* ===== SECTION HEADERS ===== */
    .section-header {
      background: var(--glass-light);
      border-radius: var(--border-radius-md);
      padding: 1rem 1.5rem;
      margin-bottom: 1.5rem;
      box-shadow: var(--shadow-soft);
      border: 1px solid rgba(165, 205, 130, 0.3);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .section-header h6 {
      margin: 0;
      color: var(--primary-green);
      font-weight: 700;
      font-size: 1.2rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .section-header h6 i {
      color: var(--accent-orange);
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }

    .section-header a {
      color: var(--secondary-green);
      text-decoration: none;
      font-weight: 600;
      font-size: 0.9rem;
      transition: all 0.3s ease;
      position: relative;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.5rem 1rem;
      border-radius: var(--border-radius-sm);
      border: 1px solid transparent;
    }

    .section-header a::before {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      width: 0;
      height: 2px;
      background: var(--gradient-primary);
      transition: all 0.3s ease;
      transform: translateX(-50%);
    }

    .section-header a:hover::before {
      width: 100%;
    }

    .section-header a:hover {
      color: var(--primary-green);
      background: rgba(165, 205, 130, 0.1);
      border-color: var(--light-green);
    }

    /* ===== PRODUCT SECTION ===== */
    .produk-list {
      display: flex;
      gap: 1.5rem;
      overflow-x: auto;
      padding: 1rem 0.5rem;
      scroll-snap-type: x mandatory;
      -webkit-overflow-scrolling: touch;
    }

    .produk-list::-webkit-scrollbar {
      height: 6px;
    }

    .produk-list::-webkit-scrollbar-track {
      background: rgba(165, 205, 130, 0.2);
      border-radius: 10px;
    }

    .produk-list::-webkit-scrollbar-thumb {
      background: var(--gradient-primary);
      border-radius: 10px;
    }

    .product-card {
      flex: 0 0 auto;
      width: 180px;
      background: var(--glass-white);
      border-radius: var(--border-radius-lg);
      padding: 1.5rem;
      box-shadow: var(--shadow-soft);
      text-align: center;
      scroll-snap-align: start;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      border: 1px solid rgba(165, 205, 130, 0.2);
      overflow: hidden;
    }

    .product-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(165, 205, 130, 0.05) 0%, rgba(255, 140, 66, 0.05) 100%);
      opacity: 0;
      transition: opacity 0.3s ease;
      pointer-events: none;
    }

    .product-card:hover::before {
      opacity: 1;
    }

    .product-card:hover {
      transform: translateY(-8px) scale(1.03);
      box-shadow: var(--shadow-strong);
      border-color: var(--light-green);
    }

    .product-card img {
      width: 100%;
      height: 120px;
      object-fit: cover;
      border-radius: var(--border-radius-md);
      margin-bottom: 1rem;
      background: var(--lightest-green);
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      border: 2px solid rgba(165, 205, 130, 0.2);
    }

    .product-card:hover img {
      transform: scale(1.05);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
      border-color: var(--light-green);
    }

    .product-card .fw-bold {
      font-size: 1rem;
      font-weight: 700;
      line-height: 1.3;
      margin-bottom: 0.5rem;
      color: var(--primary-green);
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      text-overflow: ellipsis;
      min-height: 2.6em;
    }

    .product-card .price {
      color: var(--secondary-green);
      font-weight: 700;
      font-size: 1.1rem;
      margin: 0.5rem 0;
    }

    .product-card .time {
      color: #666;
      font-size: 0.85rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.3rem;
      margin-bottom: 1rem;
      padding: 0.3rem 0.8rem;
      background: rgba(165, 205, 130, 0.1);
      border-radius: var(--border-radius-sm);
      border: 1px solid rgba(165, 205, 130, 0.3);
    }

    .product-card .time i {
      color: var(--secondary-green);
    }

    .product-card .btn {
      background: var(--gradient-primary);
      border: none;
      border-radius: var(--border-radius-xl);
      padding: 0.7rem 1rem;
      font-weight: 600;
      font-size: 0.85rem;
      color: white;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
      width: 100%;
      box-shadow: 0 4px 15px rgba(45, 80, 22, 0.3);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .product-card .btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }

    .product-card .btn:hover::before {
      left: 100%;
    }

    .product-card .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(45, 80, 22, 0.4);
      background: linear-gradient(135deg, var(--secondary-green), var(--primary-green));
    }

    .product-card .btn i {
      transition: transform 0.3s ease;
    }

    .product-card .btn:hover i {
      transform: scale(1.2);
    }

    /* ===== RESPONSIVE DESIGN ===== */
    @media (max-width: 576px) {
      .container {
        padding: 0 0.75rem;
      }
      
      .main-box {
        padding: 1.5rem;
        margin: 1rem 0;
        border-radius: var(--border-radius-lg);
      }
      
      .header-greeting {
        padding: 1rem;
      }
      
      .header-greeting h5 {
        font-size: 1.2rem;
      }
      
      .section-header {
        padding: 0.8rem 1rem;
        flex-direction: column;
        gap: 0.5rem;
        text-align: center;
      }
      
      .promo-box {
        min-width: 250px;
        padding: 1.2rem;
      }
      
      .product-card {
        width: 160px;
        padding: 1.2rem;
      }
      
      .product-card img {
        height: 100px;
      }
    }

    @media (min-width: 768px) {
      .kategori-list {
        flex-wrap: wrap;
        overflow-x: visible;
      }
      
      .promo-list {
        flex-wrap: wrap;
        overflow-x: visible;
      }
      
      .promo-item {
        flex: 1 1 calc(50% - 0.5rem);
      }
      
      .produk-list {
        flex-wrap: wrap;
        justify-content: flex-start;
        overflow-x: visible;
      }
      
      .product-card {
        width: calc(25% - 1.125rem);
        min-width: 200px;
      }
    }

    @media (min-width: 992px) {
      .main-box {
        padding: 2.5rem;
      }
      
      .promo-item {
        flex: 1 1 calc(33.333% - 0.667rem);
      }
      
      .product-card {
        width: calc(20% - 1.2rem);
        min-width: 220px;
      }
    }

    @media (min-width: 1200px) {
      .container {
        padding: 0 2rem;
      }
      
      .product-card {
        width: calc(16.666% - 1.25rem);
      }
    }

    /* ===== UTILITIES & ANIMATIONS ===== */
    .loading-shimmer {
      background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
      background-size: 200% 100%;
      animation: loading 1.5s infinite;
    }

    @keyframes loading {
      0% { background-position: 200% 0; }
      100% { background-position: -200% 0; }
    }

    html {
      scroll-behavior: smooth;
    }

    /* ===== ACCESSIBILITY ===== */
    .kategori-item a:focus,
    .product-card .btn:focus,
    .nav-icon-btn:focus,
    .section-header a:focus {
      outline: 3px solid var(--light-green);
      outline-offset: 2px;
      box-shadow: 0 0 0 6px rgba(165, 205, 130, 0.2);
    }

    /* ===== DARK MODE COMPATIBILITY ===== */
    @media (prefers-color-scheme: dark) {
      :root {
        --glass-white: rgba(255, 255, 255, 0.1);
        --glass-light: rgba(255, 255, 255, 0.05);
      }
    }

    /* ===== REDUCED MOTION ===== */
    @media (prefers-reduced-motion: reduce) {
      *,
      *::before,
      *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
      }
    }
  </style>
</head>

<body>
  <!-- Top Navigation Bar -->
  <nav class="navbar navbar-expand-lg navbar-light shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold text-white" href="#">
        <i class="fas fa-leaf me-2"></i>Metro Food
      </a>

      <div class="d-flex align-items-center">
        <div class="position-relative me-2">
          <a class="btn text-white nav-icon-btn" href="notif.php" title="Notifikasi" aria-label="Notifikasi">
            <i class="fas fa-bell"></i>
          </a>
          <span id="top-notif-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill">
            0
          </span>
        </div>
        
        <div class="position-relative me-2">
          <a class="btn text-white nav-icon-btn" href="keranjang.php" title="Keranjang" aria-label="Keranjang Belanja">
            <i class="fas fa-shopping-cart"></i>
          </a>
          <span id="top-cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill">
            0
          </span>
        </div>
        
        <a class="btn text-white nav-icon-btn" href="profile.php" title="Profil" aria-label="Profil Pengguna">
          <i class="fas fa-user"></i>
        </a>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="container">
    <div class="main-box">
      
      <!-- Header Greeting -->
      <div class="header-greeting">
        <h5>Hai Pelanggan!</h5>
      </div>

      <!-- Kategori Section -->
      <div class="kategori-list">
        <div class="kategori-item">
          <a href="lauk.php" aria-label="Kategori Lauk">
            <i class="fas fa-utensils me-2"></i>Lauk
          </a>
        </div>
        <div class="kategori-item">
          <a href="minum.php" aria-label="Kategori Minuman">
            <i class="fas fa-coffee me-2"></i>Minum
          </a>
        </div>
        <div class="kategori-item">
          <a href="cepatsaji.php" aria-label="Kategori Cepat Saji">
            <i class="fas fa-hamburger me-2"></i>Cepat Saji
          </a>
        </div>
        <div class="kategori-item">
          <a href="dessert.php" aria-label="Kategori Dessert">
            <i class="fas fa-ice-cream me-2"></i>Dessert
          </a>
        </div>
      </div>

      <!-- Promo Section -->
      <div class="promo-list">
        <div class="promo-item">
          <div class="promo-box">
            <h5><strong>Promo PAYDAY</strong> 🍔🍟</h5>
            <p>25% OFF</p>
          </div>
        </div>
        <div class="promo-item">
          <div class="promo-box">
            <h5><strong>Promo Weekend</strong> 🍽</h5>
            <p>Gratis Ongkir</p>
          </div>
        </div>
        <div class="promo-item">
          <div class="promo-box">
            <h5><strong>Promo FastFood</strong> 🍔🍟</h5>
            <p>15% OFF</p>
          </div>
        </div>
      </div>

      <!-- Section Header -->
      <div class="section-header d-flex justify-content-between align-items-center">
        <h6><i class="fas fa-fire me-2"></i>Terlaris</h6>
        <a href="menu.php">Lihat semua <i class="fas fa-arrow-right ms-1"></i></a>
      </div>

      <!-- Produk Terlaris -->
      <div class="produk-list">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
          <div class="product-card">
            <img src="<?php echo htmlspecialchars($row['gambar']); ?>" alt="<?php echo htmlspecialchars($row['nama_produk']); ?>">
            <p class="fw-bold"><?php echo htmlspecialchars($row['nama_produk']); ?></p>
            <p class="price">Rp. <?php echo number_format($row['harga'], 0, ',', '.'); ?></p>
            <p class="time"><i class="far fa-clock"></i><?php echo htmlspecialchars($row['waktu']); ?> menit</p>

            <!-- Form tambah ke keranjang -->
            <form action="custom_pesanan.php" method="POST">
              <input type="hidden" name="id" value="<?= $row['id'] ?>">
              <input type="hidden" name="nama_produk" value="<?= htmlspecialchars($row['nama_produk']) ?>">
              <button type="submit" class="btn btn-sm btn-success">
                <i class="fas fa-plus me-1"></i>Keranjang
              </button>
            </form>
          </div>
        <?php endwhile; ?>
      </div>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
