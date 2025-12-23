<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Chat Penjual</title>
<style>
body{font-family:Poppins;background:#f4f6f9;padding:40px}
.box{max-width:500px;margin:auto;background:#fff;padding:20px;border-radius:10px}
textarea{width:100%;height:100px;padding:10px}
button{background:#1e3d5d;color:#fff;border:none;padding:10px 16px;border-radius:6px}
</style>
</head>
<body>

<div class="box">
<h3>Kirim Pesan ke Penjual</h3>

<form action="chat_kirim_aksi.php" method="POST">
    <input type="hidden" name="pengirim" value="Pembeli">
    <textarea name="pesan" required placeholder="Tulis pesan..."></textarea>
    <br><br>
    <button type="submit">Kirim</button>
</form>
</div>

</body>
</html>
