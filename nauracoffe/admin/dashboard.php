<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';

// Data untuk dashboard
 $today = date('Y-m-d');
 $stmt = $conn->prepare("SELECT COUNT(*) as total_transaksi, SUM(total_price) as total_penjualan FROM transactions WHERE DATE(transaction_date) = ?");
 $stmt->bind_param("s", $today);
 $stmt->execute();
 $today_stats = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Admin - Nauracofe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .dashboard-container { padding: 20px; }
        .header { background: var(--white-color); padding: 20px; border-radius: 8px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { color: var(--primary-color); }
        .header a { background: #dc3545; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .stat-card { background: var(--white-color); padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .stat-card h3 { color: #666; font-size: 0.9em; margin-bottom: 10px; }
        .stat-card p { font-size: 2em; font-weight: bold; color: var(--primary-color); }
        .nav-menu { margin-top: 20px; }
        .nav-menu a { display: inline-block; margin-right: 15px; padding: 10px 20px; background: var(--primary-color); color: white; text-decoration: none; border-radius: 5px; }
        .nav-menu a:hover { background: var(--secondary-color); }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <h1>Dashboard Admin</h1>
            <a href="../logout.php">Logout</a>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Transaksi Hari Ini</h3>
                <p><?php echo $today_stats['total_transaksi']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Penjualan Hari Ini</h3>
                <p>Rp <?php echo number_format($today_stats['total_penjualan'], 0, ',', '.'); ?></p>
            </div>
        </div>

        <div class="nav-menu">
            <a href="menu.php">Kelola Menu</a>
            <a href="kategori.php">Kelola Kategori</a>
            <a href="laporan.php">Laporan Keuangan</a>
        </div>
    </div>
</body>
</html>