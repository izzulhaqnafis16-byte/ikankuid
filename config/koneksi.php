<?php
$conn = mysqli_connect("localhost", "root", "", "ikanku_db");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
