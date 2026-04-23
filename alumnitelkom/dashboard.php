<?php
require 'config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

// Hitung total alumni
$query_total = "SELECT COUNT(*) as total FROM alumni";
$result_total = mysqli_query($conn, $query_total);
$total_alumni = mysqli_fetch_assoc($result_total)['total'];

// Ambil data alumni terbaru
$query_alumni = "SELECT a.*, u.username, u.role 
                 FROM alumni a 
                 LEFT JOIN users u ON a.user_id = u.id 
                 ORDER BY a.id DESC";
$result_alumni = mysqli_query($conn, $query_alumni);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Telkom School</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard">
        <!-- Navbar -->
        <nav class="navbar">
            <div class="logo-section">
                <img src="oip.jpg" alt="Logo">
                <div>
                    <h2>Telkom School</h2>
                    <p>Data Alumni</p>
                </div>
            </div>
            <div class="user-info">
                <span><?= htmlspecialchars($_SESSION['nama']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)</span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </nav>
        
        <!-- Container -->
        <div class="container">
            <!-- Stats - HANYA TOTAL ALUMNI -->
            <div class="stats-grid">
                <div class="stat-card only-alumni">
                    <h3><?= $total_alumni ?></h3>
                    <p>Total Alumni</p>
                </div>
            </div>
            
            <!-- Data Alumni -->
            <div class="data-section">
                <h3>Data Alumni Terbaru</h3>
                
                <?php if (mysqli_num_rows($result_alumni) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Jurusan</th>
                                <th>Tahun</th>
                                <!-- KOLOM PEKERJAAN DIHAPUS -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result_alumni)): 
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['jurusan']) ?></td>
                                    <td><?= htmlspecialchars($row['tahun_lulus']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <p>Belum ada data alumni</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>