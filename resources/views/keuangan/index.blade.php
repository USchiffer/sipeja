@extends('layouts.app')

@section('title', 'Keuangan & Iuran Warga')

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <h1 class="page-title">Keuangan & Iuran Warga</h1>
        <p class="page-subtitle">
            Pengelolaan kas operasional rukun kematian, donasi kepedulian, dan iuran bulanan kepala keluarga.
            @if($isKetuaRw)
                <span class="badge bg-success-subtle text-success border border-success-subtle ms-1">
                    <i class="fa-solid fa-filter me-1"></i> Terfilter Wilayah RW {{ $user->rw }} (Hak Akses Read-Only)
                </span>
            @endif
        </p>
    </div>
    @if(Auth::user()->hasRole(['admin', 'bendahara']))
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-outline-success shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKK">
                <i class="fa-solid fa-user-plus me-1"></i> + Kepala Keluarga
            </button>
            <button type="button" class="btn btn-outline-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalBayarIuran">
                <i class="fa-solid fa-receipt me-1"></i> + Catat Iuran
            </button>
            <button type="button" class="btn btn-primary-sipeja shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTransaksiKas">
                <i class="fa-solid fa-money-bill-transfer me-1"></i> + Catat Kas
            </button>
        </div>
    @endif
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
                <strong>Perhatian:</strong>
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

{{-- KARTU RINGKASAN KEUANGAN (SIMPLIFIED) --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-value {{ $saldoKas >= 0 ? 'text-success' : 'text-danger' }}">
                Rp {{ number_format($saldoKas, 0, ',', '.') }}
            </div>
            <div class="stat-label">{{ $isKetuaRw ? 'Saldo Kas RW ' . $user->rw : 'Total Saldo Kas' }}</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-value text-success">
                Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
            </div>
            <div class="stat-label">Total Pemasukan</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-value text-danger">
                Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
            </div>
            <div class="stat-label">Total Pengeluaran</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-value">
                {{ number_format($totalKkAktif) }} <span class="fs-6 text-muted fw-normal">/ {{ number_format($totalKkCount) }} KK</span>
            </div>
            <div class="stat-label">Kepala Keluarga Aktif</div>
        </div>
    </div>
</div>

{{-- TAB NAVIGASI MODUL KEUANGAN --}}
<div class="sipeja-card mb-4">
    <div class="sipeja-card-header p-2 bg-light border-bottom">
        <ul class="nav nav-pills" id="keuanganTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'transaksi' ? 'active' : '' }} fw-semibold px-3 py-2" 
                        id="tab-transaksi-btn" 
                        data-bs-toggle="pill" 
                        data-bs-target="#tab-transaksi" 
                        type="button" 
                        role="tab">
                    <i class="fa-solid fa-money-bill-transfer me-2"></i> C. Pemasukan & Pengeluaran
                    <span class="badge bg-secondary-subtle text-secondary rounded-pill ms-1">{{ $transactions->total() }}</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'iuran' ? 'active' : '' }} fw-semibold px-3 py-2" 
                        id="tab-iuran-btn" 
                        data-bs-toggle="pill" 
                        data-bs-target="#tab-iuran" 
                        type="button" 
                        role="tab">
                    <i class="fa-solid fa-receipt me-2"></i> B. Iuran Warga
                    <span class="badge bg-secondary-subtle text-secondary rounded-pill ms-1">{{ $daftarIuran->total() }}</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeTab === 'kk' ? 'active' : '' }} fw-semibold px-3 py-2" 
                        id="tab-kk-btn" 
                        data-bs-toggle="pill" 
                        data-bs-target="#tab-kk" 
                        type="button" 
                        role="tab">
                    <i class="fa-solid fa-users me-2"></i> A. Data Kepala Keluarga
                    <span class="badge bg-secondary-subtle text-secondary rounded-pill ms-1">{{ $daftarKK->total() }}</span>
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content p-3" id="keuanganTabContent">

        {{-- TAB 1: PEMASUKAN & PENGELUARAN --}}
        <div class="tab-pane fade {{ $activeTab === 'transaksi' ? 'show active' : '' }}" id="tab-transaksi" role="tabpanel">
            
            {{-- Filter Transaksi --}}
            <form method="GET" action="{{ route('keuangan') }}" class="row g-2 mb-3 align-items-center">
                <input type="hidden" name="tab" value="transaksi">
                <div class="col-md-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white text-muted border-end-0"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input type="text" name="search_transaksi" class="form-control border-start-0" placeholder="Cari keterangan / kode..." value="{{ request('search_transaksi') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="jenis" class="form-select form-select-sm">
                        <option value="">Semua Jenis</option>
                        <option value="pemasukan" {{ request('jenis') == 'pemasukan' ? 'selected' : '' }}>Pemasukan (+)</option>
                        <option value="pengeluaran" {{ request('jenis') == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran (-)</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="kategori" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        <optgroup label="Pemasukan">
                            @foreach($kategoriPemasukan as $kat)
                                <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Pengeluaran">
                            @foreach($kategoriPengeluaran as $kat)
                                <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>
                @if(!$isKetuaRw)
                    <div class="col-md-2">
                        <select name="rw" class="form-select form-select-sm">
                            <option value="">Semua Wilayah</option>
                            @foreach($daftarRw as $rwItem)
                                <option value="{{ $rwItem }}" {{ request('rw') == $rwItem ? 'selected' : '' }}>RW {{ $rwItem }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-outline-success w-100">
                        <i class="fa-solid fa-filter me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search_transaksi', 'jenis', 'kategori', 'rw']))
                        <a href="{{ route('keuangan', ['tab' => 'transaksi']) }}" class="btn btn-sm btn-outline-secondary" title="Reset filter">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    @endif
                </div>
            </form>

            {{-- Tabel Transaksi Kas --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted text-uppercase">
                        <tr>
                            <th class="ps-3" style="width: 110px;">Tanggal</th>
                            <th style="width: 140px;">Kode</th>
                            <th>Keterangan / Pos Transaksi</th>
                            <th>Kategori</th>
                            <th>Wilayah</th>
                            <th class="text-end" style="width: 160px;">Nominal</th>
                            <th>Pencatat</th>
                            @if(Auth::user()->hasRole(['admin', 'bendahara']))
                                <th class="text-end pe-3" style="width: 100px;">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($transactions as $t)
                            <tr>
                                <td class="ps-3 font-monospace text-secondary">
                                    {{ $t->tanggal->format('d/m/Y') }}
                                </td>
                                <td class="font-monospace text-muted small">
                                    {{ $t->kode_transaksi }}
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $t->deskripsi }}</div>
                                    @if($t->kepalaKeluarga)
                                        <small class="text-muted"><i class="fa-solid fa-user me-1"></i> KK: {{ $t->kepalaKeluarga->nama_lengkap }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $t->kategori }}</span>
                                </td>
                                <td>
                                    @if($t->rw)
                                        <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">RW {{ $t->rw }}</span>
                                    @else
                                        <span class="text-muted small">Umum / Pusat</span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold {{ $t->jenis === 'pemasukan' ? 'text-success' : 'text-danger' }}">
                                    {{ $t->jenis === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($t->nominal, 0, ',', '.') }}
                                </td>
                                <td class="text-muted">
                                    {{ $t->user->name ?? 'Admin' }}
                                </td>
                                @if(Auth::user()->hasRole(['admin', 'bendahara']))
                                    <td class="text-end pe-3">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('keuangan.transaksi.edit', $t) }}" class="btn btn-outline-secondary" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-secondary text-danger" title="Hapus"
                                                    onclick="confirmDeleteTransaksi('{{ $t->id }}', '{{ addslashes($t->kode_transaksi) }}')">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                        <form id="delete-transaksi-{{ $t->id }}" action="{{ route('keuangan.transaksi.destroy', $t) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ Auth::user()->hasRole(['admin', 'bendahara']) ? 8 : 7 }}" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-receipt fs-2 mb-2 d-block text-secondary"></i>
                                    Belum ada data transaksi kas yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($transactions->hasPages())
                <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">
                        Menampilkan {{ $transactions->firstItem() }} - {{ $transactions->lastItem() }} dari {{ $transactions->total() }} transaksi
                    </small>
                    <div>
                        {{ $transactions->links() }}
                    </div>
                </div>
            @endif
        </div>

        {{-- TAB 2: IURAN WARGA --}}
        <div class="tab-pane fade {{ $activeTab === 'iuran' ? 'show active' : '' }}" id="tab-iuran" role="tabpanel">
            
            {{-- Filter Iuran --}}
            <form method="GET" action="{{ route('keuangan') }}" class="row g-2 mb-3 align-items-center">
                <input type="hidden" name="tab" value="iuran">
                <div class="col-md-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white text-muted border-end-0"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input type="text" name="search_iuran" class="form-control border-start-0" placeholder="Cari nama KK / nomor KK..." value="{{ request('search_iuran') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="bulan" class="form-select form-select-sm">
                        <option value="">Semua Bulan</option>
                        @php
                            $namaBulanList = [
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                            ];
                        @endphp
                        @foreach($namaBulanList as $num => $nama)
                            <option value="{{ $num }}" {{ request('bulan') == $num ? 'selected' : '' }}>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="tahun" class="form-select form-select-sm">
                        <option value="">Semua Tahun</option>
                        @for($th = now()->year + 1; $th >= 2024; $th--)
                            <option value="{{ $th }}" {{ request('tahun') == $th ? 'selected' : '' }}>{{ $th }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status_iuran" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="lunas" {{ request('status_iuran') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="belum_lunas" {{ request('status_iuran') == 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-outline-success w-100">
                        <i class="fa-solid fa-filter me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search_iuran', 'bulan', 'tahun', 'status_iuran']))
                        <a href="{{ route('keuangan', ['tab' => 'iuran']) }}" class="btn btn-sm btn-outline-secondary" title="Reset filter">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    @endif
                </div>
            </form>

            {{-- Tabel Iuran Warga --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted text-uppercase">
                        <tr>
                            <th class="ps-3" style="width: 140px;">Kode Iuran</th>
                            <th>Nama Kepala Keluarga</th>
                            <th>Wilayah</th>
                            <th>Periode</th>
                            <th>Tanggal Transaksi</th>
                            <th class="text-end" style="width: 140px;">Nominal</th>
                            <th>Status</th>
                            <th>Penerima</th>
                            @if(Auth::user()->hasRole(['admin', 'bendahara']))
                                <th class="text-end pe-3" style="width: 100px;">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($daftarIuran as $iuran)
                            <tr>
                                <td class="ps-3 font-monospace text-secondary">
                                    {{ $iuran->kode_pembayaran }}
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $iuran->kepalaKeluarga->nama_lengkap ?? '-' }}</div>
                                    <small class="text-muted font-monospace">{{ $iuran->kepalaKeluarga->no_kk ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        RW {{ $iuran->kepalaKeluarga->rw ?? '-' }} 
                                        {{ $iuran->kepalaKeluarga->rt ? '/ RT ' . $iuran->kepalaKeluarga->rt : '' }}
                                    </span>
                                </td>
                                <td class="fw-semibold text-primary-sipeja">
                                    {{ $iuran->periode_label }}
                                </td>
                                <td class="text-muted">
                                    {{ $iuran->tanggal_bayar ? $iuran->tanggal_bayar->format('d/m/Y') : '-' }}
                                </td>
                                <td class="text-end fw-bold text-dark">
                                    Rp {{ number_format($iuran->nominal, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($iuran->status === 'lunas')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-1">
                                            <i class="fa-solid fa-circle-check"></i> Lunas
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle d-inline-flex align-items-center gap-1">
                                            <i class="fa-solid fa-clock"></i> Belum Lunas
                                        </span>
                                    @endif
                                </td>
                                <td class="text-muted">
                                    {{ $iuran->user->name ?? 'Bendahara' }}
                                </td>
                                @if(Auth::user()->hasRole(['admin', 'bendahara']))
                                    <td class="text-end pe-3">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('keuangan.iuran.edit', $iuran) }}" class="btn btn-outline-secondary" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-secondary text-danger" title="Hapus"
                                                    onclick="confirmDeleteIuran('{{ $iuran->id }}', '{{ addslashes($iuran->kode_pembayaran) }}')">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                        <form id="delete-iuran-{{ $iuran->id }}" action="{{ route('keuangan.iuran.destroy', $iuran) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ Auth::user()->hasRole(['admin', 'bendahara']) ? 9 : 8 }}" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-receipt fs-2 mb-2 d-block text-secondary"></i>
                                    Belum ada catatan iuran bulanan yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($daftarIuran->hasPages())
                <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">
                        Menampilkan {{ $daftarIuran->firstItem() }} - {{ $daftarIuran->lastItem() }} dari {{ $daftarIuran->total() }} pembayaran
                    </small>
                    <div>
                        {{ $daftarIuran->links() }}
                    </div>
                </div>
            @endif
        </div>

        {{-- TAB 3: DATA KEPALA KELUARGA --}}
        <div class="tab-pane fade {{ $activeTab === 'kk' ? 'show active' : '' }}" id="tab-kk" role="tabpanel">
            
            {{-- Filter KK --}}
            <form method="GET" action="{{ route('keuangan') }}" class="row g-2 mb-3 align-items-center">
                <input type="hidden" name="tab" value="kk">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white text-muted border-end-0"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input type="text" name="search_kk" class="form-control border-start-0" placeholder="Cari nama KK, no. KK, alamat..." value="{{ request('search_kk') }}">
                    </div>
                </div>
                @if(!$isKetuaRw)
                    <div class="col-md-3">
                        <select name="rw" class="form-select form-select-sm">
                            <option value="">Semua Wilayah RW</option>
                            @foreach($daftarRw as $rwItem)
                                <option value="{{ $rwItem }}" {{ request('rw') == $rwItem ? 'selected' : '' }}>RW {{ $rwItem }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="col-md-2">
                    <select name="status_keaktifan" class="form-select form-select-sm">
                        <option value="">Semua Keaktifan</option>
                        <option value="aktif" {{ request('status_keaktifan') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="tidak_aktif" {{ request('status_keaktifan') == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-outline-success w-100">
                        <i class="fa-solid fa-filter me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search_kk', 'rw', 'status_keaktifan']))
                        <a href="{{ route('keuangan', ['tab' => 'kk']) }}" class="btn btn-sm btn-outline-secondary" title="Reset filter">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    @endif
                </div>
            </form>

            {{-- Tabel Kepala Keluarga --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted text-uppercase">
                        <tr>
                            <th class="ps-3" style="width: 140px;">No. KK</th>
                            <th>Nama Kepala Keluarga</th>
                            <th>Alamat Domisili</th>
                            <th>Wilayah</th>
                            <th>Nomor Telepon</th>
                            <th>Status Keaktifan</th>
                            <th class="text-end">Iuran Bulanan</th>
                            @if(Auth::user()->hasRole(['admin', 'bendahara']))
                                <th class="text-end pe-3" style="width: 100px;">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($daftarKK as $kk)
                            <tr>
                                <td class="ps-3 font-monospace text-secondary">
                                    {{ $kk->no_kk ?: '-' }}
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $kk->nama_lengkap }}</div>
                                </td>
                                <td class="text-muted">
                                    {{ $kk->alamat }}
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        RW {{ $kk->rw }} {{ $kk->rt ? '/ RT ' . $kk->rt : '' }}
                                    </span>
                                </td>
                                <td class="text-secondary">
                                    {{ $kk->phone ?: '-' }}
                                </td>
                                <td>
                                    @if($kk->status_keaktifan === 'aktif')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end fw-semibold text-dark">
                                    Rp {{ number_format($kk->nominal_iuran_bulanan, 0, ',', '.') }}
                                </td>
                                @if(Auth::user()->hasRole(['admin', 'bendahara']))
                                    <td class="text-end pe-3">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('keuangan.kk.edit', $kk) }}" class="btn btn-outline-secondary" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-secondary text-danger" title="Hapus"
                                                    onclick="confirmDeleteKK('{{ $kk->id }}', '{{ addslashes($kk->nama_lengkap) }}')">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                        <form id="delete-kk-{{ $kk->id }}" action="{{ route('keuangan.kk.destroy', $kk) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ Auth::user()->hasRole(['admin', 'bendahara']) ? 8 : 7 }}" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-users fs-2 mb-2 d-block text-secondary"></i>
                                    Belum ada data Kepala Keluarga yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($daftarKK->hasPages())
                <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">
                        Menampilkan {{ $daftarKK->firstItem() }} - {{ $daftarKK->lastItem() }} dari {{ $daftarKK->total() }} Kepala Keluarga
                    </small>
                    <div>
                        {{ $daftarKK->links() }}
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>

@if(Auth::user()->hasRole(['admin', 'bendahara']))
    {{-- MODAL 1: CATAT TRANSAKSI KAS --}}
    <div class="modal fade" id="modalTransaksiKas" tabindex="-1" aria-labelledby="modalTransaksiKasLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('keuangan.transaksi.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalTransaksiKasLabel">
                        <i class="fa-solid fa-money-bill-transfer text-primary-sipeja me-2"></i> Catat Transaksi Kas Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Jenis Transaksi <span class="text-danger">*</span></label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="jenis" id="modalJenisPemasukan" value="pemasukan" checked onchange="toggleKategoriDropdown('pemasukan')">
                            <label class="btn btn-outline-success" for="modalJenisPemasukan">
                                <i class="fa-solid fa-arrow-down-long me-1"></i> Pemasukan Kas
                            </label>

                            <input type="radio" class="btn-check" name="jenis" id="modalJenisPengeluaran" value="pengeluaran" onchange="toggleKategoriDropdown('pengeluaran')">
                            <label class="btn btn-outline-danger" for="modalJenisPengeluaran">
                                <i class="fa-solid fa-arrow-up-long me-1"></i> Pengeluaran Kas
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="modalKategori" class="form-label fw-semibold small">Kategori Pos Anggaran <span class="text-danger">*</span></label>
                        <select name="kategori" id="modalKategori" class="form-select" required>
                            <optgroup id="groupPemasukan" label="Pos Pemasukan">
                                @foreach($kategoriPemasukan as $kat)
                                    <option value="{{ $kat }}">{{ $kat }}</option>
                                @endforeach
                            </optgroup>
                            <optgroup id="groupPengeluaran" label="Pos Pengeluaran" style="display: none;">
                                @foreach($kategoriPengeluaran as $kat)
                                    <option value="{{ $kat }}">{{ $kat }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-7">
                            <label for="modalNominal" class="form-label fw-semibold small">Nominal (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="nominal" id="modalNominal" class="form-control" min="1" step="any" placeholder="Contoh: 100000" required>
                        </div>
                        <div class="col-md-5">
                            <label for="modalRw" class="form-label fw-semibold small">Wilayah RW Terkait</label>
                            <select name="rw" id="modalRw" class="form-select">
                                <option value="">Pusat / Umum</option>
                                @foreach($daftarRw as $rwItem)
                                    <option value="{{ $rwItem }}">RW {{ $rwItem }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="modalTanggal" class="form-label fw-semibold small">Tanggal Transaksi <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" id="modalTanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="modalDeskripsi" class="form-label fw-semibold small">Keterangan Transaksi <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" id="modalDeskripsi" class="form-control" rows="2" placeholder="Contoh: Infaq duka keluarga Almh. Siti / BBM ambulans" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-sipeja">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 2: CATAT PEMBAYARAN IURAN --}}
    <div class="modal fade" id="modalBayarIuran" tabindex="-1" aria-labelledby="modalBayarIuranLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('keuangan.iuran.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalBayarIuranLabel">
                        <i class="fa-solid fa-receipt text-primary-sipeja me-2"></i> Catat Pembayaran Iuran Warga
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="modalIuranKK" class="form-label fw-semibold small">Pilih Kepala Keluarga <span class="text-danger">*</span></label>
                        <select name="kepala_keluarga_id" id="modalIuranKK" class="form-select" required onchange="updateDefaultNominal(this)">
                            <option value="">-- Pilih Kepala Keluarga --</option>
                            @foreach($allKkOptions as $kkItem)
                                <option value="{{ $kkItem->id }}" data-nominal="{{ (int) $kkItem->nominal_iuran_bulanan }}">
                                    {{ $kkItem->nama_lengkap }} (RW {{ $kkItem->rw }}{{ $kkItem->rt ? ' / RT ' . $kkItem->rt : '' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="modalIuranBulan" class="form-label fw-semibold small">Bulan Iuran <span class="text-danger">*</span></label>
                            <select name="bulan" id="modalIuranBulan" class="form-select" required>
                                @foreach($namaBulanList as $num => $nama)
                                    <option value="{{ $num }}" {{ now()->month == $num ? 'selected' : '' }}>{{ $nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="modalIuranTahun" class="form-label fw-semibold small">Tahun Iuran <span class="text-danger">*</span></label>
                            <input type="number" name="tahun" id="modalIuranTahun" class="form-control" value="{{ now()->year }}" min="2020" max="2099" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="modalIuranNominal" class="form-label fw-semibold small">Nominal (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="nominal" id="modalIuranNominal" class="form-control" value="20000" min="1" step="any" required>
                            <div class="form-text small">Nominal awal Rp20.000 / KK</div>
                        </div>
                        <div class="col-md-6">
                            <label for="modalIuranStatus" class="form-label fw-semibold small">Status Pembayaran <span class="text-danger">*</span></label>
                            <select name="status" id="modalIuranStatus" class="form-select" required>
                                <option value="lunas" selected>Lunas</option>
                                <option value="belum_lunas">Belum Lunas</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="modalIuranTanggal" class="form-label fw-semibold small">Tanggal Transaksi Pembayaran <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_bayar" id="modalIuranTanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="modalIuranCatatan" class="form-label fw-semibold small">Catatan Tambahan</label>
                        <input type="text" name="catatan" id="modalIuranCatatan" class="form-control" placeholder="Contoh: Pembayaran tunai via koordinator RT">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-sipeja">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 3: TAMBAH KEPALA KELUARGA --}}
    <div class="modal fade" id="modalTambahKK" tabindex="-1" aria-labelledby="modalTambahKKLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('keuangan.kk.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalTambahKKLabel">
                        <i class="fa-solid fa-user-plus text-primary-sipeja me-2"></i> Tambah Data Kepala Keluarga
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="modalKKNama" class="form-label fw-semibold small">Nama Kepala Keluarga <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lengkap" id="modalKKNama" class="form-control" placeholder="Contoh: Bpk. Suparman" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="modalKKNomor" class="form-label fw-semibold small">Nomor KK</label>
                            <input type="text" name="no_kk" id="modalKKNomor" class="form-control" placeholder="16 digit No. KK">
                        </div>
                        <div class="col-md-6">
                            <label for="modalKKPhone" class="form-label fw-semibold small">Nomor Telepon / WA</label>
                            <input type="text" name="phone" id="modalKKPhone" class="form-control" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="modalKKAlamat" class="form-label fw-semibold small">Alamat Tempat Tinggal <span class="text-danger">*</span></label>
                        <input type="text" name="alamat" id="modalKKAlamat" class="form-control" placeholder="Contoh: Jl. Melati No. 12" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="modalKKRw" class="form-label fw-semibold small">Wilayah RW <span class="text-danger">*</span></label>
                            <input type="text" name="rw" id="modalKKRw" class="form-control" placeholder="Contoh: 03" required>
                        </div>
                        <div class="col-md-6">
                            <label for="modalKKRt" class="form-label fw-semibold small">Wilayah RT</label>
                            <input type="text" name="rt" id="modalKKRt" class="form-control" placeholder="Contoh: 02">
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="modalKKStatus" class="form-label fw-semibold small">Status Keaktifan <span class="text-danger">*</span></label>
                            <select name="status_keaktifan" id="modalKKStatus" class="form-select" required>
                                <option value="aktif" selected>Aktif</option>
                                <option value="tidak_aktif">Tidak Aktif</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="modalKKNominal" class="form-label fw-semibold small">Nominal Iuran Bulanan (Rp)</label>
                            <input type="number" name="nominal_iuran_bulanan" id="modalKKNominal" class="form-control" value="20000" min="1">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-sipeja">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Kepala Keluarga
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif

@push('scripts')
<script>
    function toggleKategoriDropdown(jenis) {
        const groupIn = document.getElementById('groupPemasukan');
        const groupOut = document.getElementById('groupPengeluaran');
        const select = document.getElementById('modalKategori');

        if (jenis === 'pemasukan') {
            groupIn.style.display = '';
            groupOut.style.display = 'none';
            select.value = groupIn.querySelector('option').value;
        } else {
            groupIn.style.display = 'none';
            groupOut.style.display = '';
            select.value = groupOut.querySelector('option').value;
        }
    }

    function updateDefaultNominal(selectEl) {
        const selected = selectEl.options[selectEl.selectedIndex];
        const nominal = selected.getAttribute('data-nominal');
        if (nominal) {
            document.getElementById('modalIuranNominal').value = nominal;
        }
    }

    function confirmDeleteTransaksi(id, code) {
        if (confirm(`Apakah Anda yakin ingin menghapus transaksi "${code}"?`)) {
            document.getElementById(`delete-transaksi-${id}`).submit();
        }
    }

    function confirmDeleteIuran(id, code) {
        if (confirm(`Apakah Anda yakin ingin menghapus catatan iuran "${code}"?`)) {
            document.getElementById(`delete-iuran-${id}`).submit();
        }
    }

    function confirmDeleteKK(id, name) {
        if (confirm(`Apakah Anda yakin ingin menghapus data Kepala Keluarga "${name}"? Seluruh riwayat pembayaran iuran terkait juga akan terhapus.`)) {
            document.getElementById(`delete-kk-${id}`).submit();
        }
    }
</script>
@endpush
@endsection
