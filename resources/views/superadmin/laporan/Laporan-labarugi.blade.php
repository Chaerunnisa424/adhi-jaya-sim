<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Adhi Rekso - Dashboard Superadmin</title>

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

            <!-- Nav Item - Kategori Produk -->
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/kategoriproduk') }}">
                    <i class="fas fa-tags mr-2"></i>  <!-- Tambahkan margin kanan biar icon agak renggang -->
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
            <li class="nav-item ">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLaporan"
                    aria-expanded="true" aria-controls="collapseLaporan">
                    <i class="fas fa-file-alt"></i>
                    <span>Laporan Transaksi</span>
                </a>
                <div id="collapseLaporan" class="collapse" aria-labelledby="headingLaporan" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item " href="{{ url('/superadmin/laporan/LaporanPembelian') }}">Laporan Pembelian</a>
                        <a class="collapse-item " href="{{ url('/superadmin/laporan/LaporanPenjualan') }}">Laporan Penjualan</a>
                        <a class="collapse-item" href="{{ url('/superadmin/laporan/LaporanPengeluaran') }}">Laporan Pengeluaran</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Laporan Laba & Rugi -->
            <li class="nav-item active">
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

            {{-- <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Nav Item - Logout -->
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/logout') }}">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li> --}}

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
                    <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Cari..."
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
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-bell fa-fw"></i>
                                <!-- Counter - Alerts -->
                                <span class="badge badge-danger badge-counter">3+</span>
                            </a>
                            <!-- Dropdown - Alerts -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="alertsDropdown">
                                <h6 class="dropdown-header">
                                    Alerts Center
                                </h6>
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
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-success">
                                            <i class="fas fa-donate text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 7, 2019</div>
                                        290.29 has been deposited into your account!
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-warning">
                                            <i class="fas fa-exclamation-triangle text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 2, 2019</div>
                                        Spending Alert: We've noticed unusually high spending for your account.
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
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

<!-- ==================================================================================================================================================  -->
<!-- ==================================================================================================================================================  -->


<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- HEADING -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
        Laporan Laba & Rugi
    </h1>

    <div class="dropdown">

        <button class="btn btn-primary btn-sm dropdown-toggle"
                data-toggle="dropdown">

            <i class="fas fa-file-export mr-1"></i>
            Export

        </button>

        <div class="dropdown-menu dropdown-menu-right shadow">

            {{-- EXPORT PDF --}}
            <a class="dropdown-item"
               href="{{ route('superadmin.laporan.labarugi.pdf', request()->query()) }}">

                <i class="fas fa-file-pdf mr-2 text-danger"></i>
                Export PDF
            </a>

            {{-- EXPORT EXCEL --}}
            <a class="dropdown-item"
               href="{{ route('superadmin.laporan.labarugi.excel', request()->query()) }}">

                <i class="fas fa-file-excel mr-2 text-success"></i>
                Export Excel
            </a>

        </div>

    </div>

</div>

   <!-- FILTER LAPORAN -->
<div class="card shadow mb-4 border-0">

    <div class="card-body">

        <h5 class="font-weight-bold mb-3 text-primary">
            <i class="fas fa-filter mr-1"></i>
            Filter Laporan
        </h5>

        <form method="GET"
              action="{{ route('superadmin.laporan.LaporanLabaRugi') }}">

            <div class="form-row">

                <!-- TANGGAL AWAL -->
                <div class="form-group col-md-3">
                    <label for="tanggal_awal">Tanggal Awal</label>
                    <input
                        type="date"
                        class="form-control"
                        id="tanggal_awal"
                        name="tanggal_awal"
                        value="{{ request('tanggal_awal') }}"
                    >
                </div>

                <!-- TANGGAL AKHIR -->
                <div class="form-group col-md-3">
                    <label for="tanggal_akhir">Tanggal Akhir</label>
                    <input
                        type="date"
                        class="form-control"
                        id="tanggal_akhir"
                        name="tanggal_akhir"
                        value="{{ request('tanggal_akhir') }}"
                    >
                </div>

                <!-- CABANG -->
                <div class="form-group col-md-3">
                    <label for="id_cabang">Cabang</label>
                    <select class="form-control" id="id_cabang" name="id_cabang">

                        <option value="">Semua Cabang</option>

                        @foreach($cabang as $cb)
                            <option
                                value="{{ $cb->id_cabang }}"
                                {{ request('id_cabang') == $cb->id_cabang ? 'selected' : '' }}
                            >
                                {{ $cb->nama_cabang }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- BUTTON -->
                <div class="form-group col-md-3 d-flex align-items-end">
                    <button class="btn btn-primary btn-block">
                        <i class="fas fa-search mr-1"></i>
                        Terapkan Filter
                    </button>
                </div>

            </div>

        </form>

    </div>

</div>




    <!-- CARDS -->
    <div class="row">

        <!-- TOTAL PENJUALAN -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-primary shadow h-100 py-2 border-0">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Penjualan
                        </div>

                        <div class="h5 font-weight-bold text-gray-800">
                            Rp {{ number_format($totalPenjualan,0,',','.') }}
                        </div>

                    </div>

                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center"
                         style="width:50px; height:50px;">

                        <i class="fas fa-cash-register text-white"></i>

                    </div>

                </div>

            </div>

        </div>

        <!-- TOTAL PEMBELIAN -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-success shadow h-100 py-2 border-0">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Pembelian (HPP)
                        </div>

                        <div class="h5 font-weight-bold text-gray-800">
                            Rp {{ number_format($totalPembelian,0,',','.') }}
                        </div>

                    </div>

                    <div class="rounded-circle bg-success d-flex align-items-center justify-content-center"
                         style="width:50px; height:50px;">

                        <i class="fas fa-shopping-cart text-white"></i>

                    </div>

                </div>

            </div>

        </div>

        <!-- KATEGORI -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-info shadow h-100 py-2 border-0">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Pengeluaran Terbesar
                        </div>

                        <div class="h6 font-weight-bold text-gray-800">
                            {{ $kategoriTerbesar->kategori ?? '-' }}
                        </div>

                    </div>

                    <div class="rounded-circle bg-info d-flex align-items-center justify-content-center"
                         style="width:50px; height:50px;">

                        <i class="fas fa-wallet text-white"></i>

                    </div>

                </div>

            </div>

        </div>

        <!-- LABA -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-warning shadow h-100 py-2 border-0">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Laba Bersih
                        </div>

                        <div class="h5 font-weight-bold
                            {{ $labaBersih < 0 ? 'text-danger' : 'text-success' }}">

                            Rp {{ number_format($labaBersih,0,',','.') }}

                        </div>

                    </div>

                    <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center"
                         style="width:50px; height:50px;">

                        <i class="fas fa-chart-line text-white"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- GRAFIK -->
    <div class="row mb-4">

        <!-- LINE -->
        <div class="col-xl-8 col-lg-7">

            <div class="card shadow border-0">

                <div class="card-header bg-white border-0 py-3">

                    <h6 class="font-weight-bold text-primary m-0">
                        Tren Laba Bersih Bulanan
                    </h6>

                </div>

                <div class="card-body"
                     style="height: 370px;">

                    <canvas id="chartLabaBersih"></canvas>

                </div>

            </div>

        </div>

        <!-- PIE -->
        <div class="col-xl-4 col-lg-5">

            <div class="card shadow border-0">

                <div class="card-header bg-white border-0 py-3">

                    <h6 class="font-weight-bold text-primary m-0">
                        Penjualan per Kategori
                    </h6>

                </div>

                <div class="card-body"
                     style="height: 370px;">

                    <canvas id="chartKategori"></canvas>

                </div>

            </div>

        </div>

    </div>

    <<!-- TABLE -->
<div class="card shadow mb-4 border-0">

    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">

        <h6 class="font-weight-bold text-primary m-0">
            Rincian Laba Rugi
        </h6>

        <!-- Show Entries -->
        <form method="GET" action="{{ route('superadmin.laporan.LaporanLabaRugi') }}" class="d-flex align-items-center mb-0">

            <input type="hidden" name="tanggal_awal" value="{{ request('tanggal_awal') }}">
            <input type="hidden" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}">
            <input type="hidden" name="id_cabang" value="{{ request('id_cabang') }}">

            <span class="mr-2 text-gray-600">Show</span>

            <select class="custom-select custom-select-sm w-auto" name="limit" onchange="this.form.submit()">
                <option value="5"  {{ request('limit', 10) == 5  ? 'selected' : '' }}>5</option>
                <option value="10" {{ request('limit', 10) == 10 ? 'selected' : '' }}>10</option>
                <option value="all" {{ request('limit') == 'all' ? 'selected' : '' }}>All</option>
            </select>

            <span class="ml-2 text-gray-600">entries</span>
        </form>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover table-bordered">

                <thead class="thead-light">

                    <tr class="text-center">
                        <th width="5%">No</th>
                        <th>Bulan</th>
                        <th>Total Penjualan</th>
                        <th>Harga Pokok Penjualan (HPP)</th>
                        <th>Laba Kotor</th>
                        <th>Total Pengeluaran</th>
                        <th>Laba Bersih</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($laporanTable as $index => $item)

                        <tr>

                            <td class="text-center">
                                {{ $laporanTable->firstItem() + $index }}
                            </td>

                            <td>
                                {{ $item['bulan'] }}
                            </td>

                            <td>
                                Rp {{ number_format($item['penjualan'],0,',','.') }}
                            </td>

                            <td>
                                Rp {{ number_format($item['hpp'],0,',','.') }}
                            </td>

                            <td class="font-weight-bold text-primary">
                                Rp {{ number_format($item['laba_kotor'],0,',','.') }}
                            </td>

                            <td>
                                Rp {{ number_format($item['pengeluaran'],0,',','.') }}
                            </td>

                            <td class="font-weight-bold
                            {{ $item['laba_bersih'] < 0 ? 'text-danger' : 'text-success' }}">
                                Rp {{ number_format($item['laba_bersih'],0,',','.') }}
                            </td>

                        </tr>

                        {{-- <div class="alert alert-info mt-3">

                                <strong>Keterangan Perhitungan</strong>

                                <hr>

                                <p class="mb-1">
                                    Laba Kotor = Total Penjualan − Harga Pokok Penjualan (HPP)
                                </p>

                                <p class="mb-1">
                                    Laba Bersih = Laba Kotor − Total Pengeluaran Operasional
                                </p>

                                <p class="mb-0">
                                    HPP dihitung berdasarkan total harga beli produk yang berhasil terjual pada periode tersebut.
                                </p>

                            </div> --}}

                    @empty

                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Tidak ada data laba rugi
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-3">

            <div>
                Showing
                {{ $laporanTable->firstItem() ?? 0 }}
                to
                {{ $laporanTable->lastItem() ?? 0 }}
                of
                {{ $laporanTable->total() ?? 0 }}
                entries
            </div>

            <nav>
                {{ $laporanTable->appends(request()->query())->links('pagination::bootstrap-4') }}
            </nav>

        </div>

    </div>

</div>

<!-- FOOTER -->
<footer class="sticky-footer bg-white">

    <div class="container my-auto">

        <div class="copyright text-center my-auto">

            <span>
                Copyright &copy; Chaerunnisa Salsabila 2026
            </span>

        </div>

    </div>

</footer>

<!-- SCROLL -->
<a class="scroll-to-top rounded"
   href="#page-top">

    <i class="fas fa-angle-up"></i>

</a>

<!-- LOGOUT MODAL -->
<div class="modal fade"
     id="logoutModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">

    <div class="modal-dialog"
         role="document">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Keluar dari Aplikasi?
                </h5>

                <button class="close"
                        type="button"
                        data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>

            <div class="modal-body">

                Pilih logout untuk keluar dari aplikasi.

            </div>

            <div class="modal-footer">

                <button class="btn btn-secondary"
                        type="button"
                        data-dismiss="modal">

                    Batal

                </button>

                <a class="btn btn-primary"
                   href="/">

                    Logout

                </a>

            </div>

        </div>

    </div>

</div>

<!-- JS -->
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>

<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>

<!-- DATA CHART -->
<script>

    window.chartLabaRugi = {

        labels: @json($chartLabels),

        labaBersih: @json($chartLabaBersih),

        kategoriLabels: @json($kategoriLabels),

        kategoriData: @json($kategoriData)

    };

</script>

<!-- CHART SCRIPT -->
<script>

  /* ======================================================
   FILTER DATA KOSONG
====================================================== */

const labels = [];
const labaData = [];

window.chartLabaRugi.labels.forEach((label, index) => {

    const value =
        window.chartLabaRugi.labaBersih[index];

    if (value !== 0) {

        labels.push(label);
        labaData.push(value);

    }

});

/* ======================================================
   AREA CHART - LABA BERSIH
====================================================== */

const ctxLaba =
    document.getElementById('chartLabaBersih');

new Chart(ctxLaba, {

    type: 'line',

    data: {

        labels: labels,

        datasets: [{

            label: 'Laba Bersih',

            data: labaData,

            tension: 0.35,

            borderWidth: 3,

            borderColor: '#609966',

            backgroundColor: 'rgba(96,153,102,0.12)',

            pointRadius: 4,

            pointBackgroundColor: '#609966',

            pointBorderColor: '#609966',

            pointHoverRadius: 6,

            pointHoverBackgroundColor: '#4E7C59',

            fill: true

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {

                labels: {

                    color: '#609966',

                    font: {

                        size: 13,
                        weight: 'bold'

                    }

                }

            },

            title: {

                display: true,

                text: 'Grafik Laba Bersih Bulanan',

                color: '#609966',

                font: {

                    size: 16,
                    weight: 'bold'

                }

            }

        },

        scales: {

            x: {

                ticks: {

                    color: '#609966'

                },

                grid: {

                    color: '#e0e0e0'

                }

            },

            y: {

                beginAtZero: true,

                ticks: {

                    color: '#609966',

                    callback: function(value) {

                        return 'Rp ' +
                            value.toLocaleString('id-ID');

                    }

                },

                grid: {

                    color: '#e0e0e0'

                }

            }

        }

    }

});

/* ======================================================
   PIE CHART - KATEGORI
====================================================== */

const ctxKategori =
    document.getElementById('chartKategori');

new Chart(ctxKategori, {

    type: 'doughnut',

    data: {

        labels:
            window.chartLabaRugi.kategoriLabels,

        datasets: [{

            data:
                window.chartLabaRugi.kategoriData,

            backgroundColor: [

                '#609966',
                '#88B788',
                '#A3C9A8',
                '#C1E1C1',
                '#D9EED9',
                '#EDF6ED'

            ],

            borderWidth: 2,

            borderColor: '#fff',

            hoverOffset: 10

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        cutout: '58%',

        plugins: {

            legend: {

                position: 'bottom',

                labels: {

                    color: '#609966',

                    padding: 18,

                    font: {

                        size: 12,
                        weight: 'bold'

                    }

                }

            },

            title: {

                display: true,

                text: 'Proporsi Penjualan per Kategori',

                color: '#609966',

                font: {

                    size: 16,
                    weight: 'bold'

                }

            }

        }

    }

});
</script>

</body>
</html>