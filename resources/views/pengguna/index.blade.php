@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div>
        <h1 class="page-title">Manajemen Pengguna Sistem</h1>
        <p class="page-subtitle">Kelola akun, hak akses role pengguna, dan penetapan wilayah RW untuk sistem SIPEJA.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('pengguna.create') }}" class="btn btn-primary-sipeja shadow-sm">
            <i class="fa-solid fa-user-plus me-1"></i> Tambah Pengguna Baru
        </a>
    </div>
</div>

<!-- Role Summary Cards (Simplified) -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-value">{{ $roleCounts['total'] }}</div>
            <div class="stat-label">Total Pengguna</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-value text-success">{{ $roleCounts['admin'] }}</div>
            <div class="stat-label">Administrator</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-value text-primary">{{ $roleCounts['bendahara'] + $roleCounts['petugas'] }}</div>
            <div class="stat-label">Bendahara & Petugas</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-value text-secondary">{{ $roleCounts['ketua_rw'] }}</div>
            <div class="stat-label">Ketua RW</div>
        </div>
    </div>
</div>

<!-- Main Table Card -->
<div class="sipeja-card">
    <div class="sipeja-card-header flex-wrap gap-2">
        <h5 class="sipeja-card-title">
            <i class="fa-solid fa-users-gear me-2 text-primary-sipeja"></i>
            Daftar Akun Pengguna SIPEJA
        </h5>

        <!-- Filter & Search Bar -->
        <form action="{{ route('pengguna.index') }}" method="GET" class="d-flex align-items-center gap-2 flex-wrap">
            <select name="role" class="form-select form-select-sm" style="width: 140px;" onchange="this.form.submit()">
                <option value="">Semua Peran</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="bendahara" {{ request('role') === 'bendahara' ? 'selected' : '' }}>Bendahara</option>
                <option value="petugas" {{ request('role') === 'petugas' ? 'selected' : '' }}>Petugas</option>
                <option value="ketua_rw" {{ request('role') === 'ketua_rw' ? 'selected' : '' }}>Ketua RW</option>
            </select>

            <div class="input-group input-group-sm" style="width: 220px;">
                <input type="text" name="search" class="form-control" placeholder="Cari nama/email..." value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>

            @if(request('role') || request('search'))
                <a href="{{ route('pengguna.index') }}" class="btn btn-sm btn-light text-muted" title="Reset filter">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted text-uppercase">
                <tr>
                    <th class="ps-3" style="width: 50px;">#</th>
                    <th>Nama Pengguna</th>
                    <th>Email</th>
                    <th>Peran / Role</th>
                    <th>Wilayah RW</th>
                    <th>No. Telepon</th>
                    <th>Status</th>
                    <th class="text-end pe-3" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($users as $index => $user)
                    <tr>
                        <td class="ps-3 text-muted">{{ $users->firstItem() + $index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="sidebar-user-avatar" style="width: 32px; height: 32px; font-size: 0.75rem;">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div>
                                    <span class="fw-semibold text-dark">{{ $user->name }}</span>
                                    @if($user->id === Auth::id())
                                        <span class="badge bg-secondary-subtle text-secondary ms-1" style="font-size: 0.68rem;">Anda</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="text-muted">{{ $user->email }}</td>
                        <td>
                            @switch($user->role)
                                @case('admin')
                                    <span class="badge bg-primary-subtle-sipeja px-2 py-1">
                                        <i class="fa-solid fa-user-shield me-1"></i> Administrator
                                    </span>
                                    @break
                                @case('bendahara')
                                    <span class="badge bg-primary-subtle text-primary px-2 py-1">
                                        <i class="fa-solid fa-hand-holding-dollar me-1"></i> Bendahara
                                    </span>
                                    @break
                                @case('petugas')
                                    <span class="badge bg-warning-subtle text-warning-emphasis px-2 py-1">
                                        <i class="fa-solid fa-people-carry-box me-1"></i> Petugas
                                    </span>
                                    @break
                                @case('ketua_rw')
                                    <span class="badge bg-info-subtle text-info-emphasis px-2 py-1">
                                        <i class="fa-solid fa-building-user me-1"></i> Ketua RW
                                    </span>
                                    @break
                            @endswitch
                        </td>
                        <td>
                            @if($user->rw)
                                <span class="badge bg-light text-dark border">
                                    <i class="fa-solid fa-map-pin text-danger me-1"></i> RW {{ $user->rw }}
                                </span>
                            @else
                                <span class="text-muted small">Semua Wilayah</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $user->phone ?? '-' }}</td>
                        <td>
                            @if($user->is_active)
                                <span class="badge bg-success-subtle text-success">
                                    <i class="fa-solid fa-circle-check me-1"></i> Aktif
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger">
                                    <i class="fa-solid fa-circle-xmark me-1"></i> Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('pengguna.edit', $user) }}" class="btn btn-sm btn-outline-secondary py-1 px-2 rounded-2" title="Ubah Data">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </a>

                                @if($user->id !== Auth::id())
                                    <form action="{{ route('pengguna.destroy', $user) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $user->name }}? Tindakan ini tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2 rounded-2" title="Hapus Pengguna">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            <i class="fa-solid fa-user-slash fs-3 d-block mb-2"></i>
                            Tidak ada data pengguna yang sesuai dengan pencarian atau filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="p-3 border-top">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
