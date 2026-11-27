@extends('layouts.app')

@section('title', 'Terbitkan Penugasan Tim Baru')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Terbitkan Penugasan Tim Baru</h1>
        <p class="page-subtitle">Pilih laporan jenazah, tunjuk petugas penanggung jawab fardhu kifayah, dan tentukan sopir ambulans.</p>
    </div>
    <div>
        <a href="{{ route('penugasan.index') }}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="sipeja-card">
            <div class="sipeja-card-header">
                <h5 class="sipeja-card-title">
                    <i class="fa-solid fa-user-plus me-2 text-primary-sipeja"></i>
                    Formulir Penugasan Petugas Lapangan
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

                <form action="{{ route('penugasan.store') }}" method="POST">
                    @csrf

                    <!-- 1. Pilih Laporan Kabar Duka -->
                    <div class="mb-3">
                        <label for="laporan_kabar_duka_id" class="form-label small fw-semibold text-dark">
                            Pilih Laporan Kabar Duka / Jenazah <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('laporan_kabar_duka_id') is-invalid @enderror" 
                                id="laporan_kabar_duka_id" 
                                name="laporan_kabar_duka_id" 
                                required 
                                onchange="onLaporanSelect(this)">
                            <option value="">-- Pilih Laporan Jenazah Terkait --</option>
                            @foreach($laporanList as $lap)
                                <option value="{{ $lap->id }}" 
                                        data-nama="{{ $lap->nama_jenazah }}"
                                        data-alamat="{{ $lap->alamat_duka }}, RW {{ $lap->rw }}"
                                        data-jk="{{ $lap->jenis_kelamin }}"
                                        {{ old('laporan_kabar_duka_id', $selectedLaporan?->id) == $lap->id ? 'selected' : '' }}>
                                    [{{ $lap->kode_laporan }}] {{ $lap->nama_jenazah }} (RW {{ $lap->rw }}) - Status: {{ $lap->status_label }}
                                </option>
                            @endforeach
                        </select>
                        @error('laporan_kabar_duka_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted" style="font-size: 0.75rem;">
                            Data lokasi alamat dan identitas keluarga akan otomatis terhubung tanpa perlu mengisi ulang.
                        </small>
                    </div>

                    <div class="row g-3 mb-3">
                        <!-- Petugas Penanggung Jawab -->
                        <div class="col-12 col-md-6">
                            <label for="petugas_id" class="form-label small fw-semibold text-dark">
                                Petugas Penanggung Jawab <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('petugas_id') is-invalid @enderror" id="petugas_id" name="petugas_id" required>
                                <option value="">-- Pilih Petugas --</option>
                                @foreach($petugasList as $p)
                                    <option value="{{ $p->id }}" {{ old('petugas_id') == $p->id ? 'selected' : '' }}>
                                        {{ $p->name }} ({{ $p->role_label }})
                                    </option>
                                @endforeach
                            </select>
                            @error('petugas_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Sopir Ambulans (Opsional) -->
                        <div class="col-12 col-md-6">
                            <label for="nama_sopir" class="form-label small fw-semibold text-dark">
                                Sopir Ambulans (Jika Diperlukan)
                            </label>
                            <input type="text" 
                                   class="form-control @error('nama_sopir') is-invalid @enderror" 
                                   id="nama_sopir" 
                                   name="nama_sopir" 
                                   value="{{ old('nama_sopir') }}" 
                                   placeholder="Contoh: Bpk. Subagio (Driver Ambulans)">
                            @error('nama_sopir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Nama Tim -->
                        <div class="col-12 col-md-6">
                            <label for="tim_nama" class="form-label small fw-semibold text-dark">
                                Nama Regu / Tim Penugasan <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('tim_nama') is-invalid @enderror" id="tim_nama" name="tim_nama" required onchange="onTimChange(this.value)">
                                <option value="Tim Fardhu Kifayah Putra" {{ old('tim_nama') === 'Tim Fardhu Kifayah Putra' ? 'selected' : '' }}>Tim Fardhu Kifayah Putra</option>
                                <option value="Tim Fardhu Kifayah Putri" {{ old('tim_nama') === 'Tim Fardhu Kifayah Putri' ? 'selected' : '' }}>Tim Fardhu Kifayah Putri</option>
                                <option value="Tim Pemakaman & Transportasi" {{ old('tim_nama') === 'Tim Pemakaman & Transportasi' ? 'selected' : '' }}>Tim Pemakaman & Transportasi</option>
                                <option value="Tim Respon Cepat" {{ old('tim_nama') === 'Tim Respon Cepat' ? 'selected' : '' }}>Tim Respon Cepat</option>
                            </select>
                            @error('tim_nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tanggal Penugasan -->
                        <div class="col-12 col-md-6">
                            <label for="tanggal_penugasan" class="form-label small fw-semibold text-dark">
                                Tanggal & Waktu Tugas <span class="text-danger">*</span>
                            </label>
                            <input type="datetime-local" 
                                   class="form-control @error('tanggal_penugasan') is-invalid @enderror" 
                                   id="tanggal_penugasan" 
                                   name="tanggal_penugasan" 
                                   value="{{ old('tanggal_penugasan', now()->format('Y-m-d\TH:i')) }}" 
                                   required>
                            @error('tanggal_penugasan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Judul Tugas -->
                        <div class="col-12">
                            <label for="judul_tugas" class="form-label small fw-semibold text-dark">
                                Judul Penugasan <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('judul_tugas') is-invalid @enderror" 
                                   id="judul_tugas" 
                                   name="judul_tugas" 
                                   value="{{ old('judul_tugas', $selectedLaporan ? 'Pengurusan Jenazah ' . $selectedLaporan->nama_jenazah : '') }}" 
                                   placeholder="Contoh: Pemulasaraan & Shalat Jenazah Alm. H. Ahmad" 
                                   required>
                            @error('judul_tugas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Catatan Tugas -->
                        <div class="col-12">
                            <label for="catatan" class="form-label small fw-semibold text-dark">
                                Catatan Khusus Instruksi Tugas
                            </label>
                            <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                      id="catatan" 
                                      name="catatan" 
                                      rows="3" 
                                      placeholder="Instruksi khusus, persiapan kain kafan, koordinasi liang lahat, atau kebutuhan ambulans">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('penugasan.index') }}" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-primary-sipeja px-4">
                            <i class="fa-solid fa-paper-plane me-1"></i> Terbitkan Penugasan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function onLaporanSelect(selectElem) {
        const selectedOption = selectElem.options[selectElem.selectedIndex];
        const nama = selectedOption.getAttribute('data-nama');
        const jk = selectedOption.getAttribute('data-jk');
        const judulInput = document.getElementById('judul_tugas');
        const timSelect = document.getElementById('tim_nama');

        if (nama) {
            judulInput.value = 'Pengurusan Jenazah ' + nama;
            if (jk === 'P') {
                timSelect.value = 'Tim Fardhu Kifayah Putri';
            } else if (jk === 'L') {
                timSelect.value = 'Tim Fardhu Kifayah Putra';
            }
        }
    }
</script>
@endpush
