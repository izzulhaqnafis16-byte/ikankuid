<?php
session_start();
require "config/koneksi.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$nama = mysqli_real_escape_string($conn, $_POST['nama']);
$password = $_POST['password_baru'] ?? "";

/* UPDATE NAMA */
mysqli_query($conn, "UPDATE users SET nama='$nama' WHERE id='$user_id'");

/* UPDATE PASSWORD */
if (!empty($password)) {
    if (strlen($password) < 6) {
        die("Password minimal 6 karakter");
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    mysqli_query($conn, "UPDATE users SET password='$hash' WHERE id='$user_id'");
}

/* UPLOAD FOTO */
if (!empty($_FILES['foto']['name'])) {
    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $filename = "user_$user_id.$ext";
    $path = "img/profil/$filename";

    move_uploaded_file($_FILES['foto']['tmp_name'], $path);
    mysqli_query($conn, "UPDATE users SET foto='$filename' WHERE id='$user_id'");
}

header("Location: profil.php?tab=profil");
exit;
