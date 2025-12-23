<?php
// test_hash.php

// GANTI DENGAN HASH YANG BARU ANDA SALIN DARI TABEL USERS
$hash_dari_database = '$2y$10$tJ9f9r7N8w1B.zXp.Q2p4uH6O8L0I2P3T5S6V7X'; 

// GANTI DENGAN PASSWORD YANG ANDA KETIK DI FORM LOGIN
$password_yang_diketik = 'ikankuhebat'; 

echo "Hash dari Database: " . $hash_dari_database . "<br>";
echo "Password yang Diketik: " . $password_yang_diketik . "<br><br>";

// Proses verifikasi
if (password_verify($password_yang_diketik, $hash_dari_database)) {
    echo "<h1>✅ SUKSES: Password COCOK!</h1>";
    echo "Anda dapat menggunakan password ini untuk login.";
} else {
    echo "<h1>❌ GAGAL: Password TIDAK COCOK!</h1>";
    echo "Artinya, HASH di database salah, atau password yang Anda ketik di form login salah.";
}
?>