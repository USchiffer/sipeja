@extends('layouts.auth')

@section('title', 'Masuk ke Sistem')

@section('content')
<div class="auth-card">
    <div class="auth-header">
        <div class="auth-logo">
            <img src="{{ asset('images/logo.svg') }}" alt="Logo SIPEJA" height="46">
        </div>
        <h1 class="auth-title">Selamat Datang di SIPEJA</h1>
        <p class="auth-subtitle">Sistem Informasi Pengurusan Jenazah</p>
    </div>

    <div class="auth-body">
        <!-- Flash & Validation Alert Message -->
        @if (session('success'))
            <div class="auth-alert auth-alert-success">
                <i class="fa-solid fa-circle-check text-success flex-shrink-0"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('warning'))
            <div class="auth-alert auth-alert-warning">
                <i class="fa-solid fa-triangle-exclamation text-warning flex-shrink-0"></i>
                <div>{{ session('warning') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="auth-alert auth-alert-danger">
                <i class="fa-solid fa-circle-exclamation text-danger flex-shrink-0"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="auth-alert auth-alert-danger">
                <i class="fa-solid fa-circle-exclamation text-danger flex-shrink-0"></i>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <!-- Email Input -->
            <div class="mb-3">
                <label for="email" class="form-label">Alamat Email</label>
                <input type="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       id="email" 
                       name="email" 
                       placeholder="nama@sipeja.id" 
                       value="{{ old('email', 'admin@sipeja.id') }}" 
                       required 
                       autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password Input -->
            <div class="mb-3">
                <label for="password" class="form-label">Kata Sandi</label>
                <input type="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       id="password" 
                       name="password" 
                       placeholder="••••••••" 
                       value="password"
                       required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="rememberMe" name="remember" {{ old('remember', true) ? 'checked' : '' }}>
                <label class="form-check-label small text-muted" for="rememberMe">
                    Ingat sesi saya
                </label>
            </div>

            <!-- Submit Button -->
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary-sipeja py-2">
                    <i class="fa-solid fa-arrow-right-to-bracket me-2"></i> Masuk ke Sistem
                </button>
            </div>
        </form>

        <!-- Akun Demo Uji Coba -->
        <div class="auth-demo-box">
            <div class="auth-demo-title">
                <i class="fa-solid fa-user-check text-success"></i>
                <span>PILIH AKUN PENGUJIAN (PASSWORD: password)</span>
            </div>
            <div class="d-flex flex-wrap gap-1">
                <button type="button" class="auth-demo-btn" onclick="setCredentials('admin@sipeja.id')">Admin</button>
                <button type="button" class="auth-demo-btn" onclick="setCredentials('bendahara@sipeja.id')">Bendahara</button>
                <button type="button" class="auth-demo-btn" onclick="setCredentials('petugas@sipeja.id')">Petugas</button>
                <button type="button" class="auth-demo-btn" onclick="setCredentials('ketuarw03@sipeja.id')">Ketua RW</button>
            </div>
        </div>
    </div>

    <div class="auth-footer">
        <span>&copy; {{ date('Y') }} SIPEJA • Pelayanan Pengurusan Jenazah</span>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function setCredentials(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';
    }
</script>
@endpush
