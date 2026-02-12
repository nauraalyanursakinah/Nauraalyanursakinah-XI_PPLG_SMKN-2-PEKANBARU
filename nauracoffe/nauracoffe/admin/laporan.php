<?php
 $page_title = "Laporan Keuangan";
require_once '../includes/header.php';
require_once '../config/database.php';

 $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
 $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Query untuk mengambil data transaksi
 $stmt = $conn->prepare("SELECT t.*, td.product_id, td.quantity, td.price, p.name as product_name 
                        FROM transactions t 
                        JOIN transaction_details td ON t.id = td.transaction_id 
                        JOIN products p ON td.product_id = p.id 
                        WHERE DATE(t.transaction_date) BETWEEN ? AND ? 
                        ORDER BY t.transaction_date DESC");
 $stmt->bind_param("ss", $start_date, $end_date);
 $stmt->execute();
 $reports = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Hitung total
 $total_transaksi = 0;
 $total_penjualan = 0;
foreach ($reports as $report) {
    $total_penjualan += $report['price'] * $report['quantity'];
}
 $total_transaksi = count(array_unique(array_column($reports, 'id')));
?>

<div class="breadcrumb">
    <a href="dashboard.php">Dashboard</a> / Laporan Keuangan
</div>

<h1>Laporan Keuangan</h1>

<!-- Form Filter -->
<div class="form-tambah">
    <form method="GET">
        <div class="form-group" style="display: inline-block; margin-right: 15px;">
            <label>Dari Tanggal</label>
            <input type="date" name="start_date" value="<?php echo $start_date; ?>" required>
        </div>
        <div class="form-group" style="display: inline-block; margin-right: 15px;">
            <label>Sampai Tanggal</label>
            <input type="date" name="end_date" value="<?php echo $end_date; ?>" required>
        </div>
        <button type="submit" class="btn" style="background-color: #17a2b8; display: inline-block; vertical-align: bottom;">Filter</button>
    </form>
</div>

<!-- Ringkasan -->
<div class="stats-grid">
    <div class="stat-card">
        <h3>Periode</h3>
        <p><?php echo date('d M Y', strtotime($start_date)); ?> - <?php echo date('d M Y', strtotime($end_date)); ?></p>
    </div>
    <div class="stat-card">
        <h3>Total Transaksi</h3>
        <p><?php echo $total_transaksi; ?></p>
    </div>
    <div class="stat-card">
        <h3>Total Penjualan</h3>
        <p>Rp <?php echo number_format($total_penjualan, 0, ',', '.'); ?></p>
    </div>
</div>

<!-- Tabel Laporan -->
<table class="table">
    <thead>
        <tr>
            <th>ID Transaksi</th>
            <th>Tanggal</th>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Total Harga</th>
            <th>Kasir</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($reports)): ?>
            <tr><td colspan="6" style="text-align:center;">Tidak ada data transaksi pada periode ini.</td></tr>
        <?php else: ?>
            <?php foreach ($reports as $report): ?>
            <tr>
                <td><?php echo str_pad($report['id'], 5, '0', STR_PAD_LEFT); ?></td>
                <td><?php echo date('d/m/Y H:i', strtotime($report['transaction_date'])); ?></td>
                <td><?php echo htmlspecialchars($report['product_name']); ?></td>
                <td><?php echo $report['quantity']; ?></td>
                <td>Rp <?php echo number_format($report['price'] * $report['quantity'], 0, ',', '.'); ?></td>
                <td><?php echo htmlspecialchars($report['kasir_username']); ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>