@extends('layouts.app')

@section('title', 'Detail Penugasan: ' . $penugasan->judul_tugas)

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h1 class="page-title mb-0">{{ $penugasan->judul_tugas }}</h1>
            @if($penugasan->status === 'proses')
                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2 py-1">
                    <i class="fa-solid fa-spinner fa-spin me-1"></i> Sedang Diproses
                </span>
            @elseif($penugasan->status === 'selesai')
                <span class="badge bg-success-subtle text-success-emphasis rounded-pill px-2 py-1">
                    <i class="fa-solid fa-check me-1"></i> Selesai
                </span>
            @else
                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-1">
                    Menunggu
                </span>
            @endif
        </div>
        <p class="page-subtitle">Informasi rincian penugasan lapangan, data jenazah terkait, dan riwayat pembaruan status.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('penugasan.index') }}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
        @if(Auth::user()->isAdmin())
            <form action="{{ route('penugasan.destroy', $penugasan) }}" method="POST" onsubmit="return confirm('Hapus penugasan ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">
                    <i class="fa-regular fa-trash-can me-1"></i> Hapus Penugasan
                </button>
            </form>
        @endif
    </div>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Rincian Penugasan & Data Jenazah Terkait -->
    <div class="col-12 col-lg-7">
        <!-- Kartu 1: Data Penugasan & Armada -->
        <div class="sipeja-card mb-4">
            <div class="sipeja-card-header">
                <h5 class="sipeja-card-title">
                    <i class="fa-solid fa-clipboard-check me-2 text-primary-sipeja"></i> Rincian Penugasan
                </h5>
                <span class="badge bg-primary-subtle-sipeja">{{ $penugasan->tim_nama }}</span>
            </div>
            <div class="sipeja-card-body">
                <div class="row g-3 mb-3 pb-3 border-bottom">
                    <div class="col-12 col-sm-6">
                        <span class="text-muted small d-block">Petugas Penanggung Jawab:</span>
                        <div class="d-flex align-items-center gap-2 mt-1">
                            <div class="sidebar-user-avatar" style="width: 32px; height: 32px; font-size: 0.75rem;">
                                {{ strtoupper(substr($penugasan->petugas->name, 0, 2)) }}
                            </div>
                            <div>
                                <strong class="text-dark d-block">{{ $penugasan->petugas->name }}</strong>
                                <small class="text-muted">{{ $penugasan->petugas->role_label }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <span class="text-muted small d-block">Sopir Ambulans Jenazah:</span>
                        <div class="d-flex align-items-center gap-2 mt-1">
                            <div class="stat-icon blue" style="width: 32px; height: 32px; font-size: 0.85rem;">
                                <i class="fa-solid fa-truck-medical"></i>
                            </div>
                            <div>
                                <strong class="text-dark d-block">{{ $penugasan->nama_sopir ?: 'Tanpa Sopir (Mandiri)' }}</strong>
                                <small class="text-muted">Transportasi Jenazah</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3 pb-3 border-bottom">
                    <div class="col-12 col-sm-6">
                        <span class="text-muted small d-block">Waktu Pelaksanaan Tugas:</span>
                        <strong class="text-dark">
                            <i class="fa-regular fa-calendar-check me-1 text-primary-sipeja"></i>
                            {{ $penugasan->tanggal_penugasan->format('d M Y, H:i') }} WIB
                        </strong>
                    </div>
                    <div class="col-12 col-sm-6">
                        <span class="text-muted small d-block">Status Pekerjaan:</span>
                        <span class="badge bg-{{ $penugasan->status_badge }}-subtle text-{{ $penugasan->status_badge }}-emphasis px-2 py-1">
                            {{ $penugasan->status_label }}
                        </span>
                    </div>
                </div>

                <div>
                    <span class="text-muted small d-block mb-1">Catatan / Instruksi Tugas:</span>
                    <div class="p-3 bg-light rounded-3 small text-dark">
                        {{ $penugasan->catatan ?: 'Tidak ada instruksi khusus tertulis.' }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Kartu 2: Data Jenazah Terkait (HUBUNGAN DATA) -->
        <div class="sipeja-card">
            <div class="sipeja-card-header">
                <h5 class="sipeja-card-title">
                    <i class="fa-solid fa-file-invoice me-2 text-primary-sipeja"></i> Data Laporan Kabar Duka Terkait
                </h5>
                @if($penugasan->laporanKabarDuka)
                    <a href="{{ route('laporan-kabar-duka.show', $penugasan->laporanKabarDuka) }}" class="small text-decoration-none text-primary-sipeja fw-semibold">
                        Lihat Laporan Penuh <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                @endif
            </div>
            <div class="sipeja-card-body">
                @if($laporan = $penugasan->laporanKabarDuka)
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <div>
                            <span class="badge bg-primary-subtle-sipeja mb-1">{{ $laporan->kode_laporan }}</span>
                            <h5 class="fw-bold text-dark mb-0">{{ $laporan->nama_jenazah }}</h5>
                        </div>
                        <span class="badge bg-light text-dark border fs-6">RW {{ $laporan->rw }}</span>
                    </div>

                    <div class="row g-2 mb-3 pb-2 border-bottom small">
                        <div class="col-6">
                            <span class="text-muted d-block">Jenis Kelamin & Usia:</span>
                            <span class="fw-medium text-dark">{{ $laporan->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}, {{ $laporan->usia }} Tahun</span>
                        </div>
                        <div class="col-6">
                            <span class="text-muted d-block">Waktu Meninggal:</span>
                            <span class="fw-medium text-dark">{{ $laporan->tanggal_wafat->format('d M Y, H:i') }} WIB</span>
                        </div>
                    </div>

                    <div class="mb-3 pb-2 border-bottom small">
                        <span class="text-muted d-block">Alamat Rumah Duka:</span>
                        <div class="fw-medium text-dark">{{ $laporan->alamat_duka }}</div>
                    </div>

                    <div class="p-3 bg-primary-subtle-sipeja rounded-3 small">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted d-block" style="font-size: 0.75rem;">Keluarga yang Dapat Dihubungi:</span>
                                <strong class="text-dark">{{ $laporan->nama_pelapor }}</strong>
                            </div>
                            <div>
                                <a href="tel:{{ $laporan->kontak_pelapor }}" class="btn btn-sm btn-success px-3 py-1">
                                    <i class="fa-solid fa-phone me-1"></i> {{ $laporan->kontak_pelapor }}
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-muted small py-3 text-center">
                        Laporan kabar duka telah dihapus atau tidak terhubung.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Form Update Status & Riwayat Perubahan Status -->
    <div class="col-12 col-lg-5">
        <!-- Kartu 3: Form Pembaruan Status Tugas -->
        <div class="sipeja-card mb-4 border-success">
            <div class="sipeja-card-header bg-primary-subtle-sipeja">
                <h5 class="sipeja-card-title text-success">
                    <i class="fa-solid fa-arrows-rotate me-2"></i> Perbarui Status Pekerjaan
                </h5>
            </div>
            <div class="sipeja-card-body p-3">
                <form action="{{ route('penugasan.status', $penugasan) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Pilih Status Terkini:</label>
                        <div class="d-flex flex-column gap-2">
                            <div class="form-check p-2 border rounded-2 {{ $penugasan->status === 'menunggu' ? 'bg-light border-secondary' : '' }}">
                                <input class="form-check-input ms-1" type="radio" name="status" id="status_menunggu" value="menunggu" {{ $penugasan->status === 'menunggu' ? 'checked' : '' }}>
                                <label class="form-check-label ms-2 small fw-semibold text-secondary" for="status_menunggu">
                                    1. Menunggu (Persiapan Petugas / Armada)
                                </label>
                            </div>

                            <div class="form-check p-2 border rounded-2 {{ $penugasan->status === 'proses' ? 'bg-warning-subtle border-warning' : '' }}">
                                <input class="form-check-input ms-1" type="radio" name="status" id="status_proses" value="proses" {{ $penugasan->status === 'proses' ? 'checked' : '' }}>
                                <label class="form-check-label ms-2 small fw-semibold text-warning-emphasis" for="status_proses">
                                    2. Sedang Diproses (Di Rumah Duka / Fardhu Kifayah)
                                </label>
                            </div>

                            <div class="form-check p-2 border rounded-2 {{ $penugasan->status === 'selesai' ? 'bg-success-subtle border-success' : '' }}">
                                <input class="form-check-input ms-1" type="radio" name="status" id="status_selesai" value="selesai" {{ $penugasan->status === 'selesai' ? 'checked' : '' }}>
                                <label class="form-check-label ms-2 small fw-semibold text-success-emphasis" for="status_selesai">
                                    3. Selesai (Pemakaman Selesai Tertib)
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="catatan_status" class="form-label small fw-semibold text-dark">Catatan Perkembangan / Progres</label>
                        <textarea class="form-control form-control-sm" 
                                  id="catatan_status" 
                                  name="catatan" 
                                  rows="2" 
                                  placeholder="Contoh: Jenazah telah dimandikan dan dikafani, persiapan menuju masjid..."></textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary-sipeja py-2">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Pembaruan Status
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Kartu 4: Riwayat Perubahan Status Penugasan -->
        <div class="sipeja-card">
            <div class="sipeja-card-header">
                <h5 class="sipeja-card-title">
                    <i class="fa-solid fa-clock-rotate-left me-2 text-primary-sipeja"></i>
                    Riwayat Perubahan Status ({{ $penugasan->riwayat->count() }})
                </h5>
            </div>
            <div class="sipeja-card-body p-0">
                <div class="list-group list-group-flush small">
                    @forelse($penugasan->riwayat as $r)
                        <div class="list-group-item p-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-{{ $r->status_baru === 'selesai' ? 'success' : ($r->status_baru === 'proses' ? 'warning' : 'secondary') }}-subtle text-{{ $r->status_baru === 'selesai' ? 'success' : ($r->status_baru === 'proses' ? 'warning' : 'secondary') }}-emphasis rounded-pill px-2 py-1">
                                    {{ $r->status_label }}
                                </span>
                                <small class="text-muted">{{ $r->created_at->format('d M Y, H:i') }} WIB</small>
                            </div>
                            <div class="text-dark small mb-1">{{ $r->catatan }}</div>
                            <small class="text-muted" style="font-size: 0.72rem;">
                                Oleh: <strong class="text-dark">{{ $r->user->name ?? 'Sistem' }}</strong>
                            </small>
                        </div>
                    @empty
                        <div class="p-3 text-center text-muted small">
                            Belum ada riwayat perubahan status penugasan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
