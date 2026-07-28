<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Adhi Jaya Tani - Dashboard Superadmin')</title>

    <!-- Custom fonts for this template -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">

    <!-- Extra CSS per halaman (opsional) -->
    @stack('styles')

</head>

<body id="page-top">

<!-- Page Wrapper -->
<div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

        <!-- Sidebar - Brand -->
        <a class="sidebar-brand d-flex align-items-center justify-content-center"
           href="{{ route('superadmin.dashboard') }}">
            <div class="sidebar-brand-text mx-3">Adhi Jaya Tani</div>
        </a>

        <!-- Divider -->
        <hr class="sidebar-divider my-0">

        <!-- Nav Item - Dashboard -->
        <li class="nav-item {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('superadmin.dashboard') }}">
                <i class="fas fa-fw fa-tachometer-alt mr-2"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- Divider -->
        <hr class="sidebar-divider">

        <!-- Heading -->
        <div class="sidebar-heading">
            MASTER DATA
        </div>

        <!-- Nav Item - Kategori Produk -->
        <li class="nav-item {{ request()->is('superadmin/kategoriproduk*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ url('/superadmin/kategoriproduk') }}">
                <i class="fas fa-tags mr-2"></i>
                <span>Kategori Produk</span>
            </a>
        </li>

        <!-- Nav Item - Data Produk -->
        <li class="nav-item {{ request()->is('superadmin/produk*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ url('/superadmin/produk') }}">
                <i class="fas fa-box-open mr-2"></i>
                <span>Data Produk</span>
            </a>
        </li>

        <!-- Nav Item - Data Supplier -->
        <li class="nav-item {{ request()->is('superadmin/supplier*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ url('/superadmin/supplier') }}">
                <i class="fas fa-truck-loading mr-2"></i>
                <span>Data Supplier</span>
            </a>
        </li>

        <!-- Nav Item - Data User -->
        <li class="nav-item {{ request()->is('superadmin/user*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ url('/superadmin/user') }}">
                <i class="fas fa-users mr-2"></i>
                <span>Data User</span>
            </a>
        </li>

        <!-- Nav Item - Data Cabang -->
        <li class="nav-item {{ request()->is('superadmin/cabang*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ url('/superadmin/cabang') }}">
                <i class="fas fa-building mr-2"></i>
                <span>Data Cabang</span>
            </a>
        </li>

        <!-- Divider -->
        <hr class="sidebar-divider">

        <!-- Heading -->
        <div class="sidebar-heading">
            TRANSAKSI
        </div>

        <!-- Nav Item - Purchase Order -->
        <li class="nav-item {{ request()->is('superadmin/purchase-order*') ? 'active' : '' }}">
            <a class="nav-link {{ request()->is('superadmin/purchase-order*') ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapsePO"
                aria-expanded="{{ request()->is('superadmin/purchase-order*') ? 'true' : 'false' }}" aria-controls="collapsePO">
                <i class="fas fa-file-invoice mr-2"></i>
                <span>Purchase Order</span>
            </a>
            <div id="collapsePO" class="collapse {{ request()->is('superadmin/purchase-order*') ? 'show' : '' }}" aria-labelledby="headingPO" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Kelola PO:</h6>
                    <a class="collapse-item {{ request()->routeIs('superadmin.purchase-order.create') ? 'active' : '' }}" href="{{ route('superadmin.purchase-order.create') }}">Buat PO Baru</a>
                    <a class="collapse-item {{ request()->routeIs('superadmin.purchase-order.index') ? 'active' : '' }}" href="{{ route('superadmin.purchase-order.index') }}">Daftar PO</a>
                </div>
            </div>
        </li>

        <!-- Nav Item - Pembelian -->
        @php $isPembelian = request()->is('superadmin/pembelian*') || request()->is('superadmin/retur/pembelian*'); @endphp
        <li class="nav-item {{ $isPembelian ? 'active' : '' }}">
            <a class="nav-link {{ $isPembelian ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapsePembelian"
                aria-expanded="{{ $isPembelian ? 'true' : 'false' }}" aria-controls="collapsePembelian">
                <i class="fas fa-shopping-basket mr-2"></i>
                <span>Pembelian</span>
            </a>
            <div id="collapsePembelian" class="collapse {{ $isPembelian ? 'show' : '' }}" aria-labelledby="headingPembelian" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Kelola Pembelian:</h6>
                    <a class="collapse-item {{ request()->is('superadmin/pembelian/create*') ? 'active' : '' }}" href="{{ url('/superadmin/pembelian/create') }}">Catat Transaksi</a>
                    <a class="collapse-item {{ request()->routeIs('superadmin.pembelian.index') ? 'active' : '' }}" href="{{ url('/superadmin/pembelian') }}">Daftar Transaksi</a>
                </div>
            </div>
        </li>

        <!-- Nav Item - Penjualan -->
        @php $isPenjualan = request()->is('superadmin/penjualan*'); @endphp
        <li class="nav-item {{ $isPenjualan ? 'active' : '' }}">
            <a class="nav-link {{ $isPenjualan ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapsePenjualan"
                aria-expanded="{{ $isPenjualan ? 'true' : 'false' }}" aria-controls="collapsePenjualan">
                <i class="fas fa-cash-register mr-2"></i>
                <span>Penjualan</span>
            </a>
            <div id="collapsePenjualan" class="collapse {{ $isPenjualan ? 'show' : '' }}" aria-labelledby="headingPenjualan" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Kelola Penjualan:</h6>
                    <a class="collapse-item {{ request()->is('superadmin/penjualan/create*') ? 'active' : '' }}" href="{{ url('/superadmin/penjualan/create') }}">Catat Transaksi</a>
                    <a class="collapse-item {{ request()->routeIs('superadmin.penjualan.index') ? 'active' : '' }}" href="{{ url('/superadmin/penjualan') }}">Daftar Transaksi</a>
                </div>
            </div>
        </li>

        <!-- Nav Item - Pengeluaran -->
        <li class="nav-item {{ request()->is('superadmin/pengeluaran*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ url('/superadmin/pengeluaran') }}">
                <i class="fas fa-money-bill-wave mr-2"></i>
                <span>Pengeluaran</span>
            </a>
        </li>

        <!-- Divider -->
        <hr class="sidebar-divider">

        <!-- Heading -->
        <div class="sidebar-heading">
            LAPORAN
        </div>

       <!-- Nav Item - Laporan Transaksi -->
        @php
            $isLaporan = request()->is('superadmin/laporan/LaporanPurchaseOrder*')
                || request()->is('superadmin/laporan/LaporanPembelian*')
                || request()->is('superadmin/laporan/LaporanPenjualan*')
                || request()->is('superadmin/laporan/LaporanPengeluaran*');
        @endphp
        <li class="nav-item {{ $isLaporan ? 'active' : '' }}">
            <a class="nav-link {{ $isLaporan ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseLaporan"
                aria-expanded="{{ $isLaporan ? 'true' : 'false' }}" aria-controls="collapseLaporan">
                <i class="fas fa-file-alt mr-2"></i>
                <span>Laporan Transaksi</span>
            </a>
            <div id="collapseLaporan" class="collapse {{ $isLaporan ? 'show' : '' }}" aria-labelledby="headingLaporan" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    {{-- <a class="collapse-item {{ request()->is('superadmin/laporan/LaporanPurchaseOrder*') ? 'active' : '' }}" href="{{ url('/superadmin/laporan/LaporanPurchaseOrder') }}">Laporan Purchase Order</a> --}}
                    <a class="collapse-item {{ request()->is('superadmin/laporan/LaporanPembelian*') ? 'active' : '' }}" href="{{ url('/superadmin/laporan/LaporanPembelian') }}">Laporan Pembelian</a>
                    <a class="collapse-item {{ request()->is('superadmin/laporan/LaporanPenjualan*') ? 'active' : '' }}" href="{{ url('/superadmin/laporan/LaporanPenjualan') }}">Laporan Penjualan</a>
                    <a class="collapse-item {{ request()->is('superadmin/laporan/LaporanPengeluaran*') ? 'active' : '' }}" href="{{ url('/superadmin/laporan/LaporanPengeluaran') }}">Laporan Pengeluaran</a>
                </div>
            </div>
        </li>

        <!-- Nav Item - Laporan Laba & Rugi -->
        <li class="nav-item {{ request()->is('superadmin/laporan/Laporan-labarugi*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ url('/superadmin/laporan/Laporan-labarugi') }}">
                <i class="fas fa-chart-line"></i>
                <span>Laporan Laba & Rugi</span>
            </a>
        </li>

        <!-- Divider -->
        <hr class="sidebar-divider d-none d-md-block">

        <!-- Heading -->
        <div class="sidebar-heading">
            ANALISIS
        </div>

        <!-- Nav Item - Keuntungan Produk -->
        <li class="nav-item {{ request()->is('superadmin/analisis-keuntungan*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ url('/superadmin/analisis-keuntungan') }}">
                <i class="fas fa-balance-scale mr-2"></i>
                <span>Keuntungan Produk</span>
            </a>
        </li>

        <!-- Nav Item - Tren Penjualan -->
        <li class="nav-item {{ request()->is('superadmin/analisis-tren*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ url('/superadmin/analisis-tren') }}">
                <i class="fas fa-chart-area mr-2"></i>
                <span>Tren Penjualan</span>
            </a>
        </li>

        <!-- Nav Item - Peramalan Omzet -->
        <li class="nav-item {{ request()->is('superadmin/peramalan-omzet*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ url('/superadmin/peramalan-omzet') }}">
                <i class="fas fa-chart-bar mr-2"></i>
                <span>Peramalan Omzet</span>
            </a>
        </li>
    </ul>
    <!-- End of Sidebar -->


    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

        <!-- Main Content -->
        <div id="content">

            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                <!-- Sidebar Toggle (Topbar) -->
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                <!-- Topbar Search (opsional, diisi per-halaman via @section('topbar-search')) -->
                @yield('topbar-search')

                <!-- Topbar Navbar -->
                <ul class="navbar-nav ml-auto">

                    <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                    <li class="nav-item dropdown no-arrow d-sm-none">
                        <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-search fa-fw"></i>
                        </a>
                        <!-- Dropdown - Messages -->
                        <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                            aria-labelledby="searchDropdown">
                            <form class="form-inline mr-auto w-100 navbar-search">
                                <div class="input-group">
                                    <input type="text" class="form-control bg-light border-0 small"
                                        placeholder="Search for..." aria-label="Search"
                                        aria-describedby="basic-addon2">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="button">
                                            <i class="fas fa-search fa-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </li>

                    <!-- Nav Item - Alerts -->
                    <li class="nav-item dropdown no-arrow mx-1">

                        <a class="nav-link dropdown-toggle"
                           href="#"
                           id="alertsDropdown"
                           role="button"
                           data-toggle="dropdown"
                           aria-haspopup="true"
                           aria-expanded="false">

                            <i class="fas fa-bell fa-fw"></i>

                            @if(isset($unreadCount) && $unreadCount > 0)
                                <span class="badge badge-danger badge-counter">
                                    {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                </span>
                            @endif

                        </a>

                        <!-- DROPDOWN -->
                        <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                             aria-labelledby="alertsDropdown">

                            <h6 class="dropdown-header">
                                Notifikasi
                            </h6>

                            @forelse($notifikasi ?? [] as $notif)

                                <a class="dropdown-item d-flex align-items-center
                                    {{ $notif->status == 'unread' ? 'bg-light' : '' }}"
                                   href="{{ route('notifikasi.read', $notif->id_notifikasi) }}">

                                    <div class="mr-3">
                                        <div class="icon-circle
                                            {{ $notif->status == 'unread' ? 'bg-primary' : 'bg-secondary' }}">
                                            <i class="fas fa-bell text-white"></i>
                                        </div>
                                    </div>

                                    <div class="w-100">
                                        <div class="small text-gray-500">
                                            {{ \Carbon\Carbon::parse($notif->created_at)->format('d M Y H:i') }}
                                        </div>
                                        <span class="{{ $notif->status == 'unread' ? 'font-weight-bold text-dark' : 'text-gray-700' }}">
                                            {{ $notif->pesan }}
                                        </span>
                                    </div>

                                </a>

                            @empty

                                <a class="dropdown-item text-center small text-gray-500">
                                    Tidak ada notifikasi
                                </a>

                            @endforelse

                            <!-- LIHAT SEMUA -->
                            <a class="dropdown-item text-center small text-primary"
                               href="{{ route('notifikasi.index') }}">
                                Tampilkan Semua Notifikasi
                            </a>

                        </div>

                    </li>

                    <div class="topbar-divider d-none d-sm-block"></div>

                    <!-- Nav Item - User Information -->
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">Super Admin</span>
                            <img class="img-profile rounded-circle" src="{{ asset('img/undraw_profile.svg') }}">
                        </a>
                        <!-- Dropdown - User Information -->
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                            aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="{{ route('superadmin.profile.index') }}">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                Profile
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                Logout
                            </a>
                        </div>
                    </li>

                </ul>

            </nav>
            <!-- End of Topbar -->


            <!-- Begin Page Content -->
            <div class="container-fluid">

                @yield('content')

            </div>
            <!-- /.container-fluid -->

        </div>
        <!-- End of Main Content -->


        <!-- Footer -->
        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Copyright &copy; Chaerunnisa Salsabila 2026</span>
                </div>
            </div>
        </footer>
        <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

</div>
<!-- End of Page Wrapper -->


<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>


<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog"
    aria-labelledby="logoutModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">
                    Keluar dari Aplikasi?
                </h5>
                <button class="close" type="button" data-dismiss="modal"
                    aria-label="Tutup">
                    <span aria-hidden="true">×</span>
                </button>
            </div>

            <div class="modal-body">
                Pilih "Logout" di bawah ini jika Anda yakin ingin mengakhiri sesi saat ini.
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary equal-btn"
                    type="button" data-dismiss="modal">
                    Batal
                </button>
                <a class="btn btn-primary equal-btn" href="/">
                    Logout
                </a>
            </div>

        </div>

    </div>

</div>


<!-- Bootstrap core JavaScript -->
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<!-- Core plugin JavaScript -->
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>

<!-- Custom scripts -->
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

<!-- Extra JS per halaman (chart.js, dashboard.js, dll) -->
@stack('scripts')

</body>
</html>