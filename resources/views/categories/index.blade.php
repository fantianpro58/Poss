@extends('layouts.app')

@section('title', 'Kategori')

@push('styles')
<style>
    .categories-page { padding: 1.25rem 0; }
    .cat-header { display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:1rem; }
    .cat-title { margin:0; font-weight:700; font-size:1.125rem; }
    .cat-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px,1fr)); gap:0.75rem; }
    .cat-card { background:#fff; border:1px solid #eef2f6; border-radius:8px; padding:0.75rem; display:flex; flex-direction:column; gap:0.5rem; }
    .cat-name { font-weight:700; color:#0f172a; }
    .cat-count { color:#6b7280; font-size:0.9rem; }
    .cat-actions { margin-top:auto; display:flex; gap:0.5rem; }
    .btn-sm-ghost { background:transparent; border:1px solid #e6eef6; padding:0.33rem 0.45rem; border-radius:6px; font-size:0.85rem; }
    @media (max-width:768px) { .cat-grid { grid-template-columns:repeat(auto-fill, minmax(140px,1fr)); } .cat-header{flex-direction:column;align-items:flex-start;} }
</style>
@endpush

@section('content')
<div class="categories-page container-lg">
    <div class="cat-header">
        <div>
            <h2 class="cat-title">Kategori</h2>
            <div class="text-muted">Kelola kategori produk Anda</div>
        </div>

        <div style="display:flex; gap:0.5rem; align-items:center;">
            <form method="GET" action="{{ route('categories.index') }}" class="d-flex" style="gap:.5rem;">
                <input name="search" class="form-control form-control-sm" placeholder="Cari kategori..." value="{{ request('search') }}">
                <button class="btn btn-sm btn-primary" type="submit"><i class="bi bi-search"></i></button>
            </form>
            <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#createModal"><i class="bi bi-plus"></i> Tambah</button>
        </div>
    </div>

    <div class="cat-grid">
        @forelse($categories as $category)
            <div class="cat-card">
                <div class="cat-name">{{ $category->name }}</div>
                <div class="cat-count">{{ $category->products_count ?? 0 }} produk</div>
                <div class="cat-actions">
                    <button class="btn-sm-ghost" data-bs-toggle="modal" data-bs-target="#editCategoryModal" data-update-url="{{ route('categories.update', $category) }}" data-name="{{ $category->name }}"><i class="bi bi-pencil"></i></button>
                    @if(auth()->user()->isSuperadmin() || auth()->user()->isAdmin())
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn-sm-ghost text-danger" type="submit"><i class="bi bi-trash"></i></button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12">Tidak ada kategori</div>
        @endforelse
    </div>

    <div class="mt-3">
        {{ $categories->links() }}
    </div>

</div>

<!-- Create Modal (kept simple) -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="name" class="form-control" placeholder="Nama kategori" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal (single modal, populate via JS) -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form id="editCategoryForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="name" id="editCategoryName" class="form-control" placeholder="Nama kategori" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const editModal = document.getElementById('editCategoryModal');
    editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        if (!button) return;
        const updateUrl = button.getAttribute('data-update-url');
        const name = button.getAttribute('data-name') || '';
        const form = document.getElementById('editCategoryForm');
        form.action = updateUrl;
        document.getElementById('editCategoryName').value = name;
    });
});
</script>
@endpush

@endsection
