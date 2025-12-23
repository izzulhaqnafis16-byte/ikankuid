<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Keranjang Belanja - IKANKU.ID</title>
<link rel="stylesheet" href="style.css">

<style>
/* ================= CART PAGE ================= */
.cart-page {
    min-height: 100vh;
    padding: 120px 20px 60px;
    background: linear-gradient(
        rgba(13, 27, 42, 0.15),
        rgba(13, 27, 42, 0.15)
    ),
    url("img/bg-laut.jpg") center / cover no-repeat;
}

.cart-container {
    max-width: 900px;
    margin: auto;
    background-color: #212E4E;
    border-radius: 18px;
    padding: 30px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.45);
    color: #ffffff;
}

.cart-container h2 {
    text-align: center;
    color: #FFD700;
    margin-bottom: 20px;
}

/* NAV */
.cart-nav {
    display: flex;
    gap: 12px;
    margin-bottom: 25px;
}

.cart-nav a {
    text-decoration: none;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 0.85em;
    font-weight: 600;
    transition: 0.25s;
}

.btn-back {
    background-color: #e9eef5;
    color: #1E3D5D;
}

.btn-back:hover {
    background-color: #dbe5f0;
}

.btn-home {
    background-color: #1E3D5D;
    color: #ffffff;
}

.btn-home:hover {
    background-color: #FFD700;
    color: #1E3D5D;
}

/* ITEM */
.cart-item {
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 16px 0;
    border-bottom: 1px solid rgba(255,255,255,0.15);
}

.cart-item img {
    width: 90px;
    height: 70px;
    border-radius: 10px;
    object-fit: cover;
}

.cart-info {
    flex: 1;
}

.cart-info h4 {
    margin-bottom: 6px;
    color: #ffffff;
}

/* QTY */
.qty-form {
    display: flex;
    align-items: center;
    gap: 10px;
}

.qty-form button {
    background-color: #1E3D5D;
    color: #ffffff;
    border: none;
    padding: 4px 10px;
    border-radius: 6px;
    cursor: pointer;
}

.qty-form button:hover {
    background-color: #FFD700;
    color: #1E3D5D;
}

/* PRICE */
.cart-price {
    font-weight: bold;
    color: #FFD700;
    min-width: 130px;
    text-align: right;
}

/* REMOVE */
.remove-btn {
    color: #ff5c5c;
    font-size: 1.3em;
    text-decoration: none;
    margin-left: 10px;
}

.remove-btn:hover {
    color: red;
}

/* TOTAL */
.cart-total {
    text-align: right;
    margin-top: 25px;
    font-size: 1.3em;
    font-weight: bold;
    color: #FFD700;
}

/* CHECKOUT */
.btn-checkout {
    margin-top: 25px;
    width: 100%;
    padding: 14px;
    background: #FFD700;
    color: #1E3D5D;
    border: none;
    border-radius: 12px;
    font-size: 1em;
    font-weight: bold;
    cursor: pointer;
}

.btn-checkout:hover {
    background-color: #ffffff;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .cart-item {
        flex-wrap: wrap;
    }
    .cart-price {
        text-align: left;
    }
}
</style>
</head>

<body>

<div class="cart-page">
<div class="cart-container">

<h2>🛒 Keranjang Belanja</h2>

<div class="cart-nav">
    <a href="produk.php" class="btn-back">← Kembali ke Produk</a>
    <a href="index.php" class="btn-home">🏠 Beranda</a>
</div>

<?php if (empty($cart)): ?>
    <p style="text-align:center;color:#cfd8dc;">Keranjang masih kosong.</p>
<?php else: ?>

<?php foreach ($cart as $key => $item):
    $subtotal = $item['harga'] * $item['qty'];
    $total += $subtotal;
?>
<div class="cart-item">
    <img src="img/<?= htmlspecialchars($item['img']) ?>">

    <div class="cart-info">
        <h4><?= htmlspecialchars($item['nama']) ?></h4>

        <form class="qty-form" action="update_cart.php" method="POST">
            <input type="hidden" name="key" value="<?= $key ?>">
            <button type="submit" name="action" value="minus">➖</button>
            <?= $item['qty'] ?>
            <button type="submit" name="action" value="plus">➕</button>
        </form>
    </div>

    <div class="cart-price">
        Rp <?= number_format($subtotal,0,',','.') ?>
    </div>

    <a href="remove_cart.php?key=<?= $key ?>" class="remove-btn">❌</a>
</div>
<?php endforeach; ?>

<div class="cart-total">
    Total: Rp <?= number_format($total,0,',','.') ?>
</div>

<form action="checkout.php" method="GET">
    <button type="submit" class="btn-checkout">
        Pesan Sekarang
    </button>
</form>

<?php endif; ?>

</div>
</div>

</body>
</html>