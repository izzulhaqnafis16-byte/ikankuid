<?php
session_start();
require "config/koneksi.php"; // koneksi ke ikanku_db

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = mysqli_real_escape_string($conn, $_POST['Nama_Pengguna']);
    $password = $_POST['Kata_Sandi'];

    if (empty($username) || empty($password)) {
        $error = "Semua kolom wajib diisi!";
    } else {

        // Cari user berdasarkan username ATAU email
        $query = mysqli_query($conn, "
            SELECT * FROM users 
            WHERE username='$username' OR email='$username'
            LIMIT 1
        ");

        if (mysqli_num_rows($query) == 1) {
            $user = mysqli_fetch_assoc($query);

            // Verifikasi password hash
            if (password_verify($password, $user['password'])) {

                // Simpan session login
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                // Redirect sesuai role
                if ($user['role'] == 'admin') {
                    header("Location: admin/dashboard.php");
                } else {
                    header("Location: index.php");
                }
                exit;

            } else {
                $error = "Kata sandi salah!";
            }
        } else {
            $error = "Akun tidak ditemukan!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - IKANKU.ID</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> 
    
    <style>
        /* --- CSS INTERNAL --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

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

        .header-left {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .logo span {
            font-size: 1.4em;
            font-weight: bold;
            color: white;
            line-height: 1.2;
        }

        .btn-back-header {
            text-decoration: none;
            color: #90B6DB;
            font-size: 12px;
            margin-top: 4px;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: 0.3s;
        }

        .btn-back-header:hover { color: #FFD700; }

        .login-card {
            background: #fff;
            padding: 35px;
            border-radius: 15px;
            width: 100%;
            max-width: 380px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .profile-icon {
            font-size: 70px;
            color: #1E3D5D;
            margin-bottom: 10px;
        }

        .card-title {
            color: #1E3D5D;
            margin-bottom: 25px;
            font-size: 24px;
        }

        .input-group {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 15px;
            background: #f9f9f9;
            position: relative;
        }

        .input-group i:first-child {
            color: #1E3D5D;
            margin-right: 12px;
            width: 20px;
        }

        .input-group input {
            border: none;
            outline: none;
            width: 100%;
            background: transparent;
            font-size: 14px;
        }

        .toggle-password {
            cursor: pointer;
            color: #ccc;
            font-size: 14px;
            transition: 0.3s;
        }
        .toggle-password:hover { color: #1E3D5D; }

        .btn-login-main {
            width: 100%;
            padding: 14px;
            background: #1E3D5D;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-login-main:hover { background: #2A5682; }

        .error-message {
            color: #db4437;
            background: #ffecec;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 13px;
            border: 1px solid #db4437;
        }

        .separator-text { margin: 20px 0; font-size: 12px; color: #888; }

        .social-login { display: flex; justify-content: center; gap: 15px; margin-bottom: 20px; }

        .btn-google, .btn-facebook {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-google { background: #db4437; }
        .btn-facebook { background: #4267B2; }

        .register-link { font-size: 14px; color: #666; }
        .register-link a { color: #1E3D5D; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body class="background-ikanku">
    <header>
        <div class="header-left">
            <div class="logo"><span>IKANKU.ID</span></div>
            <a href="home.php" class="btn-back-header">
                <i class="fas fa-chevron-left"></i> Kembali ke Beranda
            </a>
        </div>
        <a href="#" style="color: white; text-decoration: none; font-size: 13px;">Butuh bantuan?</a>
    </header>

    <div class="login-container">
        <div class="login-card">
            <div class="profile-icon"><i class="fas fa-user-circle"></i></div>
            <h2 class="card-title">Masuk</h2>

            <?php if (!empty($error)): ?>
                <p class="error-message"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="Nama_Pengguna" placeholder="Nama Pengguna" required>
                </div>
                
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="Kata_Sandi" id="loginPass" placeholder="Kata Sandi" required>
                    <i class="fas fa-eye toggle-password" onclick="toggleLoginPass()"></i>
                </div>

                <button type="submit" class="btn-login-main">Masuk</button>

                <div class="separator-text"></div>

                <p class="register-link">
                    Belum punya akun? <a href="register.php">Daftar</a>
                </p>
            </form>
        </div>
    </div>

    <script>
        function toggleLoginPass() {
            const input = document.getElementById("loginPass");
            const icon = event.target;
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