<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
    @yield('title', Auth::user()->nama_lengkap ?? 'Dashboard Supplier')
    </title>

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
           href="{{ url('/supplier/dashboard') }}">
            <div class="sidebar-brand-text mx-3">
                {{ Auth::user()->nama_lengkap ?? 'Supplier' }}
            </div>
        </a>

        <!-- Divider -->
        <hr class="sidebar-divider my-0">

        <!-- Nav Item - Dashboard -->
        <li class="nav-item {{ request()->routeIs('supplier.dashboard') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('supplier.dashboard') }}">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- Divider -->
        <hr class="sidebar-divider">

        <!-- Heading -->
        <div class="sidebar-heading">
            TRANSAKSI
        </div>

        <!-- Nav Item - Purchase Order -->
        @php $isPO = request()->routeIs('supplier.purchase-order.*'); @endphp
        <li class="nav-item {{ $isPO ? 'active' : '' }}">
            <a class="nav-link {{ $isPO ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapsePO"
                aria-expanded="{{ $isPO ? 'true' : 'false' }}"
                aria-controls="collapsePO">
                <i class="fas fa-file-invoice"></i>
                <span>Purchase Order</span>
            </a>
            <div id="collapsePO"
                class="collapse {{ $isPO ? 'show' : '' }}"
                aria-labelledby="headingPO" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Kelola PO:</h6>
                    <a class="collapse-item {{ request()->routeIs('supplier.purchase-order.index') ? 'active' : '' }}"
                       href="{{ route('supplier.purchase-order.index') }}">
                        Daftar PO Masuk
                    </a>
                </div>
            </div>
        </li>

        <!-- Nav Item - Retur Pembelian -->
        @php $isRetur = request()->routeIs('supplier.retur-pembelian.*'); @endphp
        <li class="nav-item {{ $isRetur ? 'active' : '' }}">
            <a class="nav-link {{ $isRetur ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseRetur"
                aria-expanded="{{ $isRetur ? 'true' : 'false' }}"
                aria-controls="collapseRetur">
                <i class="fas fa-undo-alt"></i>
                <span>Retur Pembelian</span>
            </a>
            <div id="collapseRetur"
                class="collapse {{ $isRetur ? 'show' : '' }}"
                aria-labelledby="headingRetur" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Kelola Retur:</h6>
                    <a class="collapse-item {{ request()->routeIs('supplier.retur-pembelian.index') ? 'active' : '' }}"
                       href="{{ route('supplier.retur-pembelian.index') }}">
                        Daftar Retur Masuk
                    </a>
                </div>
            </div>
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

                    <div class="topbar-divider d-none d-sm-block"></div>

                    <!-- Nav Item - User Information -->
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                {{ Auth::user()->nama_lengkap ?? 'Supplier' }}
                            </span>
                            <img class="img-profile rounded-circle" src="{{ asset('img/undraw_profile.svg') }}">
                        </a>
                        <!-- Dropdown - User Information -->
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                            aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="{{ route('supplier.profile.index') }}">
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