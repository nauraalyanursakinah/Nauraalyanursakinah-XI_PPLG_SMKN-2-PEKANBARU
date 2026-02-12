<?php
// kasir/proses-pembayaran.php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'kasir') {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';

header('Content-Type: application/json');

// Mendapatkan data JSON dari body request
 $json = file_get_contents('php://input');
 $data = json_decode($json, true);

 $conn->begin_transaction(); // Mulai transaksi

try {
    // 1. Insert ke tabel transactions
    $stmt = $conn->prepare("INSERT INTO transactions (total_price, payment_method, cash_received, `change`, kasir_username) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("dssds", $data['total'], $data['payment_method'], $data['cash_received'], $data['change'], $_SESSION['username']);
    $stmt->execute();
    $transaction_id = $conn->insert_id; // Dapatkan ID transaksi yang baru dibuat

    // 2. Insert ke tabel transaction_details untuk setiap item di keranjang
    $stmt = $conn->prepare("INSERT INTO transaction_details (transaction_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($data['cart'] as $item) {
        $stmt->bind_param("iiid", $transaction_id, $item['id'], $item['quantity'], $item['price']);
        $stmt->execute();
    }

    // Jika semua berhasil, commit transaksi
    $conn->commit();
    
    echo json_encode(['success' => true, 'transaction_id' => $transaction_id]);

} catch (Exception $e) {
    // Jika ada error, rollback transaksi
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

 $conn->close();
?>