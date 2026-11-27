@extends('layouts.app')

@section('title', 'Ubah Laporan Kabar Duka')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Ubah Laporan Kabar Duka</h1>
        <p class="page-subtitle">Perbarui data laporan kematian, status penanganan, atau informasi kontak keluarga.</p>
    </div>
    <div>
        <a href="{{ route('laporan-kabar-duka.show', $laporan) }}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Detail
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-lg-9">
        <div class="sipeja-card">
            <div class="sipeja-card-header">
                <h5 class="sipeja-card-title">
                    <i class="fa-regular fa-pen-to-square me-2 text-primary-sipeja"></i>
                    Edit Laporan: {{ $laporan->kode_laporan }} ({{ $laporan->nama_jenazah }})
                </h5>
            </div>
            <div class="sipeja-card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm small py-2 px-3 mb-4" role="alert">
                        <div class="fw-semibold mb-1"><i class="fa-solid fa-circle-exclamation me-1"></i> Terjadi kesalahan input:</div>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('laporan-kabar-duka.update', $laporan) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Section 1: Data Almarhum / Ah -->
                    <h6 class="fw-bold text-dark-sipeja mb-3 pb-2 border-bottom">
                        <i class="fa-solid fa-user me-2 text-primary-sipeja"></i> Data Warga yang Meninggal Dunia
                    </h6>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <label for="nama_jenazah" class="form-label small fw-semibold text-dark">Nama Lengkap Jenazah <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('nama_jenazah') is-invalid @enderror" 
                                   id="nama_jenazah" 
                                   name="nama_jenazah" 
                                   value="{{ old('nama_jenazah', $laporan->nama_jenazah) }}" 
                                   required>
                            @error('nama_jenazah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6 col-md-3">
                            <label for="jenis_kelamin" class="form-label small fw-semibold text-dark">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-select @error('jenis_kelamin') is-invalid @enderror" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="L" {{ old('jenis_kelamin', $laporan->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin', $laporan->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('jenis_kelamin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6 col-md-3">
                            <label for="usia" class="form-label small fw-semibold text-dark">Usia (Tahun)</label>
                            <input type="number" 
                                   class="form-control @error('usia') is-invalid @enderror" 
                                   id="usia" 
                                   name="usia" 
                                   value="{{ old('usia', $laporan->usia) }}">
                            @error('usia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="tanggal_wafat" class="form-label small fw-semibold text-dark">Tanggal & Waktu Meninggal <span class="text-danger">*</span></label>
                            <input type="datetime-local" 
                                   class="form-control @error('tanggal_wafat') is-invalid @enderror" 
                                   id="tanggal_wafat" 
                                   name="tanggal_wafat" 
                                   value="{{ old('tanggal_wafat', $laporan->tanggal_wafat->format('Y-m-d\TH:i')) }}" 
                                   required>
                            @error('tanggal_wafat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6 col-md-3">
                            <label for="rt" class="form-label small fw-semibold text-dark">RT</label>
                            <input type="text" 
                                   class="form-control @error('rt') is-invalid @enderror" 
                                   id="rt" 
                                   name="rt" 
                                   value="{{ old('rt', $laporan->rt) }}">
                            @error('rt')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6 col-md-3">
                            <label for="rw" class="form-label small fw-semibold text-dark">RW <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('rw') is-invalid @enderror" 
                                   id="rw" 
                                   name="rw" 
                                   value="{{ old('rw', $laporan->rw) }}" 
                                   required>
                            @error('rw')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="alamat_duka" class="form-label small fw-semibold text-dark">Alamat Rumah Duka <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('alamat_duka') is-invalid @enderror" 
                                      id="alamat_duka" 
                                      name="alamat_duka" 
                                      rows="2" 
                                      required>{{ old('alamat_duka', $laporan->alamat_duka) }}</textarea>
                            @error('alamat_duka')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Section 2: Status & Tahap Penanganan -->
                    <h6 class="fw-bold text-dark-sipeja mb-3 pb-2 border-bottom">
                        <i class="fa-solid fa-compass me-2 text-primary-sipeja"></i> Status Fardhu Kifayah
                    </h6>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <label for="status" class="form-label small fw-semibold text-dark">Status Pekerjaan <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="menunggu" {{ old('status', $laporan->status) === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="proses" {{ old('status', $laporan->status) === 'proses' ? 'selected' : '' }}>Sedang Diproses</option>
                                <option value="selesai" {{ old('status', $laporan->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="tahap_pengurusan" class="form-label small fw-semibold text-dark">Tahap Pengurusan Terkini <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('tahap_pengurusan') is-invalid @enderror" 
                                   id="tahap_pengurusan" 
                                   name="tahap_pengurusan" 
                                   value="{{ old('tahap_pengurusan', $laporan->tahap_pengurusan) }}" 
                                   placeholder="Contoh: Proses Memandikan, Mengkafani, Pemakaman Selesai" 
                                   required>
                            @error('tahap_pengurusan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Section 3: Data Kontak Keluarga -->
                    <h6 class="fw-bold text-dark-sipeja mb-3 pb-2 border-bottom">
                        <i class="fa-solid fa-address-book me-2 text-primary-sipeja"></i> Kontak Keluarga / Ahli Waris
                    </h6>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <label for="nama_pelapor" class="form-label small fw-semibold text-dark">Nama Keluarga yang Dapat Dihubungi <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('nama_pelapor') is-invalid @enderror" 
                                   id="nama_pelapor" 
                                   name="nama_pelapor" 
                                   value="{{ old('nama_pelapor', $laporan->nama_pelapor) }}" 
                                   required>
                            @error('nama_pelapor')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="kontak_pelapor" class="form-label small fw-semibold text-dark">Nomor Telepon / WhatsApp Keluarga <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('kontak_pelapor') is-invalid @enderror" 
                                   id="kontak_pelapor" 
                                   name="kontak_pelapor" 
                                   value="{{ old('kontak_pelapor', $laporan->kontak_pelapor) }}" 
                                   required>
                            @error('kontak_pelapor')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="keterangan" class="form-label small fw-semibold text-dark">Keterangan Tambahan / Wasiat</label>
                            <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                      id="keterangan" 
                                      name="keterangan" 
                                      rows="3">{{ old('keterangan', $laporan->keterangan) }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('laporan-kabar-duka.show', $laporan) }}" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-primary-sipeja px-4">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Perbarui Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
