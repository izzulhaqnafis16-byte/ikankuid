<?php
session_start();
require "config/koneksi.php";

/* ===== CEK LOGIN ===== */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ===== AMBIL DATA USER ===== */
$stmt = mysqli_prepare($conn, "
    SELECT nama, username, email, role, foto 
    FROM users 
    WHERE id = ?
    LIMIT 1
");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}

/* ===== DATA PESANAN (SESSION) ===== */
$orders = $_SESSION['orders'] ?? [];
$tab = $_GET['tab'] ?? 'profil';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil Saya - IKANKU.ID</title>

<style>
*{box-sizing:border-box;font-family:'Poppins',sans-serif}
body{margin:0;background:#0f2940}

/* TOPBAR */
.topbar{
    height:60px;background:#1e3d5d;color:#fff;
    display:flex;justify-content:space-between;
    align-items:center;padding:0 30px
}
.topbar a{color:#fff;text-decoration:none;margin-left:15px}

/* LAYOUT */
.wrapper{display:flex;padding:30px;gap:20px}

/* SIDEBAR */
.sidebar{
    width:240px;background:#162f4d;
    border-radius:14px;padding:20px;color:#fff
}
.profile{
    display:flex;gap:12px;
    align-items:center;margin-bottom:25px
}
.profile img{
    width:50px;height:50px;
    border-radius:50%;object-fit:cover;
    background:#fff
}
.sidebar a{
    display:block;color:#cfd8e3;
    text-decoration:none;padding:10px;
    border-radius:8px;margin-bottom:6px
}
.sidebar a.active,.sidebar a:hover{
    background:#1e90ff;color:#fff
}

/* CONTENT */
.content{
    flex:1;background:#e9eef5;
    border-radius:18px;padding:25px
}
.profile-box{
    background:#fff;border-radius:14px;
    padding:20px
}

/* BUTTON */
.btn{
    padding:10px 16px;border-radius:8px;
    border:none;cursor:pointer;
    text-decoration:none;font-size:14px
}
.btn.primary{
    background:#1e3d5d;color:#fff;font-weight:600
}
.btn.primary:hover{background:#16324d}

/* ===== HISTORI PESANAN ===== */
.order-card{
    background:#fff;border-radius:14px;
    padding:18px;margin-bottom:18px;
    box-shadow:0 4px 10px rgba(0,0,0,.06)
}
.order-head{
    display:flex;justify-content:space-between;
    align-items:center;margin-bottom:12px;
    font-weight:600
}
.order-head .status{
    font-size:13px;padding:4px 12px;
    border-radius:20px;background:#e6f0ff;
    color:#1e90ff
}
.product{
    display:flex;align-items:center;
    gap:12px;padding:10px 0;
    border-top:1px solid #eee
}
.product img{
    width:60px;height:60px;
    border-radius:10px;
    object-fit:cover;border:1px solid #ddd
}
.product-info{flex:1;font-size:14px}
.product-info small{color:#666}
.total{
    margin-top:10px;
    text-align:right;
    font-weight:600
}
.action{
    margin-top:12px;
    display:flex;justify-content:flex-end;
    gap:10px
}
.btn.chat{
    background:#e9eef5;
    color:#1e3d5d
}
.btn.chat:hover{background:#dce5f2}
</style>
</head>

<body>

<!-- TOPBAR -->
<div class="topbar">
    <strong>IKANKU.ID</strong>
    <div>
        <a href="index.php">Beranda</a>
        <a href="produk.php">Produk</a>
        <a href="artikel.php">Artikel</a>
        <a href="cart.php">🛒</a>
    </div>
</div>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="profile">
        <img src="img/profil/<?= $user['foto'] ?: 'default.png' ?>"
             onerror="this.src='img/profil/default.png'">
        <div>
            <strong><?= htmlspecialchars($user['nama']) ?></strong><br>
            <small><?= htmlspecialchars($user['role']) ?></small>
        </div>
    </div>

    <a href="?tab=profil" class="<?= $tab=='profil'?'active':'' ?>">Profil Akun</a>
    <a href="?tab=pesanan" class="<?= $tab=='pesanan'?'active':'' ?>">Histori Pesanan</a>
    <a href="?tab=notif" class="<?= $tab=='notif'?'active':'' ?>">Notifikasi</a>
    <a href="logout.php">Keluar</a>
</div>

<!-- CONTENT -->
<div class="content">

<?php if($tab=='profil'): ?>

<h2>Profil Akun</h2>
<div class="profile-box">
    <p><strong>Nama:</strong> <?= htmlspecialchars($user['nama']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
    <p><strong>Status:</strong> Aktif</p>

    <br>
    <a href="?tab=edit" class="btn primary">✏️ Edit Profil</a>
</div>

<?php elseif($tab=='edit'): ?>

<h2>Edit Profil</h2>
<form class="profile-box" method="POST" action="update_profil.php" enctype="multipart/form-data">
    <label>Nama</label>
    <input type="text" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" required>

    <br><br>
    <label>Password Baru</label>
    <input type="password" name="password_baru" placeholder="Kosongkan jika tidak ganti">

    <br><br>
    <label>Foto Profil</label>
    <input type="file" name="foto" accept="image/*">

    <br><br>
    <button class="btn primary">Simpan Perubahan</button>
</form>

<?php elseif($tab=='pesanan'): ?>

<h2>Histori Pesanan</h2>

<?php if(empty($orders)): ?>
<p>Belum ada pesanan.</p>
<?php endif; ?>

<?php foreach($orders as $order): ?>
<div class="order-card">

    <div class="order-head">
        <span><?= $order['toko'] ?? 'IKANKU.ID' ?></span>
        <span class="status"><?= ucfirst($order['status'] ?? 'Dikirim') ?></span>
    </div>

    <?php foreach($order['produk'] as $p): ?>
    <div class="product">
        <img src="img/<?= $p['img'] ?? 'default.png' ?>"
                onerror="this.src='img/default.png'">

        <div class="product-info">
            <strong><?= htmlspecialchars($p['nama']) ?></strong><br>
            <small>Jumlah: <?= $p['qty'] ?></small>
        </div>

        <div>Rp<?= number_format($p['harga'],0,',','.') ?></div>
    </div>
    <?php endforeach; ?>

    <div class="total">
        Total Pesanan: Rp<?= number_format($order['total'],0,',','.') ?>
    </div>

    <div class="action">
        <a href="chat_penjual.php" class="btn chat">Chat Penjual</a>
        <a href="detail_pesanan.php?id=<?= $order['id'] ?>" class="btn primary">
            Lihat Detail
        </a>
    </div>

</div>
<?php endforeach; ?>

<?php elseif($tab=='notif'): ?>

<h2>Notifikasi</h2>
<div class="profile-box">
    <p>📦 Pesanan kamu sedang dikirim</p>
    <p>🎉 Promo diskon spesial hari ini</p>
</div>

<?php endif; ?>

</div>
</div>

</body>
</html>
