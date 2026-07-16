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
            <li class="nav-item active">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLaporan"
                    aria-expanded="true" aria-controls="collapseLaporan">
                    <i class="fas fa-file-alt"></i>
                    <span>Laporan Transaksi</span>
                </a>
                <div id="collapseLaporan" class="collapse" aria-labelledby="headingLaporan" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item active" href="{{ url('/superadmin/laporan/LaporanPembelian') }}">Laporan Pembelian</a>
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
<!-- Page Heading + Dropdown Export -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
        Laporan Pembelian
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
               href="{{ route('superadmin.laporan.pembelian.pdf', request()->query()) }}">

                <i class="fas fa-file-pdf mr-2 text-danger"></i>
                Export PDF
            </a>

            {{-- EXPORT EXCEL --}}
            <a class="dropdown-item"
               href="{{ route('superadmin.laporan.pembelian.excel', request()->query()) }}">

                <i class="fas fa-file-excel mr-2 text-success"></i>
                Export Excel
            </a>

        </div>
    </div>
</div>

  <!-- FILTER LAPORAN -->
<div class="card shadow mb-4 card-header-transaksi">
    <div class="card-body">

        <h5 class="font-weight-bold mb-3 text-primary">
            <i class="fas fa-filter mr-1"></i> Filter Laporan
        </h5>

        <form 
            action="{{ route('superadmin.laporan.LaporanPembelian') }}" 
            method="GET"
            id="filterLaporanForm"
        >

            <div class="form-row">

                <!-- Dari Tanggal -->
                <div class="form-group col-md-3">
                    <label for="tanggal_awal">Dari Tanggal</label>
                    <input
                        type="date"
                        class="form-control"
                        id="tanggal_awal"
                        name="tanggal_awal"
                        value="{{ request('tanggal_awal') }}"
                    >
                </div>

                <!-- Sampai Tanggal -->
                <div class="form-group col-md-3">
                    <label for="tanggal_akhir">Sampai Tanggal</label>
                    <input
                        type="date"
                        class="form-control"
                        id="tanggal_akhir"
                        name="tanggal_akhir"
                        value="{{ request('tanggal_akhir') }}"
                        min="{{ request('tanggal_awal') }}"
                    >
                </div>

                <!-- Filter Cabang -->
                <div class="form-group col-md-3">
                    <label for="id_cabang">Cabang</label>
                    <select class="form-control" id="id_cabang" name="id_cabang">
                        <option value="">Semua Cabang</option>
                        @foreach($cabang as $c)
                            <option
                                value="{{ $c->id_cabang }}"
                                {{ request('id_cabang') == $c->id_cabang ? 'selected' : '' }}
                            >
                                {{ $c->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tombol -->
                <div class="form-group col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-search mr-1"></i>
                        Terapkan Filter
                    </button>
                </div>

            </div>

            @if(request('tanggal_awal') || request('tanggal_akhir') || request('id_cabang'))
                <div class="mt-2">
                    <a href="{{ route('superadmin.laporan.LaporanPembelian') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-times mr-1"></i> Reset Filter
                    </a>
                </div>
            @endif

        </form>

    </div>
</div>



<!-- 4 Cards -->
<div class="row">

    <!-- Total Pembelian -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pembelian</div>
                    <div class="h5 font-weight-bold text-gray-800">
                        Rp {{ number_format($totalPembelian,0,',','.') }}
                    </div>
                </div>

                <!-- Bulat, warna sesuai border card, icon putih -->
                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center"
                     style="width:45px; height:45px;">
                    <i class="fas fa-shopping-cart text-white"></i>
                </div>

            </div>
        </div>
    </div>

    <!-- Total Transaksi -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Transaksi</div>
                    <div class="h5 font-weight-bold text-gray-800">
                        {{ $totalTransaksi }} Transaksi
                    </div>
                </div>

                <div class="rounded-circle bg-success d-flex align-items-center justify-content-center"
                     style="width:45px; height:45px;">
                    <i class="fas fa-file-invoice text-white"></i>
                </div>

            </div>
        </div>
    </div>

   <!-- Supplier Aktif -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Supplier Aktif</div>
                    <div class="h5 font-weight-bold text-gray-800">
                        {{ $supplierAktif }} Supplier
                    </div>
                </div>

                <div class="rounded-circle bg-info d-flex align-items-center justify-content-center"
                    style="width:45px; height:45px;">
                    <i class="fas fa-users text-white"></i>
                </div>

            </div>
        </div>
    </div>

    <!-- Total Item Dibeli -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Item Dibeli</div>
                    <div class="h5 font-weight-bold text-gray-800">
                        {{ number_format($totalItemDibeli,0,',','.') }} Item
                    </div>
                </div>

                <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center"
                     style="width:45px; height:45px;">
                    <i class="fas fa-box-open text-white"></i>
                </div>

            </div>
        </div>
    </div>

</div>



<!-- Grafik Row -->
<div class="row d-flex align-items-stretch mb-4">

    <!-- Tren Pembelian (Line Chart) -->
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow card-line-chart">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="font-weight-bold text-primary m-0">
                    Tren Pembelian Bulanan ({{ date('Y') }})
                </h6>
            </div>

            <div class="card-body">
                <canvas id="chartPembelian"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Supplier -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow h-80">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="font-weight-bold text-primary m-0">
                    Top 5 Supplier
                </h6>
            </div>

            <div class="card-body">

                <style>
                    .supplier-item {
                        margin-bottom: 18px;
                    }

                    .supplier-name {
                        font-weight: 600;
                        color: #333;
                        display: block;
                    }

                    .progress-bar-custom {
                        width: 100%;
                        height: 10px;
                        background: #eaeaea;
                        border-radius: 10px;
                        overflow: hidden;
                        margin: 6px 0;
                    }

                    .progress-fill {
                        height: 100%;
                        border-radius: 10px;
                    }

                    .supplier-value {
                        font-size: 13px;
                        color: #666;
                    }
                </style>

                @php
                    $maxSupplier = $topSupplier->max('total_pembelian') ?: 1;
                    $warna = [
                        '#40513B',
                        '#506649',
                        '#558049',
                        '#9DC08B',
                        '#B0CE88'
                    ];
                @endphp

                @forelse($topSupplier as $index => $supplier)

                    @php
                        $persen = ($supplier->total_pembelian / $maxSupplier) * 100;
                    @endphp

                    <div class="supplier-item">

                        <span class="supplier-name">
                            {{ $supplier->nama_supplier }}
                        </span>

                        <div class="progress-bar-custom">
                            <div class="progress-fill"
                                style="
                                    width: {{ $persen }}%;
                                    background-color: {{ $warna[$index] ?? '#609966' }};
                                ">
                            </div>
                        </div>

                        <span class="supplier-value">
                            Rp {{ number_format($supplier->total_pembelian,0,',','.') }}
                        </span>

                    </div>

                @empty

                    <div class="text-center text-muted py-4">
                        Data supplier belum tersedia
                    </div>

                @endforelse

            </div>
        </div>
    </div>

</div>
<!-- row end -->



<!-- Tabel dengan jarak besar dari grafik -->
<div class="card shadow mb-4 mt-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">

        <h6 class="font-weight-bold text-primary m-0">
            <i class="fas fa-history mr-2"></i> Riwayat Pembelian
        </h6>

        <!-- Show Entries -->
        <form method="GET" action="{{ route('superadmin.laporan.LaporanPembelian') }}" class="d-flex align-items-center mb-0">

            <input type="hidden" name="tanggal_awal" value="{{ request('tanggal_awal') }}">
            <input type="hidden" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}">
            <input type="hidden" name="id_cabang" value="{{ request('id_cabang') }}">

            <span class="mr-2 text-gray-600">Show</span>

            <select class="custom-select custom-select-sm w-auto" name="limit" onchange="this.form.submit()">
                <option value="10" {{ request('limit', 10) == 10 ? 'selected' : '' }}>10</option>
                <option value="25" {{ request('limit') == 25 ? 'selected' : '' }}>25</option>
                <option value="50" {{ request('limit') == 50 ? 'selected' : '' }}>50</option>
                <option value="100" {{ request('limit') == 100 ? 'selected' : '' }}>100</option>
            </select>

            <span class="ml-2 text-gray-600">entries</span>
        </form>

    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered text-left">

                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kode Transaksi</th>
                        <th>Supplier</th>
                        <th>Cabang</th>
                        <th>Total Bayar (Rp)</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($riwayatPembelian as $index => $item)

                    <tr>
                        <td>{{ $riwayatPembelian->firstItem() + $index }}</td>

                        <td>
                            {{ date('d/m/Y', strtotime($item->tgl_pembelian)) }}
                        </td>

                        <td class="font-weight-bold text-primary">
                            {{ $item->kode_transaksi }}
                        </td>

                        <td>
                            {{ $item->nama_supplier }}
                        </td>

                        <td>
                            @if(isset($item->nama_cabang))
                                <span class="badge badge-info">
                                    {{ $item->nama_cabang }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td>
                            <span class="font-weight-bold text-success">
                                Rp {{ number_format($item->total_bayar,0,',','.') }}
                            </span>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="text-center text-danger">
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
                Showing
                {{ $riwayatPembelian->firstItem() ?? 0 }}
                to
                {{ $riwayatPembelian->lastItem() ?? 0 }}
                of
                {{ $riwayatPembelian->total() ?? 0 }}
                entries
            </div>

            <nav>
                {{ $riwayatPembelian->appends(request()->query())->links('pagination::bootstrap-4') }}
            </nav>

        </div>

    </div>
</div>


<!-- ==================================================================================================================================================  -->
<!-- ==================================================================================================================================================  -->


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
                    <button class="btn btn-secondary equal-btn" type="button" data-dismiss="modal">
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

<!-- Custom scripts for all pages -->
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

<!-- Chart JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0"></script>

<!-- DATA DARI DATABASE -->
<script>

    window.chartLabels = @json($labelBulan);

    window.chartData = @json($dataPembelian);

</script>

<script>
    document.getElementById('tanggal_awal').addEventListener('change', function () {
        document.getElementById('tanggal_akhir').setAttribute('min', this.value);
    });
</script>

<!-- FILE JS -->
<script src="{{ asset('js/superadmin/laporan_pembelian.js') }}"></script>

<!-- Tambahan Collapse -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        $('.collapse').collapse({
            toggle: false
        });

        $('[data-toggle="collapse"]').on('click', function (e) {

            e.preventDefault();

            var target = $(this).attr('data-target');

            $(target).collapse('toggle');
        });
    });
</script>

</body>
</html>