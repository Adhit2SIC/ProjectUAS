<div class="sidebar-wrapper" id="sidebar">
    <!-- Brand Logo / Identity -->
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
            stroke-linecap="round" stroke-linejoin="round" style="color: var(--brand-lime); flex-shrink: 0;">
            <rect x="3" y="2" width="18" height="20" rx="3"></rect>
            <line x1="3" y1="7" x2="21" y2="7"></line>
            <circle cx="7" cy="4.5" r="0.8" fill="currentColor"></circle>
            <circle cx="10" cy="4.5" r="0.8" fill="currentColor"></circle>
            <circle cx="12" cy="14.5" r="4.5"></circle>
            <path d="M9.5 15c1-1.2 2.5 1 5-0.5"></path>
        </svg>
        <span>Cuciin.Cuy</span>
    </a>

    @php
        $peran = auth()->user()->peran ?? 'admin';
    @endphp

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto">
        <!-- Group: Menu Utama -->
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Menu Utama</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('dashboard') }}"
                        class="sidebar-menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                @if ($peran === 'admin')
                    <li class="sidebar-menu-item">
                        <a href="{{ route('transaksi.create') }}"
                            class="sidebar-menu-link {{ request()->routeIs('transaksi.create') ? 'active' : '' }}">
                            <i class="bi bi-plus-circle-fill"></i>
                            <span>{{ auth()->user()->peran === 'admin' ? 'Input Transaksi' : 'Pesan Laundry' }}</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="#status-pesanan" class="sidebar-menu-link">
                            <i class="bi bi-box-seam-fill"></i>
                            <span>Status Pesanan</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('transaksi.index') }}"
                            class="sidebar-menu-link {{ request()->routeIs('transaksi.index', 'transaksi.show') ? 'active' : '' }}">
                            <i class="bi bi-basket2-fill"></i>
                            <span>{{ auth()->user()->peran === 'admin' ? 'Data Transaksi' : 'Riwayat Cucian' }}</span>
                        </a>
                    </li>
                @else
                    <li class="sidebar-menu-item">
                        <a href="#buat-pesanan" class="sidebar-menu-link">
                            <i class="bi bi-plus-circle-fill"></i>
                            <span>Pesan Laundry</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="#status-pesanan" class="sidebar-menu-link">
                            <i class="bi bi-water"></i>
                            <span>Status Cucian</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="#riwayat-pesanan" class="sidebar-menu-link">
                            <i class="bi bi-receipt"></i>
                            <span>Riwayat &amp; Nota</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>

        @if ($peran === 'admin')
            <!-- Group: Master Data & Laporan (Khusus Admin) -->
            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Tata Kelola</div>
                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('layanan.index') }}"
                            class="sidebar-menu-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}">
                            <i class="bi bi-tags-fill"></i>
                            <span>Manage Pelayanan</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="#manage-user" class="sidebar-menu-link">
                            <i class="bi bi-people-fill"></i>
                            <span>Manage Pelanggan</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="#laporan" class="sidebar-menu-link">
                            <i class="bi bi-bar-chart-line-fill"></i>
                            <span>Laporan Bulanan</span>
                        </a>
                    </li>
                </ul>
            </div>
        @endif

        <!-- Group: Navigasi Lain -->
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Akun</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('home') }}" class="sidebar-menu-link">
                        <i class="bi bi-house-door-fill"></i>
                        <span>Halaman Depan</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="sidebar-menu-link w-100 border-0 bg-transparent text-start">
                            <i class="bi bi-box-arrow-left text-danger"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

    <!-- Sidebar Profile Card -->
    <div class="sidebar-profile">
        <img src="{{ asset('assets/images/avatar.png') }}" alt="{{ auth()->user()->name ?? 'Pengguna' }}"
            class="sidebar-profile-img">
        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name">{{ auth()->user()->name ?? 'Administrator' }}</div>
            <div class="sidebar-profile-email text-capitalize">{{ $peran }} &bull; Cuciin.Cuy</div>
        </div>
    </div>
</div>
