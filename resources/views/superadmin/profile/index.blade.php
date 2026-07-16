<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Adhi Jaya Tani - Profile Superadmin</title>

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
            <li class="nav-item ">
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
                    <i class="fas fa-tags mr-2"></i>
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

        @if(isset($unreadCount) && $unreadCount > 0)
            <span class="badge badge-danger badge-counter">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif
    </a>

    <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
        aria-labelledby="alertsDropdown">

        <h6 class="dropdown-header">
            Notifikasi
        </h6>

        @forelse($notifikasi ?? [] as $notif)
            <a class="dropdown-item d-flex align-items-center" href="#">
                <div class="mr-3">
                    <div class="icon-circle bg-primary">
                        <i class="fas fa-bell text-white"></i>
                    </div>
                </div>

                <div>
                    <div class="small text-gray-500">
                        {{ \Carbon\Carbon::parse($notif->created_at)->format('d M Y H:i') }}
                    </div>

                    <span class="{{ $notif->status == 'unread' ? 'font-weight-bold' : '' }}">
                        {{ $notif->pesan }}
                    </span>
                </div>
            </a>
        @empty
            <a class="dropdown-item text-center small text-gray-500">
                Tidak ada notifikasi
            </a>
        @endforelse

        <a class="dropdown-item text-center small text-gray-500">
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






@php
    $user = auth()->user();
@endphp

<!-- ================= CONTENT ================= -->
<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <div>

            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">
                Profile Saya
            </h1>

            <div class="small text-muted">
                Kelola informasi akun administrator sistem
            </div>

        </div>

        <div class="d-flex align-items-center">

            <!-- TANGGAL -->
            <div class="text-muted small mr-3">

                <i class="fas fa-calendar-alt mr-1"></i>
                {{ date('d F Y') }}

            </div>

            <!-- BUTTON KEMBALI -->
            <a href="{{ url()->previous() }}"
                class="btn btn-light shadow-sm border-0 px-4"
                style="border-radius:12px;">

                <i class="fas fa-arrow-left mr-2"></i>
                Kembali

            </a>

        </div>

    </div>


    <!-- ALERT SUCCESS -->
    @if(session('success'))

    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0"
        role="alert"
        style="border-radius:14px;">

        <i class="fas fa-check-circle mr-2"></i>

        {{ session('success') }}

        <button type="button"
            class="close"
            data-dismiss="alert">

            <span>&times;</span>

        </button>

    </div>

    @endif


    <!-- PROFILE CARD -->
    <div class="row justify-content-center">

        <div class="col-xl-10 col-lg-11">

            <div class="card border-0 shadow-lg overflow-hidden"
                style="
                    border-radius:28px;
                    background:#ffffff;
                ">

                <!-- TOP HEADER -->
                <div style="
    height:160px;
    background: linear-gradient(135deg, #5F8D4E 0%, #285430 100%);
    position: relative;
    border-bottom-left-radius: 40px;
    border-bottom-right-radius: 40px;
">

                    <!-- DECORATION -->
                    <div style="
                        position:absolute;
                        right:-40px;
                        top:-40px;
                        width:180px;
                        height:180px;
                        border-radius:50%;
                        background:rgba(255,255,255,0.08);
                    "></div>

                    <div style="
                        position:absolute;
                        right:80px;
                        bottom:-50px;
                        width:120px;
                        height:120px;
                        border-radius:50%;
                        background:rgba(255,255,255,0.05);
                    "></div>

                </div>


                <!-- BODY -->
                <div class="card-body px-lg-5 px-4 pb-5">

                    <div class="row">

                        <!-- LEFT SIDE -->
                        <div class="col-lg-4 text-center">

                            <!-- AVATAR -->
                            <div style="margin-top:-90px;">

                                <div class="rounded-circle bg-white shadow-lg mx-auto d-flex align-items-center justify-content-center"
                                    style="
                                        width:190px;
                                        height:190px;
                                        border:8px solid #fff;
                                    ">

                                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                        style="
                                            width:160px;
                                            height:160px;
                                            background: linear-gradient(135deg, #5F8D4E 0%, #285430 100%);
                                        ">

                                        <div class="text-white font-weight-bold"
                                            style="
                                                font-size:64px;
                                                letter-spacing:2px;
                                            ">

                                            {{ strtoupper(substr($user->nama_lengkap, 0, 1)) }}

                                        </div>

                                    </div>

                                </div>

                            </div>


                            <!-- NAME -->
                            <h2 class="font-weight-bold text-gray-800 mt-4 mb-2">

                                {{ $user->nama_lengkap }}

                            </h2>

                            <!-- USERNAME -->
                            <div class="text-muted mb-3">

                                @ {{ $user->username }}

                            </div>

                            <!-- ROLE -->
                            <span class="badge px-4 py-2 shadow-sm"
                                style="
                                    background:#5F8D4E;
                                    color:white;
                                    border-radius:30px;
                                    font-size:13px;
                                    letter-spacing:0.5px;
                                ">

                                <i class="fas fa-user-shield mr-2"></i>

                                {{ ucfirst($user->role) }}

                            </span>


                            <!-- DESCRIPTION -->
                            <div class="mt-4 px-3">

                                <div class="small text-muted"
                                    style="line-height:1.8;">

                                    Akun administrator memiliki akses penuh
                                    terhadap pengelolaan data, laporan,
                                    analisis, serta pengaturan sistem aplikasi.

                                </div>

                            </div>


                            <!-- STATUS -->
                            <div class="mt-4">

                                <span class="badge px-4 py-2"
                                    style="
                                        background:#EEF5EB;
                                        color:#5F8D4E;
                                        border-radius:14px;
                                        font-size:12px;
                                    ">

                                    <i class="fas fa-check-circle mr-1"></i>
                                    Akun Aktif

                                </span>

                            </div>

                        </div>



                        <!-- RIGHT SIDE -->
                        <div class="col-lg-8 mt-5 mt-lg-0">

                            <!-- TITLE -->
                            <div class="mb-4">

                                <h4 class="font-weight-bold text-gray-800 mb-1">
                                    Informasi Akun
                                </h4>

                                <div class="small text-muted">
                                    Detail informasi akun administrator sistem
                                </div>

                            </div>


                            <!-- INFO CARD -->
                            <div class="bg-white">

                                <!-- ITEM -->
                                <div class="d-flex align-items-center justify-content-between mb-3 p-4 shadow-sm"
                                    style="
                                        border-radius:18px;
                                        border:1px solid #F0F2EF;
                                    ">

                                    <div class="d-flex align-items-center">

                                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-4"
                                            style="
                                                width:58px;
                                                height:58px;
                                                background:#EEF5EB;
                                            ">

                                            <i class="fas fa-id-card"
                                                style="
                                                    color:#5F8D4E;
                                                    font-size:18px;
                                                ">
                                            </i>

                                        </div>

                                        <div>

                                            <div class="small text-muted mb-1">
                                                Nama Lengkap
                                            </div>

                                            <div class="font-weight-bold text-gray-800"
                                                style="font-size:16px;">

                                                {{ $user->nama_lengkap }}

                                            </div>

                                        </div>

                                    </div>

                                    <!-- EDIT -->
                                    <a href="{{ route('superadmin.profile.edit', 'nama') }}"
                                        class="btn d-flex align-items-center justify-content-center shadow-sm"
                                        style="
                                            width:44px;
                                            height:44px;
                                            border-radius:14px;
                                            background:#F7FAF5;
                                        ">

                                        <i class="fas fa-pen"
                                            style="
                                                color:#5F8D4E;
                                                font-size:13px;
                                            ">
                                        </i>

                                    </a>

                                </div>



                                <!-- USERNAME -->
                                <div class="d-flex align-items-center justify-content-between mb-3 p-4 shadow-sm"
                                    style="
                                        border-radius:18px;
                                        border:1px solid #F0F2EF;
                                    ">

                                    <div class="d-flex align-items-center">

                                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-4"
                                            style="
                                                width:58px;
                                                height:58px;
                                                background:#EEF5EB;
                                            ">

                                            <i class="fas fa-user"
                                                style="
                                                    color:#5F8D4E;
                                                    font-size:18px;
                                                ">
                                            </i>

                                        </div>

                                        <div>

                                            <div class="small text-muted mb-1">
                                                Username
                                            </div>

                                            <div class="font-weight-bold text-gray-800"
                                                style="font-size:16px;">

                                                {{ $user->username }}

                                            </div>

                                        </div>

                                    </div>

                                    <!-- EDIT -->
                                    <a href="{{ route('superadmin.profile.edit', 'username') }}"
                                        class="btn d-flex align-items-center justify-content-center shadow-sm"
                                        style="
                                            width:44px;
                                            height:44px;
                                            border-radius:14px;
                                            background:#F7FAF5;
                                        ">

                                        <i class="fas fa-pen"
                                            style="
                                                color:#5F8D4E;
                                                font-size:13px;
                                            ">
                                        </i>

                                    </a>

                                </div>



                                <!-- EMAIL -->
                                <div class="d-flex align-items-center justify-content-between mb-3 p-4 shadow-sm"
                                    style="
                                        border-radius:18px;
                                        border:1px solid #F0F2EF;
                                    ">

                                    <div class="d-flex align-items-center">

                                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-4"
                                            style="
                                                width:58px;
                                                height:58px;
                                                background:#EEF5EB;
                                            ">

                                            <i class="fas fa-envelope"
                                                style="
                                                    color:#5F8D4E;
                                                    font-size:18px;
                                                ">
                                            </i>

                                        </div>

                                        <div>

                                            <div class="small text-muted mb-1">
                                                Email
                                            </div>

                                            <div class="font-weight-bold text-gray-800"
                                                style="font-size:16px;">

                                                {{ $user->email ?? '-' }}

                                            </div>

                                        </div>

                                    </div>

                                    <!-- EDIT -->
                                    <a href="{{ route('superadmin.profile.edit', 'email') }}"
                                        class="btn d-flex align-items-center justify-content-center shadow-sm"
                                        style="
                                            width:44px;
                                            height:44px;
                                            border-radius:14px;
                                            background:#F7FAF5;
                                        ">

                                        <i class="fas fa-pen"
                                            style="
                                                color:#5F8D4E;
                                                font-size:13px;
                                            ">
                                        </i>

                                    </a>

                                </div>



                                <!-- PASSWORD -->
                                <div class="d-flex align-items-center justify-content-between mb-3 p-4 shadow-sm"
                                    style="
                                        border-radius:18px;
                                        border:1px solid #F0F2EF;
                                    ">

                                    <div class="d-flex align-items-center">

                                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-4"
                                            style="
                                                width:58px;
                                                height:58px;
                                                background:#EEF5EB;
                                            ">

                                            <i class="fas fa-lock"
                                                style="
                                                    color:#5F8D4E;
                                                    font-size:18px;
                                                ">
                                            </i>

                                        </div>

                                        <div>

                                            <div class="small text-muted mb-1">
                                                Password
                                            </div>

                                            <div class="font-weight-bold text-gray-800"
                                                style="font-size:16px;">

                                                Password Terenkripsi

                                            </div>


                                        </div>

                                    </div>

                                    <!-- EDIT -->
                                    <a href="{{ route('superadmin.profile.edit', 'password') }}"
                                        class="btn d-flex align-items-center justify-content-center shadow-sm"
                                        style="
                                            width:44px;
                                            height:44px;
                                            border-radius:14px;
                                            background:#F7FAF5;
                                        ">

                                        <i class="fas fa-pen"
                                            style="
                                                color:#5F8D4E;
                                                font-size:13px;
                                            ">
                                        </i>

                                    </a>

                                </div>



                                <!-- ROLE -->
                                <div class="d-flex align-items-center justify-content-between mb-3 p-4 shadow-sm"
                                    style="
                                        border-radius:18px;
                                        border:1px solid #F0F2EF;
                                    ">

                                    <div class="d-flex align-items-center">

                                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-4"
                                            style="
                                                width:58px;
                                                height:58px;
                                                background:#EEF5EB;
                                            ">

                                            <i class="fas fa-user-shield"
                                                style="
                                                    color:#5F8D4E;
                                                    font-size:18px;
                                                ">
                                            </i>

                                        </div>

                                        <div>

                                            <div class="small text-muted mb-1">
                                                Role Akun
                                            </div>

                                            <div class="font-weight-bold text-gray-800"
                                                style="font-size:16px;">

                                                {{ ucfirst($user->role) }}

                                            </div>

                                        </div>

                                    </div>

                                    <span class="badge px-3 py-2"
                                        style="
                                            background:#EEF5EB;
                                            color:#5F8D4E;
                                            border-radius:12px;
                                            font-size:12px;
                                        ">

                                        Administrator

                                    </span>

                                </div>



                                <!-- CREATED -->
                                <div class="d-flex align-items-center justify-content-between p-4 shadow-sm"
                                    style="
                                        border-radius:18px;
                                        border:1px solid #F0F2EF;
                                    ">

                                    <div class="d-flex align-items-center">

                                        <div class="rounded-circle d-flex align-items-center justify-content-center mr-4"
                                            style="
                                                width:58px;
                                                height:58px;
                                                background:#EEF5EB;
                                            ">

                                            <i class="fas fa-clock"
                                                style="
                                                    color:#5F8D4E;
                                                    font-size:18px;
                                                ">
                                            </i>

                                        </div>

                                        <div>

                                            <div class="small text-muted mb-1">
                                                Bergabung Sejak
                                            </div>

                                            <div class="font-weight-bold text-gray-800"
                                                style="font-size:16px;">

                                                {{ $user->created_at->format('d F Y') }}

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
<!-- =============== END CONTENT =============== -->


</div>
<!-- End of Main Content -->


<!-- Footer -->
<footer class="sticky-footer bg-white">

    <div class="container my-auto">

        <div class="copyright text-center my-auto">

            <span>
                Copyright &copy; Chaerunnisa Salsabila 2026
            </span>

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

</body>
</html>