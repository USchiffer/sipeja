@extends('layouts.app')

@section('title', 'Penugasan Tim Petugas')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div>
        <h1 class="page-title">Penugasan Tim Petugas</h1>
        <p class="page-subtitle">
            @if(Auth::user()->isPetugas())
                Daftar tugas pengurusan jenazah yang diberikan kepada Anda.
            @else
                Manajemen pembagian tim fardhu kifayah, sopir ambulans, dan pemantauan status pekerjaan.
            @endif
        </p>
    </div>
    <div class="d-flex gap-2">
        @if(Auth::user()->isAdmin())
            <a href="{{ route('penugasan.create') }}" class="btn btn-primary-sipeja shadow-sm">
                <i class="fa-solid fa-plus me-1"></i> Terbitkan Penugasan Baru
            </a>
        @endif
    </div>
</div>

<!-- Main Card & Filter -->
<div class="sipeja-card">
    <div class="sipeja-card-header flex-wrap gap-2">
        <h5 class="sipeja-card-title">
            <i class="fa-solid fa-list-check me-2 text-primary-sipeja"></i>
            Daftar Penugasan Tim ({{ $tasks->total() }} Data)
        </h5>

        <!-- Filter & Search Form -->
        <form action="{{ route('penugasan.index') }}" method="GET" class="d-flex align-items-center gap-2 flex-wrap">
            <div class="input-group input-group-sm" style="min-width: 200px;">
                <input type="text" 
                       name="search" 
                       class="form-control" 
                       placeholder="Cari tugas / jenazah / sopir..." 
                       value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>

            <!-- Filter Status -->
            <select name="status" class="form-select form-select-sm" style="width: 140px;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="proses" {{ request('status') === 'proses' ? 'selected' : '' }}>Sedang Diproses</option>
                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <!-- Filter Petugas (Admin only) -->
            @if(Auth::user()->isAdmin())
                <select name="petugas_id" class="form-select form-select-sm" style="width: 160px;" onchange="this.form.submit()">
                    <option value="">Semua Petugas</option>
                    @foreach($petugasList as $p)
                        <option value="{{ $p->id }}" {{ request('petugas_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>
            @endif

            @if(request('search') || request('status') || request('petugas_id'))
                <a href="{{ route('penugasan.index') }}" class="btn btn-sm btn-light text-muted" title="Reset filter">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted text-uppercase">
                <tr>
                    <th class="ps-3">Judul Tugas</th>
                    <th>Jenazah Terkait</th>
                    <th>Tim & Petugas</th>
                    <th>Sopir Ambulans</th>
                    <th>Lokasi</th>
                    <th>Status Pekerjaan</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($tasks as $task)
                    <tr>
                        <td class="ps-3">
                            <a href="{{ route('penugasan.show', $task) }}" class="fw-bold text-dark text-decoration-none">
                                {{ $task->judul_tugas }}
                            </a>
                            <div class="text-muted" style="font-size: 0.75rem;">
                                <i class="fa-regular fa-clock me-1"></i> {{ $task->tanggal_penugasan->format('d M Y, H:i') }} WIB
                            </div>
                        </td>
                        <td>
                            @if($task->laporanKabarDuka)
                                <a href="{{ route('laporan-kabar-duka.show', $task->laporanKabarDuka) }}" class="fw-semibold text-dark-sipeja text-decoration-none">
                                    {{ $task->laporanKabarDuka->nama_jenazah }}
                                </a>
                                <div class="text-muted" style="font-size: 0.72rem;">
                                    {{ $task->laporanKabarDuka->kode_laporan }} (RW {{ $task->laporanKabarDuka->rw }})
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-medium text-dark">{{ $task->tim_nama }}</div>
                            <small class="text-muted"><i class="fa-solid fa-user-shield me-1 text-primary-sipeja"></i>{{ $task->petugas->name }}</small>
                        </td>
                        <td>
                            @if($task->nama_sopir)
                                <span class="badge bg-light text-dark border">
                                    <i class="fa-solid fa-truck-medical text-primary-sipeja me-1"></i> {{ $task->nama_sopir }}
                                </span>
                            @else
                                <span class="text-muted small">Tanpa Sopir</span>
                            @endif
                        </td>
                        <td>
                            <div class="text-truncate" style="max-width: 160px;" title="{{ $task->lokasi }}">
                                {{ $task->lokasi }}
                            </div>
                        </td>
                        <td>
                            @if($task->status === 'proses')
                                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2 py-1">
                                    <i class="fa-solid fa-spinner fa-spin me-1"></i> Sedang Diproses
                                </span>
                            @elseif($task->status === 'selesai')
                                <span class="badge bg-success-subtle text-success-emphasis rounded-pill px-2 py-1">
                                    <i class="fa-solid fa-check me-1"></i> Selesai
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-1">
                                    Menunggu
                                </span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('penugasan.show', $task) }}" class="btn btn-sm btn-outline-secondary py-1 px-2 rounded-2" title="Detail & Update Status">
                                    <i class="fa-regular fa-eye"></i> Detail
                                </a>

                                @if(Auth::user()->isAdmin())
                                    <form action="{{ route('penugasan.destroy', $task) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus penugasan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2 rounded-2" title="Hapus Penugasan">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fa-solid fa-inbox fs-3 d-block mb-2"></i>
                            Tidak ada data penugasan tim yang sesuai dengan pencarian atau filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($tasks->hasPages())
        <div class="p-3 border-top">
            {{ $tasks->links() }}
        </div>
    @endif
</div>
@endsection
