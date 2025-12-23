<?php
session_start();

/* ================= SIMULASI USER ================= */
$user = $_SESSION['user'] ?? 'Pembeli';
$penjual = 'IKANKU.ID';

/* ================= SIMPAN CHAT ================= */
if (!isset($_SESSION['chat'])) {
    $_SESSION['chat'] = [];
}

if (isset($_POST['pesan']) && $_POST['pesan'] != '') {
    $_SESSION['chat'][] = [
        'pengirim' => $user,
        'pesan' => htmlspecialchars($_POST['pesan']),
        'waktu' => date('H:i')
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Chat Penjual - IKANKU.ID</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
*{box-sizing:border-box;font-family:'Poppins',sans-serif}
body{
    margin:0;
    background:#0f2940;
    padding-top:70px;
}

/* ===== NAVBAR ===== */
header{
    position:fixed;
    top:0;left:0;
    width:100%;
    height:60px;
    background:#1E3D5D;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 30px;
    z-index:100;
}
.logo span{
    color:white;
    font-weight:700;
    font-size:18px;
}
nav a {
    color: white;
    text-decoration: none;
    margin-left: 25px;
    font-weight: 500;
    transition: color 0.3s;
    padding: 5px 0;
}
nav a:hover {
    color: #90B6DB;
}
.nav-buttons a {
    background-color: #90B6DB;
    color: #1E3D5D;
    padding: 8px 15px;
    border-radius: 5px;
    font-weight: 600;
    margin-left: 10px;
    transition: background-color 0.3s;
    text-decoration:none;
}
.nav-buttons a:hover {
    background-color: #FFD700;
    color: #1E3D5D;
}
.cart-icon{
    position:relative;
}
.cart-count{
    position:absolute;
    top:-6px;
    right:-6px;
    background:red;
    color:white;
    font-size:10px;
    padding:2px 6px;
    border-radius:50%;
}

/* ===== CHAT WRAPPER ===== */
.chat-wrapper{
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:calc(100vh - 70px);
}

/* ===== CHAT BOX ===== */
.chat-box{
    width:380px;
    background:#f4f6f9;
    border-radius:18px;
    display:flex;
    flex-direction:column;
    overflow:hidden;
}

/* ===== CHAT HEADER ===== */
.chat-header{
    background:#1e3d5d;
    color:#fff;
    padding:14px;
    display:flex;
    align-items:center;
    gap:10px;
}
.chat-header img{
    width:36px;
    height:36px;
    border-radius:50%;
    background:#fff;
}
.chat-header small{
    font-size:12px;
    opacity:.8;
}

/* ===== CHAT BODY ===== */
.chat-body{
    flex:1;
    padding:15px;
    overflow-y:auto;
    background:#e9eef5;
}

/* ===== CHAT BUBBLE ===== */
.chat{
    max-width:75%;
    padding:10px 14px;
    border-radius:14px;
    margin-bottom:10px;
    font-size:14px;
}
.me{
    background:#1e3d5d;
    color:#fff;
    margin-left:auto;
    border-bottom-right-radius:4px;
}
.other{
    background:#fff;
    color:#000;
    border-bottom-left-radius:4px;
}
.time{
    font-size:11px;
    opacity:.6;
    margin-top:3px;
}

/* ===== INPUT ===== */
.chat-input{
    padding:12px;
    display:flex;
    gap:8px;
    background:#fff;
}
.chat-input input{
    flex:1;
    padding:10px;
    border-radius:10px;
    border:1px solid #ccc;
}
.chat-input button{
    padding:10px 16px;
    border:none;
    background:#1e3d5d;
    color:#fff;
    border-radius:10px;
    cursor:pointer;
}

/* ===== BACK BUTTON ===== */
.back-btn{
    display:block;
    margin:12px;
    color:#1e3d5d;
    font-weight:600;
    text-decoration:none;
}
.back-btn i{
    margin-right:5px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<header>
    <div class="logo"><span>IKANKU.ID</span></div>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="produk.php">Produk</a>
        <a href="artikel.php">Artikel</a>
        <a href="profil.php">Profil</a>
    </nav>
    <div class="nav-buttons">
        <a href="cart.php" class="cart-icon">
            <i class="fas fa-shopping-cart"></i>
            <?php if (!empty($_SESSION['cart'])): ?>
                <span class="cart-count">
                    <?= array_sum(array_column($_SESSION['cart'], 'qty')) ?>
                </span>
            <?php endif; ?>
        </a>
        <a href="#" class="btn-profil">
            <i class="fas fa-user"></i>
            <?= htmlspecialchars($user) ?>
        </a>
        <a href="logout.php">Logout</a>
    </div>
</header>

<!-- CHAT -->
<div class="chat-wrapper">
<div class="chat-box">

    <a href="profil.php?tab=pesanan" class="back-btn">
        <i class="fas fa-arrow-left"></i> Kembali ke Pesanan
    </a>

    <div class="chat-header">
        <img>
        <div>
            <strong><?= $penjual ?></strong><br>
            <small>Online</small>
        </div>
    </div>

    <div class="chat-body">
        <?php foreach($_SESSION['chat'] as $c): ?>
            <div class="chat <?= $c['pengirim']==$user ? 'me' : 'other' ?>">
                <?= $c['pesan'] ?>
                <div class="time"><?= $c['waktu'] ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <form method="POST" class="chat-input">
        <input type="text" name="pesan" placeholder="Ketik pesan..." required>
        <button>Kirim</button>
    </form>

</div>
</div>

</body>
</html>
