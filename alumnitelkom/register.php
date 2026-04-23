<?php
require 'config.php';

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $jurusan = $_POST['jurusan'];
    $tahun_lulus = $_POST['tahun_lulus'];
    
    // Validasi
    if (empty($nama_lengkap) || empty($username) || empty($password) || empty($jurusan) || empty($tahun_lulus)) {
        $error = "Semua field harus diisi!";
    } else {
        // Cek username sudah ada
        $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Username sudah digunakan!";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert ke tabel users
            $query_users = "INSERT INTO users (nama_lengkap, username, password, role) 
                           VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $query_users);
            mysqli_stmt_bind_param($stmt, "ssss", $nama_lengkap, $username, $hashed_password, $role);
            
            if (mysqli_stmt_execute($stmt)) {
                $user_id = mysqli_insert_id($conn);
                
                // Insert ke tabel alumni
                $query_alumni = "INSERT INTO alumni (user_id, nama, jurusan, tahun_lulus) 
                                VALUES (?, ?, ?, ?)";
                $stmt_alumni = mysqli_prepare($conn, $query_alumni);
                mysqli_stmt_bind_param($stmt_alumni, "issi", $user_id, $nama_lengkap, $jurusan, $tahun_lulus);
                
                if (mysqli_stmt_execute($stmt_alumni)) {
                    $success = "Registrasi berhasil! Silakan login.";
                } else {
                    $error = "Gagal menyimpan data alumni!";                }
            } else {
                $error = "Gagal registrasi!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Telkom School</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <div class="logo">
                <img src="oip.jpg" alt="Logo Telkom School">
                <h1>Daftar Akun</h1>
            </div>
            
            <?php if ($error): ?>
                <div style="background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 1px solid #fecaca;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div style="background: #d1fae5; color: #059669; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 1px solid #a7f3d0;">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>
            
            <div class="info-role">
                <h4>Info Role:</h4>
                <ul>
                    <li><strong>User</strong> = Lihat & ubah data sendiri</li>
                    <li><strong>Admin</strong> = Tambah, edit, hapus data</li>
                    <li><strong>Superadmin</strong> = Full akses</li>
                </ul>
            </div>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" required                            value="<?= isset($_POST['nama_lengkap']) ? htmlspecialchars($_POST['nama_lengkap']) : '' ?>">
                </div>
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required 
                           value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="jurusan">Jurusan</label>
                    <select id="jurusan" name="jurusan" required>
                        <option value="">Pilih Jurusan</option>
                        <option value="RPL" <?= (isset($_POST['jurusan']) && $_POST['jurusan'] == 'RPL') ? 'selected' : '' ?>>RPL (Rekayasa Perangkat Lunak)</option>
                        <option value="TKJ" <?= (isset($_POST['jurusan']) && $_POST['jurusan'] == 'TKJ') ? 'selected' : '' ?>>TKJ (Teknik Komputer dan Jaringan)</option>
                        <option value="TJAT" <?= (isset($_POST['jurusan']) && $_POST['jurusan'] == 'TJAT') ? 'selected' : '' ?>>TJAT (Teknik Jaringan Akses Telekomunikasi)</option>
                        <option value="ANIMASI" <?= (isset($_POST['jurusan']) && $_POST['jurusan'] == 'ANIMASI') ? 'selected' : '' ?>>ANIMASI</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="tahun_lulus">Tahun Lulus</label>
                    <input type="number" id="tahun_lulus" name="tahun_lulus" min="2000" max="2099" required 
                           value="<?= isset($_POST['tahun_lulus']) ? htmlspecialchars($_POST['tahun_lulus']) : date('Y') ?>">
                </div>
                
                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role" required>
                        <option value="user" <?= (isset($_POST['role']) && $_POST['role'] == 'user') ? 'selected' : '' ?>>User</option>
                        <option value="admin" <?= (isset($_POST['role']) && $_POST['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                        <option value="superadmin" <?= (isset($_POST['role']) && $_POST['role'] == 'superadmin') ? 'selected' : '' ?>>Superadmin</option>
                    </select>
                </div>
                
                <button type="submit" class="btn">Daftar</button>
            </form>
            
            <div class="auth-link">
                Sudah punya akun? <a href="index.php">Masuk</a>
            </div>
        </div>
    </div>
</body>
</html>