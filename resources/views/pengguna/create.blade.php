@extends('layouts.app')

@section('title', 'Tambah Pengguna Baru')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tambah Pengguna Baru</h1>
        <p class="page-subtitle">Daftarkan akun pengguna baru dan tentukan hak akses peran (role) dalam sistem SIPEJA.</p>
    </div>
    <div>
        <a href="{{ route('pengguna.index') }}" class="btn btn-outline-secondary">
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
                    Formulir Pendaftaran Akun Pengguna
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

                <form action="{{ route('pengguna.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <!-- Nama Lengkap -->
                        <div class="col-12 col-md-6">
                            <label for="name" class="form-label small fw-semibold text-dark">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   placeholder="Contoh: Bpk. H. Sulaiman" 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="col-12 col-md-6">
                            <label for="email" class="form-label small fw-semibold text-dark">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   placeholder="sulaiman@sipeja.id" 
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="col-12 col-md-6">
                            <label for="password" class="form-label small fw-semibold text-dark">Kata Sandi Awal <span class="text-danger">*</span></label>
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Minimal 6 karakter" 
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted" style="font-size: 0.75rem;">Kata sandi akan otomatis dienkripsi dengan standar Laravel Hash.</small>
                        </div>

                        <!-- No. Telepon -->
                        <div class="col-12 col-md-6">
                            <label for="phone" class="form-label small fw-semibold text-dark">No. Handphone / WhatsApp</label>
                            <input type="text" 
                                   class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone') }}" 
                                   placeholder="Contoh: 081234567890">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Peran (Role) -->
                        <div class="col-12 col-md-6">
                            <label for="role" class="form-label small fw-semibold text-dark">Peran / Role Pengguna <span class="text-danger">*</span></label>
                            <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required onchange="handleRoleChange(this.value)">
                                <option value="">-- Pilih Peran --</option>
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin (Akses Penuh Seluruh Sistem)</option>
                                <option value="bendahara" {{ old('role') === 'bendahara' ? 'selected' : '' }}>Bendahara (Kelola Iuran & Keuangan)</option>
                                <option value="petugas" {{ old('role') === 'petugas' ? 'selected' : '' }}>Petugas (Pelaksana Tugas Lapangan)</option>
                                <option value="ketua_rw" {{ old('role') === 'ketua_rw' ? 'selected' : '' }}>Ketua RW (Khusus Wilayah RW Tertentu)</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Wilayah RW -->
                        <div class="col-12 col-md-6" id="rwContainer">
                            <label for="rw" class="form-label small fw-semibold text-dark">
                                Nomor RW <span class="text-danger" id="rwRequiredMarker" style="display: none;">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('rw') is-invalid @enderror" 
                                   id="rw" 
                                   name="rw" 
                                   value="{{ old('rw') }}" 
                                   placeholder="Contoh: 03, 05">
                            @error('rw')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted" id="rwHelpText" style="font-size: 0.75rem;">
                                Wajib diisi jika peran pengguna adalah <strong>Ketua RW</strong>.
                            </small>
                        </div>

                        <!-- Status Akun Aktif -->
                        <div class="col-12 mt-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label small fw-medium" for="is_active">
                                    Aktifkan akun ini segera (dapat langsung masuk ke sistem)
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('pengguna.index') }}" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-primary-sipeja px-4">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Pengguna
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
    function handleRoleChange(role) {
        const marker = document.getElementById('rwRequiredMarker');
        const rwInput = document.getElementById('rw');
        if (role === 'ketua_rw') {
            marker.style.display = 'inline';
            rwInput.setAttribute('required', 'required');
        } else {
            marker.style.display = 'none';
            rwInput.removeAttribute('required');
        }
    }

    // Run on initial load
    document.addEventListener('DOMContentLoaded', function () {
        handleRoleChange(document.getElementById('role').value);
    });
</script>
@endpush
