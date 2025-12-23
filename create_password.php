<?php
session_start();
require_once 'db_connect.php'; // Panggil koneksi database

$error = "";
$message = "";

// Cek apakah ada nomor telepon di sesi (dari register.php)
if (!isset($_SESSION['temp_phone'])) {
    // Jika tidak ada nomor telepon, kembali ke halaman pendaftaran
    header("Location: register.php");
    exit;
}

$phone_number = $_SESSION['temp_phone'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validasi input
    if (empty($username) || empty($password) || empty($confirm_password)) {
        $error = "Semua kolom harus diisi.";
    } elseif ($password !== $confirm_password) {
        $error = "Konfirmasi password tidak cocok.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } else {
        // Logika Pendaftaran Akhir
        try {
            // 1. Hash Password sebelum disimpan (WAJIB UNTUK KEAMANAN)
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // 2. Cek apakah username sudah ada (agar tidak duplikat)
            $stmt_check = $pdo->prepare("SELECT username FROM users WHERE username = ?");
            $stmt_check->execute([$username]);
            if ($stmt_check->fetch()) {
                $error = "Username ini sudah digunakan. Silakan pilih yang lain.";
            } else {
                // 3. Masukkan data pengguna baru ke database
                $stmt = $pdo->prepare("INSERT INTO users (username, password, phone) VALUES (?, ?, ?)");
                $stmt->execute([$username, $hashed_password, $phone_number]);
                
                // 4. Pendaftaran berhasil, hapus data sementara, dan set sesi login
                unset($_SESSION['temp_phone']); // Hapus nomor telepon sementara
                $_SESSION['user'] = $username;
                
                // Arahkan ke halaman beranda
                header("Location: home.php");
                exit;
            }
        } catch (\PDOException $e) {
            $error = "Gagal mendaftar. Terjadi kesalahan database.";
            // $error = "Gagal mendaftar: " . $e->getMessage(); // Untuk debugging
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Password - IKANKU.ID</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="background-ikanku">
    <header>
        <div class="logo">
            <span>IKANKU.ID</span>
        </div>
        <a href="#" class="btn-bantuan">Butuh bantuan?</a>
    </header>

    <div class="login-page-container">
        <div class="login-card">
            <div class="profile-icon">
                <i class="fas fa-lock"></i>
            </div>
            
            <h2 class="card-title">Buat Password</h2>
            <p style="margin-bottom: 20px; font-size: 0.9em; color: #888;">Nomor Telepon: **<?= htmlspecialchars($phone_number) ?>**</p>

            <?php if (!empty($error)): ?>
                <p class="error-message"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="POST" action="create_password.php" class="login-form">
                
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Buat Username" required 
                           value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Buat Password" required>
                </div>
                
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
                </div>
                
                <button type="submit" class="btn-login-main">Selesai & Log in</button>
            </form>
            
            <p class="register-link" style="margin-top: 15px;">
                <a href="login.php">Batal dan Log in</a>
            </p>
        </div>
    </div>
</body>
</html>