<?php
session_start();
require "config/koneksi.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['Kata_Sandi'];
    $confirm_password = $_POST['Konfirmasi_Kata_Sandi'];

    if (empty($nama) || empty($email) || empty($password) || empty($confirm_password)) {
        $message = "Semua kolom wajib diisi!";
    } 
    elseif ($password !== $confirm_password) {
        $message = "Konfirmasi kata sandi tidak cocok!";
    } 
    elseif (strlen($password) < 6) {
        $message = "Kata sandi minimal 6 karakter!";
    } 
    else {

        // Cek email sudah terdaftar
        $cek = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        if (mysqli_num_rows($cek) > 0) {
            $message = "Email sudah terdaftar, silakan login.";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Username otomatis dari email
            $username = explode("@", $email)[0];

            mysqli_query($conn, "INSERT INTO users (nama, email, username, password, role)
            VALUES ('$nama', '$email', '$username', '$hash', 'user')");

            $message = "Pendaftaran berhasil! Silakan login.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - IKANKU.ID</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body.background-ikanku {
            background-color: #1E3D5D;
            background-image: linear-gradient(rgba(30, 61, 93, 0.8), rgba(30, 61, 93, 0.8)), url('img/bg-laut.jpg');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding-top: 80px;
        }
        header {
            background-color: #1E3D5D;
            padding: 10px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        .logo span { font-size: 1.4em; font-weight: bold; color: white; }
        .btn-back-header {
            color: #90B6DB;
            font-size: 12px;
            text-decoration: none;
        }
        .login-card {
            background: #fff;
            padding: 35px;
            border-radius: 15px;
            width: 100%;
            max-width: 380px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .profile-icon { font-size: 60px; color: #1E3D5D; margin-bottom: 10px; }
        .card-title { color: #1E3D5D; margin-bottom: 20px; font-size: 24px; }

        .input-group {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px 15px;
            margin-bottom: 12px;
            background: #f9f9f9;
        }
        .input-group i { color: #1E3D5D; margin-right: 10px; }
        .input-group input {
            border: none;
            outline: none;
            width: 100%;
            background: transparent;
        }
        .toggle-password { cursor: pointer; color: #999; }

        .btn-login-main {
            width: 100%;
            padding: 12px;
            background: #1E3D5D;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-login-main:hover { background: #2A5682; }

        .error-message {
            color: #db4437;
            background: #ffecec;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 13px;
        }
        .success-message {
            color: #1e7e34;
            background: #e6ffed;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 13px;
        }
        .register-link { font-size: 13px; margin-top: 15px; }
        .register-link a { color: #1E3D5D; font-weight: bold; text-decoration: none; }
    </style>
</head>

<body class="background-ikanku">

<header>
    <div class="logo"><span>IKANKU.ID</span></div>
    <a href="login.php" class="btn-back-header">
        <i class="fas fa-chevron-left"></i> Kembali ke Login
    </a>
</header>

<div class="login-card">
    <div class="profile-icon"><i class="fas fa-user-circle"></i></div>
    <h2 class="card-title">Daftar Akun</h2>

    <?php if (!empty($message)): ?>
        <div class="<?= strpos($message,'berhasil') !== false ? 'success-message' : 'error-message' ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
        </div>

        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="Kata_Sandi" id="pass1" placeholder="Kata Sandi" required>
            <i class="fas fa-eye toggle-password" onclick="togglePass('pass1', this)"></i>
        </div>

        <div class="input-group">
            <i class="fas fa-check-double"></i>
            <input type="password" name="Konfirmasi_Kata_Sandi" id="pass2" placeholder="Konfirmasi Kata Sandi" required>
            <i class="fas fa-eye toggle-password" onclick="togglePass('pass2', this)"></i>
        </div>

        <button type="submit" class="btn-login-main">Daftar Sekarang</button>

        <p class="register-link">
            Sudah punya akun? <a href="login.php">Masuk</a>
        </p>

    </form>
</div>

<script>
function togglePass(id, icon) {
    const input = document.getElementById(id);
    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace("fa-eye", "fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.replace("fa-eye-slash", "fa-eye");
    }
}
</script>

</body>
</html>