@extends('layouts.app')

@section('title', 'Edit Pembayaran Iuran - ' . $iuran->kode_pembayaran)

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('keuangan', ['tab' => 'iuran']) }}" class="text-decoration-none text-muted">Keuangan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Iuran</li>
            </ol>
        </nav>
        <h1 class="page-title">Edit Pembayaran Iuran Warga</h1>
        <p class="page-subtitle">Perbarui catatan pembayaran <strong>{{ $iuran->kode_pembayaran }}</strong> untuk KK <strong>{{ $iuran->kepalaKeluarga->nama_lengkap }}</strong>.</p>
    </div>
    <a href="{{ route('keuangan', ['tab' => 'iuran']) }}" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="sipeja-card shadow-sm border-0">
            <div class="sipeja-card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <h5 class="sipeja-card-title text-dark mb-0">
                    <i class="fa-solid fa-pen-to-square text-primary-sipeja me-2"></i> Perbarui Pembayaran Iuran
                </h5>
                <span class="badge bg-secondary font-monospace">{{ $iuran->kode_pembayaran }}</span>
            </div>
            <form action="{{ route('keuangan.iuran.update', $iuran) }}" method="POST" class="p-4">
                @csrf
                @method('PUT')

                @if($errors->any())
                    <div class="alert alert-danger py-2 px-3 small mb-3">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row g-3">
                    {{-- Nama Kepala Keluarga (Read-only saat edit) --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Nama Kepala Keluarga</label>
                        <input type="text" class="form-control bg-light" value="{{ $iuran->kepalaKeluarga->nama_lengkap }} (RW {{ $iuran->kepalaKeluarga->rw }})" readonly>
                    </div>

                    {{-- Periode Bulan & Tahun --}}
                    <div class="col-md-6">
                        <label for="bulan" class="form-label fw-semibold small">Bulan Pembayaran <span class="text-danger">*</span></label>
                        <select name="bulan" id="bulan" class="form-select @error('bulan') is-invalid @enderror" required>
                            @php
                                $bulanNames = [
                                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                ];
                            @endphp
                            @foreach($bulanNames as $bNum => $bName)
                                <option value="{{ $bNum }}" {{ old('bulan', $iuran->bulan) == $bNum ? 'selected' : '' }}>{{ $bName }}</option>
                            @endforeach
                        </select>
                        @error('bulan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="tahun" class="form-label fw-semibold small">Tahun Pembayaran <span class="text-danger">*</span></label>
                        <input type="number" 
                               name="tahun" 
                               id="tahun" 
                               class="form-control @error('tahun') is-invalid @enderror" 
                               value="{{ old('tahun', $iuran->tahun) }}" 
                               min="2020" 
                               max="2099" 
                               required>
                        @error('tahun')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nominal Pembayaran --}}
                    <div class="col-md-6">
                        <label for="nominal" class="form-label fw-semibold small">Nominal Iuran (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">Rp</span>
                            <input type="number" 
                                   name="nominal" 
                                   id="nominal" 
                                   class="form-control @error('nominal') is-invalid @enderror" 
                                   value="{{ old('nominal', (int) $iuran->nominal) }}" 
                                   min="1" 
                                   step="any" 
                                   required>
                        </div>
                        @error('nominal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Status Pembayaran --}}
                    <div class="col-md-6">
                        <label for="status" class="form-label fw-semibold small">Status Pembayaran <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            @php $stVal = old('status', $iuran->status); @endphp
                            <option value="lunas" {{ $stVal === 'lunas' ? 'selected' : '' }}>Lunas</option>
                            <option value="belum_lunas" {{ $stVal === 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tanggal Transaksi --}}
                    <div class="col-md-6">
                        <label for="tanggal_bayar" class="form-label fw-semibold small">Tanggal Transaksi Pembayaran <span class="text-danger">*</span></label>
                        <input type="date" 
                               name="tanggal_bayar" 
                               id="tanggal_bayar" 
                               class="form-control @error('tanggal_bayar') is-invalid @enderror" 
                               value="{{ old('tanggal_bayar', $iuran->tanggal_bayar ? $iuran->tanggal_bayar->format('Y-m-d') : date('Y-m-d')) }}" 
                               required>
                        @error('tanggal_bayar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Catatan --}}
                    <div class="col-md-6">
                        <label for="catatan" class="form-label fw-semibold small">Catatan Pembayaran</label>
                        <input type="text" 
                               name="catatan" 
                               id="catatan" 
                               class="form-control @error('catatan') is-invalid @enderror" 
                               value="{{ old('catatan', $iuran->catatan) }}">
                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('keuangan', ['tab' => 'iuran']) }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary-sipeja px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Perbarui Pembayaran Iuran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
