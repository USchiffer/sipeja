@extends('layouts.app')

@section('title', 'Edit Transaksi Kas - ' . $transaksi->kode_transaksi)

@section('content')
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('keuangan', ['tab' => 'transaksi']) }}" class="text-decoration-none text-muted">Keuangan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Transaksi</li>
            </ol>
        </nav>
        <h1 class="page-title">Edit Transaksi Kas</h1>
        <p class="page-subtitle">Perbarui data mutasi kas kode <strong>{{ $transaksi->kode_transaksi }}</strong>.</p>
    </div>
    <a href="{{ route('keuangan', ['tab' => 'transaksi']) }}" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Keuangan
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="sipeja-card shadow-sm border-0">
            <div class="sipeja-card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <h5 class="sipeja-card-title text-dark mb-0">
                    <i class="fa-solid fa-pen-to-square text-primary-sipeja me-2"></i> Perbarui Data Transaksi Kas
                </h5>
                <span class="badge bg-secondary font-monospace">{{ $transaksi->kode_transaksi }}</span>
            </div>
            <form action="{{ route('keuangan.transaksi.update', $transaksi) }}" method="POST" class="p-4">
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
                    {{-- Jenis Transaksi --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Jenis Transaksi <span class="text-danger">*</span></label>
                        <div class="btn-group w-100" role="group">
                            @php $jenisVal = old('jenis', $transaksi->jenis); @endphp
                            <input type="radio" class="btn-check" name="jenis" id="jenisPemasukan" value="pemasukan" {{ $jenisVal === 'pemasukan' ? 'checked' : '' }} onchange="toggleKategori('pemasukan')">
                            <label class="btn btn-outline-success" for="jenisPemasukan">
                                <i class="fa-solid fa-arrow-down-long me-1"></i> Pemasukan Kas (+)
                            </label>

                            <input type="radio" class="btn-check" name="jenis" id="jenisPengeluaran" value="pengeluaran" {{ $jenisVal === 'pengeluaran' ? 'checked' : '' }} onchange="toggleKategori('pengeluaran')">
                            <label class="btn btn-outline-danger" for="jenisPengeluaran">
                                <i class="fa-solid fa-arrow-up-long me-1"></i> Pengeluaran Kas (-)
                            </label>
                        </div>
                    </div>

                    {{-- Kategori Transaksi --}}
                    <div class="col-md-6">
                        <label for="kategori" class="form-label fw-semibold small">Kategori Pos Anggaran <span class="text-danger">*</span></label>
                        <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                            @php $katVal = old('kategori', $transaksi->kategori); @endphp
                            <optgroup id="optgroupPemasukan" label="Pos Pemasukan" style="{{ $jenisVal === 'pemasukan' ? '' : 'display: none;' }}">
                                @foreach($kategoriPemasukan as $kat)
                                    <option value="{{ $kat }}" {{ $katVal == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                                @endforeach
                            </optgroup>
                            <optgroup id="optgroupPengeluaran" label="Pos Pengeluaran" style="{{ $jenisVal === 'pengeluaran' ? '' : 'display: none;' }}">
                                @foreach($kategoriPengeluaran as $kat)
                                    <option value="{{ $kat }}" {{ $katVal == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Wilayah RW Terkait --}}
                    <div class="col-md-6">
                        <label for="rw" class="form-label fw-semibold small">Wilayah RW Terkait</label>
                        <select name="rw" id="rw" class="form-select @error('rw') is-invalid @enderror">
                            <option value="">Pusat / Operasional Umum</option>
                            @php $rwVal = old('rw', $transaksi->rw); @endphp
                            @foreach($daftarRw as $rwItem)
                                <option value="{{ $rwItem }}" {{ $rwVal == $rwItem ? 'selected' : '' }}>RW {{ $rwItem }}</option>
                            @endforeach
                        </select>
                        @error('rw')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nominal --}}
                    <div class="col-md-6">
                        <label for="nominal" class="form-label fw-semibold small">Nominal Transaksi (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">Rp</span>
                            <input type="number" 
                                   name="nominal" 
                                   id="nominal" 
                                   class="form-control @error('nominal') is-invalid @enderror" 
                                   min="1" 
                                   step="any" 
                                   value="{{ old('nominal', (int) $transaksi->nominal) }}" 
                                   required>
                        </div>
                        @error('nominal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tanggal Transaksi --}}
                    <div class="col-md-6">
                        <label for="tanggal" class="form-label fw-semibold small">Tanggal Transaksi <span class="text-danger">*</span></label>
                        <input type="date" 
                               name="tanggal" 
                               id="tanggal" 
                               class="form-control @error('tanggal') is-invalid @enderror" 
                               value="{{ old('tanggal', $transaksi->tanggal->format('Y-m-d')) }}" 
                               required>
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Keterangan / Deskripsi --}}
                    <div class="col-12">
                        <label for="deskripsi" class="form-label fw-semibold small">Keterangan / Pos Rincian <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" 
                                  id="deskripsi" 
                                  rows="3" 
                                  class="form-control @error('deskripsi') is-invalid @enderror" 
                                  required>{{ old('deskripsi', $transaksi->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('keuangan', ['tab' => 'transaksi']) }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary-sipeja px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Perbarui Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleKategori(jenis) {
        const groupIn = document.getElementById('optgroupPemasukan');
        const groupOut = document.getElementById('optgroupPengeluaran');
        const select = document.getElementById('kategori');

        if (jenis === 'pemasukan') {
            groupIn.style.display = '';
            groupOut.style.display = 'none';
            select.value = groupIn.querySelector('option').value;
        } else {
            groupIn.style.display = 'none';
            groupOut.style.display = '';
            select.value = groupOut.querySelector('option').value;
        }
    }
</script>
@endpush
@endsection
