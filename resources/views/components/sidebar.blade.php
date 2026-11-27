<aside class="app-sidebar" id="appSidebar">
    <!-- Header / Brand Logo -->
    <div class="sidebar-header">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <span class="fs-4 fw-bold text-white tracking-wide">SIPEJA</span>
        </a>
    </div>

    <!-- Navigation Menu -->
    <div class="sidebar-menu">
        <div class="sidebar-section-title">Menu Utama</div>

        <div class="sidebar-nav-item">
            <a href="{{ route('dashboard') }}" class="sidebar-nav-link {{ request()->is('dashboard') || request()->is('/') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i>
                <span>Dashboard</span>
            </a>
        </div>

        @if(Auth::user()->isAdmin())
            <div class="sidebar-section-title">Operasional</div>

            <div class="sidebar-nav-item">
                <a href="{{ route('laporan-kabar-duka.index') }}" class="sidebar-nav-link {{ request()->is('laporan-kabar-duka*') ? 'active' : '' }}">
                    <i class="fa-solid fa-bullhorn"></i>
                    <span>Laporan Kabar Duka</span>
                </a>
            </div>

            <div class="sidebar-nav-item">
                <a href="{{ route('penugasan.index') }}" class="sidebar-nav-link {{ request()->is('penugasan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-group"></i>
                    <span>Penugasan Petugas</span>
                </a>
            </div>

            <div class="sidebar-nav-item">
                <a href="{{ route('aset-dan-perlengkapan') }}" class="sidebar-nav-link {{ request()->is('aset-dan-perlengkapan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <span>Aset & Perlengkapan</span>
                </a>
            </div>

            <div class="sidebar-section-title">Keuangan & Laporan</div>

            <div class="sidebar-nav-item">
                <a href="{{ route('keuangan') }}" class="sidebar-nav-link {{ request()->is('keuangan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                    <span>Keuangan & Iuran</span>
                </a>
            </div>

            <div class="sidebar-nav-item">
                <a href="{{ route('laporan') }}" class="sidebar-nav-link {{ request()->is('laporan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-lines"></i>
                    <span>Laporan</span>
                </a>
            </div>

            <div class="sidebar-section-title">Pengaturan</div>

            <div class="sidebar-nav-item">
                <a href="{{ route('pengguna.index') }}" class="sidebar-nav-link {{ request()->is('pengguna*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i>
                    <span>Pengguna</span>
                </a>
            </div>

        @elseif(Auth::user()->isBendahara())
            <div class="sidebar-section-title">Kelola Keuangan</div>

            <div class="sidebar-nav-item">
                <a href="{{ route('keuangan', ['tab' => 'kk']) }}" class="sidebar-nav-link {{ request()->is('keuangan*') && request('tab') === 'kk' ? 'active' : '' }}">
                    <i class="fa-solid fa-users-rectangle"></i>
                    <span>Data Kepala Keluarga</span>
                </a>
            </div>

            <div class="sidebar-nav-item">
                <a href="{{ route('keuangan', ['tab' => 'iuran']) }}" class="sidebar-nav-link {{ request()->is('keuangan*') && request('tab') === 'iuran' ? 'active' : '' }}">
                    <i class="fa-solid fa-receipt"></i>
                    <span>Pembayaran Iuran</span>
                </a>
            </div>

            <div class="sidebar-nav-item">
                <a href="{{ route('keuangan', ['tab' => 'transaksi']) }}" class="sidebar-nav-link {{ request()->is('keuangan*') && (request('tab') === 'transaksi' || !request()->has('tab')) ? 'active' : '' }}">
                    <i class="fa-solid fa-money-bill-transfer"></i>
                    <span>Pemasukan & Pengeluaran</span>
                </a>
            </div>

            <div class="sidebar-section-title">Laporan</div>

            <div class="sidebar-nav-item">
                <a href="{{ route('laporan', ['jenis' => 'keuangan']) }}" class="sidebar-nav-link {{ request()->is('laporan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                    <span>Laporan Keuangan</span>
                </a>
            </div>

        @elseif(Auth::user()->isPetugas())
            <div class="sidebar-section-title">Tugas</div>

            <div class="sidebar-nav-item">
                <a href="{{ route('penugasan.index') }}" class="sidebar-nav-link {{ request()->is('penugasan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clipboard-check"></i>
                    <span>Tugas Saya</span>
                </a>
            </div>

        @elseif(Auth::user()->isKetuaRw())
            <div class="sidebar-section-title">Informasi Wilayah</div>

            <div class="sidebar-nav-item">
                <a href="{{ route('laporan-kabar-duka.index') }}" class="sidebar-nav-link {{ request()->is('laporan-kabar-duka*') ? 'active' : '' }}">
                    <i class="fa-solid fa-bullhorn"></i>
                    <span>Laporan Kabar Duka</span>
                </a>
            </div>

            <div class="sidebar-nav-item">
                <a href="{{ route('laporan', ['jenis' => 'keuangan']) }}" class="sidebar-nav-link {{ request()->is('laporan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                    <span>Laporan Keuangan</span>
                </a>
            </div>
        @endif
    </div>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <div class="sidebar-user-card justify-content-between">
            <div class="d-flex align-items-center gap-2 overflow-hidden">
                <div class="sidebar-user-avatar flex-shrink-0" style="background-color: #00843D; color: #fff;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div class="overflow-hidden">
                    <div class="fw-semibold text-white small text-truncate" style="line-height: 1.2;">
                        {{ Auth::user()->name }}
                    </div>
                    <small class="text-white-50 text-truncate d-block" style="font-size: 0.7rem;">
                        {{ Auth::user()->role_label }}
                    </small>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                @csrf
                <button type="submit" class="btn btn-link text-white-50 p-1 text-decoration-none" title="Logout">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </div>
</aside>
