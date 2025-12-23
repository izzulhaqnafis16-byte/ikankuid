<?php
session_start();

$key = $_POST['key'] ?? null;
$action = $_POST['action'] ?? null;

if ($key !== null && isset($_SESSION['cart'][$key])) {
    if ($action === 'plus') {
        $_SESSION['cart'][$key]['qty']++;
    } elseif ($action === 'minus') {
        $_SESSION['cart'][$key]['qty']--;
        if ($_SESSION['cart'][$key]['qty'] <= 0) {
            unset($_SESSION['cart'][$key]);
        }
    }
}

header("Location: cart.php");
exit;
