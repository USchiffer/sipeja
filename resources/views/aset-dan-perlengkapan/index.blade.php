@extends('layouts.app')

@section('title', 'Aset & Perlengkapan Jenazah')

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <h1 class="page-title">Aset & Perlengkapan Jenazah</h1>
        <p class="page-subtitle">Kelola inventaris aset operasional serta kontrol stok perlengkapan pemulasaraan fardhu kifayah.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('stok.riwayat') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="fa-solid fa-clock-rotate-left me-1"></i> Riwayat Transaksi
        </a>
        <a href="{{ route('perlengkapan.create') }}" class="btn btn-outline-success shadow-sm">
            <i class="fa-solid fa-box-open me-1"></i> + Perlengkapan
        </a>
        <a href="{{ route('aset.create') }}" class="btn btn-primary-sipeja shadow-sm">
            <i class="fa-solid fa-plus me-1"></i> + Aset Tetap
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="fa-solid fa-triangle-exclamation me-2 fs-5"></i>
            <div>
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-1 small">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- C. PERINGATAN STOK MENIPIS / DI BAWAH MINIMUM --}}
@if($lowStockItems->count() > 0)
    <div class="alert alert-warning border-0 shadow-sm p-3 mb-4 rounded-3 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; min-width: 44px;">
                <i class="fa-solid fa-bell fs-5"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-1 text-dark">
                    Peringatan: Terdapat {{ $lowStockItems->count() }} Item Perlengkapan Mencapai atau di Bawah Batas Minimum!
                </h6>
                <div class="small text-secondary">
                    Item kritis: 
                    @foreach($lowStockItems as $item)
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle me-1">
                            {{ $item->nama_barang }} (Sisa: {{ $item->stok }} {{ $item->satuan }} / Min: {{ $item->minimum_stok }})
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
        <a href="#tab-perlengkapan" class="btn btn-warning btn-sm text-dark fw-semibold px-3 text-nowrap" onclick="switchTab('perlengkapan')">
            <i class="fa-solid fa-boxes-packing me-1"></i> Lihat & Restok
        </a>
    </div>
@endif

{{-- RINGKASAN STATISTIK (SIMPLIFIED) --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-value">{{ number_format($stats['total_aset_unit']) }}</div>
            <div class="stat-label">Unit Aset Tetap ({{ $stats['total_aset_jenis'] }} jenis)</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-value text-success">{{ number_format($stats['total_perlengkapan_jenis']) }}</div>
            <div class="stat-label">Jenis Perlengkapan</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-value">{{ number_format($stats['total_perlengkapan_unit']) }}</div>
            <div class="stat-label">Total Stok Tersedia</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-value {{ $stats['total_low_stock'] > 0 ? 'text-danger' : 'text-success' }}">
                {{ number_format($stats['total_low_stock']) }}
            </div>
            <div class="stat-label">Peringatan Menipis</div>
        </div>
    </div>
</div>

{{-- NAVIGASI TAB UTAMA --}}
<div class="sipeja-card mb-4">
    <div class="sipeja-card-header p-2 bg-light border-bottom">
        <ul class="nav nav-pills" id="asetTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'perlengkapan' ? 'active' : '' }} fw-semibold px-3 py-2" 
                        id="tab-perlengkapan-btn" 
                        data-bs-toggle="pill" 
                        data-bs-target="#tab-perlengkapan" 
                        type="button" 
                        role="tab">
                    <i class="fa-solid fa-box-open me-2"></i> B. Perlengkapan Habis Pakai
                    @if($stats['total_low_stock'] > 0)
                        <span class="badge bg-danger rounded-pill ms-1">{{ $stats['total_low_stock'] }}</span>
                    @endif
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'aset' ? 'active' : '' }} fw-semibold px-3 py-2" 
                        id="tab-aset-btn" 
                        data-bs-toggle="pill" 
                        data-bs-target="#tab-aset" 
                        type="button" 
                        role="tab">
                    <i class="fa-solid fa-truck-medical me-2"></i> A. Aset Tetap & Peralatan
                    <span class="badge bg-secondary-subtle text-secondary rounded-pill ms-1">{{ $stats['total_aset_jenis'] }}</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'transaksi' ? 'active' : '' }} fw-semibold px-3 py-2" 
                        id="tab-transaksi-btn" 
                        data-bs-toggle="pill" 
                        data-bs-target="#tab-transaksi" 
                        type="button" 
                        role="tab">
                    <i class="fa-solid fa-clock-rotate-left me-2"></i> Log Transaksi Terakhir
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content p-3" id="asetTabContent">

        {{-- TAB B: DATA PERLENGKAPAN --}}
        <div class="tab-pane fade {{ $activeTab === 'perlengkapan' ? 'show active' : '' }}" id="tab-perlengkapan" role="tabpanel">
            
            {{-- Filter Perlengkapan --}}
            <form method="GET" action="{{ route('aset-dan-perlengkapan') }}" class="row g-2 mb-3">
                <input type="hidden" name="tab" value="perlengkapan">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white text-muted border-end-0"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama perlengkapan atau kode..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriPerlengkapanList as $kat)
                            <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="stok_status" class="form-select">
                        <option value="">Semua Stok</option>
                        <option value="low" {{ request('stok_status') == 'low' ? 'selected' : '' }}>Hampir Habis (Kritis)</option>
                        <option value="aman" {{ request('stok_status') == 'aman' ? 'selected' : '' }}>Stok Aman</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-success w-100">
                        <i class="fa-solid fa-filter me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'kategori', 'stok_status']))
                        <a href="{{ route('aset-dan-perlengkapan', ['tab' => 'perlengkapan']) }}" class="btn btn-outline-secondary" title="Reset filter">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    @endif
                </div>
            </form>

            {{-- Tabel Perlengkapan --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted text-uppercase">
                        <tr>
                            <th class="ps-3" style="width: 130px;">Kode</th>
                            <th>Nama Perlengkapan</th>
                            <th>Kategori</th>
                            <th class="text-center" style="width: 140px;">Sisa Stok</th>
                            <th class="text-center" style="width: 120px;">Batas Min.</th>
                            <th>Status Stok</th>
                            <th class="text-end pe-3" style="width: 220px;">Aksi & Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($daftarPerlengkapan as $item)
                            @php
                                $isLow = $item->stok <= $item->minimum_stok;
                            @endphp
                            <tr class="{{ $isLow ? 'table-warning-subtle' : '' }}">
                                <td class="ps-3 font-monospace fw-medium text-secondary">
                                    {{ $item->kode_aset }}
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $item->nama_barang }}</div>
                                    @if($item->keterangan)
                                        <small class="text-muted d-block text-truncate" style="max-width: 320px;">{{ $item->keterangan }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $item->kategori }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="fs-6 fw-bold {{ $isLow ? 'text-danger' : 'text-dark' }}">
                                        {{ $item->stok }}
                                    </span>
                                    <span class="text-muted small">{{ $item->satuan }}</span>
                                </td>
                                <td class="text-center text-muted">
                                    {{ $item->minimum_stok }} {{ $item->satuan }}
                                </td>
                                <td>
                                    @if($isLow)
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle d-inline-flex align-items-center gap-1">
                                            <i class="fa-solid fa-triangle-exclamation"></i> Menipis (<= Min)
                                        </span>
                                    @else
                                        <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle d-inline-flex align-items-center gap-1">
                                            <i class="fa-solid fa-check"></i> Aman
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group btn-group-sm" role="group">
                                        {{-- Tombol Transaksi Masuk --}}
                                        <button type="button" 
                                                class="btn btn-outline-success" 
                                                title="Catat Barang Masuk"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalTransaksi"
                                                data-id="{{ $item->id }}"
                                                data-nama="{{ $item->nama_barang }}"
                                                data-satuan="{{ $item->satuan }}"
                                                data-stok="{{ $item->stok }}"
                                                data-jenis="masuk">
                                            <i class="fa-solid fa-arrow-down me-1"></i> Masuk
                                        </button>
                                        {{-- Tombol Transaksi Keluar --}}
                                        <button type="button" 
                                                class="btn btn-outline-danger" 
                                                title="Catat Barang Keluar"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalTransaksi"
                                                data-id="{{ $item->id }}"
                                                data-nama="{{ $item->nama_barang }}"
                                                data-satuan="{{ $item->satuan }}"
                                                data-stok="{{ $item->stok }}"
                                                data-jenis="keluar">
                                            <i class="fa-solid fa-arrow-up me-1"></i> Keluar
                                        </button>
                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('perlengkapan.edit', $item) }}" class="btn btn-outline-secondary" title="Edit Perlengkapan">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        {{-- Tombol Hapus --}}
                                        <button type="button" class="btn btn-outline-secondary text-danger" title="Hapus"
                                                onclick="confirmDeletePerlengkapan('{{ $item->id }}', '{{ addslashes($item->nama_barang) }}')">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                    <form id="delete-perlengkapan-{{ $item->id }}" action="{{ route('perlengkapan.destroy', $item) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-box-open fs-2 mb-2 d-block text-secondary"></i>
                                    Belum ada data perlengkapan yang sesuai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($daftarPerlengkapan->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $daftarPerlengkapan->links() }}
                </div>
            @endif
        </div>

        {{-- TAB A: DATA ASET TETAP --}}
        <div class="tab-pane fade {{ $activeTab === 'aset' ? 'show active' : '' }}" id="tab-aset" role="tabpanel">
            
            {{-- Filter Aset --}}
            <form method="GET" action="{{ route('aset-dan-perlengkapan') }}" class="row g-2 mb-3">
                <input type="hidden" name="tab" value="aset">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white text-muted border-end-0"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama aset, ambulans, keranda..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriAsetList as $kat)
                            <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="kondisi" class="form-select">
                        <option value="">Semua Kondisi</option>
                        <option value="Baik" {{ request('kondisi') == 'Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Siap Pakai" {{ request('kondisi') == 'Siap Pakai' ? 'selected' : '' }}>Siap Pakai</option>
                        <option value="Perlu Perbaikan" {{ request('kondisi') == 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                        <option value="Rusak" {{ request('kondisi') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-success w-100">
                        <i class="fa-solid fa-filter me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'kategori', 'kondisi']))
                        <a href="{{ route('aset-dan-perlengkapan', ['tab' => 'aset']) }}" class="btn btn-outline-secondary" title="Reset filter">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    @endif
                </div>
            </form>

            {{-- Tabel Aset Tetap --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted text-uppercase">
                        <tr>
                            <th class="ps-3" style="width: 130px;">Kode Aset</th>
                            <th>Nama Aset</th>
                            <th>Kategori</th>
                            <th class="text-center" style="width: 120px;">Jumlah</th>
                            <th style="width: 150px;">Kondisi</th>
                            <th>Keterangan</th>
                            <th class="text-end pe-3" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($daftarAset as $aset)
                            <tr>
                                <td class="ps-3 font-monospace fw-medium text-secondary">
                                    {{ $aset->kode_aset }}
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $aset->nama_barang }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $aset->kategori }}</span>
                                </td>
                                <td class="text-center fw-bold">
                                    {{ $aset->stok }} <span class="text-muted fw-normal small">{{ $aset->satuan }}</span>
                                </td>
                                <td>
                                    @php
                                        $kondisiClass = match(strtolower($aset->kondisi)) {
                                            'baik', 'siap pakai', 'siap operasi' => 'bg-success-subtle text-success-emphasis border-success-subtle',
                                            'perlu perbaikan' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                            'rusak' => 'bg-danger-subtle text-danger border-danger-subtle',
                                            default => 'bg-secondary-subtle text-secondary border-secondary-subtle',
                                        };
                                    @endphp
                                    <span class="badge border {{ $kondisiClass }} px-2 py-1">
                                        {{ $aset->kondisi }}
                                    </span>
                                </td>
                                <td class="text-muted">
                                    {{ $aset->keterangan ?: '-' }}
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('aset.edit', $aset) }}" class="btn btn-outline-secondary" title="Edit Aset">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-secondary text-danger" title="Hapus Aset"
                                                onclick="confirmDeleteAset('{{ $aset->id }}', '{{ addslashes($aset->nama_barang) }}')">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                    <form id="delete-aset-{{ $aset->id }}" action="{{ route('aset.destroy', $aset) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-truck-medical fs-2 mb-2 d-block text-secondary"></i>
                                    Belum ada data aset tetap yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($daftarAset->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $daftarAset->links() }}
                </div>
            @endif
        </div>

        {{-- TAB LOG TRANSAKSI TERAKHIR --}}
        <div class="tab-pane fade {{ $activeTab === 'transaksi' ? 'show active' : '' }}" id="tab-transaksi" role="tabpanel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0 text-dark">6 Transaksi Keluar/Masuk Terakhir</h6>
                <a href="{{ route('stok.riwayat') }}" class="btn btn-sm btn-outline-secondary">
                    Lihat Seluruh Riwayat Lengkap <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted text-uppercase">
                        <tr>
                            <th class="ps-3">Tanggal</th>
                            <th>Nama Barang</th>
                            <th>Jenis</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center">Stok Sebelum</th>
                            <th class="text-center">Stok Sesudah</th>
                            <th>Keterangan</th>
                            <th class="pe-3">Dicatat Oleh</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($recentTransactions as $tx)
                            <tr>
                                <td class="ps-3 text-secondary">{{ $tx->tanggal->format('d/m/Y') }}</td>
                                <td class="fw-semibold text-dark">{{ $tx->aset->nama_barang ?? '-' }}</td>
                                <td>
                                    @if($tx->jenis === 'masuk')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            <i class="fa-solid fa-arrow-down me-1"></i> Masuk
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                            <i class="fa-solid fa-arrow-up me-1"></i> Keluar
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center fw-bold {{ $tx->jenis === 'masuk' ? 'text-success' : 'text-danger' }}">
                                    {{ $tx->jenis === 'masuk' ? '+' : '-' }}{{ $tx->jumlah }}
                                </td>
                                <td class="text-center text-muted">{{ $tx->stok_sebelum }}</td>
                                <td class="text-center fw-semibold">{{ $tx->stok_sesudah }}</td>
                                <td class="text-muted">{{ $tx->keterangan ?: '-' }}</td>
                                <td class="pe-3 text-secondary">{{ $tx->user->name ?? 'Admin' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    Belum ada transaksi keluar/masuk barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

{{-- MODAL TRANSAKSI STOK CEPAT (MASUK / KELUAR) --}}
<div class="modal fade" id="modalTransaksi" tabindex="-1" aria-labelledby="modalTransaksiLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formTransaksiStok" method="POST" action="" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTransaksiLabel">
                    <span id="transaksiTitlePrefix">Catat Transaksi</span>: <span id="modalNamaBarang" class="text-primary-sipeja"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="jenis" id="modalJenisTransaksi" value="masuk">

                <div class="alert alert-info py-2 px-3 small mb-3 d-flex align-items-center justify-content-between">
                    <span>Sisa stok saat ini di sistem:</span>
                    <strong class="fs-6" id="modalCurrentStock">0</strong>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Jenis Perubahan <span class="text-danger">*</span></label>
                    <div class="btn-group w-100" role="group">
                        <input type="radio" class="btn-check" name="jenis_toggle" id="toggleMasuk" value="masuk" autocomplete="off" onchange="setJenisTransaksi('masuk')">
                        <label class="btn btn-outline-success" for="toggleMasuk">
                            <i class="fa-solid fa-arrow-down me-1"></i> Barang Masuk (Restok)
                        </label>

                        <input type="radio" class="btn-check" name="jenis_toggle" id="toggleKeluar" value="keluar" autocomplete="off" onchange="setJenisTransaksi('keluar')">
                        <label class="btn btn-outline-danger" for="toggleKeluar">
                            <i class="fa-solid fa-arrow-up me-1"></i> Barang Keluar (Digunakan)
                        </label>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="modalJumlah" class="form-label fw-semibold small">
                        Jumlah <span id="modalSatuanLabel">Unit</span> <span class="text-danger">*</span>
                    </label>
                    <input type="number" name="jumlah" id="modalJumlah" class="form-control" min="1" required placeholder="Masukkan jumlah barang">
                    <div class="form-text small" id="keluarWarningText" style="display: none;">
                        <i class="fa-solid fa-triangle-exclamation text-warning me-1"></i> Pengeluaran tidak boleh melebihi sisa stok yang tersedia.
                    </div>
                </div>

                <div class="mb-3">
                    <label for="modalTanggal" class="form-label fw-semibold small">Tanggal Transaksi <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" id="modalTanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="mb-3">
                    <label for="modalKeterangan" class="form-label fw-semibold small">Keterangan / Catatan</label>
                    <textarea name="keterangan" id="modalKeterangan" class="form-control" rows="2" placeholder="Contoh: Digunakan untuk pemulasaraan jenazah Alm. Bpk. Fulan / Pembelian donasi baru"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary-sipeja" id="modalSubmitBtn">
                    <i class="fa-solid fa-check me-1"></i> Simpan Transaksi
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function switchTab(tabName) {
        const triggerEl = document.querySelector(`#tab-${tabName}-btn`);
        if (triggerEl) {
            bootstrap.Tab.getOrCreateInstance(triggerEl).show();
        }
    }

    function setJenisTransaksi(jenis) {
        document.getElementById('modalJenisTransaksi').value = jenis;
        const submitBtn = document.getElementById('modalSubmitBtn');
        const warningText = document.getElementById('keluarWarningText');
        const modalJumlah = document.getElementById('modalJumlah');
        const currentStock = parseInt(document.getElementById('modalCurrentStock').innerText) || 0;

        if (jenis === 'masuk') {
            document.getElementById('toggleMasuk').checked = true;
            document.getElementById('transaksiTitlePrefix').innerText = 'Catat Barang Masuk';
            submitBtn.className = 'btn btn-success';
            warningText.style.display = 'none';
            modalJumlah.removeAttribute('max');
        } else {
            document.getElementById('toggleKeluar').checked = true;
            document.getElementById('transaksiTitlePrefix').innerText = 'Catat Barang Keluar';
            submitBtn.className = 'btn btn-danger';
            warningText.style.display = 'block';
            modalJumlah.setAttribute('max', currentStock);
        }
    }

    // Modal Transaksi Event Listener
    const modalTransaksi = document.getElementById('modalTransaksi');
    if (modalTransaksi) {
        modalTransaksi.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const itemId = button.getAttribute('data-id');
            const nama = button.getAttribute('data-nama');
            const satuan = button.getAttribute('data-satuan');
            const stok = button.getAttribute('data-stok');
            const jenis = button.getAttribute('data-jenis');

            const form = document.getElementById('formTransaksiStok');
            form.action = "{{ url('/aset-dan-perlengkapan') }}/" + itemId + "/transaksi";

            document.getElementById('modalNamaBarang').innerText = nama;
            document.getElementById('modalCurrentStock').innerText = stok + ' ' + satuan;
            document.getElementById('modalSatuanLabel').innerText = '(' + satuan + ')';
            document.getElementById('modalJumlah').value = '';
            document.getElementById('modalKeterangan').value = '';

            setJenisTransaksi(jenis);
        });
    }

    function confirmDeletePerlengkapan(id, name) {
        if (confirm(`Apakah Anda yakin ingin menghapus data perlengkapan "${name}"? Seluruh riwayat transaksi stok terkait juga akan terhapus.`)) {
            document.getElementById(`delete-perlengkapan-${id}`).submit();
        }
    }

    function confirmDeleteAset(id, name) {
        if (confirm(`Apakah Anda yakin ingin menghapus aset "${name}"?`)) {
            document.getElementById(`delete-aset-${id}`).submit();
        }
    }
</script>
@endpush
@endsection
