@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard {{ Auth::user()->role_label }}</h1>
        <p class="page-subtitle">Selamat datang kembali, <strong>{{ Auth::user()->name }}</strong>.</p>
    </div>
    <div class="d-flex gap-2">
        @if(Auth::user()->isAdmin())
            <a href="{{ route('laporan-kabar-duka.create') }}" class="btn btn-primary-sipeja">
                <i class="fa-solid fa-plus me-1"></i> Lapor Kabar Duka
            </a>
            <a href="{{ route('penugasan.create') }}" class="btn btn-outline-sipeja">
                <i class="fa-solid fa-user-plus me-1"></i> Tambah Penugasan
            </a>
        @elseif(Auth::user()->isBendahara())
            <a href="{{ route('keuangan', ['tab' => 'transaksi']) }}" class="btn btn-primary-sipeja">
                <i class="fa-solid fa-plus me-1"></i> Catat Transaksi
            </a>
        @elseif(Auth::user()->isKetuaRw())
            <a href="{{ route('laporan-kabar-duka.create') }}" class="btn btn-primary-sipeja">
                <i class="fa-solid fa-plus me-1"></i> Lapor Kabar Duka
            </a>
        @endif
    </div>
</div>

{{-- ========================================================================= --}}
{{-- 1. DASHBOARD ADMIN --}}
{{-- ========================================================================= --}}
@if(Auth::user()->isAdmin())
    <!-- Peringatan Stok Menipis Banner -->
    @if(count($stokMenipis) > 0)
        <div class="alert alert-warning border d-flex align-items-center justify-content-between py-2 px-3 mb-4 rounded">
            <div class="d-flex align-items-center gap-2 small">
                <i class="fa-solid fa-triangle-exclamation text-warning"></i>
                <span><strong>Peringatan Stok Menipis:</strong> Terdapat {{ count($stokMenipis) }} jenis perlengkapan yang berada pada atau di bawah batas minimum stok.</span>
            </div>
            <a href="{{ route('aset-dan-perlengkapan') }}" class="btn btn-sm btn-outline-dark py-1 px-2 small">Lihat Perlengkapan</a>
        </div>
    @else
        <div class="d-none">Peringatan Stok Menipis</div>
    @endif

    <!-- 4 Kartu Statistik Utama Admin -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-value">{{ $totalLaporan }}</div>
                <div class="stat-label">Total Kabar Duka</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-value text-warning">{{ $pengurusanBerlangsung }}</div>
                <div class="stat-label">Sedang Diproses</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-value text-success">{{ $pengurusanSelesai }}</div>
                <div class="stat-label">Pengurusan Selesai</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-value">{{ $totalAset }}</div>
                <div class="stat-label">Total Aset ({{ $totalStokPerlengkapan }} stok logistik)</div>
            </div>
        </div>
    </div>

    <!-- Ringkasan Keuangan Ringkas -->
    <div class="sipeja-card p-3 mb-4">
        <div class="row text-center text-sm-start g-3 align-items-center">
            <div class="col-12 col-sm-4 border-end-sm">
                <div class="text-muted small">Total Pemasukan Kas</div>
                <div class="fw-semibold text-success fs-6">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
            </div>
            <div class="col-12 col-sm-4 border-end-sm">
                <div class="text-muted small">Total Pengeluaran Kas</div>
                <div class="fw-semibold text-danger fs-6">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
            </div>
            <div class="col-12 col-sm-4">
                <div class="text-muted small">Saldo Kas Bersih</div>
                <div class="fw-semibold text-dark fs-6">Rp {{ number_format($saldoKas, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <!-- 1 Tabel Laporan Kabar Duka Terbaru -->
    <div class="sipeja-card">
        <div class="sipeja-card-header">
            <h5 class="sipeja-card-title">Daftar Laporan Kabar Duka Terbaru</h5>
            <a href="{{ route('laporan-kabar-duka.index') }}" class="small text-decoration-none text-success">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Jenazah</th>
                        <th>Wilayah</th>
                        <th>Waktu Wafat</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse($laporanTerbaru as $lap)
                        <tr>
                            <td class="fw-medium text-dark">{{ $lap->kode_laporan }}</td>
                            <td>
                                <div class="fw-medium">{{ $lap->nama_jenazah }}</div>
                                <span class="text-muted" style="font-size: 0.75rem;">{{ $lap->usia }} Thn • {{ $lap->jenis_kelamin === 'L' ? 'L' : 'P' }}</span>
                            </td>
                            <td>RW {{ $lap->rw }}</td>
                            <td>{{ $lap->tanggal_wafat->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($lap->status === 'proses')
                                    <span class="badge bg-warning-subtle text-warning-emphasis">Sedang Diproses</span>
                                @elseif($lap->status === 'selesai')
                                    <span class="badge bg-success-subtle text-success-emphasis">Selesai</span>
                                @else
                                    <span class="badge bg-light text-muted border">Menunggu</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada laporan kabar duka.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

{{-- ========================================================================= --}}
{{-- 2. DASHBOARD BENDAHARA --}}
{{-- ========================================================================= --}}
@elseif(Auth::user()->isBendahara())
    <!-- 4 Kartu Statistik Keuangan Bendahara -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-value text-success">Rp {{ number_format($saldoKas, 0, ',', '.') }}</div>
                <div class="stat-label">Saldo Kas Rukun Kematian</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-value">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                <div class="stat-label">Total Pemasukan Kas</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-value text-danger">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
                <div class="stat-label">Total Pengeluaran Kas</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-value">{{ $kkSudahBayar }} <span class="fs-6 text-muted fw-normal">/ {{ $totalKk }} KK</span></div>
                <div class="stat-label">KK Sudah Membayar Iuran <span class="d-block text-muted" style="font-size: 0.7rem;">({{ $kkBelumBayar }} KK Belum Membayar Iuran)</span></div>
            </div>
        </div>
    </div>

    <!-- 1 Tabel Transaksi Kas Terbaru -->
    <div class="sipeja-card">
        <div class="sipeja-card-header">
            <h5 class="sipeja-card-title">Transaksi Kas & Keuangan Terbaru</h5>
            <a href="{{ route('keuangan', ['tab' => 'transaksi']) }}" class="small text-decoration-none text-success">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode & Tanggal</th>
                        <th>Keterangan</th>
                        <th>Kategori</th>
                        <th>Nominal</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse($transaksiTerbaru as $tx)
                        <tr>
                            <td>
                                <div class="fw-medium text-dark">{{ $tx->kode_transaksi }}</div>
                                <span class="text-muted" style="font-size: 0.75rem;">{{ $tx->tanggal->format('d/m/Y') }}</span>
                            </td>
                            <td>{{ $tx->deskripsi }} @if($tx->rw)<span class="text-muted">(RW {{ $tx->rw }})</span>@endif</td>
                            <td><span class="badge bg-light text-secondary border">{{ $tx->kategori }}</span></td>
                            <td class="fw-semibold {{ $tx->jenis === 'pemasukan' ? 'text-success' : 'text-danger' }}">
                                {{ $tx->jenis === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($tx->nominal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada transaksi kas tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

{{-- ========================================================================= --}}
{{-- 3. DASHBOARD PETUGAS --}}
{{-- ========================================================================= --}}
@elseif(Auth::user()->isPetugas())
    <!-- 4 Kartu Statistik Petugas -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-value">{{ $totalTugas }}</div>
                <div class="stat-label">Total Tugas Diberikan</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-value text-secondary">{{ $tugasMenunggu }}</div>
                <div class="stat-label">Tugas Menunggu Respon</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-value text-warning">{{ $tugasProses }}</div>
                <div class="stat-label">Sedang Dikerjakan</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-value text-success">{{ $tugasSelesai }}</div>
                <div class="stat-label">Tugas Selesai</div>
            </div>
        </div>
    </div>

    <!-- 1 Tabel Tugas Terbaru Petugas -->
    <div class="sipeja-card">
        <div class="sipeja-card-header">
            <h5 class="sipeja-card-title">Daftar Tugas Penugasan Anda</h5>
            <a href="{{ route('penugasan.index') }}" class="small text-decoration-none text-success">Lihat Semua Tugas</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tugas</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse($tugasTerbaru as $t)
                        <tr>
                            <td>
                                <div class="fw-medium text-dark">{{ $t->judul_tugas }}</div>
                                <span class="text-muted" style="font-size: 0.75rem;">Tim: {{ $t->tim_nama }}</span>
                            </td>
                            <td>{{ $t->lokasi }}</td>
                            <td>{{ $t->tanggal_penugasan->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($t->status === 'proses')
                                    <span class="badge bg-warning-subtle text-warning-emphasis">Sedang Dikerjakan</span>
                                @elseif($t->status === 'selesai')
                                    <span class="badge bg-success-subtle text-success-emphasis">Selesai</span>
                                @else
                                    <span class="badge bg-light text-muted border">Menunggu</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('penugasan.show', $t->id) }}" class="btn btn-sm btn-outline-dark py-1 px-2">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Tidak ada tugas aktif saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

{{-- ========================================================================= --}}
{{-- 4. DASHBOARD KETUA RW --}}
{{-- ========================================================================= --}}
@elseif(Auth::user()->isKetuaRw())
    <!-- RW Indicator -->
    <div class="alert alert-light border py-2 px-3 mb-4 rounded d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2 small">
            <i class="fa-solid fa-map-location-dot text-success"></i>
            <span><strong>Wilayah Kewenangan: RW {{ $rw }}</strong> (Data laporan dan keuangan terbatas pada RW {{ $rw }})</span>
        </div>
    </div>

    <!-- 4 Kartu Statistik Ketua RW -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-value">{{ $totalLaporan }}</div>
                <div class="stat-label">Total Kabar Duka di RW {{ $rw }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-value text-warning">{{ $pengurusanBerlangsung }}</div>
                <div class="stat-label">Pengurusan Berlangsung</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-value text-success">{{ $pengurusanSelesai }}</div>
                <div class="stat-label">Pengurusan Selesai</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-value text-success">Rp {{ number_format($pemasukanRw, 0, ',', '.') }}</div>
                <div class="stat-label">Kas Masuk dari Warga RW {{ $rw }}</div>
            </div>
        </div>
    </div>

    <!-- 1 Tabel Laporan Kabar Duka Terbaru RW -->
    <div class="sipeja-card">
        <div class="sipeja-card-header">
            <h5 class="sipeja-card-title">Informasi Laporan Kabar Duka Terbaru di RW {{ $rw }}</h5>
            <a href="{{ route('laporan-kabar-duka.index') }}" class="small text-decoration-none text-success">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Jenazah</th>
                        <th>Alamat</th>
                        <th>Waktu Wafat</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse($laporanTerbaru as $lap)
                        <tr>
                            <td class="fw-medium text-dark">{{ $lap->kode_laporan }}</td>
                            <td>
                                <div class="fw-medium">{{ $lap->nama_jenazah }}</div>
                                <span class="text-muted" style="font-size: 0.75rem;">{{ $lap->usia }} Thn • {{ $lap->jenis_kelamin === 'L' ? 'L' : 'P' }}</span>
                            </td>
                            <td>{{ $lap->alamat_duka }}</td>
                            <td>{{ $lap->tanggal_wafat->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($lap->status === 'proses')
                                    <span class="badge bg-warning-subtle text-warning-emphasis">Sedang Diproses</span>
                                @elseif($lap->status === 'selesai')
                                    <span class="badge bg-success-subtle text-success-emphasis">Selesai</span>
                                @else
                                    <span class="badge bg-light text-muted border">Menunggu</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada kabar duka di wilayah RW {{ $rw }}.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif

@endsection
