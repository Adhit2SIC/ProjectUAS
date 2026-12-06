<aside class="sidebar-wrapper d-flex flex-column">
    <!-- Brand Logo -->
    <!-- Brand Logo -->
    <div class="sidebar-header d-flex align-items-center justify-content-between px-4 py-3">
        <a href="{{ route('dashboard') }}" class="sidebar-brand d-flex align-items-center gap-2 text-decoration-none fs-5">
            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="2" width="18" height="20" rx="3" />
                <line x1="3" y1="7" x2="21" y2="7" />
                <circle cx="7" cy="4.5" r="0.8" fill="currentColor" />
                <circle cx="10" cy="4.5" r="0.8" fill="currentColor" />
                <circle cx="12" cy="14" r="4.5" />
                <path d="M9.5 14c1-1.2 2-1.2 2.5 0s1.5 1.2 2.5 0" />
            </svg>
            <span>Cuciin.Cuy</span>
        </a>
        <button class="btn btn-link text-white d-lg-none p-0 sidebar-close" type="button">
            <i class="bi bi-x-lg fs-5"></i>
        </button>
    </div>

    <!-- Daftar Navigasi Menu -->
    <div class="sidebar-menu px-3 py-2 flex-grow-1 overflow-auto">
        <ul class="nav flex-column gap-1 mb-4">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}"
                   class="nav-link sidebar-menu-link rounded-3 px-3 py-2 d-flex align-items-center gap-2 {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('transaksi.create') }}"
                   class="nav-link sidebar-menu-link rounded-3 px-3 py-2 d-flex align-items-center gap-2 {{ request()->routeIs('transaksi.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle-fill"></i>
                    <span>{{ auth()->user()->peran === 'admin' ? 'Input Transaksi' : 'Buat Pesanan' }}</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('transaksi.index') }}"
                   class="nav-link sidebar-menu-link rounded-3 px-3 py-2 d-flex align-items-center gap-2 {{ request()->routeIs('transaksi.index', 'transaksi.show') ? 'active' : '' }}">
                    <i class="bi bi-basket2-fill"></i>
                    <span>{{ auth()->user()->peran === 'admin' ? 'Data Transaksi' : 'Pesanan Saya' }}</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('topup.index') }}"
                   class="nav-link sidebar-menu-link rounded-3 px-3 py-2 d-flex align-items-center gap-2 {{ request()->routeIs('topup.*') ? 'active' : '' }}">
                    <i class="bi bi-droplet-half"></i>
                    <span>Top-Up Saldo Kuota</span>
                </a>
            </li>
        </ul>

        @if(auth()->user()->peran === 'admin')
            <div class="sidebar-menu-title text-uppercase small fw-bold px-3 mb-2">TATA KELOLA</div>
            <ul class="nav flex-column gap-1 mb-4">
                <li class="nav-item">
                    <a href="{{ route('layanan.index') }}"
                       class="nav-link sidebar-menu-link rounded-3 px-3 py-2 d-flex align-items-center gap-2 {{ request()->routeIs('layanan.*') ? 'active' : '' }}">
                        <i class="bi bi-tag-fill"></i>
                        <span>Manage Pelayanan</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('pelanggan.index') }}"
                       class="nav-link sidebar-menu-link rounded-3 px-3 py-2 d-flex align-items-center gap-2 {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill"></i>
                        <span>Manage Pelanggan</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('laporan.index') }}"
                       class="nav-link sidebar-menu-link rounded-3 px-3 py-2 d-flex align-items-center gap-2 {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <i class="bi bi-bar-chart-fill"></i>
                        <span>Laporan Bulanan</span>
                    </a>
                </li>
            </ul>
        @else
            <div class="sidebar-menu-title text-uppercase small fw-bold px-3 mb-2">DOKUMEN</div>
            <ul class="nav flex-column gap-1 mb-4">
                <li class="nav-item">
                    <a href="{{ route('transaksi.pdf_terakhir') }}"
                       class="nav-link sidebar-menu-link rounded-3 px-3 py-2 d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-pdf-fill"></i>
                        <span>Unduh Nota (PDF)</span>
                    </a>
                </li>
            </ul>
        @endif

        <div class="sidebar-menu-title text-uppercase small fw-bold px-3 mb-2">AKUN</div>
        <ul class="nav flex-column gap-1 mb-2">
            <li class="nav-item">
                <a href="{{ route('home') }}"
                   class="nav-link sidebar-menu-link rounded-3 px-3 py-2 d-flex align-items-center gap-2">
                    <i class="bi bi-house-door-fill"></i>
                    <span>Halaman Depan</span>
                </a>
            </li>

            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit"
                            class="nav-link sidebar-menu-link rounded-3 px-3 py-2 d-flex align-items-center gap-2 w-100 border-0 bg-transparent text-start">
                        <i class="bi bi-box-arrow-right text-danger"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>

    <!-- Kartu Profil Bawah Sidebar -->
<div class="sidebar-profile overflow-hidden">
        <div class="w-100 overflow-hidden">
            <div class="sidebar-profile-name text-truncate">{{ auth()->user()->name }}</div>
            <div class="sidebar-profile-email text-truncate">{{ ucfirst(auth()->user()->peran) }} &bull; Cuciin.Cuy</div>
        </div>
    </div>
</aside>

<style>
    /* Sembunyikan profil bawah otomatis saat lebar sidebar mengecil (< 150px) */
    aside, .sidebar, #sidebar {
        container-type: inline-size;
    }

    @container (max-width: 150px) {
        .sidebar-profile {
            display: none !important;
        }
    }
</style>