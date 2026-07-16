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

    <!-- DataTables (show entries + search + sorting) -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css" rel="stylesheet">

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
            <li class="nav-item">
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
            <li class="nav-item">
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
            <li class="nav-item">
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
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePenjualan"
                    aria-expanded="true" aria-controls="collapsePenjualan">
                    <i class="fas fa-cash-register"></i>
                    <span>Penjualan</span>
                </a>
                <div id="collapsePenjualan" class="collapse" aria-labelledby="headingPenjualan" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Kelola Penjualan:</h6>
                        <a class="collapse-item" href="{{ url('/superadmin/penjualan/create') }}">Catat Transaksi</a>
                        <a class="collapse-item" href="{{ url('/superadmin/penjualan') }}">Daftar Transaksi</a>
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
            <li class="nav-item active">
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
                    <form id="topbarSearchForm" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search" onsubmit="return false;">
                        <div class="input-group">
                            <input type="text" id="topbarSearchInput" class="form-control bg-light border small" placeholder="Cari produk..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button" id="topbarSearchBtn">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Alerts -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-bell fa-fw"></i>
                                <span class="badge badge-danger badge-counter">3+</span>
                            </a>
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="alertsDropdown">
                                <h6 class="dropdown-header">Alerts Center</h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-primary">
                                            <i class="fas fa-file-alt text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 12, 2019</div>
                                        <span class="font-weight-bold">A new monthly report is ready to download!</span>
                                    </div>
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

                    <!-- Page Heading + Export -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
                            Analisis Keuntungan Produk
                        </h1>

                        <div class="dropdown">
                            <button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
                                <i class="fas fa-file-export mr-1"></i> Export
                            </button>
                            <div class="dropdown-menu dropdown-menu-right shadow">
    <a class="dropdown-item" href="{{ route('superadmin.analisis-keuntungan.export-pdf', request()->query()) }}">
        <i class="fas fa-file-pdf mr-2 text-danger"></i>
        Export PDF
    </a>
    <a class="dropdown-item" href="{{ route('superadmin.analisis-keuntungan.export-excel', request()->query()) }}">
        <i class="fas fa-file-excel mr-2 text-success"></i>
        Export Excel
    </a>
</div>
                        </div>
                    </div>

                    <!-- FILTER -->
                    <div class="card shadow mb-4 card-header-transaksi">
                        <div class="card-body">

                            <h5 class="font-weight-bold mb-3 text-primary">
                                <i class="fas fa-filter mr-1"></i>
                                Filter Keuntungan Produk
                            </h5>

                            <form method="GET" action="{{ route('superadmin.analisis-keuntungan') }}">
                                <div class="form-row align-items-end">

                                    <!-- Dari Tanggal -->
                                    <div class="form-group col-md-3">
                                        <label>Dari Tanggal</label>
                                        <input type="date" name="tanggal_mulai" class="form-control"
                                               value="{{ request('tanggal_mulai') }}">
                                    </div>

                                    <!-- Sampai Tanggal -->
                                    <div class="form-group col-md-3">
                                        <label>Sampai Tanggal</label>
                                        <input type="date" name="tanggal_selesai" class="form-control"
                                               value="{{ request('tanggal_selesai') }}">
                                    </div>

                                    <!-- Cabang -->
                                    <div class="form-group col-md-3">
                                        <label>Cabang</label>
                                        <select name="id_cabang" class="form-control">
                                            <option value="">Semua Cabang</option>
                                            @foreach($cabangList as $cabang)
                                                <option value="{{ $cabang->id_cabang }}"
                                                    {{ request('id_cabang') == $cabang->id_cabang ? 'selected' : '' }}>
                                                    {{ $cabang->nama_cabang }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Kategori Produk -->
                                    <div class="form-group col-md-2">
                                        <label>Kategori</label>
                                        <select name="kategori" class="form-control">
                                            <option value="">Semua Kategori</option>
                                            @foreach($kategoriList as $kategori)
                                                <option value="{{ $kategori->id_kategori }}"
                                                    {{ request('kategori') == $kategori->id_kategori ? 'selected' : '' }}>
                                                    {{ $kategori->nama_kategori }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Button -->
                                    <div class="form-group col-md-1">
                                        <label class="d-block">&nbsp;</label>
                                        <button type="submit" class="btn btn-primary btn-block" title="Terapkan Filter">
                                            <i class="fas fa-filter"></i>
                                        </button>
                                    </div>

                                </div>
                            </form>

                        </div>
                    </div>

                    <!-- CARD SUMMARY -->
                    <div class="row">

                        <!-- Total Produk -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Produk Terjual
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ $analisis->count() }}
                                            </div>
                                        </div>
                                        <div class="icon-circle bg-primary">
                                            <i class="fas fa-box text-white"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Terjual -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total Item Terjual
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ number_format($analisis->sum('total_terjual')) }}
                                            </div>
                                        </div>
                                        <div class="icon-circle bg-success">
                                            <i class="fas fa-shopping-cart text-white"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Keuntungan -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Total Keuntungan
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                Rp {{ number_format($analisis->sum('keuntungan_total'),0,',','.') }}
                                            </div>
                                        </div>
                                        <div class="icon-circle bg-info">
                                            <i class="fas fa-wallet text-white"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Margin Rata-rata -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Margin Rata-rata
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ number_format($analisis->avg('margin'),1) }}%
                                            </div>
                                        </div>
                                        <div class="icon-circle bg-warning">
                                            <i class="fas fa-chart-line text-white"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- TABLE -->
                    <div class="card shadow mb-4">

                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="font-weight-bold m-0 text-primary">
                                Daftar Keuntungan Produk
                            </h6>
                            <div class="d-flex align-items-center">
                                <span class="mr-2 text-gray-600">Total Data:</span>
                                <span class="badge badge-primary px-3 py-2">
                                    {{ $analisis->count() }}
                                </span>
                            </div>
                        </div>

                        <div class="card-body">

                            <div class="table-responsive">

                                <!-- id="tableKeuntungan" dipakai DataTables untuk show entries + pencarian + sorting abjad -->
                                <table class="table table-bordered table-hover" id="tableKeuntungan" width="100%" cellspacing="0">

                                    <thead class="thead-light">
                                        <tr class="text-center">
                                            <th>No</th>
                                            <th>Nama Produk</th>
                                            <th>Kategori</th>
                                            <th>Cabang</th>
                                            <th>Total Terjual</th>
                                            <th>Harga Beli</th>
                                            <th>Harga Jual</th>
                                            <th>Keuntungan / Item</th>
                                            <th>Keuntungan Total</th>
                                            <th>Margin</th>
                                            <th>Stok Saat Ini</th>
                                            <th>Periode</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @forelse($analisis as $item)

                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td><strong>{{ $item->nama_produk }}</strong></td>
                                            <td>{{ $item->nama_kategori }}</td>
                                            <td>{{ $item->nama_cabang ?? 'Semua Cabang' }}</td>
                                            <td class="text-center">{{ number_format($item->total_terjual) }}</td>
                                            <td>Rp {{ number_format($item->harga_beli,0,',','.') }}</td>
                                            <td>Rp {{ number_format($item->harga_jual,0,',','.') }}</td>
                                            <td class="text-success font-weight-bold">
                                                Rp {{ number_format($item->keuntungan_per_item,0,',','.') }}
                                            </td>
                                            <td class="text-primary font-weight-bold">
                                                Rp {{ number_format($item->keuntungan_total,0,',','.') }}
                                            </td>
                                            <td class="text-center">
                                                @if($item->margin >= 30)
                                                    <span class="badge badge-success">{{ number_format($item->margin,1) }}%</span>
                                                @elseif($item->margin >= 15)
                                                    <span class="badge badge-warning">{{ number_format($item->margin,1) }}%</span>
                                                @else
                                                    <span class="badge badge-danger">{{ number_format($item->margin,1) }}%</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($item->stok <= 5)
                                                    <span class="badge badge-danger">{{ $item->stok }}</span>
                                                @elseif($item->stok <= 15)
                                                    <span class="badge badge-warning">{{ $item->stok }}</span>
                                                @else
                                                    <span class="badge badge-success">{{ $item->stok }}</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if(request('periode'))
                                                    {{ ucfirst(str_replace('_', ' ', request('periode'))) }}
                                                @else
                                                    Semua Periode
                                                @endif
                                            </td>
                                        </tr>

                                        @empty

                                        <tr>
                                            <td colspan="12" class="text-center text-muted py-4">
                                                Data keuntungan produk tidak ditemukan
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

            </div>
            <!-- End Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Chaerunnisa Salsabila 2026</span>
                    </div>
                </div>
            </footer>
            <!-- End Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll Top -->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Keluar dari Aplikasi?</h5>
                    <button class="close" type="button" data-dismiss="modal">
                        <span>×</span>
                    </button>
                </div>
                <div class="modal-body">
                    Pilih logout jika ingin keluar dari aplikasi.
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <a class="btn btn-primary" href="/">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- DataTables (show entries + pencarian + sorting abjad) -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>

    <script>
        $(document).ready(function () {

            // Aktifkan DataTables pada tabel Keuntungan Produk:
            // - "Show X entries" (dropdown jumlah baris per halaman)
            // - Kotak pencarian bawaan DataTables ('f') sebagai satu-satunya pencarian tabel
            // - Pengurutan abjad (klik header kolom, default urut abjad Nama Produk)
            var tableKeuntungan = $('#tableKeuntungan').DataTable({
                // Bungkus tiap elemen (length, table, info, pagination) dengan row/col Bootstrap
                // supaya "Show entries" tidak tumpang tindih dengan tabel. Tanpa 'f' = tanpa kotak
                // search bawaan di dalam card tabel, karena pencarian sudah difungsikan lewat
                // kotak "Cari..." di Topbar.
                dom: "<'row mb-2'<'col-sm-12 col-md-4'l><'col-sm-12 col-md-8'>>" +
                     "<'row'<'col-sm-12't>>" +
                     "<'row mt-2'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
                pageLength: 10,
                order: [[1, 'asc']], // urut abjad berdasarkan kolom "Nama Produk"
                columnDefs: [
                    { orderable: false, targets: 0 } // kolom "No" tidak perlu di-sort
                ],
                language: {
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data yang ditampilkan",
                    infoFiltered: "(disaring dari _MAX_ total data)",
                    zeroRecords: "Data tidak ditemukan",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Berikutnya"
                    }
                },
                // Nomor urut "No" selalu 1, 2, 3, ... mengikuti urutan/hasil filter yang tampil
                drawCallback: function () {
                    this.api().column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
                        cell.innerHTML = i + 1;
                    });
                }
            });

            // Fungsikan kotak "Cari..." di Topbar sebagai pencarian tabel Keuntungan Produk
            // (mencari berdasarkan seluruh kolom tabel, bukan hanya nama produk)
            $('#topbarSearchInput').on('keyup', function () {
                tableKeuntungan.search(this.value).draw();
            });

            $('#topbarSearchBtn').on('click', function () {
                tableKeuntungan.search($('#topbarSearchInput').val()).draw();
            });

        });
    </script>

</body>
</html>