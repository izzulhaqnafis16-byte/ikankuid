<?php
session_start();

if (!isset($_GET['id']) || empty($_SESSION['orders'])) {
    header("Location: profil.php");
    exit;
}

$orderId = $_GET['id'];
$order = null;

foreach ($_SESSION['orders'] as $o) {
    if ($o['id'] === $orderId) {
        $order = $o;
        break;
    }
}

if (!$order) {
    echo "Pesanan tidak ditemukan";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Pesanan</title>

<style>
body{font-family:Poppins,sans-serif;background:#f4f6f9;margin:0;padding:30px}
.card{max-width:800px;margin:auto;background:#fff;border-radius:16px;padding:25px}
h2{color:#1e3d5d}
.section{margin-top:20px}
.row{display:flex;justify-content:space-between;margin-bottom:6px}
.product{display:flex;justify-content:space-between;margin:10px 0}
hr{border:none;border-top:1px solid #ddd}
.badge{background:#1e90ff;color:#fff;padding:4px 10px;border-radius:20px;font-size:12px}
</style>
</head>

<body>

<div class="card">

<h2>Detail Pesanan</h2>
<div class="row">
    <strong>ID Pesanan</strong>
    <span>#<?= $order['id'] ?></span>
</div>
<div class="row">
    <strong>Status</strong>
    <span class="badge"><?= $order['status'] ?></span>
</div>
<div class="row">
    <strong>Tanggal</strong>
    <span><?= $order['tanggal'] ?></span>
</div>

<hr>

<div class="section">
<h3>📍 Alamat Pengiriman</h3>
<p>
<strong><?= htmlspecialchars($order['nama']) ?></strong><br>
<?= htmlspecialchars($order['hp']) ?><br>
<?= htmlspecialchars($order['alamat']) ?><br>
<?= htmlspecialchars($order['detail_alamat']) ?><br>
<?= htmlspecialchars($order['kecamatan']) ?>,
<?= htmlspecialchars($order['kota']) ?><br>
<?= htmlspecialchars($order['provinsi']) ?>,
<?= htmlspecialchars($order['kode_pos']) ?><br>
<em><?= htmlspecialchars($order['tipe_alamat']) ?></em>
</p>
</div>

<hr>

<div class="section">
<h3>🛍 Produk</h3>

<?php foreach ($order['produk'] as $p): ?>
<div class="product">
    <div>
        <?= htmlspecialchars($p['nama']) ?><br>
        Qty: <?= $p['qty'] ?>
    </div>
    <div>
        Rp<?= number_format($p['harga'] * $p['qty'],0,',','.') ?>
    </div>
</div>
<?php endforeach; ?>

</div>

<hr>

<div class="section">
<h3>💳 Pembayaran</h3>
<div class="row"><span>Metode</span><span><?= strtoupper($order['payment']) ?></span></div>
<div class="row"><span>Subtotal</span><span>Rp<?= number_format($order['subtotal'],0,',','.') ?></span></div>
<div class="row"><span>Ongkir</span><span>Rp<?= number_format($order['ongkir'],0,',','.') ?></span></div>
<div class="row"><span>Biaya Layanan</span><span>Rp<?= number_format($order['biaya_layanan'],0,',','.') ?></span></div>
<div class="row"><strong>Total</strong><strong>Rp<?= number_format($order['total'],0,',','.') ?></strong></div>
</div>

</div>

</body>
</html>