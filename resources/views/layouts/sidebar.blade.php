{{-- resources/views/layouts/sidebar.blade.php --}}

@php
    $role = Auth::user()->role;
@endphp

<ul class="navbar-nav bg-gradient-success sidebar sidebar-dark accordion"
    id="accordionSidebar">

    {{-- Brand --}}
    <a class="sidebar-brand d-flex align-items-center justify-content-center"
        href="{{ route('dashboard') }}">

        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-seedling"></i>
        </div>

        <div class="sidebar-brand-text mx-2">
            SITANI
        </div>

    </a>

    <hr class="sidebar-divider my-0">

    {{-- Dashboard --}}
    <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">

        <a class="nav-link"
            href="{{ route('dashboard') }}">

            <i class="fas fa-fw fa-tachometer-alt"></i>

            <span>Dashboard</span>

        </a>

    </li>
   

    <hr class="sidebar-divider">

    {{-- ======================================================
        MENU PETANI
    ======================================================= --}}
    @if ($role == 'petani')

        <div class="sidebar-heading">
            Menu Petani
        </div>

        {{-- Input Produksi --}}
        <li class="nav-item {{ request()->is('petani/input-produksi*') ? 'active' : '' }}">

            <a class="nav-link"
                href="{{ route('petani.input-produksi') }}">

                <i class="fas fa-fw fa-seedling"></i>

                <span>Input Produksi</span>

            </a>

        </li>

        {{-- Riwayat Produksi --}}
        <li class="nav-item {{ request()->is('petani/riwayat-produksi*') ? 'active' : '' }}">

            <a class="nav-link"
                href="{{ route('petani.riwayat-produksi') }}">

                <i class="fas fa-fw fa-history"></i>

                <span>Riwayat Produksi</span>

            </a>

        </li>

        {{-- Penjualan --}}
        <li class="nav-item {{ request()->is('petani/penjualan*') ? 'active' : '' }}">

            <a class="nav-link"
                href="{{ route('petani.penjualan') }}">

                <i class="fas fa-fw fa-money-bill-wave"></i>

                <span>Penjualan</span>

            </a>

        </li>

        {{-- Profil --}}
        <li class="nav-item {{ request()->is('petani/profil*') ? 'active' : '' }}">

            <a class="nav-link"
                href="{{ route('petani.profil') }}">

                <i class="fas fa-fw fa-user"></i>

                <span>Profil</span>

            </a>

        </li>

    @endif


    {{-- ======================================================
        MENU ADMIN
    ======================================================= --}}
    @if ($role == 'admin')

        <div class="sidebar-heading">
            Menu Admin
        </div>

        {{-- Data Petani --}}
        <li class="nav-item {{ request()->is('admin/data-petani*') ? 'active' : '' }}">

            <a class="nav-link"
                href="{{ route('admin.data-petani') }}">

                <i class="fas fa-fw fa-users"></i>

                <span>Data Petani</span>

            </a>

        </li>

        {{-- Data Produksi --}}
        <li class="nav-item {{ request()->is('admin/data-produksi*') ? 'active' : '' }}">

            <a class="nav-link"
                href="{{ route('admin.data-produksi') }}">

                <i class="fas fa-fw fa-warehouse"></i>

                <span>Data Produksi</span>

            </a>

        </li>

        {{-- Penyaluran Dinas --}}
        <li class="nav-item {{ request()->is('admin/penyaluran*') ? 'active' : '' }}">

            <a class="nav-link"
                href="{{ route('admin.penyaluran') }}">

                <i class="fas fa-fw fa-building"></i>

                <span>Penyaluran Dinas</span>

            </a>

        </li>

        {{-- Penjualan --}}
        <li class="nav-item {{ request()->is('admin/penjualan*') ? 'active' : '' }}">

            <a class="nav-link"
                href="{{ route('admin.penjualan') }}">

                <i class="fas fa-fw fa-money-bill"></i>

                <span>Penjualan Petani</span>

            </a>

        </li>

        {{-- Laporan --}}
        <li class="nav-item {{ request()->is('admin/laporan*') ? 'active' : '' }}">

            <a class="nav-link"
                href="{{ route('admin.laporan') }}">

                <i class="fas fa-fw fa-file-alt"></i>

                <span>Laporan</span>

            </a>

        </li>

        {{-- Pengguna --}}
        <li class="nav-item {{ request()->is('admin/pengguna*') ? 'active' : '' }}">

            <a class="nav-link"
                href="{{ route('admin.pengguna') }}">

                <i class="fas fa-fw fa-user-cog"></i>

                <span>Pengguna</span>

            </a>

        </li>

        {{-- Profil --}}
        <li class="nav-item {{ request()->is('admin/profil*') ? 'active' : '' }}">

            <a class="nav-link"
                href="{{ route('admin.profil') }}">

                <i class="fas fa-fw fa-user"></i>

                <span>Profil</span>

            </a>

        </li>

        
    @endif


    {{-- ======================================================
        MENU DINAS
    ======================================================= --}}
    @if ($role == 'dinas')

        <div class="sidebar-heading">
            Menu Dinas
        </div>

        {{-- Monitoring --}}
        <li class="nav-item {{ request()->is('dinas/monitoring*') ? 'active' : '' }}">

            <a class="nav-link"
                href="{{ route('dinas.monitoring') }}">

                <i class="fas fa-fw fa-chart-pie"></i>

                <span>Monitoring Produksi</span>

            </a>

        </li>

        {{-- Laporan --}}
        <li class="nav-item {{ request()->is('dinas/laporan*') ? 'active' : '' }}">

            <a class="nav-link"
                href="{{ route('dinas.laporan') }}">

                <i class="fas fa-fw fa-file-pdf"></i>

                <span>Laporan</span>

            </a>

        </li>

        {{-- Rekap Desa --}}
        <li class="nav-item {{ request()->is('dinas/rekap-desa*') ? 'active' : '' }}">

            <a class="nav-link"
                href="{{ route('dinas.rekap-desa') }}">

                <i class="fas fa-fw fa-map"></i>

                <span>Rekap Per Desa</span>

            </a>

        </li>

        {{-- Profil --}}
        <li class="nav-item {{ request()->is('dinas/profil*') ? 'active' : '' }}">

            <a class="nav-link"
                href="{{ route('dinas.profil') }}">

                <i class="fas fa-fw fa-user"></i>

                <span>Profil</span>

            </a>

        </li>

    @endif
     {{-- Ubah Password --}}
<li class="nav-item {{ request()->is('ubah-password*') ? 'active' : '' }}">

<a class="nav-link" href="{{ route('password.form') }}">

    <i class="fas fa-fw fa-key"></i>

    <span>Ubah Password</span>

</a>

</li>


    {{-- Sidebar Toggle --}}
    <div class="text-center d-none d-md-inline">

        <button class="rounded-circle border-0"
            id="sidebarToggle">
        </button>

    </div>

</ul>