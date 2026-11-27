@extends('layouts.app')

@section('title', 'Edit Data Aset - ' . $aset->nama_barang)

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('aset-dan-perlengkapan', ['tab' => 'aset']) }}" class="text-decoration-none text-muted">Aset & Perlengkapan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Aset</li>
            </ol>
        </nav>
        <h1 class="page-title">Edit Data Aset</h1>
        <p class="page-subtitle">Perbarui informasi kode <strong>{{ $aset->kode_aset }}</strong> ({{ $aset->nama_barang }}).</p>
    </div>
    <a href="{{ route('aset-dan-perlengkapan', ['tab' => 'aset']) }}" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="sipeja-card shadow-sm border-0">
            <div class="sipeja-card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <h5 class="sipeja-card-title text-dark mb-0">
                    <i class="fa-solid fa-pen-to-square text-primary-sipeja me-2"></i> Perbarui Data Aset Tetap
                </h5>
                <span class="badge bg-secondary font-monospace">{{ $aset->kode_aset }}</span>
            </div>
            <form action="{{ route('aset.update', $aset) }}" method="POST" class="p-4">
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
                    {{-- Nama Aset --}}
                    <div class="col-12">
                        <label for="nama_barang" class="form-label fw-semibold small">Nama Aset / Peralatan <span class="text-danger">*</span></label>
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

                    {{-- Kategori Aset --}}
                    <div class="col-md-6">
                        <label for="kategori" class="form-label fw-semibold small">Kategori Aset <span class="text-danger">*</span></label>
                        <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                            @php $kat = old('kategori', $aset->kategori); @endphp
                            <option value="Ambulans" {{ $kat == 'Ambulans' ? 'selected' : '' }}>Ambulans / Mobil Jenazah</option>
                            <option value="Keranda" {{ $kat == 'Keranda' ? 'selected' : '' }}>Keranda Jenazah</option>
                            <option value="Dipan Pemandian" {{ $kat == 'Dipan Pemandian' ? 'selected' : '' }}>Dipan Pemandian Jenazah</option>
                            <option value="Tenda" {{ $kat == 'Tenda' ? 'selected' : '' }}>Tenda Duka</option>
                            <option value="Kursi" {{ $kat == 'Kursi' ? 'selected' : '' }}>Kursi Lipat Tamu</option>
                            <option value="Peralatan Pendukung" {{ $kat == 'Peralatan Pendukung' ? 'selected' : '' }}>Peralatan Pendukung Lainnya</option>
                        </select>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Jumlah Unit --}}
                    <div class="col-md-3">
                        <label for="stok" class="form-label fw-semibold small">Jumlah Unit <span class="text-danger">*</span></label>
                        <input type="number" 
                               name="stok" 
                               id="stok" 
                               class="form-control @error('stok') is-invalid @enderror" 
                               min="0" 
                               value="{{ old('stok', $aset->stok) }}" 
                               required>
                        @error('stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Satuan Unit --}}
                    <div class="col-md-3">
                        <label for="satuan" class="form-label fw-semibold small">Satuan</label>
                        <input type="text" 
                               name="satuan" 
                               id="satuan" 
                               class="form-control @error('satuan') is-invalid @enderror" 
                               value="{{ old('satuan', $aset->satuan) }}">
                        @error('satuan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Kondisi Aset --}}
                    <div class="col-md-6">
                        <label for="kondisi" class="form-label fw-semibold small">Kondisi Aset <span class="text-danger">*</span></label>
                        <select name="kondisi" id="kondisi" class="form-select @error('kondisi') is-invalid @enderror" required>
                            @php $kon = old('kondisi', $aset->kondisi); @endphp
                            <option value="Baik" {{ $kon == 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Siap Pakai" {{ $kon == 'Siap Pakai' ? 'selected' : '' }}>Siap Pakai / Operasi</option>
                            <option value="Perlu Perbaikan" {{ $kon == 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                            <option value="Rusak" {{ $kon == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                        </select>
                        @error('kondisi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Keterangan --}}
                    <div class="col-12">
                        <label for="keterangan" class="form-label fw-semibold small">Keterangan / Spesifikasi</label>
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
                    <a href="{{ route('aset-dan-perlengkapan', ['tab' => 'aset']) }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary-sipeja px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Perbarui Data Aset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
