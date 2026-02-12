<?php
session_start();
// Cek apakah user sudah login dan role-nya kasir
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'kasir') {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';

// Ambil data produk dan kategori
 $categories_result = $conn->query("SELECT * FROM categories ORDER BY name ASC");
 $products_result = $conn->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY c.name, p.name");
 $products = [];
while ($row = $products_result->fetch_assoc()) {
    $products[$row['category_name']][] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - Nauracofe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Khusus halaman kasir */
        .kasir-container { display: flex; height: 100vh; }
        .menu-area { flex: 3; padding: 20px; overflow-y: auto; }
        .cart-area { flex: 1; background: var(--white-color); border-left: 1px solid var(--border-color); padding: 20px; display: flex; flex-direction: column; }
        .category-title { font-size: 1.5em; color: var(--primary-color); border-bottom: 2px solid var(--primary-color); padding-bottom: 5px; margin-top: 20px; margin-bottom: 15px; }
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px; margin-bottom: 30px; }
        .menu-item { background: var(--white-color); border: 1px solid var(--border-color); border-radius: 8px; padding: 15px; text-align: center; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; }
        .menu-item:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .menu-item img { max-width: 100%; height: 80px; object-fit: cover; border-radius: 5px; margin-bottom: 10px; }
        .menu-item h4 { font-size: 1em; margin-bottom: 5px; }
        .menu-item .price { font-weight: bold; color: var(--secondary-color); }
        .cart-items { flex-grow: 1; overflow-y: auto; margin-bottom: 20px; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--light-gray); }
        .cart-item-info { flex-grow: 1; }
        .cart-item-actions { display: flex; align-items: center; }
        .cart-item-actions button { background: var(--light-gray); border: none; width: 25px; height: 25px; border-radius: 50%; cursor: pointer; margin: 0 5px; }
        .cart-summary { border-top: 2px solid var(--primary-color); padding-top: 15px; }
        .cart-summary .total { font-size: 1.2em; font-weight: bold; display: flex; justify-content: space-between; margin-bottom: 15px; }
        .btn-pay { width: 100%; padding: 15px; background-color: #28a745; color: white; border: none; border-radius: 5px; font-size: 1.1em; font-weight: bold; cursor: pointer; }
        .btn-pay:hover { background-color: #218838; }
        .payment-modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5); }
        .modal-content { background-color: var(--white-color); margin: 10% auto; padding: 30px; border: 1px solid #888; width: 80%; max-width: 500px; border-radius: 10px; animation: fadeIn 0.3s; }
        @keyframes fadeIn { from {opacity: 0; transform: translateY(-20px);} to {opacity: 1; transform: translateY(0);} }
        .close { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
        .close:hover { color: black; }
    </style>
</head>
<body>
    <div class="kasir-container">
        <div class="menu-area">
            <h2>Menu Nauracofe</h2>
            <?php foreach ($products as $category_name => $items): ?>
                <h3 class="category-title"><?php echo htmlspecialchars($category_name); ?></h3>
                <div class="menu-grid">
                    <?php foreach ($items as $item): ?>
                        <div class="menu-item" onclick="addToCart(<?php echo $item['id']; ?>, '<?php echo htmlspecialchars($item['name']); ?>', <?php echo $item['price']; ?>)">
                            <img src="../assets/images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                            <p class="price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="cart-area">
            <h3>Keranjang</h3>
            <div class="cart-items" id="cart-items">
                <p style="text-align:center; color:#aaa;">Keranjang kosong</p>
            </div>
            <div class="cart-summary">
                <div class="total">
                    <span>Total:</span>
                    <span id="cart-total">Rp 0</span>
                </div>
                <button class="btn-pay" onclick="openPaymentModal()">Bayar</button>
            </div>
        </div>
    </div>

    <!-- Modal Pembayaran -->
    <div id="paymentModal" class="payment-modal">
        <div class="modal-content">
            <span class="close" onclick="closePaymentModal()">&times;</span>
            <h2>Pembayaran</h2>
            <p>Total: <strong id="modal-total">Rp 0</strong></p>
            <div class="form-group">
                <label>Metode Pembayaran</label>
                <div>
                    <input type="radio" id="tunai" name="payment_method" value="Tunai" checked onchange="toggleCashInput()"> <label for="tunai">Tunai</label>
                    <input type="radio" id="qris" name="payment_method" value="QRIS" onchange="toggleCashInput()"> <label for="qris">QRIS</label>
                </div>
            </div>
            <div class="form-group" id="cash-input-group">
                <label for="cash-received">Uang Diterima</label>
                <input type="number" id="cash-received" placeholder="Masukkan uang yang diterima" oninput="calculateChange()">
            </div>
            <p>Kembalian: <strong id="change-amount">Rp 0</strong></p>
            <button class="btn-pay" onclick="processPayment()">Proses Pembayaran</button>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>