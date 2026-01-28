@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')
<h2 class="mb-4">Transaksi Penjualan</h2>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Scan Barcode / Pilih Produk</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <input type="text" id="barcode-input" class="form-control form-control-lg" placeholder="Scan barcode atau ketik barcode..." autofocus>
                </div>
                <div class="table-responsive" style="max-height: 400px;">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cart-items">
                            <!-- Cart items will be added here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Total</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Subtotal</label>
                    <input type="text" id="subtotal" class="form-control" value="Rp 0" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Uang Bayar</label>
                    <input type="number" id="payment-amount" class="form-control" min="0" step="1000" value="0">
                </div>
                <div class="mb-3">
                    <label class="form-label">Kembalian</label>
                    <input type="text" id="change-amount" class="form-control" value="Rp 0" readonly>
                </div>
                <button type="button" id="process-transaction" class="btn btn-success w-100" disabled>
                    <i class="bi bi-check-circle"></i> Proses Transaksi
                </button>
                <button type="button" id="clear-cart" class="btn btn-outline-danger w-100 mt-2">
                    <i class="bi bi-x-circle"></i> Hapus Semua
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let cart = [];
let products = @json($products);

document.getElementById('barcode-input').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        const barcode = this.value.trim();
        if (barcode) {
            addProductByBarcode(barcode);
            this.value = '';
        }
    }
});

function addProductByBarcode(barcode) {
    const product = products.find(p => p.barcode === barcode);
    if (!product) {
        alert('Produk tidak ditemukan!');
        return;
    }
    if (product.stock <= 0) {
        alert('Stok produk habis!');
        return;
    }
    addToCart(product);
}

function addToCart(product) {
    const existingItem = cart.find(item => item.id === product.id);
    if (existingItem) {
        if (existingItem.quantity >= product.stock) {
            alert('Stok tidak mencukupi!');
            return;
        }
        existingItem.quantity++;
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            price: parseFloat(product.selling_price),
            quantity: 1,
            stock: product.stock
        });
    }
    updateCartDisplay();
}

function removeFromCart(productId) {
    // Show modal untuk konfirmasi password leader/kepala kasir
    const item = cart.find(i => i.id === productId);
    if (item) {
        document.getElementById('deleteProductId').value = productId;
        document.getElementById('deleteProductName').textContent = item.name;
        document.getElementById('leaderPassword').value = '';
        document.getElementById('passwordError').innerHTML = '';
        const modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
        modal.show();
    }
}

function updateQuantity(productId, change) {
    const item = cart.find(item => item.id === productId);
    if (item) {
        const newQuantity = item.quantity + change;
        if (newQuantity <= 0) {
            removeFromCart(productId);
        } else if (newQuantity > item.stock) {
            alert('Stok tidak mencukupi!');
        } else {
            item.quantity = newQuantity;
            updateCartDisplay();
        }
    }
}

function updateCartDisplay() {
    const cartItems = document.getElementById('cart-items');
    cartItems.innerHTML = '';
    
    if (cart.length === 0) {
        cartItems.innerHTML = '<tr><td colspan="5" class="text-center">Keranjang kosong</td></tr>';
        document.getElementById('process-transaction').disabled = true;
    } else {
        cart.forEach(item => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${item.name}</td>
                <td>Rp ${item.price.toLocaleString('id-ID')}</td>
                <td>
                    <div class="input-group input-group-sm">
                        <button class="btn btn-outline-secondary" onclick="updateQuantity(${item.id}, -1)">-</button>
                        <input type="number" class="form-control text-center" value="${item.quantity}" min="1" max="${item.stock}" onchange="setQuantity(${item.id}, this.value)">
                        <button class="btn btn-outline-secondary" onclick="updateQuantity(${item.id}, 1)">+</button>
                    </div>
                </td>
                <td>Rp ${(item.price * item.quantity).toLocaleString('id-ID')}</td>
                <td><button class="btn btn-sm btn-danger" onclick="removeFromCart(${item.id})"><i class="bi bi-trash"></i></button></td>
            `;
            cartItems.appendChild(row);
        });
        document.getElementById('process-transaction').disabled = false;
    }
    
    updateTotals();
}

function setQuantity(productId, quantity) {
    const item = cart.find(item => item.id === productId);
    if (item) {
        const qty = parseInt(quantity);
        if (qty <= 0) {
            removeFromCart(productId);
        } else if (qty > item.stock) {
            alert('Stok tidak mencukupi!');
            updateCartDisplay();
        } else {
            item.quantity = qty;
            updateCartDisplay();
        }
    }
}

function updateTotals() {
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    document.getElementById('subtotal').value = 'Rp ' + subtotal.toLocaleString('id-ID');
    
    const paymentAmount = parseFloat(document.getElementById('payment-amount').value) || 0;
    const change = paymentAmount - subtotal;
    document.getElementById('change-amount').value = 'Rp ' + (change >= 0 ? change.toLocaleString('id-ID') : '0');
}

document.getElementById('payment-amount').addEventListener('input', updateTotals);

document.getElementById('process-transaction').addEventListener('click', function() {
    if (cart.length === 0) {
        alert('Keranjang kosong!');
        return;
    }
    
    const paymentAmount = parseFloat(document.getElementById('payment-amount').value) || 0;
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    
    if (paymentAmount < subtotal) {
        alert('Jumlah pembayaran tidak mencukupi!');
        return;
    }
    
    const items = cart.map(item => ({
        product_id: item.id,
        quantity: item.quantity
    }));
    
    fetch('{{ route("transactions.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            items: items,
            payment_amount: paymentAmount
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = '{{ route("transactions.show", ":id") }}'.replace(':id', data.transaction.id);
        } else {
            alert(data.message || 'Terjadi kesalahan!');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan!');
    });
});

document.getElementById('clear-cart').addEventListener('click', function() {
    if (confirm('Hapus semua item dari keranjang?')) {
        cart = [];
        updateCartDisplay();
        document.getElementById('payment-amount').value = '0';
        updateTotals();
    }
});

updateCartDisplay();
</script>

<!-- Modal Konfirmasi Penghapusan Item dengan Password Leader -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title"><i class="bi bi-shield-exclamation"></i> Konfirmasi Penghapusan Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="deleteItemForm">
                <input type="hidden" id="deleteProductId">
                <div class="modal-body">
                    <div class="alert alert-warning mb-3">
                        <strong>Perhatian!</strong> Untuk menghapus item <strong id="deleteProductName"></strong> dari transaksi, 
                        Leader/Kepala Kasir harus mengonfirmasi dengan memasukkan password mereka.
                    </div>
                    
                    <div class="mb-3">
                        <label for="leaderPassword" class="form-label">Password Leader/Kepala Kasir</label>
                        <input type="password" class="form-control" id="leaderPassword" placeholder="Masukkan password leader" required>
                        <small class="form-text text-muted">Hanya leader kasir yang dapat mengotorisasi penghapusan</small>
                    </div>
                    
                    <div id="passwordError" class="alert alert-danger d-none" role="alert"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Hapus Item
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('deleteItemForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const productId = document.getElementById('deleteProductId').value;
    const password = document.getElementById('leaderPassword').value;
    const errorDiv = document.getElementById('passwordError');
    
    if (!password) {
        errorDiv.classList.remove('d-none');
        errorDiv.textContent = 'Password tidak boleh kosong!';
        return;
    }
    
    try {
        const response = await fetch('{{ route("transactions.delete-item") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                product_id: productId,
                password: password
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Hapus item dari cart
            cart = cart.filter(item => item.id !== parseInt(productId));
            updateCartDisplay();
            
            // Tutup modal
            bootstrap.Modal.getInstance(document.getElementById('deleteConfirmModal')).hide();
            
            // Tampilkan pesan sukses
            alert('Item berhasil dihapus dari keranjang!');
        } else {
            errorDiv.classList.remove('d-none');
            errorDiv.textContent = data.message || 'Gagal menghapus item. Password mungkin salah.';
        }
    } catch (error) {
        console.error('Error:', error);
        errorDiv.classList.remove('d-none');
        errorDiv.textContent = 'Terjadi kesalahan saat memproses permintaan.';
    }
});
</script>
@endpush
@endsection
