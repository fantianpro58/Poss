@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    * {
        --primary-gradient: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%);
        --success-gradient: linear-gradient(135deg, #34a853 0%, #1b5e20 100%);
        --warning-gradient: linear-gradient(135deg, #ea4335 0%, #c5221f 100%);
        --info-gradient: linear-gradient(135deg, #4285f4 0%, #1a73e8 100%);
    }

    .dashboard-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
        padding: 2rem 0;
    }

    .dashboard-header {
        background: linear-gradient(to right, #ffffff 0%, #f8fafb 100%);
        padding: 2.5rem;
        margin-bottom: 3rem;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(26, 115, 232, 0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .dashboard-header::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -5%;
        width: 250px;
        height: 250px;
        background: radial-gradient(circle, rgba(52, 168, 83, 0.08) 0%, transparent 70%);
        border-radius: 50%;
    }

    .header-content {
        position: relative;
        z-index: 1;
    }

    .welcome-text {
        font-size: 2rem;
        font-weight: 700;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
    }

    .subtitle-text {
        color: #666;
        font-size: 0.95rem;
        margin-bottom: 1.5rem;
    }

    .header-right {
        display: flex;
        align-items: center;
        gap: 2rem;
        flex-wrap: wrap;
    }

    .clock-widget {
        background: var(--primary-gradient);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(26, 115, 232, 0.3);
    }

    .clock-time {
        font-size: 1.5rem;
        font-weight: 700;
    }

    .clock-date {
        font-size: 0.8rem;
        opacity: 0.9;
    }

    /* Grid Layout untuk Stat Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .stat-card {
        background: white;
        border: none;
        border-radius: 20px;
        padding: 0;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: var(--primary-gradient);
    }

    .stat-card.success::before {
        background: var(--success-gradient);
    }

    .stat-card.warning::before {
        background: var(--warning-gradient);
    }

    .stat-card.info::before {
        background: var(--info-gradient);
    }

    .stat-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
    }

    .stat-card .card-body {
        padding: 2rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .stat-icon {
        width: 70px;
        height: 70px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin-bottom: 1.5rem;
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        color: #1a73e8;
    }

    .stat-card.success .stat-icon {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        color: #34a853;
    }

    .stat-card.warning .stat-icon {
        background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
        color: #ea4335;
    }

    .stat-card.info .stat-icon {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        color: #4285f4;
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1a202c;
        margin-bottom: 0.3rem;
        letter-spacing: -0.5px;
    }

    .stat-label {
        color: #8892a0;
        font-size: 0.95rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Content Grid */
    .content-grid {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 2rem;
        margin-bottom: 3rem;
    }

    @media (max-width: 1024px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Low Stock Card */
    .alert-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        height: 100%;
    }

    .alert-card-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid #f0f0f0;
    }

    .alert-card-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .alert-card-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1a202c;
    }

    .low-stock-item {
        background: linear-gradient(135deg, #fff5f5 0%, #ffebee 100%);
        border-left: 5px solid #ea4335;
        padding: 1.2rem;
        margin-bottom: 1rem;
        border-radius: 12px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .low-stock-item::before {
        content: '';
        position: absolute;
        right: 0;
        top: 0;
        width: 100px;
        height: 100px;
        background: radial-gradient(circle, rgba(234, 67, 53, 0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .low-stock-item:hover {
        background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(234, 67, 53, 0.2);
    }

    .low-stock-content {
        position: relative;
        z-index: 1;
    }

    .stock-product-name {
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 0.3rem;
    }

    .stock-barcode {
        font-size: 0.8rem;
        color: #8892a0;
        margin-bottom: 0.8rem;
    }

    .stock-badge {
        display: inline-block;
        background: linear-gradient(135deg, #ea4335 0%, #c5221f 100%);
        color: white;
        padding: 0.4rem 0.8rem;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 700;
    }

    .safe-stock-message {
        text-align: center;
        padding: 2.5rem 1rem;
    }

    .safe-stock-icon {
        font-size: 3rem;
        color: #34a853;
        margin-bottom: 1rem;
        animation: bounce 2s infinite;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    .safe-stock-text {
        color: #34a853;
        font-weight: 600;
    }

    /* Recent Transactions Card */
    .transactions-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .transactions-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid #f0f0f0;
    }

    .transactions-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1a202c;
    }

    .view-all-btn {
        background: var(--primary-gradient);
        color: white;
        border: none;
        padding: 0.5rem 1.2rem;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .view-all-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(26, 115, 232, 0.4);
        color: white;
    }

    .transaction-item {
        padding: 1.2rem;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
        border-radius: 12px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .transaction-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        width: 4px;
        height: 100%;
        background: var(--success-gradient);
        transform: scaleY(0);
        transform-origin: top;
        transition: transform 0.3s ease;
    }

    .transaction-item:hover::before {
        transform: scaleY(1);
    }

    .transaction-item:hover {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        transform: translateX(8px);
    }

    .transaction-info {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
    }

    .transaction-code {
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 0.5rem;
    }

    .transaction-meta {
        font-size: 0.85rem;
        color: #8892a0;
    }

    .transaction-amount {
        font-weight: 700;
        color: #34a853;
        font-size: 1.1rem;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
    }

    .empty-state-icon {
        font-size: 3rem;
        color: #cbd5e0;
        margin-bottom: 1rem;
    }

    .empty-state-text {
        color: #8892a0;
    }

    /* Cashier Welcome */
    .cashier-welcome {
        background: white;
        border-radius: 20px;
        padding: 3rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        text-align: center;
        grid-column: 1 / -1;
    }

    .cashier-icon {
        font-size: 4rem;
        margin-bottom: 1.5rem;
        animation: rotate 3s linear infinite;
    }

    @keyframes rotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .cashier-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 1rem;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .cashier-subtitle {
        color: #8892a0;
        font-size: 1rem;
        margin-bottom: 2rem;
    }

    .start-transaction-btn {
        background: var(--success-gradient);
        color: white;
        padding: 1rem 2.5rem;
        border: none;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 700;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .start-transaction-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(52, 168, 83, 0.4);
        color: white;
    }

    .restock-btn {
        background: var(--warning-gradient);
        color: white;
        padding: 0.6rem 1.2rem;
        border: none;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 600;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 1rem;
    }

    .restock-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(234, 67, 53, 0.3);
        color: white;
    }

    .no-low-stock {
        padding: 2rem 0;
    }
</style>
@endpush

@section('content')
<div class="dashboard-container">
    <div class="container-lg">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <div class="header-content">
                <div style="display: grid; grid-template-columns: 1fr auto; gap: 2rem; align-items: start;">
                    <div>
                        <h1 class="welcome-text">
                            Selamat Datang, {{ auth()->user()->name }}! 👋
                        </h1>
                        <p class="subtitle-text">
                            {{ now()->locale('id')->format('l, d F Y') }} • {{ ucfirst(auth()->user()->role) }}
                        </p>
                    </div>
                    <div class="clock-widget">
                        <div class="clock-time">{{ now()->format('H:i') }}</div>
                        <div class="clock-date">{{ now()->locale('id')->format('D') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="card-body">
                    <div class="stat-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="stat-value">{{ number_format($stats['total_products']) }}</div>
                    <div class="stat-label">Total Produk</div>
                </div>
            </div>
            
            <div class="stat-card info">
                <div class="card-body">
                    <div class="stat-icon">
                        <i class="bi bi-archive"></i>
                    </div>
                    <div class="stat-value">{{ number_format($stats['total_stock']) }}</div>
                    <div class="stat-label">Total Stok</div>
                </div>
            </div>
            
            <div class="stat-card success">
                <div class="card-body">
                    <div class="stat-icon">
                        <i class="bi bi-cart-check"></i>
                    </div>
                    <div class="stat-value">{{ number_format($stats['today_transactions']) }}</div>
                    <div class="stat-label">Transaksi Hari Ini</div>
                </div>
            </div>
            
            <div class="stat-card warning">
                <div class="card-body">
                    <div class="stat-icon">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <div class="stat-value">Rp {{ number_format($stats['today_revenue'], 0, ',', '.') }}</div>
                    <div class="stat-label">Pendapatan Hari Ini</div>
                </div>
            </div>
        </div>

        <!-- Content Grid -->
        @if(auth()->user()->isAdmin())
            <div class="content-grid">
                <!-- Low Stock Alert -->
                <div class="alert-card">
                    <div class="alert-card-header">
                        <div class="alert-card-icon">
                            ⚠️
                        </div>
                        <div>
                            <div class="alert-card-title">Stok Menipis</div>
                        </div>
                    </div>
                    
                    @if($low_stock_products->count() > 0)
                        <div style="max-height: 400px; overflow-y: auto;">
                            @foreach($low_stock_products as $product)
                                <div class="low-stock-item">
                                    <div class="low-stock-content">
                                        <div class="stock-product-name">{{ $product->name }}</div>
                                        <div class="stock-barcode">Kode: {{ $product->barcode }}</div>
                                        <span class="stock-badge">{{ $product->stock }} Unit</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <a href="{{ route('products.index') }}" class="restock-btn">
                            <i class="bi bi-arrow-up-circle"></i> Restock Sekarang
                        </a>
                    @else
                        <div class="safe-stock-message no-low-stock">
                            <div class="safe-stock-icon">✅</div>
                            <p class="safe-stock-text">Semua stok aman!</p>
                        </div>
                    @endif
                </div>

                <!-- Recent Transactions -->
                @if($recent_transactions)
                    <div class="transactions-card">
                        <div class="transactions-header">
                            <div class="transactions-title">Transaksi Terbaru</div>
                            <a href="{{ route('reports.transaction-history') }}" class="view-all-btn">
                                Lihat Semua →
                            </a>
                        </div>
                        
                        @if($recent_transactions->count() > 0)
                            <div style="flex-grow: 1; overflow-y: auto; margin-right: -1rem; padding-right: 1rem;">
                                @foreach($recent_transactions as $transaction)
                                    <div class="transaction-item">
                                        <div class="transaction-info">
                                            <div style="flex-grow: 1;">
                                                <div class="transaction-code">{{ $transaction->transaction_code }}</div>
                                                <div class="transaction-meta">
                                                    <i class="bi bi-person-circle"></i> {{ $transaction->user->name }} • 
                                                    <i class="bi bi-clock"></i> {{ $transaction->transaction_date->format('H:i') }}
                                                </div>
                                            </div>
                                            <div class="transaction-amount">
                                                Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state">
                                <div class="empty-state-icon">📭</div>
                                <div class="empty-state-text">Belum ada transaksi hari ini</div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        @else
            <!-- Cashier View -->
            <div class="cashier-welcome">
                <div class="cashier-icon">🎯</div>
                <h2 class="cashier-title">Siap Melayani Pelanggan!</h2>
                <p class="cashier-subtitle">
                    Dashboard siap digunakan. Mulai buat transaksi penjualan baru sekarang.
                </p>
                <a href="{{ route('transactions.index') }}" class="start-transaction-btn">
                    <i class="bi bi-plus-circle"></i> Mulai Transaksi Baru
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
