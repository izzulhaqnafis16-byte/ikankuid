<?php
session_start();

$products = [
    ['nama' => 'Glow Fish', 'harga' => 'Rp 15.000', 'kategori' => 'Air Tawar', 'img_src' => 'Glow fish.jpg', 'deskripsi' => 'Ikan hias bercahaya yang indah untuk akuarium.'],
    ['nama' => 'Guppy Red Dragon', 'harga' => 'Rp 20.000', 'kategori' => 'Air Tawar', 'img_src' => 'Guppy Red Dragon.jpg', 'deskripsi' => 'Guppy dengan ekor merah eksotis.'],
    ['nama' => 'Ikan Koi', 'harga' => 'Rp 350.000', 'kategori' => 'Koi', 'img_src' => 'Koi.jpg', 'deskripsi' => 'Ikan koi premium berkualitas tinggi.'],
    ['nama' => 'Koki Oranda', 'harga' => 'Rp 75.000', 'kategori' => 'Air Tawar', 'img_src' => 'Koki oranda.jpg', 'deskripsi' => 'Koki dengan kepala unik dan warna cerah.'],
    ['nama' => 'Manfish', 'harga' => 'Rp 40.000', 'kategori' => 'Air Tawar', 'img_src' => 'Manfish.jpg', 'deskripsi' => 'Ikan manfish elegan untuk akuarium besar.'],
    ['nama' => 'Molly Ballon Calico Round Tail', 'harga' => 'Rp 12.000', 'kategori' => 'Air Tawar', 'img_src' => 'Molly ballon calico round tail.jpg', 'deskripsi' => 'Varian Molly dengan corak bintik-bintik artistik (calico) dan perut membulat yang khas. Sangat aktif dan cocok untuk mempercantik akuarium komunitas.'],
    ['nama' => 'Molly Ballon Platinum Round Tail', 'harga' => 'Rp 12.000', 'kategori' => 'Air Tawar', 'img_src' => 'Molly ballon platinum round tail .jpg', 'deskripsi' => 'Memiliki warna putih perak mengkilap (platinum) yang memberikan kesan mewah. Bentuk tubuhnya yang bulat dan ekor round tail membuatnya terlihat sangat menggemaskan.'],
    ['nama' => 'Molly Ballon Sunkist Lyretail', 'harga' => 'Rp 15.000', 'kategori' => 'Air Tawar', 'img_src' => 'Molly ballon sunkist lyretail.jpg', 'deskripsi' => 'Hadir dengan warna oranye cerah seperti buah sunkist dan ekor menyerupai busur (lyretail). Varian ini sangat populer karena warnanya yang kontras dan ekornya yang elegan.'],
];

$nama = $_GET['nama'] ?? '';
$produk = null;

foreach ($products as $p) {
    if ($p['nama'] === $nama) {
        $produk = $p;
        break;
    }
}

if (!$produk) {
    echo "Produk tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($produk['nama']) ?> - IKANKU.ID</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>
    
</style>
<body>

<header>
    <div class="logo"><span>IKANKU.ID</span></div>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="produk.php" style="border-bottom: 2px solid #FFD700;">Produk</a>
        <a href="artikel.php">Artikel</a>
    </nav>

</header>

<div class="detail-page">
    <div class="detail-card">
        <img src="img/<?= $produk['img_src'] ?>" alt="<?= htmlspecialchars($produk['nama']) ?>">

        <div class="detail-info">
            <h1><?= htmlspecialchars($produk['nama']) ?></h1>
            <p class="kategori"><?= htmlspecialchars($produk['kategori']) ?></p>
            <p class="harga"><?= htmlspecialchars($produk['harga']) ?></p>
            <p class="deskripsi"><?= htmlspecialchars($produk['deskripsi']) ?></p>

            <button class="btn-buy">Tambah ke Keranjang</button>
            <div class="separator-text"></div>
            <div class="separator-text"></div>
    
            <a href="produk.php" class="back-link">← Kembali ke Produk</a>
        </div>
    </div>
</div>

</body>
</html>