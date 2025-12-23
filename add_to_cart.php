<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $harga = (int) $_POST['harga'];
    $kategori = $_POST['kategori'];
    $img = $_POST['img'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Jika produk sudah ada, tambah qty
    if (isset($_SESSION['cart'][$nama])) {
        $_SESSION['cart'][$nama]['qty'] += 1;
    } else {
        $_SESSION['cart'][$nama] = [
            'nama' => $nama,
            'harga' => $harga,
            'kategori' => $kategori,
            'img' => $img,
            'qty' => 1
        ];
    }
}

header('Location: cart.php');
exit;