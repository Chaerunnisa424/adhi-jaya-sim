<!DOCTYPE html>


<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Adhi Jaya Tani - Dashboard Superadmin</title>

    <!-- Custom fonts for this template -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <!-- di dalam <head> -->
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">


</head>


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
            <li class="nav-item active">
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
            
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/analisis-tren') }}">
                    <i class="fas fa-chart-area"></i>
                    <span>Tren Penjualan</span>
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

                    {{-- <!-- Topbar Search -->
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
                    </form> --}}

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

{{-- ================================================================================================================ --}}

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
        Dashboard
    </h1>

    <div class="text-muted">
        <i class="fas fa-calendar-alt mr-1"></i>
        Periode: <strong>{{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</strong>
    </div>

</div>


 <!-- CARD SUMMARY -->
<div class="row">

    <!-- Total Penjualan -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Total Penjualan
                    </div>

                    <div class="h5 font-weight-bold text-gray-800 mb-1">
                        Rp {{ number_format($totalPenjualan,0,',','.') }}
                    </div>

                    <small>
                        @if($growthPenjualan >= 0)
                            <span class="text-success">
                                <i class="fas fa-arrow-up"></i>
                                {{ number_format($growthPenjualan,1) }}%
                            </span>
                        @else
                            <span class="text-danger">
                                <i class="fas fa-arrow-down"></i>
                                {{ number_format(abs($growthPenjualan),1) }}%
                            </span>
                        @endif
                        <span class="text-muted">vs bulan lalu</span>
                    </small>
                </div>

                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center"
                    style="width:50px;height:50px;">
                    <i class="fas fa-cash-register text-white"></i>
                </div>

            </div>
        </div>
    </div>

    <!-- Total Pembelian -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        Total Pembelian
                    </div>

                    <div class="h5 font-weight-bold text-gray-800 mb-1">
                        Rp {{ number_format($totalPembelian,0,',','.') }}
                    </div>

                    <small>
                        @if($growthPembelian >= 0)
                            <span class="text-success">
                                <i class="fas fa-arrow-up"></i>
                                {{ number_format($growthPembelian,1) }}%
                            </span>
                        @else
                            <span class="text-danger">
                                <i class="fas fa-arrow-down"></i>
                                {{ number_format(abs($growthPembelian),1) }}%
                            </span>
                        @endif
                        <span class="text-muted">vs bulan lalu</span>
                    </small>
                </div>

                <div class="rounded-circle bg-success d-flex align-items-center justify-content-center"
                    style="width:50px;height:50px;">
                    <i class="fas fa-shopping-cart text-white"></i>
                </div>

            </div>
        </div>
    </div>

    <!-- Laba Bersih -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                        Laba Bersih
                    </div>

                    <div class="h5 font-weight-bold text-gray-800 mb-1">
                        Rp {{ number_format($labaBersih,0,',','.') }}
                    </div>

                    <small>
                        @if($growthLaba >= 0)
                            <span class="text-success">
                                <i class="fas fa-arrow-up"></i>
                                {{ number_format($growthLaba,1) }}%
                            </span>
                        @else
                            <span class="text-danger">
                                <i class="fas fa-arrow-down"></i>
                                {{ number_format(abs($growthLaba),1) }}%
                            </span>
                        @endif
                        <span class="text-muted">vs bulan lalu</span>
                    </small>
                </div>

                <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center"
                    style="width:50px;height:50px;">
                    <i class="fas fa-wallet text-white"></i>
                </div>

            </div>
        </div>
    </div>

    <!-- Stok Menipis -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                        Stok Menipis
                    </div>

                    <div class="h5 font-weight-bold text-gray-800 mb-1">
                        {{ $stokMenipis }} Produk
                    </div>

                    <small class="text-muted">
                        Perlu segera restok
                    </small>
                </div>

                <div class="rounded-circle bg-danger d-flex align-items-center justify-content-center"
                    style="width:50px;height:50px;">
                    <i class="fas fa-exclamation-triangle text-white"></i>
                </div>

            </div>
        </div>
    </div>

</div>


    <!-- CHART ROW -->
<div class="row d-flex align-items-stretch mb-4">

    <!-- AREA CHART -->
    <div class="col-xl-8 col-lg-7">

    <div class="card shadow h-100 d-flex flex-column">

        <div class="card-header dashboard-card-header">
    <h6 id="titleChart" class="font-weight-bold text-primary m-0">
        Top 10 Produk Terlaris
    </h6>

    <select id="modeChart" class="form-control form-control-sm">
        <option value="terlaris">Terlaris</option>
        <option value="terendah">Terendah</option>
    </select>
</div>

        <!-- 🔥 INI YANG HILANG SEBELUMNYA -->
        <div class="card-body">
            <div style="position: relative; height: 380px;">
                <canvas id="myAreaChart"></canvas>
            </div>
        </div>

    </div>
</div>


       
  <!-- KONTRIBUSI LABA PRODUK -->
<div class="col-xl-4 col-lg-5">

    <div class="card shadow h-100 d-flex flex-column">

        <!-- HEADER -->
        <div class="card-header dashboard-card-header">
    <h6 class="font-weight-bold text-primary m-0">
        Top 10 Produk Penyumbang Laba
    </h6>

    <select id="modeLaba" class="form-control form-control-sm">
        <option value="tinggi">Tertinggi</option>
        <option value="rendah">Terendah</option>
    </select>
</div>

        <!-- BODY -->
        <div class="card-body" style="overflow-y:auto; max-height: 380px;">

            @php
                $maxLaba = $kontribusiLaba->max('total_laba') ?: 1;

                $warna = [
                    '#40513B',
                    '#506649',
                    '#558049',
                    '#9DC08B',
                    '#B0CE88'
                ];
            @endphp


    <div id="labaContainer"></div>


        </div>
    </div>
</div>


</div>
<!-- /CHART ROW -->


<!-- INSIGHT BULAN INI -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="card shadow">
            <div class="card-header dashboard-card-header py-3">
                <h5 class="font-weight-bold text-primary m-0">
                    <i class="fas fa-lightbulb mr-2"></i> Insight & Rekomendasi Bulan Ini
                </h5>
            </div>
            <div class="card-body p-4">

                @php
                    $produkPerhatian = $kontribusiLabaTerendah->take(3);
                    $adaProdukRugi = $produkPerhatian->count() && $produkPerhatian->first()->total_laba < 0;
                @endphp


                <div class="row">

                    <!-- KIRI: Ranking Kategori Terlaris -->
                    <div class="col-lg-4 mb-4 mb-lg-0">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-layer-group text-info fa-lg mr-2"></i>
                                <span class="text-gray-500 text-uppercase font-weight-bold" style="font-size: 0.85rem;">
                                    Ranking Kategori Terlaris
                                </span>
                            </div>

                            <div style="max-height: 260px; overflow-y: auto;">
                                @forelse($rankingKategori as $i => $kat)
                                    <div class="d-flex justify-content-between align-items-center py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                        <span class="text-gray-800 font-weight-bold" style="font-size: 0.95rem;">
                                            <span class="badge badge-pill badge-light border mr-2">{{ $i + 1 }}</span>
                                            {{ $kat->nama_kategori }}
                                        </span>
                                        <span class="text-muted" style="font-size: 0.95rem;">
                                            {{ $kat->total_terjual }} unit
                                        </span>
                                    </div>
                                @empty
                                    <div class="text-muted" style="font-size: 0.95rem;">Belum ada data</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- TENGAH: Produk Perlu Ditinjau (kontribusi laba terendah) -->
                    <div class="col-lg-4 mb-4 mb-lg-0">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-magnifying-glass-chart text-danger fa-lg mr-2"></i>
                                <span class="text-gray-500 text-uppercase font-weight-bold" style="font-size: 0.85rem;">
                                    Produk Perlu Ditinjau
                                </span>
                            </div>

                            <div style="max-height: 260px; overflow-y: auto;">
                                @forelse($produkPerhatian as $p)
                                    <div class="d-flex justify-content-between align-items-center py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                        <span class="text-gray-800 font-weight-bold" style="font-size: 0.95rem;">
                                            {{ $p->nama_produk }}
                                        </span>
                                        <span class="{{ $p->total_laba < 0 ? 'text-danger' : 'text-muted' }}" style="font-size: 0.95rem;">
                                            Rp {{ number_format($p->total_laba,0,',','.') }}
                                        </span>
                                    </div>
                                @empty
                                    <div class="text-muted" style="font-size: 0.95rem;">Belum ada data</div>
                                @endforelse
                            </div>
                            <div class="text-muted mt-2" style="font-size: 0.8rem;">
                                Kontribusi laba terendah bulan ini &mdash; pertimbangkan evaluasi harga jual atau strategi promosinya.
                            </div>
                        </div>
                    </div>

                    <!-- KANAN: Grid metrik -->
                    <div class="col-lg-4">
                        <div class="row">

                            <!-- Margin Keuntungan Rata-rata -->
                            <div class="col-12 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="rounded-circle bg-success d-flex align-items-center justify-content-center mr-3 flex-shrink-0"
                                        style="width:44px;height:44px;">
                                        <i class="fas fa-percentage text-white"></i>
                                    </div>
                                    <div>
                                        <div class="text-gray-500 text-uppercase font-weight-bold mb-1" style="font-size: 0.8rem;">Margin Keuntungan Rata-rata</div>
                                        <div class="font-weight-bold text-gray-800" style="font-size: 1.25rem; line-height: 1.2;">
                                            {{ number_format($marginKeuntungan, 1) }}%
                                        </div>
                                    </div>
                                </div>
                            </div>

                          
                            <!-- Rata-rata Nilai Transaksi -->
                            <div class="col-12 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center mr-3 flex-shrink-0"
                                        style="width:44px;height:44px;">
                                        <i class="fas fa-receipt text-white"></i>
                                    </div>
                                    <div>
                                        <div class="text-gray-500 text-uppercase font-weight-bold mb-1" style="font-size: 0.8rem;">Rata-rata Nilai Transaksi</div>
                                        <div class="font-weight-bold text-gray-800" style="font-size: 1.25rem; line-height: 1.2;">
                                            Rp {{ number_format($rataRataTransaksi, 0, ',', '.') }}
                                        </div>
                                        <div class="text-muted" style="font-size: 0.8rem;">
                                            dari {{ $jumlahTransaksi ?? 0 }} transaksi bulan ini
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Status Stok -->
                            <div class="col-12 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="rounded-circle {{ $stokMenipis > 0 ? 'bg-danger' : 'bg-secondary' }} d-flex align-items-center justify-content-center mr-3 flex-shrink-0"
                                        style="width:44px;height:44px;">
                                        <i class="fas fa-exclamation-triangle text-white"></i>
                                    </div>
                                    <div>
                                        <div class="text-gray-500 text-uppercase font-weight-bold mb-1" style="font-size: 0.8rem;">Stok Menipis</div>
                                        <div class="font-weight-bold text-gray-800" style="font-size: 1.25rem; line-height: 1.2;">
                                            {{ $stokMenipis }} Produk
                                        </div>
                                        <div class="text-muted" style="font-size: 0.8rem;">
                                            @if($stokMenipis > 0)
                                                segera lakukan restok
                                            @else
                                                stok seluruh produk aman
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @isset($cabangTerlaris)
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <div class="rounded-circle bg-info d-flex align-items-center justify-content-center mr-3 flex-shrink-0"
                                        style="width:44px;height:44px;">
                                        <i class="fas fa-map-marker-alt text-white"></i>
                                    </div>
                                    <div>
                                        <div class="text-gray-500 text-uppercase font-weight-bold mb-1" style="font-size: 0.8rem;">Cabang Penjualan Tertinggi</div>
                                        <div class="font-weight-bold text-gray-800" style="font-size: 1.25rem; line-height: 1.2;">
                                            {{ $cabangTerlaris->nama_cabang ?? '-' }}
                                        </div>
                                        <div class="text-muted" style="font-size: 0.8rem;">
                                            Rp {{ number_format($cabangTerlaris->total ?? 0, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endisset

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- /INSIGHT BULAN INI -->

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

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
window.dashboardData = {
    produkTerlaris: @json($produkTerlaris),
    produkTerendah: @json($produkTerendah),
    labaTinggi: @json($kontribusiLaba),
    labaRendah: @json($kontribusiLabaTerendah)
};
</script>

<script src="{{ asset('js/superadmin/dashboard.js') }}"></script>

</body>
</html>