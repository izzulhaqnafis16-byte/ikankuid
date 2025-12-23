<?php
session_start();

// Data simulasi (Anda akan menggantinya dengan data dari database)
$artikel = [
    ['id' => 1, 'judul' => 'Tips Memelihara Ikan Cupang Pemula', 'tanggal' => '01 Nov 2025', 'sumber' => 'https://www.kelaskita.com/artikel/tips-cara-merawat-ikan-cupang/'],
    ['id' => 2, 'judul' => 'Cara Tepat Mengganti Air Akuarium', 'tanggal' => '25 Okt 2025', 'sumber' => 'https://www.kelaskita.com/artikel/tips-cara-merawat-ikan-cupang/'],
    ['id' => 3, 'judul' => 'Mengenal Penyakit Ikan Koki', 'tanggal' => '10 Okt 2025', 'sumber' => 'https://www.kelaskita.com/artikel/tips-cara-merawat-ikan-cupang/'],
    ['id' => 4, 'judul' => 'Panduan Memilih Filter Akuarium', 'tanggal' => '05 Nov 2025', 'sumber' => 'https://www.kelaskita.com/artikel/tips-cara-merawat-ikan-cupang/'],
    ['id' => 5, 'judul' => 'Jenis Tanaman Aquascape Pemula', 'tanggal' => '08 Nov 2025', 'sumber' => 'https://www.kelaskita.com/artikel/tips-cara-merawat-ikan-cupang/'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel & Tips - IKANKU.ID</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        body {
            background-color: #F4F6F9; 
            padding-top: 60px;
        }
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
        }
        .main-content {
            padding: 20px 5%;
        }
        
        /* Styling Khusus Artikel List */
        .artikel-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
            max-width: 800px;
            margin: 20px auto;
        }

        .artikel-card-item {
            background-color: #FFFFFF;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: box-shadow 0.2s;
        }

        .artikel-card-item:hover {
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .artikel-card-item h2 {
            font-size: 1.5em;
            color: #1E3D5D;
            margin-bottom: 5px;
            /* Memastikan h2 tidak memiliki garis bawah yang mungkin ada di style.css */
            border-bottom: none !important; 
        }
        
        .artikel-card-item p {
            font-size: 0.9em;
            color: #888;
        }
        
        .artikel-card-item a {
            color: #FFD700;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            margin-top: 10px;
            transition: color 0.3s;
        }
        .artikel-card-item a:hover {
            color: #1E3D5D;
        }
    </style>
</head>
<body>
<header>
    <div class="logo"><span>IKANKU.ID</span></div>
    <nav>
        <a href="home.php">Beranda</a>
        <a href="login.php">Produk</a>
        <a href="artikel2.php" style="border-bottom: 2px solid #FFD700;">Artikel</a>
    </nav>
    <div class="nav-buttons">
        <?php if(isset($_SESSION['user'])): ?>
            <!-- CART -->
            <a href="cart.php" class="cart-icon">
                <i class="fas fa-shopping-cart"></i>
                <?php if (!empty($_SESSION['cart'])): ?>
                    <span class="cart-count"><?= array_sum(array_column($_SESSION['cart'], 'qty')) ?></span>
                <?php endif; ?>
            </a>

            <!-- NOTIFIKASI -->
            <a href="profil.php?tab=notif" class="notif-icon">
                <i class="fas fa-bell"></i>
            </a>

            <!-- PROFIL -->
            <a href="profil.php" class="btn-profil">
                <i class="fas fa-user"></i>
            </a>
        <?php else: ?>
            <!-- Tampilkan Login jika belum login -->
            <a href="login.php" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
        <?php endif; ?>
    </div>



</header>

    <div class="artikel-wrapper">
    <div class="artikel-container">

        <h1>Bacaan Terbaru</h1>
        
        <div class="artikel-list">
            <?php foreach ($artikel as $item): ?>
            <div class="artikel-card-item">
                <h2><?php echo htmlspecialchars($item['judul']); ?></h2>
                <p>Tanggal: <?php echo htmlspecialchars($item['tanggal']); ?></p>
                <a href="detail_artikel2.php?id=<?php echo $item['id']; ?>">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a> 
            </div>
            <?php endforeach; ?>
        </div>

        </div>
    </div>


<footer class="footer">
  <div class="footer-container">

    <!-- KIRI -->
    <div class="footer-section footer-left">
      <img src="img/iwak-logo.png" alt="IKANKU.ID" class="footer-logo">
      <p class="footer-text">
        <strong>VISI</strong><br>
        Menjadi platform e-commerce ikan hias nomor satu di Indonesia yang
        menghubungkan komunitas penghobi dengan kualitas ikan terbaik.
      </p>

      <p class="footer-text">
        <strong>MISI</strong><br>
        • Kemudahan akses belanja<br>
        • Transaksi aman & transparan<br>
        • Fitur pencarian inovatif<br>
        • Koneksi terpercaya penjual & pembeli
      </p>
    </div>

    <!-- TENGAH -->
    <div class="footer-section footer-center">
      <h4>Ikuti Kami</h4>
      <div class="social-icons">
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-facebook"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
      </div>

      <p class="footer-text email">
        📧 ikanku.id@gmail.com
      </p>
    </div>

    <!-- KANAN -->
    <div class="footer-section footer-right">
      <h4>Hubungi Kami</h4>
      <p class="footer-text">📞 0812-2432-4821</p>
      <p class="footer-text">📍 Indramayu, Jawa Barat, Indonesia</p>
      <p class="footer-text">🕘 Senin - Jumat</p>
      <p class="footer-text">⏰ 08.00 - 17.00</p>
    </div>

  </div>

  <div class="footer-bottom">
    © 2025 IKANKU.ID. Hak Cipta Dilindungi.
  </div>
</footer>
</body>
</html>