<?php
session_start();

$id = $_GET['id'] ?? '';

if (!$id) {
    echo "Order tidak ditemukan";
    exit;
}

foreach ($_SESSION['orders'] as &$order) {
    if ($order['id'] == $id) {
        $order['status'] = 'dikirim';
        break;
    }
}

unset($_SESSION['cart']);

header("Location: profil.php?tab=pesanan");
exit;
?>