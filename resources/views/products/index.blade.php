@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold" style="color: #1e3a8a;">Manajemen Produk</h2>
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Produk
        </a>
    </div>

    <!-- Filter Section -->
    <div style="background: #f8f9fa; padding: 1.25rem; border-radius: 12px; border: 1px solid #e9ecef;">
        <form method="GET" action="{{ route('products.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Cari produk atau barcode..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="category_id" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Cari
                </button>
            </div>
        </form>
    </div>
</div>


<!-- Products Grid -->
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;">
    @forelse($products as $product)
        <div style="background: #fff; border: 1px solid #e9ecef; border-radius: 12px; overflow: hidden; transition: all 0.3s; box-shadow: 0 2px 8px rgba(0,0,0,0.08);"
             onmouseover="this.style.boxShadow='0 8px 16px rgba(0,0,0,0.12)'; this.style.transform='translateY(-4px)'"
             onmouseout="this.style.boxShadow='0 2px 8px rgba(0,0,0,0.08)'; this.style.transform='translateY(0)'">
            
            <!-- Barcode Image -->
            <div style="background: #f8f9fa; padding: 1rem; text-align: center; border-bottom: 1px solid #e9ecef; min-height: 100px; display: flex; align-items: center; justify-content: center;">
                @php
                    $barcodeUrl = route('products.barcode-image', ['barcode' => $product->barcode]);
                    $barcodeUrlWithVersion = $barcodeUrl . '?v=' . ($product->updated_at?->timestamp ?? time());
                @endphp
                <img src="{{ $barcodeUrlWithVersion }}" 
                     alt="Barcode {{ $product->barcode }}" 
                     style="max-height: 70px; max-width: 250px; cursor: pointer; border: 1px solid #ddd; padding: 5px; background: white;"
                     onclick="window.open('{{ $barcodeUrl }}', '_blank')"
                     title="Klik untuk melihat ukuran penuh"
                     loading="lazy">
            </div>
            
            <!-- Product Info -->
            <div style="padding: 1rem;">
                <h5 style="font-weight: 600; margin-bottom: 0.5rem; color: #1e3a8a;">{{ $product->name }}</h5>
                <p style="font-size: 0.9rem; color: #6c757d; margin-bottom: 0.75rem;">
                    <i class="bi bi-tag"></i> {{ $product->category->name }}
                </p>
                
                <!-- Price Section -->
                <div style="background: #f8f9fa; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.9rem;">
                    <div style="margin-bottom: 0.5rem;">
                        <span style="color: #6c757d;">Beli:</span>
                        <strong style="color: #28a745;">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</strong>
                    </div>
                    <div>
                        <span style="color: #6c757d;">Jual:</span>
                        <strong style="color: #007bff;">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</strong>
                    </div>
                </div>
                
                <!-- Stock -->
                <div style="margin-bottom: 1rem; text-align: center;">
                    <span style="padding: 0.5rem 0.75rem; background: {{ $product->stock < 10 ? '#fff3cd' : '#d4edda' }}; color: {{ $product->stock < 10 ? '#856404' : '#155724' }}; border-radius: 6px; font-weight: 500; font-size: 0.9rem;">
                        Stok: {{ $product->stock }} {{ $product->unit }}
                    </span>
                </div>
                
                <!-- Actions -->
                <div style="display: grid; gap: 0.5rem;">
                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#restockModal{{ $product->id }}" style="font-size: 0.85rem;">
                        <i class="bi bi-box-arrow-in-down"></i> Restock
                    </button>
                    <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-secondary" style="font-size: 0.85rem;">
                        <i class="bi bi-eye"></i> Detail
                    </a>
                    <button type="button" class="btn btn-sm btn-outline-info js-print-barcode" data-print-url="{{ route('products.barcode.print', $product) }}" data-product-name="{{ $product->name }}" style="font-size: 0.85rem;">
                        <i class="bi bi-printer"></i> Print Barcode
                    </button>
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-warning" style="font-size: 0.85rem;">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    @if(auth()->user()->isAdmin() || auth()->user()->isSuperadmin())
                        <form action="{{ route('products.destroy', $product) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100" style="font-size: 0.85rem;">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; background: #f8f9fa; border-radius: 12px; border: 2px dashed #e9ecef;">
            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc; display: block; margin-bottom: 1rem;"></i>
            <p style="color: #6c757d; font-size: 1.1rem;">Tidak ada produk</p>
        </div>
    @endforelse
</div>

<!-- Restock Modals (Outside Grid) -->
@foreach($products as $product)
    <div class="modal fade" id="restockModal{{ $product->id }}" tabindex="-1" aria-labelledby="restockLabel{{ $product->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('products.restock', $product) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="restockLabel{{ $product->id }}">Restock {{ $product->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Stok saat ini: <strong>{{ $product->stock }} {{ $product->unit }}</strong></p>
                        <div class="mb-3">
                            <label class="form-label">Jumlah Tambahan</label>
                            <input type="number" name="stock" class="form-control" min="1" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Tambah Stok</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<style>
.barcode-image {
    transition: transform 0.2s, box-shadow 0.2s;
    display: block;
    margin: 0 auto;
}
.barcode-image:hover {
    transform: scale(1.15);
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}
.barcode-container {
    min-height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Barcode image hover effects
    const barcodeImages = document.querySelectorAll('.barcode-image');
    
    barcodeImages.forEach(function(img) {
        img.addEventListener('mouseenter', function() {
            this.style.opacity = '1';
        });
        
        img.addEventListener('mouseleave', function() {
            this.style.opacity = '0.8';
        });
        
        img.addEventListener('error', function() {
            this.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTIwIGhlaWdodD0iNDUiIHZpZXdCb3BnPSJkZWN0IiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0Ij48cmVjdCB3aWR0aD0iMTIwIiBoZWlnaHQ9IjQ1IiB2aWV3Qm94PSIwIDAgMTIwIiBmaWxsPSIjZjhmZmEiLz48dGV4dCB4PSI2MCI+PHJlY3Q+eD0iNjAiIHl4PSI2MCI+PHJlY3Q+PHJlY3Q+PC9zdmciPjwvc3ZnPg==';
        });
    });
});
</script>

<!-- Pagination -->
@if($products->count() > 0)
    <div style="margin-top: 2rem;">
        {{ $products->links() }}
    </div>
@endif

<!-- Print Barcode Modal -->
<div class="modal fade" id="printBarcodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="printBarcodeForm" method="GET" target="_blank">
                <div class="modal-header">
                    <h5 class="modal-title">Cetak Barcode</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2 text-muted small">Produk: <span id="printBarcodeProductName" class="fw-semibold"></span></div>

                    <label class="form-label fw-semibold">Jumlah Barcode</label>
                    <div class="input-group">
                        <button class="btn btn-outline-secondary" type="button" id="qtyMinus">−</button>
                        <input type="number" class="form-control text-center" name="qty" id="printQty" value="1" min="1" max="200" required>
                        <button class="btn btn-outline-secondary" type="button" id="qtyPlus">+</button>
                    </div>
                    <div class="form-text">Minimal 1, maksimal 200.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-printer"></i> Cetak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('printBarcodeModal');
    const modal = new bootstrap.Modal(modalEl);
    const form = document.getElementById('printBarcodeForm');
    const qtyInput = document.getElementById('printQty');
    const nameEl = document.getElementById('printBarcodeProductName');

    function clampQty(val) {
        const n = parseInt(val, 10);
        if (isNaN(n)) return 1;
        return Math.min(200, Math.max(1, n));
    }

    document.querySelectorAll('.js-print-barcode').forEach(btn => {
        btn.addEventListener('click', () => {
            form.action = btn.getAttribute('data-print-url');
            nameEl.textContent = btn.getAttribute('data-product-name') || '-';
            qtyInput.value = 1;
            modal.show();
        });
    });

    document.getElementById('qtyMinus').addEventListener('click', () => {
        qtyInput.value = clampQty((parseInt(qtyInput.value || '1', 10) - 1));
    });
    document.getElementById('qtyPlus').addEventListener('click', () => {
        qtyInput.value = clampQty((parseInt(qtyInput.value || '1', 10) + 1));
    });
    qtyInput.addEventListener('input', () => {
        qtyInput.value = clampQty(qtyInput.value);
    });
});
</script>
@endpush
@endsection
