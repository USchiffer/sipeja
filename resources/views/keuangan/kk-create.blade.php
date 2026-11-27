@extends('layouts.app')

@section('title', 'Tambah Data Kepala Keluarga')

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('keuangan', ['tab' => 'kk']) }}" class="text-decoration-none text-muted">Keuangan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Kepala Keluarga</li>
            </ol>
        </nav>
        <h1 class="page-title">Tambah Data Kepala Keluarga</h1>
        <p class="page-subtitle">Daftarkan data warga / kepala keluarga sebagai wajib iuran rukun kematian.</p>
    </div>
    <a href="{{ route('keuangan', ['tab' => 'kk']) }}" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="sipeja-card shadow-sm border-0">
            <div class="sipeja-card-header bg-white border-bottom p-3">
                <h5 class="sipeja-card-title text-dark mb-0">
                    <i class="fa-solid fa-user-plus text-primary-sipeja me-2"></i> Formulir Kepala Keluarga
                </h5>
            </div>
            <form action="{{ route('keuangan.kk.store') }}" method="POST" class="p-4">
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
                    {{-- Nama Lengkap KK --}}
                    <div class="col-12">
                        <label for="nama_lengkap" class="form-label fw-semibold small">Nama Lengkap Kepala Keluarga <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="nama_lengkap" 
                               id="nama_lengkap" 
                               class="form-control @error('nama_lengkap') is-invalid @enderror" 
                               placeholder="Contoh: Bpk. H. Ahmad Fauzi" 
                               value="{{ old('nama_lengkap') }}" 
                               required>
                        @error('nama_lengkap')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nomor KK & Telepon --}}
                    <div class="col-md-6">
                        <label for="no_kk" class="form-label fw-semibold small">Nomor Kartu Keluarga (KK)</label>
                        <input type="text" 
                               name="no_kk" 
                               id="no_kk" 
                               class="form-control @error('no_kk') is-invalid @enderror" 
                               placeholder="16 digit nomor KK" 
                               value="{{ old('no_kk') }}">
                        @error('no_kk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold small">Nomor Telepon / WhatsApp</label>
                        <input type="text" 
                               name="phone" 
                               id="phone" 
                               class="form-control @error('phone') is-invalid @enderror" 
                               placeholder="Contoh: 081234567890" 
                               value="{{ old('phone') }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div class="col-12">
                        <label for="alamat" class="form-label fw-semibold small">Alamat Tempat Tinggal <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="alamat" 
                               id="alamat" 
                               class="form-control @error('alamat') is-invalid @enderror" 
                               placeholder="Contoh: Jl. Melati No. 12" 
                               value="{{ old('alamat') }}" 
                               required>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- RW & RT --}}
                    <div class="col-md-6">
                        <label for="rw" class="form-label fw-semibold small">Wilayah RW <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="rw" 
                               id="rw" 
                               class="form-control @error('rw') is-invalid @enderror" 
                               placeholder="Contoh: 03" 
                               value="{{ old('rw') }}" 
                               required>
                        @error('rw')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="rt" class="form-label fw-semibold small">Wilayah RT</label>
                        <input type="text" 
                               name="rt" 
                               id="rt" 
                               class="form-control @error('rt') is-invalid @enderror" 
                               placeholder="Contoh: 02" 
                               value="{{ old('rt') }}">
                        @error('rt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Status Keaktifan & Nominal Iuran --}}
                    <div class="col-md-6">
                        <label for="status_keaktifan" class="form-label fw-semibold small">Status Keaktifan Warga <span class="text-danger">*</span></label>
                        <select name="status_keaktifan" id="status_keaktifan" class="form-select @error('status_keaktifan') is-invalid @enderror" required>
                            <option value="aktif" {{ old('status_keaktifan', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="tidak_aktif" {{ old('status_keaktifan') === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                        @error('status_keaktifan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="nominal_iuran_bulanan" class="form-label fw-semibold small">Ketetapan Iuran Bulanan (Rp)</label>
                        <input type="number" 
                               name="nominal_iuran_bulanan" 
                               id="nominal_iuran_bulanan" 
                               class="form-control @error('nominal_iuran_bulanan') is-invalid @enderror" 
                               value="{{ old('nominal_iuran_bulanan', 20000) }}" 
                               min="1">
                        <div class="form-text small">Nominal awal standar Rp20.000 / KK / bulan.</div>
                        @error('nominal_iuran_bulanan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('keuangan', ['tab' => 'kk']) }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary-sipeja px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Kepala Keluarga
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
