@extends('layouts.app')

@section('title', 'Detail Kabar Duka: ' . $laporan->nama_jenazah)

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h1 class="page-title mb-0">{{ $laporan->nama_jenazah }}</h1>
            <span class="badge bg-primary-subtle-sipeja border">{{ $laporan->kode_laporan }}</span>
        </div>
        <p class="page-subtitle">Informasi lengkap laporan kematian dan penugasan tim fardhu kifayah terkait.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('laporan-kabar-duka.index') }}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
        @if(Auth::user()->isAdmin())
            <a href="{{ route('laporan-kabar-duka.edit', $laporan) }}" class="btn btn-outline-secondary">
                <i class="fa-solid fa-pen-to-square me-1"></i> Ubah Data
            </a>
            <a href="{{ route('penugasan.create', ['laporan_id' => $laporan->id]) }}" class="btn btn-primary-sipeja shadow-sm">
                <i class="fa-solid fa-user-plus me-1"></i> Terbitkan Penugasan Tim
            </a>
        @endif
    </div>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Informasi Jenazah & Keluarga -->
    <div class="col-12 col-lg-5">
        <!-- Kartu Status Proses -->
        <div class="sipeja-card mb-4">
            <div class="sipeja-card-header">
                <h5 class="sipeja-card-title">
                    <i class="fa-solid fa-compass me-2 text-primary-sipeja"></i> Status Fardhu Kifayah
                </h5>
                @if($laporan->status === 'proses')
                    <span class="badge bg-warning-subtle text-warning-emphasis px-2 py-1 rounded-pill">
                        <i class="fa-solid fa-spinner fa-spin me-1"></i> {{ $laporan->status_label }}
                    </span>
                @elseif($laporan->status === 'selesai')
                    <span class="badge bg-success-subtle text-success-emphasis px-2 py-1 rounded-pill">
                        <i class="fa-solid fa-check me-1"></i> {{ $laporan->status_label }}
                    </span>
                @else
                    <span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded-pill">
                        {{ $laporan->status_label }}
                    </span>
                @endif
            </div>
            <div class="sipeja-card-body">
                <div class="p-3 bg-light rounded-3 text-center mb-3">
                    <span class="text-muted small d-block mb-1">Tahap Penanganan Saat Ini:</span>
                    <h5 class="fw-bold text-dark-sipeja mb-0">{{ $laporan->tahap_pengurusan }}</h5>
                </div>
                <div class="d-flex justify-content-between small text-muted">
                    <span>Terdaftar pada:</span>
                    <span class="fw-semibold text-dark">{{ $laporan->created_at->format('d M Y, H:i') }} WIB</span>
                </div>
            </div>
        </div>

        <!-- Kartu Identitas Jenazah -->
        <div class="sipeja-card mb-4">
            <div class="sipeja-card-header">
                <h5 class="sipeja-card-title">
                    <i class="fa-solid fa-id-card me-2 text-primary-sipeja"></i> Data Almarhum / Ah
                </h5>
            </div>
            <div class="sipeja-card-body">
                <div class="mb-3 pb-2 border-bottom">
                    <span class="text-muted small d-block">Nama Lengkap Jenazah</span>
                    <strong class="fs-6 text-dark">{{ $laporan->nama_jenazah }}</strong>
                </div>

                <div class="row g-2 mb-3 pb-2 border-bottom">
                    <div class="col-6">
                        <span class="text-muted small d-block">Jenis Kelamin</span>
                        <span class="fw-medium text-dark">{{ $laporan->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                    </div>
                    <div class="col-6">
                        <span class="text-muted small d-block">Usia</span>
                        <span class="fw-medium text-dark">{{ $laporan->usia ? $laporan->usia . ' Tahun' : '-' }}</span>
                    </div>
                </div>

                <div class="mb-3 pb-2 border-bottom">
                    <span class="text-muted small d-block">Tanggal & Waktu Meninggal</span>
                    <span class="fw-medium text-dark">
                        <i class="fa-regular fa-clock me-1 text-primary-sipeja"></i>
                        {{ $laporan->tanggal_wafat->format('d M Y, H:i') }} WIB
                    </span>
                </div>

                <div class="mb-3 pb-2 border-bottom">
                    <span class="text-muted small d-block">Wilayah & Alamat Rumah Duka</span>
                    <span class="badge bg-light text-dark border mb-1">RW {{ $laporan->rw }} @if($laporan->rt)/ RT {{ $laporan->rt }}@endif</span>
                    <div class="small text-dark">{{ $laporan->alamat_duka }}</div>
                </div>

                <div>
                    <span class="text-muted small d-block">Keterangan / Wasiat Tambahan</span>
                    <p class="small text-dark mb-0">{{ $laporan->keterangan ?: 'Tidak ada catatan tambahan.' }}</p>
                </div>
            </div>
        </div>

        <!-- Kartu Kontak Keluarga (Dilindungi) -->
        <div class="sipeja-card">
            <div class="sipeja-card-header">
                <h5 class="sipeja-card-title">
                    <i class="fa-solid fa-phone-volume me-2 text-primary-sipeja"></i> Kontak Ahli Waris / Keluarga
                </h5>
                <span class="badge bg-light text-muted border small"><i class="fa-solid fa-lock me-1"></i> Terlindungi</span>
            </div>
            <div class="sipeja-card-body">
                <div class="mb-2">
                    <span class="text-muted small d-block">Nama Perwakilan Keluarga:</span>
                    <strong class="text-dark">{{ $laporan->nama_pelapor }}</strong>
                </div>
                <div>
                    <span class="text-muted small d-block">Nomor Telepon:</span>
                    <a href="tel:{{ $laporan->kontak_pelapor }}" class="fw-bold text-primary-sipeja text-decoration-none fs-6">
                        <i class="fa-solid fa-phone me-1"></i> {{ $laporan->kontak_pelapor }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Hubungan Data Penugasan Tim -->
    <div class="col-12 col-lg-7">
        <div class="sipeja-card">
            <div class="sipeja-card-header flex-wrap gap-2">
                <h5 class="sipeja-card-title">
                    <i class="fa-solid fa-people-carry-box me-2 text-primary-sipeja"></i>
                    Penugasan Tim Petugas Terkait ({{ $laporan->penugasan->count() }})
                </h5>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('penugasan.create', ['laporan_id' => $laporan->id]) }}" class="btn btn-sm btn-outline-sipeja">
                        <i class="fa-solid fa-plus me-1"></i> Tambah Penugasan Baru
                    </a>
                @endif
            </div>

            <div class="sipeja-card-body p-0">
                @forelse($laporan->penugasan as $tgs)
                    <div class="p-3 border-bottom {{ $loop->last ? 'border-bottom-0' : '' }}">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                            <div>
                                <h6 class="fw-bold text-dark mb-1">
                                    <a href="{{ route('penugasan.show', $tgs) }}" class="text-decoration-none text-dark">
                                        {{ $tgs->judul_tugas }}
                                    </a>
                                </h6>
                                <span class="badge bg-primary-subtle-sipeja fw-medium">{{ $tgs->tim_nama }}</span>
                            </div>
                            <div>
                                @if($tgs->status === 'proses')
                                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2 py-1">Sedang Diproses</span>
                                @elseif($tgs->status === 'selesai')
                                    <span class="badge bg-success-subtle text-success-emphasis rounded-pill px-2 py-1">Selesai</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-1">Menunggu</span>
                                @endif
                            </div>
                        </div>

                        <div class="row g-2 small text-muted mb-2">
                            <div class="col-12 col-sm-6">
                                <i class="fa-solid fa-user-shield me-1 text-primary-sipeja"></i>
                                Petugas: <strong class="text-dark">{{ $tgs->petugas->name }}</strong>
                            </div>
                            <div class="col-12 col-sm-6">
                                <i class="fa-solid fa-truck-medical me-1 text-primary-sipeja"></i>
                                Sopir Ambulans: <strong class="text-dark">{{ $tgs->nama_sopir ?: 'Tanpa Sopir' }}</strong>
                            </div>
                            <div class="col-12">
                                <i class="fa-regular fa-clock me-1 text-primary-sipeja"></i>
                                Tanggal Tugas: {{ $tgs->tanggal_penugasan->format('d M Y, H:i') }} WIB
                            </div>
                        </div>

                        @if($tgs->catatan)
                            <div class="p-2 bg-light rounded small text-dark mb-2">
                                <i class="fa-solid fa-note-sticky text-muted me-1"></i> {{ $tgs->catatan }}
                            </div>
                        @endif

                        <div class="d-flex justify-content-end gap-2 mt-2">
                            <a href="{{ route('penugasan.show', $tgs) }}" class="btn btn-sm btn-outline-secondary py-1 px-2 rounded-2">
                                <i class="fa-solid fa-eye me-1"></i> Buka Detail Tugas
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 px-3">
                        <div class="stat-icon green mx-auto mb-3" style="width: 52px; height: 52px;">
                            <i class="fa-solid fa-user-clock fs-4"></i>
                        </div>
                        <h6 class="fw-bold text-dark">Belum Ada Penugasan Tim</h6>
                        <p class="text-muted small mb-3">Laporan ini belum memiliki regu penugasan yang ditugaskan ke lokasi rumah duka.</p>
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('penugasan.create', ['laporan_id' => $laporan->id]) }}" class="btn btn-sm btn-primary-sipeja">
                                <i class="fa-solid fa-user-plus me-1"></i> Buat Penugasan Tim Sekarang
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
