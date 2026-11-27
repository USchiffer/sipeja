@extends('layouts.app')

@section('title', 'Ubah Data Pengguna')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Ubah Data Pengguna</h1>
        <p class="page-subtitle">Perbarui profil akun, hak akses role, status, atau reset kata sandi pengguna.</p>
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
                    <i class="fa-regular fa-pen-to-square me-2 text-primary-sipeja"></i>
                    Edit Akun: {{ $user->name }}
                </h5>
                <span class="badge bg-primary-subtle-sipeja">{{ $user->role_label }}</span>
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

                <form action="{{ route('pengguna.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <!-- Nama Lengkap -->
                        <div class="col-12 col-md-6">
                            <label for="name" class="form-label small fw-semibold text-dark">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $user->name) }}" 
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
                                   value="{{ old('email', $user->email) }}" 
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password (Optional) -->
                        <div class="col-12 col-md-6">
                            <label for="password" class="form-label small fw-semibold text-dark">Kata Sandi Baru (Opsional)</label>
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Kosongkan jika tidak ingin mengubah">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted" style="font-size: 0.75rem;">Biarkan kosong jika tetap menggunakan kata sandi saat ini.</small>
                        </div>

                        <!-- No. Telepon -->
                        <div class="col-12 col-md-6">
                            <label for="phone" class="form-label small fw-semibold text-dark">No. Handphone / WhatsApp</label>
                            <input type="text" 
                                   class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone', $user->phone) }}" 
                                   placeholder="Contoh: 081234567890">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Peran (Role) -->
                        <div class="col-12 col-md-6">
                            <label for="role" class="form-label small fw-semibold text-dark">Peran / Role Pengguna <span class="text-danger">*</span></label>
                            <select class="form-select @error('role') is-invalid @enderror" 
                                    id="role" 
                                    name="role" 
                                    required 
                                    onchange="handleRoleChange(this.value)"
                                    {{ $user->id === Auth::id() ? 'disabled' : '' }}>
                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin (Akses Penuh Seluruh Sistem)</option>
                                <option value="bendahara" {{ old('role', $user->role) === 'bendahara' ? 'selected' : '' }}>Bendahara (Kelola Iuran & Keuangan)</option>
                                <option value="petugas" {{ old('role', $user->role) === 'petugas' ? 'selected' : '' }}>Petugas (Pelaksana Tugas Lapangan)</option>
                                <option value="ketua_rw" {{ old('role', $user->role) === 'ketua_rw' ? 'selected' : '' }}>Ketua RW (Khusus Wilayah RW Tertentu)</option>
                            </select>
                            @if($user->id === Auth::id())
                                <input type="hidden" name="role" value="{{ $user->role }}">
                                <small class="text-muted" style="font-size: 0.75rem;">Anda tidak dapat mengubah peran akun Anda sendiri saat sedang masuk.</small>
                            @endif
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
                                   value="{{ old('rw', $user->rw) }}" 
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
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       role="switch" 
                                       id="is_active" 
                                       name="is_active" 
                                       value="1" 
                                       {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                                       {{ $user->id === Auth::id() ? 'disabled' : '' }}>
                                <label class="form-check-label small fw-medium" for="is_active">
                                    Status Akun Aktif
                                </label>
                                @if($user->id === Auth::id())
                                    <input type="hidden" name="is_active" value="1">
                                    <small class="text-muted d-block" style="font-size: 0.75rem;">Anda tidak dapat menonaktifkan akun sendiri.</small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('pengguna.index') }}" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-primary-sipeja px-4">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Perbarui Data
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

    document.addEventListener('DOMContentLoaded', function () {
        handleRoleChange(document.getElementById('role').value);
    });
</script>
@endpush
