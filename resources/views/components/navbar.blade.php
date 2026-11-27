<nav class="app-navbar">
    <div class="d-flex align-items-center gap-3 overflow-hidden">
        <button type="button" class="navbar-toggle-btn d-lg-none flex-shrink-0" id="sidebarToggleBtn" aria-label="Buka Menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="navbar-page-title text-nowrap d-flex align-items-center gap-2">
            <span class="text-muted small d-none d-sm-inline">SIPEJA</span>
            <span class="text-muted small d-none d-sm-inline">/</span>
            <span class="fw-semibold text-dark text-truncate" style="font-size: 0.92rem; max-width: 320px;">@yield('title', 'Dashboard')</span>
        </div>
    </div>

    <div class="navbar-actions flex-shrink-0">
        @if(Auth::user()->isKetuaRw() && Auth::user()->rw)
            <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle px-2 py-1 small me-2">
                <i class="fa-solid fa-map-location-dot me-1"></i> RW {{ Auth::user()->rw }}
            </span>
        @endif

        <!-- User Profile Dropdown -->
        <div class="dropdown">
            <button class="btn p-0 border-0 d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="sidebar-user-avatar" style="width: 34px; height: 34px; font-size: 0.8rem;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div class="d-none d-md-block text-start">
                    <div class="fw-semibold text-dark" style="font-size: 0.85rem; line-height: 1.2;">
                        {{ Auth::user()->name }}
                    </div>
                    <small class="text-muted" style="font-size: 0.72rem;">
                        {{ Auth::user()->role_label }}
                    </small>
                </div>
                <i class="fa-solid fa-chevron-down text-muted small ms-1" style="font-size: 0.7rem;"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border mt-2 p-2" style="border-radius: 8px; min-width: 200px; border-color: #E5E7EB;">
                <li class="px-2 py-1">
                    <span class="fw-semibold d-block text-dark small">{{ Auth::user()->name }}</span>
                    <span class="text-muted text-truncate d-block" style="font-size: 0.75rem;">{{ Auth::user()->email }}</span>
                    <span class="badge bg-light text-secondary border mt-1 fw-normal" style="font-size: 0.7rem;">
                        {{ Auth::user()->role_label }}
                    </span>
                </li>
                <li><hr class="dropdown-divider my-1"></li>

                @if(Auth::user()->isAdmin())
                    <li>
                        <a class="dropdown-item rounded py-1 px-2 small" href="{{ route('pengguna.index') }}">
                            <i class="fa-solid fa-users me-2 text-muted"></i> Pengguna
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                @endif

                <li>
                    <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                        @csrf
                        <button type="submit" class="dropdown-item rounded py-1 px-2 small text-danger border-0 bg-transparent w-100 text-start">
                            <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
