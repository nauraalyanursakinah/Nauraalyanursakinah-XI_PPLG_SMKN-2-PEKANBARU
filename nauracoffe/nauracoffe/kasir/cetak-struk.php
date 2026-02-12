<?php
// kasir/cetak-struk.php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';

 $transaction_id = $_GET['id'];

// Ambil data transaksi
 $stmt = $conn->prepare("SELECT * FROM transactions WHERE id = ?");
 $stmt->bind_param("i", $transaction_id);
 $stmt->execute();
 $transaction = $stmt->get_result()->fetch_assoc();

// Ambil detail transaksi
 $stmt = $conn->prepare("SELECT td.*, p.name FROM transaction_details td JOIN products p ON td.product_id = p.id WHERE td.transaction_id = ?");
 $stmt->bind_param("i", $transaction_id);
 $stmt->execute();
 $details = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran - Nauracofe</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; margin: 20px; }
        .struk { width: 300px; margin: auto; border: 1px solid #ccc; padding: 20px; }
        .struk h2, .struk h3 { text-align: center; }
        .struk table { width: 100%; border-collapse: collapse; }
        .struk td, .struk th { padding: 5px; }
        .struk .total { font-weight: bold; border-top: 1px dashed #ccc; }
        @media print {
            body { margin: 0; }
            .struk { border: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="struk">
        <h2>NAURACOFE</h2>
        <h3>*** Struk Pembayaran ***</h3>
        <p>Tanggal: <?php echo date('d/m/Y H:i', strtotime($transaction['transaction_date'])); ?><br>
        Kasir: <?php echo htmlspecialchars($transaction['kasir_username']); ?><br>
        No. Trans: <?php echo str_pad($transaction['id'], 5, '0', STR_PAD_LEFT); ?></p>
        <hr>
        <table>
            <tr>
                <th>Item</th>
                <th style="text-align:right;">Qty</th>
                <th style="text-align:right;">Total</th>
            </tr>
            <?php foreach ($details as $detail): ?>
            <tr>
                <td><?php echo htmlspecialchars($detail['name']); ?></td>
                <td style="text-align:right;"><?php echo $detail['quantity']; ?></td>
                <td style="text-align:right;"><?php echo number_format($detail['price'] * $detail['quantity'], 0, ',', '.'); ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="total">
                <td colspan="2">Total:</td>
                <td style="text-align:right;"><?php echo number_format($transaction['total_price'], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Bayar (<?php echo $transaction['payment_method']; ?>):</td>
                <td colspan="2" style="text-align:right;"><?php echo number_format($transaction['cash_received'], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Kembali:</td>
                <td colspan="2" style="text-align:right;"><?php echo number_format($transaction['change'], 0, ',', '.'); ?></td>
            </tr>
        </table>
        <hr>
        <p style="text-align:center;">--- Terima Kasih ---</p>
        <p style="text-align:center;">Selamat Berbelanja Kembali</p>
    </div>
</body>
</html>