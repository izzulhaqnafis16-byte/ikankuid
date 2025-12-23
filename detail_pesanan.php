<?php
session_start();

if (!isset($_GET['id'])) {
    header("Location: profil.php?tab=pesanan");
    exit;
}

$orderId = $_GET['id'];
$orders = $_SESSION['orders'] ?? [];

/* CARI PESANAN */
$order = null;
foreach ($orders as $o) {
    if ($o['id'] == $orderId) {
        $order = $o;
        break;
    }
}

if (!$order) {
    echo "Pesanan tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Pesanan - IKANKU.ID</title>

<style>
*{box-sizing:border-box;font-family:'Poppins',sans-serif}
body{margin:0;background:#F4F6F9}

.page{
    max-width:800px;
    margin:90px auto;
    background:#fff;
    border-radius:18px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,.15)
}
h2{color:#1e3d5d;margin-top:0}

.section{
    margin-bottom:25px
}
.section h3{
    font-size:15px;
    margin-bottom:10px;
    color:#1e3d5d
}

.row{
    display:flex;
    justify-content:space-between;
    font-size:14px;
    margin-bottom:6px
}

.product{
    display:flex;
    gap:12px;
    margin-bottom:12px;
    align-items:center
}
.product img{
    width:70px;
    height:70px;
    border-radius:10px;
    object-fit:cover
}

.total{
    font-weight:600;
    text-align:right;
    font-size:16px;
    color:#1e3d5d
}

.badge{
    padding:5px 10px;
    border-radius:6px;
    background:#ff9800;
    color:#fff;
    font-size:12px
}

.btn-back{
    display:inline-block;
    margin-top:15px;
    text-decoration:none;
    padding:10px 16px;
    background:#1e3d5d;
    color:#fff;
    border-radius:10px
}
</style>
</head>

<body>

<div class="page">

<h2>Detail Pesanan</h2>

<!-- STATUS -->
<div class="section">
    <div class="row">
        <span>Status Pesanan</span>
        <span class="badge"><?= ucfirst($order['status']) ?></span>
    </div>
    <div class="row">
        <span>ID Pesanan</span>
        <span>#<?= $order['id'] ?></span>
    </div>
</div>

<!-- ALAMAT -->
<div class="section">
<h3>📍 Alamat Pengiriman</h3>
<div class="row"><span>Nama</span><span><?= $order['nama'] ?></span></div>
<div class="row"><span>No HP</span><span><?= $order['hp'] ?></span></div>
<div class="row"><span>Provinsi</span><span><?= $order['provinsi'] ?></span></div>
<div class="row"><span>Kota / Desa</span><span><?= $order['kota'] ?></span></div>
<div class="row"><span>Kecamatan</span><span><?= $order['kecamatan'] ?></span></div>
<div class="row"><span>Kode Pos</span><span><?= $order['kode_pos'] ?></span></div>
<div class="row"><span>Alamat</span><span><?= $order['alamat'] ?></span></div>
<div class="row"><span>Detail</span><span><?= $order['detail_alamat'] ?></span></div>
<div class="row"><span>Tipe Alamat</span><span><?= $order['tipe_alamat'] ?></span></div>
</div>

<!-- PRODUK -->
<div class="section">
<h3>🛍 Produk</h3>
<?php foreach ($order['produk'] as $p): ?>
<div class="product">
    <img src="img/<?= $p['img'] ?>">
    <div style="flex:1">
        <?= $p['nama'] ?><br>
        <small>Qty: <?= $p['qty'] ?></small>
    </div>
    <div>Rp<?= number_format($p['harga'] * $p['qty'],0,',','.') ?></div>
</div>
<?php endforeach; ?>
</div>

<!-- PEMBAYARAN -->
<div class="section">
<h3>💳 Pembayaran</h3>
<div class="row"><span>Metode</span><span><?= strtoupper($order['payment']) ?></span></div>
</div>

<!-- TOTAL -->
<div class="section">
<div class="row"><span>Subtotal</span><span>Rp<?= number_format($order['subtotal'],0,',','.') ?></span></div>
<div class="row"><span>Ongkir</span><span>Rp<?= number_format($order['ongkir'],0,',','.') ?></span></div>
<div class="row"><span>Biaya Layanan</span><span>Rp<?= number_format($order['biaya_layanan'],0,',','.') ?></span></div>
<div class="total">
    Total: Rp<?= number_format($order['total'],0,',','.') ?>
</div>
</div>

<a href="profil.php?tab=pesanan" class="btn-back">← Kembali ke Pesanan</a>

</div>

</body>
</html>