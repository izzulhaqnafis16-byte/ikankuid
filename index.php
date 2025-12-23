<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IKANKU.ID - Tempat Terbaik untuk Pencinta Ikan Hias</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    </head>
<body>

<header>
    <div class="logo"><span>IKANKU.ID</span></div>
    <nav>
        <a href="index.php" style="border-bottom: 2px solid #FFD700;">Beranda</a>
        <a href="produk.php">Produk</a>
        <a href="artikel.php">Artikel</a>
    </nav>
<div class="nav-buttons">

    <!-- CART -->
    <a href="cart.php" class="cart-icon">
        <i class="fas fa-shopping-cart"></i>
        <?php if (!empty($_SESSION['cart'])): ?>
            <span class="cart-count">
                <?= array_sum(array_column($_SESSION['cart'], 'qty')) ?>
            </span>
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

</div>
</header>


<div class="hero">
    <h1>IKANKU.ID</h1>
    <p>Tempat terbaik untuk pencinta ikan hias</p>
</div>

<main>
    <section class="content-section">
        <h2>Rekomendasi Ikan</h2>
        <div class="slider-wrapper">
            <button class="scroll-btn left" data-target="ikan-slider">&lt;</button>
            
            <div class="slider-container" id="ikan-slider">
                <div class="slider">
                    <div class="card"><img src="img/Koi.jpg" alt="ikan Koi"></div>
                    <div class="card"><img src="img/Koki oranda.jpg" alt="ikan mas koki"></div>
                    <div class="card"><img src="img/Manfish.jpg" alt="ikan manfish"></div>
                    <div class="card"><img src="img/Guppy Red Dragon.jpg" alt="ikan guppy "></div>
                    <div class="card"><img src="img/Molly ballon sunkist lyretail.jpg" alt="ikan molly sunkist"></div>
                    <div class="card"><img src="img/Arwana.jpg" alt="ikan arwana"></div>
                    <div class="card"><img src="img/Glow fish.jpg" alt="ikan glowfish"></div>
                    <div class="card"><img src="img/Danio Slayer.jpg" alt="ikan Danio"></div>
                    <div class="card"><img src="img/Neon Tetra.jpg" alt="ikan Neon Tetra"></div>
                    <div class="card"><img src="img/Ikan Platy.jpg" alt="ikan arwana"></div>
                </div>
            </div>
            
            <button class="scroll-btn right" data-target="ikan-slider">&gt;</button>
        </div>
    </section>

    <section class="content-section">
        <h2>Rekomendasi Alat Pemeliharaan</h2>
        <div class="slider-wrapper">
            <button class="scroll-btn left" data-target="alat-slider">&lt;</button>
            
            <div class="slider-container" id="alat-slider">
                <div class="slider">
                    <div class="card"><img src="img/Aquarium.jpg" alt="Aquarium"></div>
                    <div class="card"><img src="img/AirPump.jpg" alt="Air Pump"></div>
                    <div class="card"><img src="img/Lampu.jpg" alt="Lampu Aquarium"></div>
                    <div class="card"><img src="img/filter.jpg" alt="Filter Air"></div>
                    <div class="card"><img src="img/saringan-ikan.jpg" alt="Saringan"></div>
                    <div class="card"><img src="img/siphon.jpg" alt="Siphon"></div>
                    <div class="card"><img src="img/pelet-ikan.jpg" alt="Umpan Ikan"></div>
                    <div class="card"><img src="img/water-condisioner.jpg" alt="Water Conditioner"></div>
                </div>
            </div>
            
            <button class="scroll-btn right" data-target="alat-slider">&gt;</button>
        </div>
    </section>
    
    <section class="content-section">
        <h2>ARTIKEL</h2>
        <div class="artikel-grid">
            
            <a href="detail_artikel.php?id=1" class="artikel-card-link">
                <div class="artikel-card"><img src="img/Merawat.jpg">
                    <h3>Tips Merawat Cupang</h3>
                </div>
            </a>
            
            <a href="detail_artikel.php?id=2" class="artikel-card-link">
                <div class="artikel-card"><img src="img/Set Up.jpg">
                    <h3>Setup Akuarium Air Laut</h3>
                </div>
            </a>
            
            <a href="detail_artikel.php?id=3" class="artikel-card-link">
                <div class="artikel-card"><img src="img/Penyakit.jpg">
                    <h3>Penyakit Umum Ikan Hias</h3>
                </div>
            </a>
            
        </div>
    </section>
</main>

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


<script src="script.js"></script>

</body>
</html>