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
        <!-- Notification Dropdown -->
        <div class="dropdown me-1">
            <button class="navbar-action-btn position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="notif-dropdown" title="Notifikasi">
                <i class="bi bi-bell"></i>
                @if(($unreadNotifCount ?? 0) > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                        {{ $unreadNotifCount }}
                    </span>
                @endif
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-4 p-0 overflow-hidden" aria-labelledby="notif-dropdown" style="width: 300px; max-height: 360px; overflow-y: auto;">
                <li class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center" style="background-color: #f0f6ff;">
                    <span class="fw-bold small text-primary">Notifikasi</span>
                    @if(($unreadNotifCount ?? 0) > 0)
                        <form action="{{ route('notifikasi.readAll') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none small">Tandai dibaca</button>
                        </form>
                    @endif
                </li>

                @forelse($notifikasis ?? [] as $notif)
                    <li class="px-3 py-2 border-bottom {{ $notif->is_read ? 'bg-white' : 'bg-primary bg-opacity-10' }}">
                        <div class="fw-semibold small text-dark">{{ $notif->judul }}</div>
                        <div class="text-muted small text-wrap lh-sm mt-1">{{ $notif->pesan }}</div>
                        <div class="text-secondary mt-1" style="font-size: 0.7rem;">{{ $notif->created_at->diffForHumans() }}</div>
                    </li>
                @empty
                    <li class="p-4 text-center text-muted small">Belum ada notifikasi</li>
                @endforelse
            </ul>
        </div>

        <!-- Profile Dropdown -->
       <div class="dropdown ms-2">
            <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="profile-dropdown">
                <span class="navbar-profile-name d-none d-md-inline">{{ auth()->user()->name ?? 'Admin 01' }}</span>
                <i class="bi bi-chevron-down navbar-profile-caret"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile shadow-sm border-0 rounded-4 p-0 overflow-hidden" aria-labelledby="profile-dropdown" style="width: 240px;">
                <li class="px-3 py-2 border-bottom text-wrap lh-sm" style="background-color: #f0f6ff;">
                    <span class="small text-uppercase fw-bold text-primary">
                        Halo, {{ auth()->user()->name ?? 'Pengguna' }}!
                    </span>
                </li>
                <li class="pt-1">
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
                <li><hr class="dropdown-divider my-1"></li>
                <li class="p-1">
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item rounded-3 text-danger">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
</header>
