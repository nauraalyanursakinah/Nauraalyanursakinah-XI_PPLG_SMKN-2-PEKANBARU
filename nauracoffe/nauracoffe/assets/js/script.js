// assets/js/script.js
let cart = [];

function addToCart(id, name, price) {
    const existingItem = cart.find(item => item.id === id);
    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.push({ id, name, price, quantity: 1 });
    }
    renderCart();
}

function renderCart() {
    const cartItemsContainer = document.getElementById('cart-items');
    const cartTotalElement = document.getElementById('cart-total');
    
    if (cart.length === 0) {
        cartItemsContainer.innerHTML = '<p style="text-align:center; color:#aaa;">Keranjang kosong</p>';
        cartTotalElement.textContent = 'Rp 0';
        return;
    }

    let html = '';
    let total = 0;

    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        html += `
            <div class="cart-item">
                <div class="cart-item-info">
                    <div>${item.name}</div>
                    <div>Rp ${item.price.toLocaleString('id-ID')} x ${item.quantity}</div>
                </div>
                <div class="cart-item-actions">
                    <button onclick="updateQuantity(${item.id}, -1)">-</button>
                    <span>${item.quantity}</span>
                    <button onclick="updateQuantity(${item.id}, 1)">+</button>
                </div>
            </div>
        `;
    });

    cartItemsContainer.innerHTML = html;
    cartTotalElement.textContent = `Rp ${total.toLocaleString('id-ID')}`;
}

function updateQuantity(id, change) {
    const item = cart.find(item => item.id === id);
    if (item) {
        item.quantity += change;
        if (item.quantity <= 0) {
            cart = cart.filter(item => item.id !== id);
        }
        renderCart();
    }
}

function openPaymentModal() {
    if (cart.length === 0) {
        alert('Keranjang masih kosong!');
        return;
    }
    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    document.getElementById('modal-total').textContent = `Rp ${total.toLocaleString('id-ID')}`;
    document.getElementById('paymentModal').style.display = 'block';
}

function closePaymentModal() {
    document.getElementById('paymentModal').style.display = 'none';
}

function toggleCashInput() {
    const method = document.querySelector('input[name="payment_method"]:checked').value;
    const cashInputGroup = document.getElementById('cash-input-group');
    if (method === 'Tunai') {
        cashInputGroup.style.display = 'block';
    } else {
        cashInputGroup.style.display = 'none';
        document.getElementById('change-amount').textContent = 'Rp 0';
    }
}

function calculateChange() {
    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const cashReceived = parseFloat(document.getElementById('cash-received').value) || 0;
    const change = cashReceived - total;
    document.getElementById('change-amount').textContent = `Rp ${change.toLocaleString('id-ID')}`;
}

function processPayment() {
    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
    let cashReceived = 0;
    let change = 0;

    if (paymentMethod === 'Tunai') {
        cashReceived = parseFloat(document.getElementById('cash-received').value) || 0;
        if (cashReceived < total) {
            alert('Uang yang diterima kurang!');
            return;
        }
        change = cashReceived - total;
    }

    // Kirim data ke server untuk disimpan
    fetch('kasir/proses-pembayaran.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            cart: cart,
            total: total,
            payment_method: paymentMethod,
            cash_received: cashReceived,
            change: change
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Pembayaran berhasil!');
            // Buka struk di tab baru
            window.open(`kasir/cetak-struk.php?id=${data.transaction_id}`, '_blank');
            // Reset keranjang dan tutup modal
            cart = [];
            renderCart();
            closePaymentModal();
        } else {
            alert('Terjadi kesalahan: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat memproses pembayaran.');
    });
}