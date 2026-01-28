@extends('layouts.app')

@section('title', 'Recycle Bin - User')

@push('styles')
<style>
    .recycle-page { padding:1rem 0; }
    .recycle-header { display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:1rem; }
    .recycle-title { margin:0; font-weight:700; font-size:1.125rem; }
    .tabs-nav { display:flex; gap:0.5rem; }
    .filter-compact { display:flex; gap:0.5rem; align-items:center; margin-bottom:1rem; }
    .recycle-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(240px,1fr)); gap:0.75rem; }
    .recycle-card { background:#fff; border:1px solid #eef2f6; border-radius:8px; padding:0.75rem; display:flex; flex-direction:column; gap:0.5rem; }
    .recycle-name { font-weight:700; color:#0f172a; }
    .recycle-email { color:#6b7280; font-size:0.9rem; }
    .recycle-meta { display:flex; justify-content:space-between; gap:0.5rem; font-size:0.85rem; color:#9ca3af; }
    .recycle-actions { display:flex; gap:0.4rem; margin-top:auto; }
    .btn-restore { background:#d1fae5; color:#065f46; border:none; padding:0.35rem 0.5rem; border-radius:6px; font-size:0.85rem; }
    .btn-delete { background:#fee2e2; color:#991b1b; border:none; padding:0.35rem 0.5rem; border-radius:6px; font-size:0.85rem; }
    @media (max-width:768px) { .recycle-grid { grid-template-columns:repeat(auto-fill, minmax(160px,1fr)); } .recycle-header{flex-direction:column;align-items:flex-start;} .filter-compact{flex-wrap:wrap;} }
</style>
@endpush

@section('content')
<div class="recycle-page container-lg">
    <div class="recycle-header">
        <div>
            <h2 class="recycle-title"><i class="bi bi-trash"></i> Recycle Bin</h2>
            <div class="text-muted">Kelola data yang telah dihapus</div>
        </div>
        <div class="tabs-nav">
            <a href="{{ route('recycle-bin.users') }}" class="btn btn-sm btn-primary"><i class="bi bi-person"></i> User</a>
            <a href="{{ route('recycle-bin.categories') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-tag"></i> Kategori</a>
            <a href="{{ route('recycle-bin.products') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-box"></i> Produk</a>
        </div>
    </div>

    <div class="filter-compact">
        <form method="GET" action="{{ route('recycle-bin.users') }}" style="display:flex; gap:0.5rem; flex-wrap:wrap; align-items:center;">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama/email..." value="{{ request('search') }}" style="max-width:200px;">
            <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}" style="max-width:150px;">
            <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}" style="max-width:150px;">
            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel"></i></button>
            <a href="{{ route('recycle-bin.users') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        </form>
    </div>

    <div class="recycle-grid">
        @forelse($items as $item)
            <div class="recycle-card">
                <div class="recycle-name">{{ $item->name }}</div>
                <div class="recycle-email">{{ $item->email }}</div>
                <div class="recycle-meta">
                    <span>ID: {{ $item->id }}</span>
                    <span>{{ optional($item->deleted_at)->format('d/m/Y') }}</span>
                </div>
                <div class="text-muted" style="font-size:0.8rem;">
                    Dihapus oleh: <strong>{{ $item->deletedBy?->name ?? '-' }}</strong>
                </div>
                <div class="recycle-actions">
                    <form method="POST" action="{{ route('recycle-bin.users.restore', $item->id) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-restore" onclick="return confirm('Restore user ini?')"><i class="bi bi-arrow-counterclockwise"></i> Restore</button>
                    </form>
                    <form method="POST" action="{{ route('recycle-bin.users.force-delete', $item->id) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-delete" onclick="return confirm('Hapus permanen?')"><i class="bi bi-x"></i> Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted">Tidak ada data user yang terhapus.</div>
        @endforelse
    </div>

    <div class="mt-3">
        {{ $items->links() }}
    </div>
</div>
@endsection

