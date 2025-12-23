<?php
session_start();

/* ================= VALIDASI CART ================= */
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$cart = $_SESSION['cart'];
$subtotal = 0;

foreach ($cart as $item) {
    $subtotal += $item['harga'] * $item['qty'];
}

$ongkir = 19000;
$biaya_layanan = 1000;
$total = $subtotal + $ongkir + $biaya_layanan;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Checkout - IKANKU.ID</title>

<style>
.checkout-page{
    min-height:100vh;
    padding:120px 20px 60px;
    background:#F4F6F9
}
.checkout-card{
    max-width:720px;
    margin:auto;
    background:#fff;
    border-radius:16px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,.15)
}
.checkout-nav{margin-bottom:15px}
.btn-back-cart{
    text-decoration:none;
    padding:8px 14px;
    border-radius:8px;
    font-size:.85em;
    font-weight:600;
    background:#e9eef5;
    color:#1E3D5D
}
.section{margin-bottom:25px}
.section h3{
    font-size:1em;
    margin-bottom:12px;
    color:#1E3D5D
}
.address-box input,
.address-box textarea,
.address-box select{
    width:100%;
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
    margin-bottom:10px;
    font-size:.9em
}
.summary-row{
    display:flex;
    justify-content:space-between;
    font-size:.9em;
    margin-bottom:8px
}
.summary-row.total{
    font-weight:bold;
    font-size:1.1em;
    color:#1E3D5D
}
.payment-option{
    display:flex;
    align-items:center;
    gap:10px;
    padding:12px;
    border:1px solid #ddd;
    border-radius:10px;
    margin-bottom:10px;
    cursor:pointer
}
.btn-order{
    width:100%;
    padding:14px;
    background:#1E3D5D;
    color:#fff;
    border:none;
    border-radius:12px;
    font-size:1em;
    font-weight:bold;
    cursor:pointer
}
</style>
</head>

<body>

<div class="checkout-page">
<div class="checkout-card">

<div class="checkout-nav">
    <a href="cart.php" class="btn-back-cart">← Kembali ke Keranjang</a>
</div>

<form action="proses_checkout.php" method="POST">

<!-- ================= DATA PENERIMA ================= -->
<div class="section">
<h3>👤 Data Penerima</h3>
<div class="address-box">
    <input type="text" name="nama" placeholder="Nama penerima" required>
    <input type="text" name="hp" placeholder="Nomor HP" required>
</div>
</div>

<!-- ================= WILAYAH ================= -->
<div class="section">
<h3>🌍 Wilayah Pengiriman</h3>
<div class="address-box">
    <input type="text" name="provinsi" placeholder="Provinsi" required>
    <input type="text" name="kota" placeholder="Kota / Kabupaten / Desa" required>
    <input type="text" name="kecamatan" placeholder="Kecamatan" required>
    <input type="text" name="kode_pos" placeholder="Kode Pos" required>
</div>
</div>

<!-- ================= ALAMAT ================= -->
<div class="section">
<h3>📍 Alamat Lengkap</h3>
<div class="address-box">
    <textarea name="alamat" placeholder="Nama jalan, nomor rumah, RT/RW" required></textarea>
</div>
</div>

<!-- ================= DETAIL ALAMAT TAMBAHAN ================= -->
<div class="section">
<h3>📝 Detail Alamat Lainnya</h3>
<div class="address-box">
    <textarea name="detail_alamat" placeholder="Contoh: Blok A No.12, dekat masjid, pagar hitam"></textarea>

    <select name="tipe_alamat" required>
        <option value="">Pilih jenis alamat</option>
        <option value="Rumah">Rumah</option>
        <option value="Kantor">Kantor</option>
    </select>
</div>
</div>

<!-- ================= PRODUK ================= -->
<div class="section">
<h3>🛍 Produk</h3>
<?php foreach($cart as $item): ?>
<div class="summary-row">
    <span><?= htmlspecialchars($item['nama']) ?> (<?= $item['qty'] ?>)</span>
    <span>Rp<?= number_format($item['harga']*$item['qty'],0,',','.') ?></span>
</div>
<?php endforeach; ?>
</div>

<!-- ================= RINGKASAN ================= -->
<div class="section">
<h3>📋 Ringkasan Pesanan</h3>
<div class="summary-row"><span>Subtotal</span><span>Rp<?= number_format($subtotal,0,',','.') ?></span></div>
<div class="summary-row"><span>Ongkir</span><span>Rp<?= number_format($ongkir,0,',','.') ?></span></div>
<div class="summary-row"><span>Biaya layanan</span><span>Rp<?= number_format($biaya_layanan,0,',','.') ?></span></div>
<div class="summary-row total"><span>Total</span><span>Rp<?= number_format($total,0,',','.') ?></span></div>
</div>

<!-- ================= PEMBAYARAN ================= -->
<div class="section">
<h3>💳 Metode Pembayaran</h3>

<label class="payment-option">
    <input type="radio" name="payment" value="cod" required> Bayar di Tempat (COD)
</label>

<label class="payment-option">
    <input type="radio" name="payment" value="transfer"> Transfer / E-Wallet / QRIS
</label>
</div>

<input type="hidden" name="total" value="<?= $total ?>">
<button type="submit" class="btn-order">Buat Pesanan</button>

</form>

</div>
</div>

</body>
</html>
