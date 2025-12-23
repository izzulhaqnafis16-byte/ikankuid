<?php
// Password baru yang ingin Anda gunakan
$new_password = 'ikankuhebat';

// Hasil hash yang akan Anda masukkan ke database
$new_hash = password_hash($new_password, PASSWORD_DEFAULT);

echo "Password baru (ikankuhebat) Anda: " . $new_password . "<br>";
echo "Hash baru yang harus Anda gunakan: <strong>" . $new_hash . "</strong>";

// Contoh Hash yang dihasilkan: $2y$10$tJ9f9r7N8w1B.zXp.Q2p4uH6O8L0I2P3T5S6V7X
?>