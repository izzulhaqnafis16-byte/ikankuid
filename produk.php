<?php
session_start();

// Daftar produk berdasarkan file gambar asli yang kamu miliki
$products = [
    ['nama' => 'Glow Fish', 'harga' => 'Rp 15.000', 'kategori' => 'Air Tawar', 'img_src' => 'Glow fish.jpg'],
    ['nama' => 'Guppy Red Dragon', 'harga' => 'Rp 20.000', 'kategori' => 'Air Tawar', 'img_src' => 'Guppy Red Dragon.jpg'],
    ['nama' => 'Ikan Koi', 'harga' => 'Rp 350.000', 'kategori' => 'Koi', 'img_src' => 'Koi.jpg'],
    ['nama' => 'Koki Oranda', 'harga' => 'Rp 75.000', 'kategori' => 'Air Tawar', 'img_src' => 'Koki oranda.jpg'],
    ['nama' => 'Manfish', 'harga' => 'Rp 40.000', 'kategori' => 'Air Tawar', 'img_src' => 'Manfish.jpg'],
    ['nama' => 'Molly Ballon Calico Round Tail', 'harga' => 'Rp 12.000', 'kategori' => 'Air Tawar', 'img_src' => 'Molly ballon calico round tail.jpg'],
    ['nama' => 'Molly Ballon Platinum Round Tail', 'harga' => 'Rp 12.000', 'kategori' => 'Air Tawar', 'img_src' => 'Molly ballon platinum round tail .jpg'],
    ['nama' => 'Molly Ballon Sunkist Lyretail', 'harga' => 'Rp 15.000', 'kategori' => 'Air Tawar', 'img_src' => 'Molly ballon sunkist lyretail.jpg'],
];
$alat = [
    ['nama'=>'Air Pump', 'harga'=>'Rp 45.000', 'kategori'=>'Alat', 'img_src'=>'AirPump.jpg'],
    ['nama'=>'Filter Aquarium', 'harga'=>'Rp 65.000', 'kategori'=>'Alat', 'img_src'=>'filter.jpg'],
    ['nama'=>'Lampu Aquarium', 'harga'=>'Rp 50.000', 'kategori'=>'Alat', 'img_src'=>'Lampu.jpg'],
    ['nama'=>'Pelet Ikan', 'harga'=>'Rp 20.000', 'kategori'=>'Pakan', 'img_src'=>'pelet-ikan.jpg'],
    ['nama'=>'Saringan Ikan', 'harga'=>'Rp 30.000', 'kategori'=>'Alat', 'img_src'=>'saringan-ikan.jpg'],
    ['nama'=>'Siphon', 'harga'=>'Rp 25.000', 'kategori'=>'Alat', 'img_src'=>'siphon.jpg'],
    ['nama'=>'Water Conditioner', 'harga'=>'Rp 40.000', 'kategori'=>'Perawatan', 'img_src'=>'water-conditioner.jpg'],
    ['nama'=>'Bakteri Starter', 'harga'=>'Rp 35.000', 'kategori'=>'Perawatan', 'img_src'=>'bakteri-starter.jpg'],
    ['nama'=>'Set Up Aquarium', 'harga'=>'Rp 120.000', 'kategori'=>'Paket', 'img_src'=>'Set Up.jpg'],
    ['nama'=>'Aquarium', 'harga'=>'Rp 250.000', 'kategori'=>'Alat', 'img_src'=>'Aquarium.jpg'],
];


?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk Ikan - IKANKU.ID</title>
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

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 20px;
            margin-top: 30px;
        }
        
        .product-item {
            background-color: #FFFFFF; 
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: .2s;
        }
        .product-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }

        .product-image {
            width: 100%;
            height: 180px;
            background-color: #1E3D5D;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-info {
            padding: 15px;
        }
        .product-info h3 {
            font-size: 1em;
            color: #1E3D5D;
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .product-info p {
            font-size: 0.9em;
            color: #888;
        }
        .product-info .price {
            font-size: 1.1em;
            font-weight: bold;
            color: #FFD700;
        }

        .btn-buy {
            background-color: #1E3D5D;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            float: right;
            cursor: pointer;
        }
        .btn-buy:hover {
            background-color: #FFD700;
            color: #1E3D5D;
        }

    </style>
    
</head>
<body>

<header>
    <div class="logo"><span>IKANKU.ID</span></div>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="produk.php" style="border-bottom: 2px solid #FFD700;">Produk</a>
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

<div class="product-page">
    <h1 class="product-title">Produk Ikan</h1>

    <div class="product-panel">
        <div class="product-toolbar">
            
    <!-- SEARCH BESAR -->
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" placeholder="Cari ikan hias...">
    </div>

    <!-- FILTER KANAN -->
    <div class="filter-group">
        <select id="categoryFilter">
            <option value="all">Semua Kategori</option>
            <option value="Air Tawar">Air Tawar</option>
            <option value="Koi">Koi</option>
        </select>

        <select id="priceFilter">
            <option value="all">Semua Harga</option>
            <option value="0-10000">Rp 0 - 10.000</option>
            <option value="10000-20000">Rp 10.000 - 20.000</option>
            <option value="30000-50000">Rp 30.000 - 50.000</option>
            <option value="50000-100000">Rp 50.000 - 100.000</option>
        </select>
    </div>
</div>



        <div class="product-grid">

        <?php foreach ($products as $product): ?>
        <div class="product-item"
     data-name="<?= strtolower($product['nama']) ?>"
     data-category="<?= strtolower($product['kategori']) ?>"
     data-price="<?= preg_replace('/[^0-9]/', '', $product['harga']) ?>">



            <div class="product-image">
                <a href="detail_produk.php?nama=<?= urlencode($product['nama']) ?>">
                    <?php 
                    $path = "img/" . $product['img_src'];
                    if (file_exists($path)): ?>
                        <img src="<?= $path ?>" alt="<?= htmlspecialchars($product['nama']) ?>">
                    <?php else: ?>
                        <i class="fas fa-fish"></i>
                    <?php endif; ?>
                </a>
            </div>

            <div class="product-info">
                <h3><?= htmlspecialchars($product['nama']) ?></h3>
                <p>Kategori: <?= htmlspecialchars($product['kategori']) ?></p>
                <span class="price"><?= htmlspecialchars($product['harga']) ?></span>
                <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="nama" value="<?= htmlspecialchars($product['nama']) ?>">
                <input type="hidden" name="harga" value="<?= preg_replace('/[^0-9]/', '', $product['harga']) ?>">
                <input type="hidden" name="kategori" value="<?= htmlspecialchars($product['kategori']) ?>">
                <input type="hidden" name="img" value="<?= htmlspecialchars($product['img_src']) ?>">
                <button type="submit" class="btn-buy">Beli</button>

                
</form>

            </div>

            </div>
            <?php endforeach; ?>

            </div>
    </div>
</div>
         <div class="product-panel alat-panel">
    <h1 class="product-title">Produk Alat Aquarium</h1>

    <div class="product-grid">
        <?php foreach ($alat as $a): ?>
        <div class="product-item">

            <div class="product-image">
                <img src="img/<?= $a['img_src'] ?>" alt="<?= htmlspecialchars($a['nama']) ?>">
            </div>

            <div class="product-info">
                <h3><?= htmlspecialchars($a['nama']) ?></h3>
                <p>Kategori: <?= htmlspecialchars($a['kategori']) ?></p>
                <span class="price"><?= htmlspecialchars($a['harga']) ?></span>

                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="nama" value="<?= $a['nama'] ?>">
                    <input type="hidden" name="harga" value="<?= preg_replace('/[^0-9]/', '', $a['harga']) ?>">
                    <input type="hidden" name="kategori" value="<?= $a['kategori'] ?>">
                    <input type="hidden" name="img" value="<?= $a['img_src'] ?>">
                    <button class="btn-buy">Beli</button>
                </form>
            </div>

        </div>
        <?php endforeach; ?>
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

        <script>
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const priceFilter = document.getElementById('priceFilter');
    const products = document.querySelectorAll('.product-item');

function filterProducts() {
    const search = searchInput.value.toLowerCase();
    const category = categoryFilter.value.toLowerCase();
    const priceValue = priceFilter.value;

    let minPrice = 0;
    let maxPrice = Infinity;

    if (priceValue !== 'all') {
        const range = priceValue.split('-');
        minPrice = parseInt(range[0]);
        maxPrice = parseInt(range[1]);
    }

    products.forEach(product => {
        const name = product.dataset.name;
        const cat = product.dataset.category;
        const price = parseInt(product.dataset.price);

        const matchName = name.includes(search);
        const matchCategory = category === 'all' || cat === category;
        const matchPrice = price >= minPrice && price <= maxPrice;

        if (matchName && matchCategory && matchPrice) {
            product.classList.remove('dimmed');
        } else {
            product.classList.add('dimmed');
        }
    });
}

        searchInput.addEventListener('input', filterProducts);
        categoryFilter.addEventListener('change', filterProducts);
        priceFilter.addEventListener('change', filterProducts);
</script>

</body>
</html>