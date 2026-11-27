@extends('layouts.app')

@section('title', 'Edit Data Perlengkapan - ' . $aset->nama_barang)

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('aset-dan-perlengkapan', ['tab' => 'perlengkapan']) }}" class="text-decoration-none text-muted">Aset & Perlengkapan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Perlengkapan</li>
            </ol>
        </nav>
        <h1 class="page-title">Edit Data Perlengkapan</h1>
        <p class="page-subtitle">Perbarui data item perlengkapan <strong>{{ $aset->kode_aset }}</strong> ({{ $aset->nama_barang }}).</p>
    </div>
    <a href="{{ route('aset-dan-perlengkapan', ['tab' => 'perlengkapan']) }}" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="sipeja-card shadow-sm border-0">
            <div class="sipeja-card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <h5 class="sipeja-card-title text-dark mb-0">
                    <i class="fa-solid fa-pen-to-square text-primary-sipeja me-2"></i> Perbarui Data Perlengkapan
                </h5>
                <span class="badge bg-secondary font-monospace">{{ $aset->kode_aset }}</span>
            </div>
            <form action="{{ route('perlengkapan.update', $aset) }}" method="POST" class="p-4">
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
                    {{-- Nama Barang Perlengkapan --}}
                    <div class="col-12">
                        <label for="nama_barang" class="form-label fw-semibold small">Nama Barang Perlengkapan <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="nama_barang" 
                               id="nama_barang" 
                               class="form-control @error('nama_barang') is-invalid @enderror" 
                               value="{{ old('nama_barang', $aset->nama_barang) }}" 
                               required>
                        @error('nama_barang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Kategori Perlengkapan --}}
                    <div class="col-md-6">
                        <label for="kategori" class="form-label fw-semibold small">Kategori Perlengkapan <span class="text-danger">*</span></label>
                        <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                            @php $kat = old('kategori', $aset->kategori); @endphp
                            <option value="Kain Kafan" {{ $kat == 'Kain Kafan' ? 'selected' : '' }}>Kain Kafan</option>
                            <option value="Kapas & Perban" {{ $kat == 'Kapas & Perban' ? 'selected' : '' }}>Kapas & Perban</option>
                            <option value="Pewangi & Pembersih" {{ $kat == 'Pewangi & Pembersih' ? 'selected' : '' }}>Pewangi & Pembersih (Kapur Barus, Sabun, Minyak Wangi)</option>
                            <option value="Perlengkapan Makam" {{ $kat == 'Perlengkapan Makam' ? 'selected' : '' }}>Perlengkapan Makam (Papan Nisan, dll.)</option>
                            <option value="Perlengkapan Lainnya" {{ $kat == 'Perlengkapan Lainnya' ? 'selected' : '' }}>Perlengkapan Pengurusan Jenazah Lainnya</option>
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
                               value="{{ old('satuan', $aset->satuan) }}" 
                               required>
                        @error('satuan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Info Stok Saat Ini (Read-only di edit master, ubah via transaksi masuk/keluar) --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Sisa Stok Saat Ini</label>
                        <div class="input-group">
                            <input type="text" class="form-control bg-light fw-bold" value="{{ $aset->stok }}" readonly>
                            <span class="input-group-text bg-light text-muted">{{ $aset->satuan }}</span>
                        </div>
                        <div class="form-text small text-muted">Untuk menambah atau mengurangi stok, gunakan tombol <strong>Masuk / Keluar</strong> di tabel inventaris.</div>
                    </div>

                    {{-- Stok Minimum (Batas Peringatan) --}}
                    <div class="col-md-6">
                        <label for="minimum_stok" class="form-label fw-semibold small">Batas Stok Minimum (Peringatan) <span class="text-danger">*</span></label>
                        <input type="number" 
                               name="minimum_stok" 
                               id="minimum_stok" 
                               class="form-control @error('minimum_stok') is-invalid @enderror" 
                               min="0" 
                               value="{{ old('minimum_stok', $aset->minimum_stok) }}" 
                               required>
                        <div class="form-text small">Peringatan aktif jika stok &le; angka ini.</div>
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
                                  class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $aset->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('aset-dan-perlengkapan', ['tab' => 'perlengkapan']) }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary-sipeja px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Perbarui Perlengkapan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
