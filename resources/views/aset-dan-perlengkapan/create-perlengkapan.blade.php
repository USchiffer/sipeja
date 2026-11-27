@extends('layouts.app')

@section('title', 'Tambah Perlengkapan Habis Pakai')

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('aset-dan-perlengkapan', ['tab' => 'perlengkapan']) }}" class="text-decoration-none text-muted">Aset & Perlengkapan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Perlengkapan</li>
            </ol>
        </nav>
        <h1 class="page-title">Tambah Perlengkapan Habis Pakai</h1>
        <p class="page-subtitle">Daftarkan bahan kebutuhan pemulasaraan jenazah seperti kain kafan, kapas, kapur barus, dan pewangi.</p>
    </div>
    <a href="{{ route('aset-dan-perlengkapan', ['tab' => 'perlengkapan']) }}" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="sipeja-card shadow-sm border-0">
            <div class="sipeja-card-header bg-white border-bottom p-3">
                <h5 class="sipeja-card-title text-dark mb-0">
                    <i class="fa-solid fa-box-open text-primary-sipeja me-2"></i> Formulir Perlengkapan & Stok Baru
                </h5>
            </div>
            <form action="{{ route('perlengkapan.store') }}" method="POST" class="p-4">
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
                    {{-- Nama Barang Perlengkapan --}}
                    <div class="col-12">
                        <label for="nama_barang" class="form-label fw-semibold small">Nama Barang Perlengkapan <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="nama_barang" 
                               id="nama_barang" 
                               class="form-control @error('nama_barang') is-invalid @enderror" 
                               placeholder="Contoh: Paket Kain Kafan Pria / Kapas Medis Steril / Kapur Barus & Bidara" 
                               value="{{ old('nama_barang') }}" 
                               required>
                        @error('nama_barang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Kategori Perlengkapan --}}
                    <div class="col-md-6">
                        <label for="kategori" class="form-label fw-semibold small">Kategori Perlengkapan <span class="text-danger">*</span></label>
                        <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Kain Kafan" {{ old('kategori') == 'Kain Kafan' ? 'selected' : '' }}>Kain Kafan</option>
                            <option value="Kapas & Perban" {{ old('kategori') == 'Kapas & Perban' ? 'selected' : '' }}>Kapas & Perban</option>
                            <option value="Pewangi & Pembersih" {{ old('kategori') == 'Pewangi & Pembersih' ? 'selected' : '' }}>Pewangi & Pembersih (Kapur Barus, Sabun, Minyak Wangi)</option>
                            <option value="Perlengkapan Makam" {{ old('kategori') == 'Perlengkapan Makam' ? 'selected' : '' }}>Perlengkapan Makam (Papan Nisan, dll.)</option>
                            <option value="Perlengkapan Lainnya" {{ old('kategori') == 'Perlengkapan Lainnya' ? 'selected' : '' }}>Perlengkapan Pengurusan Jenazah Lainnya</option>
                        </select>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Satuan Barang --}}
                    <div class="col-md-6">
                        <label for="satuan" class="form-label fw-semibold small">Satuan Barang <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="satuan" 
                               id="satuan" 
                               class="form-control @error('satuan') is-invalid @enderror" 
                               placeholder="Contoh: Paket / Roll / Pak / Botol / Unit" 
                               value="{{ old('satuan', 'Paket') }}" 
                               required>
                        @error('satuan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Jumlah Stok Awal --}}
                    <div class="col-md-6">
                        <label for="stok" class="form-label fw-semibold small">Jumlah Stok Awal <span class="text-danger">*</span></label>
                        <input type="number" 
                               name="stok" 
                               id="stok" 
                               class="form-control @error('stok') is-invalid @enderror" 
                               min="0" 
                               value="{{ old('stok', 10) }}" 
                               required>
                        <div class="form-text small">Stok awal akan dicatat otomatis sebagai riwayat "Barang Masuk".</div>
                        @error('stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Stok Minimum (Batas Peringatan) --}}
                    <div class="col-md-6">
                        <label for="minimum_stok" class="form-label fw-semibold small">Batas Stok Minimum (Peringatan) <span class="text-danger">*</span></label>
                        <input type="number" 
                               name="minimum_stok" 
                               id="minimum_stok" 
                               class="form-control @error('minimum_stok') is-invalid @enderror" 
                               min="0" 
                               value="{{ old('minimum_stok', 5) }}" 
                               required>
                        <div class="form-text small">Sistem akan memberi tanda peringatan jika stok mencapai atau di bawah angka ini.</div>
                        @error('minimum_stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Keterangan --}}
                    <div class="col-12">
                        <label for="keterangan" class="form-label fw-semibold small">Keterangan / Rincian Isi</label>
                        <textarea name="keterangan" 
                                  id="keterangan" 
                                  rows="3" 
                                  class="form-control @error('keterangan') is-invalid @enderror" 
                                  placeholder="Contoh: Terdiri atas 3 helai kain mori super, tali 5 utas, kapas gulung, bubuk cendana...">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('aset-dan-perlengkapan', ['tab' => 'perlengkapan']) }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary-sipeja px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perlengkapan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
