@extends('layouts.app')

@section('title', 'User')

@push('styles')
<style>
    .users-page { padding:1rem 0; }
    .users-header { display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:1rem; }
    .users-title { margin:0; font-weight:700; font-size:1.125rem; }
    .users-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(220px,1fr)); gap:0.85rem; }
    .user-card { background:#fff; border:1px solid #eef2f6; border-radius:8px; padding:0.75rem; display:flex; flex-direction:column; gap:0.5rem; }
    .user-top { display:flex; gap:0.6rem; align-items:center; }
    .user-avatar { width:44px; height:44px; border-radius:8px; background:#e6eef7; display:flex; align-items:center; justify-content:center; font-weight:700; color:#0f172a; }
    .user-name { font-weight:700; color:#0f172a; }
    .user-email { color:#6b7280; font-size:0.9rem; }
    .user-role { margin-left:auto; }
    .user-actions { display:flex; gap:0.4rem; margin-top:auto; }
    .btn-ghost { background:transparent; border:1px solid #e6eef6; padding:0.35rem 0.5rem; border-radius:6px; }
    @media (max-width:768px) { .users-grid { grid-template-columns:repeat(auto-fill, minmax(160px,1fr)); } .users-header{flex-direction:column;align-items:flex-start;} }
</style>
@endpush

@section('content')
<div class="users-page container-lg">
    <div class="users-header">
        <div>
            <h2 class="users-title">Manajemen User</h2>
            <div class="text-muted">Kelola akun dan peran pengguna</div>
        </div>

        <div style="display:flex; gap:0.5rem; align-items:center;">
            <form method="GET" action="{{ route('users.index') }}" class="d-flex" style="gap:.5rem;">
                <input name="search" class="form-control form-control-sm" placeholder="Cari nama atau email..." value="{{ request('search') }}">
                <button class="btn btn-sm btn-primary" type="submit"><i class="bi bi-search"></i></button>
            </form>
            <a href="{{ route('users.create') }}" class="btn btn-sm btn-success"><i class="bi bi-plus"></i> Tambah</a>
        </div>
    </div>

    <div class="users-grid">
        @forelse($users as $user)
            @php
                $roleLabels = [
                    'superadmin' => 'Super Admin',
                    'admin' => 'Admin',
                    'leader_cashier' => 'Leader Kasir',
                    'cashier' => 'Kasir',
                    'manager' => 'Manajer',
                ];
                $roleBadge = match ($user->role) {
                    'admin' => 'danger',
                    'superadmin' => 'dark',
                    'leader_cashier' => 'warning',
                    'manager' => 'info',
                    default => 'primary',
                };
            @endphp
            <div class="user-card">
                <div class="user-top">
                    <div class="user-avatar">{{ strtoupper(substr($user->name,0,1)) }}</div>
                    <div>
                        <div class="user-name">{{ $user->name }}</div>
                        <div class="user-email">{{ $user->email }}</div>
                    </div>
                    <div class="user-role"><span class="badge bg-{{ $roleBadge }}">{{ $roleLabels[$user->role] ?? ucfirst($user->role) }}</span></div>
                </div>

                <div class="user-actions">
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary btn-ghost"><i class="bi bi-pencil"></i> Edit</a>
                    @if(auth()->user()->isSuperadmin() || auth()->user()->isAdmin())
                        <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus user ini? (soft delete)')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" {{ $user->id === auth()->id() ? 'disabled' : '' }}><i class="bi bi-trash"></i></button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted">Tidak ada user</div>
        @endforelse
    </div>

    <div class="mt-3">
        {{ $users->links() }}
    </div>
</div>
@endsection
