<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Adhi Rekso - Superadmin</title>

    <!-- Custom fonts for this template -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <!-- di dalam <head> -->
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">


</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

<!-- Sidebar - Brand -->
<a class="sidebar-brand d-flex align-items-center justify-content-center"
   href="{{ url('/superadmin/dashboard') }}">

    <div class="sidebar-brand-text mx-3">Adhi Jaya Tani</div>
</a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                MASTER DATA
            </div>

            <!-- Nav Item - Kategori -->
            <li class="nav-item ">
                <a class="nav-link" href="{{ url('/superadmin/kategoriproduk') }}">
                    <i class="fas fa-tags"></i>
                    <span>Kategori Produk</span>
                </a>
            </li>

            <!-- Nav Item - Data Produk -->
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/produk') }}">
                    <i class="fas fa-box-open"></i>
                    <span>Data Produk</span>
                </a>
            </li>

            <!-- Nav Item - Data Supplier -->
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/supplier') }}">
                    <i class="fas fa-truck-loading"></i>
                    <span>Data Supplier</span>
                </a>
            </li>

            <!-- Nav Item - Data User -->
            <li class="nav-item ">
                <a class="nav-link" href="{{ url('/superadmin/user') }}">
                    <i class="fas fa-users"></i>
                    <span>Data User</span>
                </a>
            </li>

            <!-- Nav Item - Data Cabang -->
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/cabang') }}">
                    <i class="fas fa-building"></i>
                    <span>Data Cabang</span>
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
                        <a class="collapse-item" href="{{ url('/superadmin/pembelian/create') }}">Catat Transaksi</a>
                        <a class="collapse-item" href="{{ url('/superadmin/pembelian') }}">Daftar Transaksi</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Penjualan -->
            <li class="nav-item active">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePenjualan"
                    aria-expanded="true" aria-controls="collapsePenjualan">
                    <i class="fas fa-cash-register"></i>
                    <span>Penjualan</span>
                </a>
                <div id="collapsePenjualan" class="collapse" aria-labelledby="headingPenjualan" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Kelola Penjualan:</h6>
                        <a class="collapse-item" href="{{ url('/superadmin/penjualan/create') }}">Catat Transaksi</a>
                        <a class="collapse-item active" href="{{ url('/superadmin/penjualan') }}">Daftar Transaksi</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Pengeluaran -->
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/pengeluaran') }}">
                    <i class="fas fa-money-bill-wave"></i>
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
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLaporan"
                    aria-expanded="true" aria-controls="collapseLaporan">
                    <i class="fas fa-file-alt"></i>
                    <span>Laporan Transaksi</span>
                </a>
                   <div id="collapseLaporan" class="collapse" aria-labelledby="headingLaporan" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ url('/superadmin/laporan/LaporanPembelian') }}">Laporan Pembelian</a>
                        <a class="collapse-item" href="{{ url('/superadmin/laporan/LaporanPenjualan') }}">Laporan Penjualan</a>
                        <a class="collapse-item" href="{{ url('/superadmin/laporan/LaporanPengeluaran') }}">Laporan Pengeluaran</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Laporan Laba & Rugi -->
            <li class="nav-item">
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
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/analisis-keuntungan') }}">
                    <i class="fas fa-balance-scale"></i>
                    <span>Keuntungan Produk</span>
                </a>
            </li>

            <!-- Nav Item - Prediksi Permintaan Produk -->
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/analisis-permintaan') }}">
                    <i class="fas fa-chart-bar"></i>
                    <span>Prediksi Permintaan Produk</span>
                </a>
            </li>


            <!-- Sidebar Toggler (Sidebar) -->
            {{-- <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div> --}}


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

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Daftar Penjualan</h1>
    </div>

    <!-- Filter Header -->
    <div class="card shadow mb-4 card-header-transaksi">
        <div class="card-body">
            <form method="GET" action="{{ route('superadmin.penjualan.index') }}">
                <div class="form-row align-items-end">

                    <!-- Filter Kode Transaksi -->
                    <div class="form-group col-auto mr-3">
                        <label for="filter_kode">Kode Transaksi</label>
                        <input type="text" name="filter_kode" class="form-control" style="width:250px;"
                            placeholder="Masukkan kode transaksi" value="{{ request('filter_kode') }}">
                    </div>

                    <!-- Filter Tanggal -->
                    <div class="form-group col-auto mr-3">
                        <label for="filter_tanggal">Tanggal</label>
                        <input type="date" name="filter_tanggal" class="form-control" style="width:250px;"
                            value="{{ request('filter_tanggal') }}">
                    </div>

                     <!-- Filter Cabang -->
                    <div class="form-group col-auto mr-3">
                        <label for="filter_cabang">Cabang</label>
                        <select name="filter_cabang" class="form-control" style="width:200px;">
                            <option value="">Semua Cabang</option>
                            @foreach($cabang as $c)
                                <option value="{{ $c->id_cabang }}"
                                    {{ request('filter_cabang') == $c->id_cabang ? 'selected' : '' }}>
                                    {{ $c->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tombol Filter -->
                    <div class="form-group col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Transaksi -->
    <div class="card shadow mb-4">

        <!-- Card Header -->
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Penjualan</h6>

            <div class="d-flex align-items-center">

                <!-- Show Entries -->
                <div class="form-inline mr-3">
                    <label class="mr-2">Show</label>

                    <form method="GET" action="{{ route('superadmin.penjualan.index') }}">
                        <select name="show" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                            <option value="5" {{ request('show') == 10 ? 'selected' : '' }}>10</option>
                            <option value="10" {{ request('show') == 25 ? 'selected' : '' }}>25</option>
                            <option value="15" {{ request('show') == 50 ? 'selected' : '' }}>50</option>
                            <option value="15" {{ request('show') == 100 ? 'selected' : '' }}>100</option>
                        </select>

                        <input type="hidden" name="filter_kode" value="{{ request('filter_kode') }}">
                        <input type="hidden" name="filter_tanggal" value="{{ request('filter_tanggal') }}">
                    </form>

                    <label>entries</label>
                </div>


            </div>
        </div>

        <!-- Card Body -->
        <div class="card-body">

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-bordered text-left" width="100%" cellspacing="0">

                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Transaksi</th>
                            <th>Tanggal</th>
                            <th>Cabang</th>
                            <th>User</th>
                            <th>Metode</th>
                            <th>Item</th>
                            <th>Total Bayar (Rp)</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($data as $index => $row)
                        <tr>

                            <td>{{ $data->firstItem() + $index }}</td>

                            <td>
                                <span class="font-weight-bold text-primary">
                                    {{ $row->kode_transaksi }}
                                </span>
                            </td>

                            <td>{{ $row->tgl_penjualan }}</td>

                            <td>
                                <span class="badge badge-info">
                                    {{ $row->cabang->nama_cabang ?? '-' }}
                                </span>
                            </td>

                            <td>
                                {{ $row->user->nama_lengkap ?? '-' }}
                            </td>

                            <td>
                                @if($row->metode_pembayaran == 'cash')
                                    <span class="badge badge-success">Cash</span>
                                @elseif($row->metode_pembayaran == 'transfer')
                                    <span class="badge badge-primary">Transfer</span>
                                @else
                                    <span class="badge badge-secondary">-</span>
                                @endif
                            </td>

                            <td>
                                @if($row->detailProduk && $row->detailProduk->count())
                                    {{ $row->detailProduk->count() }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                <span class="font-weight-bold text-success">
                                    Rp {{ number_format($row->total_bayar, 0, ',', '.') }}
                                </span>
                            </td>

                            <td class="text-left">

                                <a href="javascript:void(0)"
                                    class="btn btn-sm p-1 btn-detail"
                                    data-id="{{ $row->id_penjualan }}"
                                    style="background-color:#558049; color:#fff;"
                                    title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route($prefix . '.penjualan.struk', $row->id_penjualan) }}"
                                    class="btn btn-sm p-1 btn-print"
                                    target="_blank"
                                    style="background-color:#4e73df; color:#fff;"
                                    title="Cetak Ulang Struk">
                                    <i class="fas fa-print"></i>
                                </a>

                                {{-- <a href="javascript:void(0)"
                                    class="btn btn-warning btn-sm p-1 btn-edit"
                                    data-id="{{ $row->id_penjualan }}"
                                    title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a> --}}

                                <form action="{{ route('superadmin.penjualan.destroy', $row->id_penjualan) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')

                                    {{-- <button type="submit"
                                        class="btn btn-danger btn-sm p-1"
                                        title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button> --}}
                                </form>

                            </td>

                        </tr>

                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-danger">
                                Tidak ada data ditemukan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Showing {{ $data->firstItem() }} to {{ $data->lastItem() }} of {{ $data->total() }} entries
                </div>

                <nav>
                    {{ $data->links('pagination::bootstrap-4') }}
                </nav>
            </div>

        </div>
    </div>

</div>
<!-- End of Page Content -->




<!-- ========================= -->
<!-- MODAL DETAIL PENJUALAN -->
<!-- ========================= -->
<div class="modal fade" id="modalDetail" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Detail Penjualan</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <!-- Info Utama -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="border p-3 rounded">
                            <p class="mb-1"><b>Kode Transaksi:</b></p>
                            <p id="d_kode" class="text-dark"></p>

                            <p class="mb-1"><b>Tanggal:</b></p>
                            <p id="d_tanggal" class="text-dark"></p>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="border p-3 rounded">
                            <p class="mb-1"><b>User:</b></p>
                            <p id="d_user" class="text-dark"></p>

                            <p class="mb-1"><b>Total Bayar:</b></p>
                            <p class="text-dark">Rp <span id="d_total"></span></p>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Detail Produk -->
                <h6 class="font-weight-bold mb-3">Detail Produk</h6>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>Kode</th>
                                <th>Nama Produk</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="tabelDetailProduk"></tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
</div>

<!-- ========================= -->
<!-- MODAL EDIT PENJUALAN -->
<!-- ========================= -->
<div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Edit Penjualan</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <input type="hidden" id="edit_id_penjualan">

                <!-- Info Transaksi -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Kode Transaksi</label>
                        <input type="text" id="edit_kode_transaksi" class="form-control" readonly>
                    </div>

                    <div class="col-md-6">
                        <label>Tanggal</label>
                        <input type="date" id="edit_tgl_transaksi" class="form-control">
                    </div>
                </div>

                <hr>

                <!-- Tabel Produk -->
                <div class="table-responsive">
                    <table class="table table-bordered" id="tabelEditTransaksi">
                        <thead class="thead-light">
                            <tr>
                                <th>Kode</th>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <h5 class="text-right">
                    Total: <span id="editTotalBayar">Rp 0</span>
                </h5>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btnUpdateTransaksi">
                    <i class="fas fa-save"></i> Update
                </button>
            </div>

        </div>
    </div>
</div>



<!-- ===================================================================================================================================================== -->


  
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
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">Keluar dari Aplikasi?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">×</span>
                </button>
            </div>

            <div class="modal-body">
                Pilih "Logout" di bawah ini jika Anda yakin ingin mengakhiri sesi saat ini.
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary equal-btn" type="button" data-dismiss="modal">Batal</button>
                <a class="btn btn-primary equal-btn" href="login.html">Logout</a>
            </div>

        </div>
    </div>
</div>

    <!-- Bootstrap core JavaScript -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('js/demo/chart-area-demo.js') }}"></script>
<script src="{{ asset('js/demo/chart-pie-demo.js') }}"></script>

<script>
    const URL_DETAIL_PENJUALAN = "{{ route('superadmin.penjualan.show', ':id') }}";
    const URL_EDIT_PENJUALAN   = "{{ route('superadmin.penjualan.edit', ':id') }}";
    const URL_UPDATE_PENJUALAN = "{{ route('superadmin.penjualan.update', ':id') }}";
</script>

<script src="{{ asset('js/superadmin/penjualan.js') }}"></script>
    {{-- <script>
$(document).on('click', '.btn-detail', function() {

    let id = $(this).data('id');

    $.ajax({
        url: "{{ route('superadmin.penjualan.show', '') }}/" + id,
        type: "GET",
        success: function(res) {

            $("#d_kode").text(res.kode_transaksi);
            $("#d_tanggal").text(res.tgl_penjualan);
            $("#d_user").text(res.nama_user ?? "-");
            $("#d_total").text(Number(res.total_bayar).toLocaleString('id-ID'));

            let rows = "";

            res.detail.forEach(item => {
                rows += `
                    <tr>
                        <td>${item.kode_produk}</td>
                        <td>${item.produk ? item.produk.nama_produk : '-'}</td>
                        <td>${item.jumlah}</td>
                        <td>Rp ${Number(item.subtotal).toLocaleString('id-ID')}</td>
                    </tr>
                `;
            });

            $("#tabelDetailProduk").html(rows);

            $("#modalDetail").modal('show');
        }
    });

});
</script> --}}



</body>
</html>

