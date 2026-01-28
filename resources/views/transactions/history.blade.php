@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@push('styles')
<style>
    .history-page { padding:1rem 0; }
    .history-header { display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:1rem; }
    .history-title { margin:0; font-weight:700; font-size:1.125rem; }
    .filter-bar { display:flex; gap:0.5rem; flex-wrap:wrap; align-items:center; margin-bottom:1rem; }
    .trans-list { display:flex; flex-direction:column; gap:0.75rem; }
    .trans-item { background:#fff; border:1px solid #eef2f6; border-radius:8px; padding:0.85rem; display:flex; justify-content:space-between; align-items:center; gap:1rem; }
    .trans-left { flex:1; }
    .trans-code { font-weight:700; color:#0f172a; font-size:1rem; }
    .trans-meta { display:flex; gap:1.5rem; margin-top:0.3rem; font-size:0.9rem; color:#6b7280; }
    .trans-right { display:flex; align-items:center; gap:0.75rem; }
    .trans-total { font-weight:700; font-size:1.1rem; color:#059669; text-align:right; min-width:120px; }
    .trans-cashier { font-size:0.85rem; color:#6b7280; }
    @media (max-width:768px) { .trans-item{flex-direction:column;align-items:flex-start;} .trans-right{width:100%;} .history-header{flex-direction:column;align-items:flex-start;} }
</style>
@endpush

@section('content')
<div class="history-page container-lg">
    <div class="history-header">
        <div>
            <h2 class="history-title"><i class="bi bi-clock-history"></i> Riwayat Transaksi</h2>
            <div class="text-muted">Lihat semua transaksi penjualan</div>
        </div>
    </div>

    <div class="filter-bar">
        <form method="GET" action="{{ route('transactions.history') }}" style="display:flex; gap:0.5rem; flex-wrap:wrap; align-items:center;">
            <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}" style="max-width:140px;">
            <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}" style="max-width:140px;">
            @if(auth()->user()->isAdmin())
                <select name="user_id" class="form-select form-select-sm" style="max-width:150px;">
                    <option value="">Semua Kasir</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            @endif
            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel"></i></button>
            <a href="{{ route('transactions.history') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        </form>
    </div>

    <div class="trans-list">
        @forelse($transactions as $transaction)
            <div class="trans-item">
                <div class="trans-left">
                    <div class="trans-code">#{{ $transaction->transaction_code }}</div>
                    <div class="trans-meta">
                        <span><i class="bi bi-calendar"></i> {{ $transaction->transaction_date->format('d/m/Y H:i') }}</span>
                        <span class="trans-cashier"><i class="bi bi-person"></i> {{ $transaction->user->name }}</span>
                    </div>
                </div>
                <div class="trans-right">
                    <div class="trans-total">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</div>
                    <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Lihat</a>
                </div>
            </div>
        @empty
            <div class="text-center text-muted">Tidak ada transaksi</div>
        @endforelse
    </div>

    <div class="mt-3">
        {{ $transactions->links() }}
    </div>
</div>
@endsection
