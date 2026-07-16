<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>
    {{ Auth::user()->cabang->nama_cabang ?? '' }}
    </title>


    <!-- Custom fonts for this template -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <!-- di dalam <head> -->
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">


</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

<!-- Sidebar - Brand -->
<a class="sidebar-brand d-flex align-items-center justify-content-center"
   href="{{ url('/admin/dashboard') }}">

    <div class="sidebar-brand-text mx-3">
    {{ Auth::user()->cabang->nama_cabang ?? 'Adhi Jaya Tani' }}
    </div>
</a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item ">
               <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                MASTER DATA
            </div>


            <!-- Nav Item - Data Produk -->
           <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.produk.index') }}">
                    <i class="fas fa-box-open"></i>
                    <span>Data Produk</span>
                </a>
            </li>

            <li class="nav-item active">
                <a class="nav-link" href="{{ route('admin.stok') }}">
                    <i class="fas fa-box-open"></i>
                    <span>Data Stok</span>
                </a>
            </li>


            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                TRANSAKSI
            </div>



            <!-- Nav Item - Pembelian -->
            <li class="nav-item ">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePembelian"
                    aria-expanded="true" aria-controls="collapsePembelian">
                    <i class="fas fa-shopping-basket"></i>
                    <span>Pembelian</span>
                </a>
                <div id="collapsePembelian" class="collapse" aria-labelledby="headingPembelian" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Kelola Pembelian:</h6>
                        <a class="collapse-item " href="{{ url('/admin/pembelian/create') }}">Catat Transaksi</a>
                        <a class="collapse-item" href="{{ url('/admin/pembelian') }}">Daftar Transaksi</a>
                    </div>
                </div>
            </li>



            <!-- Nav Item - Penjualan -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePenjualan"
                    aria-expanded="true" aria-controls="collapsePenjualan">
                    <i class="fas fa-cash-register"></i>
                    <span>Penjualan</span>
                </a>
                <div id="collapsePenjualan" class="collapse" aria-labelledby="headingPenjualan" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Kelola Penjualan:</h6>
                        <a class="collapse-item" href="{{ url('/admin/penjualan/create') }}">Catat Transaksi</a>
                        <a class="collapse-item" href="{{ url('/admin/penjualan') }}">Daftar Transaksi</a>
                    </div>
                </div>
            </li>



             <!-- Nav Item - Pengeluaran -->
            <li class="nav-item ">
                <a class="nav-link" href="{{ url('/admin/pengeluaran') }}">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Pengeluaran</span>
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

                <!-- Topbar Search -->
                <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                    <div class="input-group">
                        <input type="text" class="form-control bg-light border small" placeholder="Cari..."
                            aria-label="Search" aria-describedby="basic-addon2">

                        <div class="input-group-append">
                            <button class="btn btn-primary" type="button">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </div>
                </form>

            <!-- Topbar Navbar -->
            <ul class="navbar-nav ml-auto">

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
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Admin</span>
                                <img class="img-profile rounded-circle" src="{{ asset('img/undraw_profile.svg') }}">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{ route('admin.profile.index') }}">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                {{-- <a class="dropdown-item" href="#">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Settings
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Activity Log
                                </a> --}}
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


<!-- ===================================================================================================================================================== -->
<!-- Begin Page Content -->
<div class="container-fluid">

    @php
        $user = auth()->user();
        $cabangLogin = $user->cabang;
    @endphp

    <!-- TITLE -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800 font-weight-bold mb-0">
            <i class="fas fa-boxes mr-2"></i>
            Stok Cabang: {{ $cabangLogin->nama_cabang ?? '-' }}
        </h1>
    </div>

    <!-- CARD -->
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list mr-2"></i> Stok Produk
            </h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered" id="dataTable">

                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Stok</th>
                            <th>Stok Minimum</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($stok as $i => $s)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $s->nama_produk }}</td>

                            <!-- STOK -->
                            <td class="{{ $s->stok <= $s->stok_minimum ? 'text-danger font-weight-bold' : '' }}">
                                {{ $s->stok }}
                            </td>

                            <!-- STOK MINIMUM -->
                            <td>
                                {{ $s->stok_minimum }}
                            </td>

                            <!-- STATUS -->
                            <td>
                                @if($s->stok <= $s->stok_minimum)
                                    <span class="badge badge-danger">
                                        <i class="fas fa-exclamation-triangle mr-1"></i> Menipis
                                    </span>
                                @else
                                    <span class="badge badge-success">
                                        <i class="fas fa-check mr-1"></i> Aman
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Tidak ada data stok untuk cabang ini
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>

    </div>

</div>
<!-- End Page Content -->

<!-- ================= MODAL EDIT ================= -->
<div class="modal fade" id="editMinimumModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editMinimumForm" method="POST">
            @csrf

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-edit mr-2"></i> Edit Stok Minimum
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Stok Minimum</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-box"></i>
                                </span>
                            </div>
                            <input type="number"
                                id="edit_minimum"
                                name="stok_minimum"
                                class="form-control"
                                required
                                min="0">
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary ml-auto">
                        <i class="fas fa-save mr-2"></i> Update
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>


<!-- ================= JS ================= -->

    <!-- Bootstrap core JavaScript -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript -->
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages -->
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

    <!-- Page level plugins -->
    <script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>

    <!-- Page level custom scripts -->
    <script src="{{ asset('js/demo/chart-area-demo.js') }}"></script>
    <script src="{{ asset('js/demo/chart-pie-demo.js') }}"></script>

    <!-- Tambahan: pastikan jQuery & Bootstrap collapse aktif -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Aktifkan semua dropdown collapse jika belum
            $('.collapse').collapse({
                toggle: false
            });

            // Tambahan: pastikan klik sidebar bekerja
            $('[data-toggle="collapse"]').on('click', function (e) {
                e.preventDefault();
                var target = $(this).attr('data-target');
                $(target).collapse('toggle');
            });
        });
    </script>
   <script>
$(document).ready(function(){

    $('.editMinimumBtn').click(function(){

        let id = $(this).data('id');
        let minimum = $(this).data('minimum');

        $('#edit_minimum').val(minimum);

        let url = "{{ route('superadmin.cabang.stok.updateMinimum', ['id' => '__ID__']) }}";
        url = url.replace('__ID__', id);

        $('#editMinimumForm').attr('action', url);

        $('#editMinimumModal').modal('show');
    });

});
</script>



</body>
</html>

