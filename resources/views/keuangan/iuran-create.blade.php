@extends('layouts.app')

@section('title', 'Catat Pembayaran Iuran Warga')

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('keuangan', ['tab' => 'iuran']) }}" class="text-decoration-none text-muted">Keuangan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Catat Iuran</li>
            </ol>
        </nav>
        <h1 class="page-title">Catat Pembayaran Iuran Warga</h1>
        <p class="page-subtitle">Penerimaan iuran bulanan wajib kematian per Kepala Keluarga (Standar Rp20.000 / bulan).</p>
    </div>
    <a href="{{ route('keuangan', ['tab' => 'iuran']) }}" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="sipeja-card shadow-sm border-0">
            <div class="sipeja-card-header bg-white border-bottom p-3">
                <h5 class="sipeja-card-title text-dark mb-0">
                    <i class="fa-solid fa-receipt text-primary-sipeja me-2"></i> Formulir Pembayaran Iuran
                </h5>
            </div>
            <form action="{{ route('keuangan.iuran.store') }}" method="POST" class="p-4">
                @csrf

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
                    {{-- Pilih Kepala Keluarga --}}
                    <div class="col-12">
                        <label for="kepala_keluarga_id" class="form-label fw-semibold small">Nama Kepala Keluarga <span class="text-danger">*</span></label>
                        <select name="kepala_keluarga_id" id="kepala_keluarga_id" class="form-select @error('kepala_keluarga_id') is-invalid @enderror" required onchange="syncNominal(this)">
                            <option value="">-- Pilih Kepala Keluarga --</option>
                            @foreach($allKkOptions as $kk)
                                <option value="{{ $kk->id }}" 
                                        data-nominal="{{ (int) $kk->nominal_iuran_bulanan }}" 
                                        {{ old('kepala_keluarga_id') == $kk->id ? 'selected' : '' }}>
                                    {{ $kk->nama_lengkap }} (RW {{ $kk->rw }}{{ $kk->rt ? '/RT ' . $kk->rt : '' }}) - {{ $kk->alamat }}
                                </option>
                            @endforeach
                        </select>
                        @error('kepala_keluarga_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
                                <option value="{{ $bNum }}" {{ old('bulan', now()->month) == $bNum ? 'selected' : '' }}>{{ $bName }}</option>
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
                               value="{{ old('tahun', now()->year) }}" 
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
                                   value="{{ old('nominal', 20000) }}" 
                                   min="1" 
                                   step="any" 
                                   required>
                        </div>
                        <div class="form-text small">Nominal awal Rp20.000 / KK / bulan (dapat diubah sesuai kesepakatan).</div>
                        @error('nominal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Status Pembayaran --}}
                    <div class="col-md-6">
                        <label for="status" class="form-label fw-semibold small">Status Pembayaran <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="lunas" {{ old('status', 'lunas') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                            <option value="belum_lunas" {{ old('status') === 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                        </select>
                        <div class="form-text small">Pembayaran "Lunas" otomatis menambah kas penerimaan.</div>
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
                               value="{{ old('tanggal_bayar', date('Y-m-d')) }}" 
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
                               placeholder="Contoh: Tunai via bendahara RT / titip koordinator" 
                               value="{{ old('catatan') }}">
                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('keuangan', ['tab' => 'iuran']) }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary-sipeja px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Pembayaran Iuran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function syncNominal(el) {
        const selected = el.options[el.selectedIndex];
        const nominal = selected.getAttribute('data-nominal');
        if (nominal) {
            document.getElementById('nominal').value = nominal;
        }
    }
</script>
@endpush
@endsection
