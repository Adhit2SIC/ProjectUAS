<header class="navbar-custom">
    <div class="navbar-left">
        <!-- Desktop sidebar toggle -->
        <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
            id="desktop-sidebar-toggle" aria-label="Minimize Sidebar">
            <i class="bi bi-chevron-bar-left"></i>
        </button>

        <!-- Mobile sidebar toggle -->
        <button class="sidebar-toggle-btn me-2" id="sidebar-toggle" aria-label="Toggle Navigation">
            <i class="bi bi-list"></i>
        </button>

        <!-- Quick Actions Dropdown -->
        <div class="dropdown ms-2">
            <button class="btn-quick-action dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="quick-actions-dropdown">
                <i class="bi bi-plus-lg"></i>
                <span>Aksi Cepat</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-quick-action" aria-labelledby="quick-actions-dropdown">
                <li class="dropdown-header">Pintasan Cuciin.Cuy</li>
                @if((auth()->user()->peran ?? 'admin') === 'admin')
                    <li><a class="dropdown-item" href="#transaksi"><i class="bi bi-file-earmark-plus"></i> Input Pesanan Baru</a></li>
                    <li><a class="dropdown-item" href="#manage-user"><i class="bi bi-person-plus"></i> Top-Up Kuota Pelanggan</a></li>
                    <li><a class="dropdown-item" href="#laporan"><i class="bi bi-file-earmark-pdf"></i> Cetak Laporan Bulanan</a></li>
                @else
                    <li><a class="dropdown-item" href="#buat-pesanan"><i class="bi bi-basket2"></i> Buat Pesanan Laundry</a></li>
                    <li><a class="dropdown-item" href="#status-pesanan"><i class="bi bi-search"></i> Cek Progres Cucian</a></li>
                @endif
            </ul>
        </div>
    </div>

    <!-- Mid navbar: search pill -->
  <form action="{{ route('transaksi.index') }}" method="GET" class="position-relative d-none d-md-block" style="width: 360px; border: none !important; background: transparent !important;">
    <input type="text"
           name="search"
           value="{{ request('search') }}"
           class="form-control rounded-pill ps-4 pe-5 shadow-none"
           style="background-color: #ffffff; border: 1px solid #e2e8f0; height: 42px; font-size: 0.875rem;"
           placeholder="Cari kode nota atau nama pelanggan...">
    <button type="submit"
            class="btn border-0 bg-transparent position-absolute top-50 end-0 translate-middle-y pe-3 text-secondary"
            style="box-shadow: none;">
        <i class="bi bi-search"></i>
    </button>
</form>

    <!-- Right actions -->
    <div class="navbar-actions">
        <!-- Fullscreen Toggle -->
        <button class="navbar-action-btn me-1" aria-label="Toggle Fullscreen" id="btn-fullscreen" title="Layar Penuh">
            <i class="bi bi-arrows-fullscreen"></i>
        </button>

        <!-- Profile Dropdown -->
        <div class="dropdown ms-2">
            <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="profile-dropdown">
                <img src="{{ asset('assets/images/avatar.png') }}" alt="Foto Profil" class="navbar-profile-img">
                <span class="navbar-profile-name d-none d-md-inline">{{ auth()->user()->name ?? 'Admin 01' }}</span>
                <i class="bi bi-chevron-down navbar-profile-caret"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" aria-labelledby="profile-dropdown">
                <li class="dropdown-header">Halo, {{ auth()->user()->name ?? 'Pengguna' }}!</li>
                <li>
                    <span class="dropdown-item-text small text-muted">
                        Peran: <strong class="text-primary text-capitalize">{{ auth()->user()->peran ?? 'admin' }}</strong>
                    </span>
                </li>
                @if((auth()->user()->peran ?? 'admin') === 'pelanggan')
                    <li>
                        <span class="dropdown-item-text small text-muted">
                            Sisa Kuota: <strong class="text-primary">{{ number_format(auth()->user()->sisa_kuota_kg ?? 0, 2) }} Kg</strong>
                        </span>
                    </li>
                @endif
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
