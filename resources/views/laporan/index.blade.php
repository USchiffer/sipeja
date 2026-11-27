@extends('layouts.app')

@section('title', 'Laporan & Rekapitulasi SIPEJA')

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <h1 class="page-title">Laporan & Rekapitulasi Data</h1>
        <p class="page-subtitle">
            Laporan terpadu resmi operasional dan keuangan yang bersumber langsung dari database SIPEJA.
            @if($user->isKetuaRw())
                <span class="badge bg-success-subtle text-success border border-success-subtle ms-1">
                    <i class="fa-solid fa-filter me-1"></i> Terfilter Wilayah RW {{ $user->rw }}
                </span>
            @elseif($user->isPetugas())
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1">
                    <i class="fa-solid fa-user-check me-1"></i> Data Penugasan Mandiri
                </span>
            @endif
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        @php
            $printParams = array_merge(request()->all(), ['jenis' => $jenis]);
        @endphp
        <a href="{{ route('laporan.cetak', $printParams) }}" target="_blank" class="btn btn-outline-secondary shadow-sm">
            <i class="fa-solid fa-print me-1"></i> Cetak Laporan
        </a>
        <a href="{{ route('laporan.pdf', $printParams) }}" class="btn btn-primary-sipeja shadow-sm">
            <i class="fa-solid fa-file-pdf me-1"></i> Unduh PDF
        </a>
    </div>
</div>

{{-- TAB PEMILIHAN JENIS LAPORAN --}}
<div class="sipeja-card mb-4">
    <div class="sipeja-card-header p-2 bg-light border-bottom">
        <ul class="nav nav-pills" id="laporanJenisTab">
            @if(in_array('kabar-duka', $allowedJenis))
                <li class="nav-item">
                    <a class="nav-link {{ $jenis === 'kabar-duka' ? 'active' : '' }} fw-semibold px-3 py-2" 
                       href="{{ route('laporan', array_merge(request()->except(['page', 'search']), ['jenis' => 'kabar-duka'])) }}">
                        <i class="fa-solid fa-bullhorn me-1"></i> 1. Laporan Kabar Duka
                    </a>
                </li>
            @endif

            @if(in_array('penugasan', $allowedJenis))
                <li class="nav-item">
                    <a class="nav-link {{ $jenis === 'penugasan' ? 'active' : '' }} fw-semibold px-3 py-2" 
                       href="{{ route('laporan', array_merge(request()->except(['page', 'search']), ['jenis' => 'penugasan'])) }}">
                        <i class="fa-solid fa-user-group me-1"></i> 2. Laporan Penugasan
                    </a>
                </li>
            @endif

            @if(in_array('aset-perlengkapan', $allowedJenis))
                <li class="nav-item">
                    <a class="nav-link {{ $jenis === 'aset-perlengkapan' ? 'active' : '' }} fw-semibold px-3 py-2" 
                       href="{{ route('laporan', array_merge(request()->except(['page', 'search']), ['jenis' => 'aset-perlengkapan'])) }}">
                        <i class="fa-solid fa-boxes-stacked me-1"></i> 3. Laporan Aset & Perlengkapan
                    </a>
                </li>
            @endif

            @if(in_array('keuangan', $allowedJenis))
                <li class="nav-item">
                    <a class="nav-link {{ $jenis === 'keuangan' ? 'active' : '' }} fw-semibold px-3 py-2" 
                       href="{{ route('laporan', array_merge(request()->except(['page', 'search']), ['jenis' => 'keuangan'])) }}">
                        <i class="fa-solid fa-wallet me-1"></i> 4. Laporan Keuangan
                    </a>
                </li>
            @endif
        </ul>
    </div>

    {{-- FORM FILTER & PENCARIAN DINAMIS --}}
    <div class="p-3 border-bottom bg-white">
        <form method="GET" action="{{ route('laporan') }}" class="row g-2 align-items-end">
            <input type="hidden" name="jenis" value="{{ $jenis }}">

            {{-- Kolom Filter Berdasarkan Jenis Laporan --}}
            @if(in_array($jenis, ['kabar-duka', 'penugasan']))
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Tanggal Mulai</label>
                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Tanggal Selesai</label>
                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
                </div>
            @elseif($jenis === 'keuangan')
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Pilih Bulan</label>
                    <select name="bulan" class="form-select form-select-sm">
                        <option value="">Semua Bulan</option>
                        @php
                            $bulanNames = [
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                            ];
                        @endphp
                        @foreach($bulanNames as $bNum => $bName)
                            <option value="{{ $bNum }}" {{ request('bulan') == $bNum ? 'selected' : '' }}>{{ $bName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Pilih Tahun</label>
                    <input type="number" name="tahun" class="form-control form-control-sm" value="{{ request('tahun', now()->year) }}" min="2020" max="2099">
                </div>
            @endif

            {{-- Filter Wilayah RW jika relevan & diizinkan --}}
            @if(in_array($jenis, ['kabar-duka', 'keuangan']) && !$user->isKetuaRw())
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Wilayah RW</label>
                    <select name="rw" class="form-select form-select-sm">
                        <option value="">Semua RW</option>
                        @foreach($daftarRw as $rwItem)
                            <option value="{{ $rwItem }}" {{ request('rw') == $rwItem ? 'selected' : '' }}>RW {{ $rwItem }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            {{-- Filter Status (Kabar Duka & Penugasan) --}}
            @if(in_array($jenis, ['kabar-duka', 'penugasan']))
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="proses" {{ request('status') == 'proses' ? 'selected' : '' }}>Sedang Diproses</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
            @endif

            {{-- Kotak Pencarian --}}
            <div class="{{ in_array($jenis, ['aset-perlengkapan']) ? 'col-md-8' : 'col-md-3' }}">
                <label class="form-label small fw-semibold text-muted mb-1">Pencarian Kata Kunci</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-muted border-end-0"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Ketik kata kunci pencarian..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="{{ in_array($jenis, ['aset-perlengkapan']) ? 'col-md-4' : 'col-md-2' }} d-flex gap-2">
                <button type="submit" class="btn btn-success btn-sm w-100">
                    <i class="fa-solid fa-filter me-1"></i> Terapkan
                </button>
                @if(request()->hasAny(['start_date', 'end_date', 'bulan', 'tahun', 'rw', 'status', 'search']))
                    <a href="{{ route('laporan', ['jenis' => $jenis]) }}" class="btn btn-outline-secondary btn-sm" title="Reset filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- KONTEN UTAMA TABEL LAPORAN SESUAI JENIS --}}
    <div class="p-3">

        {{-- 1. LAPORAN KABAR DUKA --}}
        @if($jenis === 'kabar-duka')
            {{-- Ringkasan Statistik --}}
            <div class="row g-2 mb-3">
                <div class="col-md-4">
                    <div class="border rounded p-2 bg-light">
                        <small class="text-muted d-block">Total Data Wafat</small>
                        <strong class="fs-5 text-dark">{{ number_format($totalJenazah) }} Jiwa</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded p-2 bg-warning-subtle border-warning-subtle">
                        <small class="text-warning-emphasis d-block">Dalam Proses Pemulasaraan</small>
                        <strong class="fs-5 text-warning-emphasis">{{ number_format($totalProses) }} Jenazah</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded p-2 bg-success-subtle border-success-subtle">
                        <small class="text-success-emphasis d-block">Pengurusan Selesai</small>
                        <strong class="fs-5 text-success-emphasis">{{ number_format($totalSelesai) }} Jenazah</strong>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted text-uppercase">
                        <tr>
                            <th class="ps-3" style="width: 50px;">No</th>
                            <th style="width: 140px;">Kode Laporan</th>
                            <th>Nama Warga (Jenazah)</th>
                            <th>Usia & JK</th>
                            <th>Tanggal Wafat</th>
                            <th>Alamat Domisili</th>
                            <th>Wilayah</th>
                            <th>Status Pengurusan</th>
                            <th>Pelapor / Keluarga</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($laporanKabarDukaList as $idx => $laporan)
                            <tr>
                                <td class="ps-3 text-muted">{{ $idx + 1 }}</td>
                                <td class="font-monospace text-secondary fw-semibold">{{ $laporan->kode_laporan }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $laporan->nama_jenazah }}</div>
                                </td>
                                <td>{{ $laporan->usia ? $laporan->usia . ' Th' : '-' }} ({{ $laporan->jenis_kelamin }})</td>
                                <td class="text-secondary">{{ $laporan->tanggal_wafat->translatedFormat('d F Y, H:i') }}</td>
                                <td class="text-muted">{{ $laporan->alamat_duka }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        RW {{ $laporan->rw }} {{ $laporan->rt ? '/ RT ' . $laporan->rt : '' }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $badgeClass = match($laporan->status) {
                                            'selesai' => 'bg-success-subtle text-success border border-success-subtle',
                                            'proses' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                                            default => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }} px-2 py-1">
                                        {{ $laporan->tahap_pengurusan ?: ucfirst($laporan->status) }}
                                    </span>
                                </td>
                                <td class="text-muted">
                                    {{ $laporan->nama_pelapor ?: '-' }}
                                    @if($laporan->kontak_pelapor)
                                        <div class="small font-monospace">{{ $laporan->kontak_pelapor }}</div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-bullhorn fs-2 mb-2 d-block text-secondary"></i>
                                    Tidak ada data laporan kabar duka yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        {{-- 2. LAPORAN PENUGASAN --}}
        @elseif($jenis === 'penugasan')
            {{-- Ringkasan Statistik --}}
            <div class="row g-2 mb-3">
                <div class="col-md-3">
                    <div class="border rounded p-2 bg-light">
                        <small class="text-muted d-block">Total Penugasan</small>
                        <strong class="fs-5 text-dark">{{ number_format($totalTugas) }} Tugas</strong>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border rounded p-2 bg-secondary-subtle">
                        <small class="text-secondary d-block">Menunggu</small>
                        <strong class="fs-5 text-secondary">{{ number_format($totalTugasMenunggu) }}</strong>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border rounded p-2 bg-warning-subtle border-warning-subtle">
                        <small class="text-warning-emphasis d-block">Sedang Berjalan</small>
                        <strong class="fs-5 text-warning-emphasis">{{ number_format($totalTugasProses) }}</strong>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border rounded p-2 bg-success-subtle border-success-subtle">
                        <small class="text-success-emphasis d-block">Selesai</small>
                        <strong class="fs-5 text-success-emphasis">{{ number_format($totalTugasSelesai) }}</strong>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted text-uppercase">
                        <tr>
                            <th class="ps-3" style="width: 50px;">No</th>
                            <th style="width: 140px;">Tanggal Tugas</th>
                            <th>Uraian Tugas</th>
                            <th>Nama Petugas</th>
                            <th>Tim & Lokasi</th>
                            <th>Almarhum / Terkait</th>
                            <th>Status Pekerjaan</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($penugasanList as $idx => $tugas)
                            <tr>
                                <td class="ps-3 text-muted">{{ $idx + 1 }}</td>
                                <td class="font-monospace text-secondary">{{ $tugas->tanggal_penugasan->translatedFormat('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $tugas->judul_tugas }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="fa-solid fa-user me-1 text-primary-sipeja"></i> {{ $tugas->petugas->name ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-secondary">{{ $tugas->tim_nama }}</div>
                                    <small class="text-muted">{{ $tugas->lokasi }}</small>
                                </td>
                                <td>
                                    @if($tugas->laporanKabarDuka)
                                        <div class="fw-semibold text-dark">{{ $tugas->laporanKabarDuka->nama_jenazah }}</div>
                                        <small class="text-muted font-monospace">RW {{ $tugas->laporanKabarDuka->rw }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $tugasBadge = match($tugas->status) {
                                            'selesai' => 'bg-success-subtle text-success border border-success-subtle',
                                            'proses' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                                            default => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
                                        };
                                    @endphp
                                    <span class="badge {{ $tugasBadge }} px-2 py-1">
                                        {{ ucfirst($tugas->status) }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ $tugas->catatan ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-user-group fs-2 mb-2 d-block text-secondary"></i>
                                    Tidak ada data penugasan tim yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        {{-- 3. LAPORAN ASET DAN PERLENGKAPAN --}}
        @elseif($jenis === 'aset-perlengkapan')
            {{-- Peringatan Stok Kritis --}}
            @if($lowStockItems->count() > 0)
                <div class="alert alert-warning border-0 shadow-sm py-2 px-3 small mb-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation fs-5 text-warning"></i>
                    <div>
                        <strong>Peringatan Stok:</strong> Terdapat {{ $lowStockItems->count() }} item perlengkapan mencapai atau di bawah batas minimum:
                        @foreach($lowStockItems as $lItem)
                            <span class="badge bg-danger text-white ms-1">{{ $lItem->nama_barang }} (Sisa {{ $lItem->stok }} {{ $lItem->satuan }} / Min: {{ $lItem->minimum_stok }})</span>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="row g-4">
                {{-- Bagian A: Aset Tetap --}}
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-truck-medical text-primary-sipeja me-2"></i> A. Daftar Aset Tetap & Peralatan Operasional</h6>
                        <span class="badge bg-light text-dark border">Total Unit: {{ number_format($totalUnitAset) }}</span>
                    </div>
                    <div class="table-responsive border rounded mb-4">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-muted text-uppercase">
                                <tr>
                                    <th class="ps-3" style="width: 50px;">No</th>
                                    <th style="width: 140px;">Kode Aset</th>
                                    <th>Nama Aset / Peralatan</th>
                                    <th>Kategori</th>
                                    <th class="text-center" style="width: 120px;">Jumlah Unit</th>
                                    <th style="width: 160px;">Kondisi Fisik</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @forelse($asetList as $idx => $aset)
                                    <tr>
                                        <td class="ps-3 text-muted">{{ $idx + 1 }}</td>
                                        <td class="font-monospace text-secondary fw-semibold">{{ $aset->kode_aset }}</td>
                                        <td class="fw-bold text-dark">{{ $aset->nama_barang }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $aset->kategori }}</span></td>
                                        <td class="text-center fw-bold">{{ $aset->stok }} {{ $aset->satuan }}</td>
                                        <td>
                                            @php
                                                $kondisiBadge = match(strtolower($aset->kondisi)) {
                                                    'baik', 'siap pakai', 'siap operasi' => 'bg-success-subtle text-success-emphasis border-success-subtle',
                                                    'perlu perbaikan' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                                    'rusak' => 'bg-danger-subtle text-danger border-danger-subtle',
                                                    default => 'bg-secondary-subtle text-secondary border-secondary-subtle',
                                                };
                                            @endphp
                                            <span class="badge border {{ $kondisiBadge }} px-2 py-1">
                                                {{ $aset->kondisi }}
                                            </span>
                                        </td>
                                        <td class="text-muted">{{ $aset->keterangan ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">Belum ada aset tetap terdaftar.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Bagian B: Perlengkapan Habis Pakai --}}
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-box-open text-primary-sipeja me-2"></i> B. Daftar Perlengkapan Pemulasaraan Jenazah</h6>
                        <span class="badge bg-light text-dark border">Total Stok: {{ number_format($totalStokPerlengkapan) }}</span>
                    </div>
                    <div class="table-responsive border rounded">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-muted text-uppercase">
                                <tr>
                                    <th class="ps-3" style="width: 50px;">No</th>
                                    <th style="width: 140px;">Kode Item</th>
                                    <th>Nama Perlengkapan</th>
                                    <th>Kategori</th>
                                    <th class="text-center" style="width: 140px;">Sisa Stok</th>
                                    <th class="text-center" style="width: 120px;">Batas Minimum</th>
                                    <th>Status Stok</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @forelse($perlengkapanList as $idx => $item)
                                    @php $isLow = $item->stok <= $item->minimum_stok; @endphp
                                    <tr class="{{ $isLow ? 'table-warning-subtle' : '' }}">
                                        <td class="ps-3 text-muted">{{ $idx + 1 }}</td>
                                        <td class="font-monospace text-secondary fw-semibold">{{ $item->kode_aset }}</td>
                                        <td class="fw-bold text-dark">{{ $item->nama_barang }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $item->kategori }}</span></td>
                                        <td class="text-center fw-bold fs-6 {{ $isLow ? 'text-danger' : 'text-dark' }}">
                                            {{ $item->stok }} <small class="text-muted fw-normal">{{ $item->satuan }}</small>
                                        </td>
                                        <td class="text-center text-muted">{{ $item->minimum_stok }} {{ $item->satuan }}</td>
                                        <td>
                                            @if($isLow)
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                                    <i class="fa-solid fa-triangle-exclamation me-1"></i> Hampir Habis (&le; Min)
                                                </span>
                                            @else
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                    <i class="fa-solid fa-check me-1"></i> Aman
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-muted">{{ $item->keterangan ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">Belum ada perlengkapan terdaftar.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        {{-- 4. LAPORAN KEUANGAN --}}
        @elseif($jenis === 'keuangan')
            {{-- Ringkasan Kartu Saldo Kas --}}
            <div class="row g-2 mb-4">
                <div class="col-md-4">
                    <div class="border rounded p-3 bg-light">
                        <small class="text-muted d-block fw-semibold">Total Pemasukan</small>
                        <h4 class="fw-bold text-success mb-0 mt-1">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h4>
                        <small class="text-muted">{{ $transaksiList->where('jenis', 'pemasukan')->count() }} transaksi pemasukan</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded p-3 bg-light">
                        <small class="text-muted d-block fw-semibold">Total Pengeluaran</small>
                        <h4 class="fw-bold text-danger mb-0 mt-1">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h4>
                        <small class="text-muted">{{ $transaksiList->where('jenis', 'pengeluaran')->count() }} transaksi pengeluaran</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded p-3 {{ $saldoKas >= 0 ? 'bg-success-subtle border-success-subtle' : 'bg-danger-subtle border-danger-subtle' }}">
                        <small class="text-dark d-block fw-semibold">Saldo Kas Rukun Kematian</small>
                        <h4 class="fw-bold {{ $saldoKas >= 0 ? 'text-success-emphasis' : 'text-danger' }} mb-0 mt-1">
                            Rp {{ number_format($saldoKas, 0, ',', '.') }}
                        </h4>
                        <small class="text-muted">Total Pemasukan - Total Pengeluaran</small>
                    </div>
                </div>
            </div>

            {{-- Bagian A: Riwayat Transaksi Kas --}}
            <h6 class="fw-bold text-dark mb-2"><i class="fa-solid fa-money-bill-transfer text-primary-sipeja me-2"></i> A. Rincian Mutasi Transaksi Kas</h6>
            <div class="table-responsive border rounded mb-4">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted text-uppercase">
                        <tr>
                            <th class="ps-3" style="width: 50px;">No</th>
                            <th style="width: 110px;">Tanggal</th>
                            <th style="width: 140px;">Kode Transaksi</th>
                            <th>Keterangan / Pos Anggaran</th>
                            <th>Kategori</th>
                            <th>Wilayah</th>
                            <th class="text-end" style="width: 150px;">Nominal</th>
                            <th>Pencatat</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($transaksiList as $idx => $t)
                            <tr>
                                <td class="ps-3 text-muted">{{ $idx + 1 }}</td>
                                <td class="font-monospace text-secondary">{{ $t->tanggal->format('d/m/Y') }}</td>
                                <td class="font-monospace text-muted small">{{ $t->kode_transaksi }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $t->deskripsi }}</div>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $t->kategori }}</span></td>
                                <td>
                                    @if($t->rw)
                                        <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">RW {{ $t->rw }}</span>
                                    @else
                                        <span class="text-muted small">Pusat / Umum</span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold {{ $t->jenis === 'pemasukan' ? 'text-success' : 'text-danger' }}">
                                    {{ $t->jenis === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($t->nominal, 0, ',', '.') }}
                                </td>
                                <td class="text-muted">{{ $t->user->name ?? 'Admin' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">Belum ada data transaksi kas yang sesuai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Bagian B: Rekap Pembayaran Iuran Warga --}}
            <h6 class="fw-bold text-dark mb-2"><i class="fa-solid fa-receipt text-primary-sipeja me-2"></i> B. Rekapitulasi Pembayaran Iuran Kepala Keluarga</h6>
            <div class="table-responsive border rounded">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted text-uppercase">
                        <tr>
                            <th class="ps-3" style="width: 50px;">No</th>
                            <th style="width: 140px;">Kode Iuran</th>
                            <th>Nama Kepala Keluarga</th>
                            <th>Wilayah</th>
                            <th>Periode Iuran</th>
                            <th>Tanggal Bayar</th>
                            <th class="text-end" style="width: 140px;">Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($iuranList as $idx => $iuran)
                            <tr>
                                <td class="ps-3 text-muted">{{ $idx + 1 }}</td>
                                <td class="font-monospace text-secondary fw-semibold">{{ $iuran->kode_pembayaran }}</td>
                                <td class="fw-semibold text-dark">{{ $iuran->kepalaKeluarga->nama_lengkap ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        RW {{ $iuran->kepalaKeluarga->rw ?? '-' }}
                                    </span>
                                </td>
                                <td class="fw-semibold text-primary-sipeja">{{ $iuran->periode_label }}</td>
                                <td class="text-muted">{{ $iuran->tanggal_bayar ? $iuran->tanggal_bayar->format('d/m/Y') : '-' }}</td>
                                <td class="text-end fw-bold text-dark">Rp {{ number_format($iuran->nominal, 0, ',', '.') }}</td>
                                <td>
                                    @if($iuran->status === 'lunas')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Lunas</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Belum Lunas</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">Belum ada data pembayaran iuran yang tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif

    </div>
</div>
@endsection
