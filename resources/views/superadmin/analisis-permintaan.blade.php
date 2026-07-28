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
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/analisis-keuntungan') }}">
                    <i class="fas fa-balance-scale"></i>
                    <span>Keuntungan Produk</span>
                </a>
            </li>

            <!-- Nav Item - Prediksi Permintaan Produk -->
            <li class="nav-item active">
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

    <!-- HEADER -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <div>

            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">
                Prediksi Permintaan Produk
            </h1>

            <p class="mb-0 text-gray-600">
                Prediksi permintaan mingguan berdasarkan kategori produk dan musim.
            </p>

        </div>

    </div>

    @php

        $bulanSekarang = date('n');

        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

    @endphp

    <!-- ALERT -->
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert">

                <span>&times;</span>

            </button>

        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show">

            {{ session('error') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert">

                <span>&times;</span>

            </button>

        </div>

    @endif


    <!-- FILTER -->
<div class="card shadow mb-4 border-0 card-header-transaksi">

    <div class="card-body">

        <h5 class="font-weight-bold text-primary mb-4">

            <i class="fas fa-filter mr-1"></i>
            Filter Prediksi

        </h5>

        <form id="filterPrediksiForm">

            @csrf

            <div class="form-row align-items-start">

                <!-- BULAN -->
                <div class="form-group col-md-3">

                    <label class="font-weight-bold">
                        Bulan Prediksi
                    </label>

                    <select name="bulan"
                            id="bulan"
                            class="form-control shadow-sm"
                            required>

                        <option value="">
                            -- Pilih Bulan --
                        </option>
                            @foreach($namaBulan as $angka => $nama)

                                {{-- <option value="{{ $angka }}" {{ $angka < $bulanSekarang ? 'disabled' : '' }}>{{ $nama }}</option> --}}

                                <option value="{{ $angka }}">
                                    {{ $nama }}
                                </option>

                            @endforeach

                    </select>

                </div>

                <!-- MINGGU -->
                <div class="form-group col-md-2">

                    <label class="font-weight-bold">
                        Minggu
                    </label>

                    <select name="minggu"
                            class="form-control shadow-sm"
                            required>

                        <option value="">
                            -- Pilih --
                        </option>

                        <option value="1">
                            Minggu 1
                        </option>

                        <option value="2">
                            Minggu 2
                        </option>

                        <option value="3">
                            Minggu 3
                        </option>

                        <option value="4">
                            Minggu 4
                        </option>

                    </select>

                </div>

                <!-- MUSIM -->
                <div class="form-group col-md-2">

                    <label class="font-weight-bold">
                        Musim
                    </label>

                    <select name="musim"
                            id="musim"
                            class="form-control shadow-sm"
                            required>

                        <option value="Hujan">
                            Musim Hujan
                        </option>

                        <option value="Kemarau">
                            Musim Kemarau
                        </option>

                    </select>

                    <small class="text-muted d-block mt-1">

                        Bisa diubah manual

                    </small>

                </div>

                <!-- KATEGORI -->
                <div class="form-group col-md-3">

                    <label class="font-weight-bold">
                        Kategori Produk
                    </label>

                    <select name="kategori"
                            class="form-control select2 shadow-sm"
                            required>

                        <option value="">
                            -- Pilih Kategori --
                        </option>

                        @forelse($kategoriList as $k)

                            <option value="{{ $k->id_kategori }}">

                                {{ $k->nama_kategori }}

                            </option>

                        @empty

                            <option disabled>
                                Tidak ada kategori
                            </option>

                        @endforelse

                    </select>

                </div>

                <!-- BUTTON -->
                <div class="form-group col-md-2">

                    <label class="text-white d-block">
                        .
                    </label>

                    <button type="submit"
                            id="btnPrediksi"
                            class="btn btn-primary btn-block shadow-sm">

                        <i class="fas fa-chart-line mr-1"></i>
                        Prediksi

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>


    <!-- HASIL -->
    <div class="card shadow mb-4 border-0">

        <div class="card-header py-3 bg-white border-0 d-flex justify-content-between align-items-center">

            <h6 class="m-0 font-weight-bold text-success">

                <i class="fas fa-chart-bar mr-1"></i>
                Hasil Prediksi Permintaan

            </h6>
{{-- 
            <div class="d-flex align-items-center">

                <!-- RIWAYAT -->
                <button class="btn btn-outline-secondary btn-sm mr-2"
                        data-toggle="modal"
                        data-target="#modalRiwayatModel">

                    <i class="fas fa-history mr-1"></i>
                    Riwayat Model

                </button>

                <!-- UPDATE MODEL -->
                <form action="{{ route('superadmin.update.model') }}"
                      method="POST"
                      onsubmit="return confirm('Perbarui model AI menggunakan data terbaru?')">

                    @csrf

                    <button class="btn btn-primary btn-sm shadow-sm">

                        <i class="fas fa-sync-alt mr-1"></i>
                        Update Model

                    </button>

                </form>

            </div> --}}

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="thead-light text-center">

                        <tr>

                            <th width="60">No</th>
                            <th>Kategori</th>
                            <th>Bulan</th>
                            <th>Minggu</th>
                            <th>Musim</th>
                            <th>Prediksi</th>
                            <th>Tanggal Prediksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($forecast as $i => $f)

                            <tr>

                                <td class="text-center">

                                    {{ $i + 1 }}

                                </td>

                                <td>

                                    {{ $f->kategori->nama_kategori ?? '-' }}

                                </td>

                                <td>

                                    {{ $namaBulan[$f->bulan] ?? '-' }}

                                </td>

                                <td>

                                    Minggu {{ $f->minggu }}

                                </td>

                                <td>

                                    @if($f->musim == 'Hujan')

                                        <span class="badge badge-info p-2">

                                            Musim Hujan

                                        </span>

                                    @else

                                        <span class="badge badge-warning text-white p-2">

                                            Musim Kemarau

                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <span class="badge badge-success p-2">

                                        {{ number_format($f->hasil_prediksi, 0) }}
                                        Unit

                                    </span>

                                </td>

                                <td>

                                    {{ date('d M Y H:i', strtotime($f->created_at)) }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="text-center text-muted py-4">

                                    Belum ada hasil prediksi

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<!-- MODAL RIWAYAT -->
{{-- <div class="modal fade"
     id="modalRiwayatModel"
     tabindex="-1">

    <div class="modal-dialog modal-lg">

        <div class="modal-content border-0 shadow">

            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title font-weight-bold">

                    <i class="fas fa-history mr-2"></i>
                    Riwayat Pelatihan Model AI

                </h5>

                <button class="close text-white"
                        data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>

            <div class="modal-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover">

                        <thead class="thead-light">

                            <tr>

                                <th>No</th>
                                <th>Tanggal Training</th>
                                <th>Total Data</th>
                                <th>MAPE</th>
                                <th>Keterangan</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($riwayatModel as $i => $r)

                                <tr>

                                    <td>{{ $i + 1 }}</td>

                                    <td>

                                        {{ date('d M Y H:i', strtotime($r->tanggal_update)) }}

                                    </td>

                                    <td>

                                        {{ $r->total_data }}

                                    </td>

                                    <td>

                                        <span class="badge badge-info p-2">

                                            {{ number_format($r->mape_model_baru, 2) }} %

                                        </span>

                                    </td>

                                    <td>

                                        {{ $r->keterangan ?? '-' }}

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5"
                                        class="text-center text-muted">

                                        Belum ada riwayat model

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div> --}}


<!-- JS -->
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<!-- SELECT2 -->
<script>

$(document).ready(function(){

    $('.select2').select2({
        width: '100%'
    });

});

</script>


<!-- AUTO MUSIM -->
<script>

$('#bulan').change(function(){

    let bulan = parseInt($(this).val());

    if([11,12,1,2,3,4].includes(bulan)){

        $('#musim').val('Hujan');

    }else{

        $('#musim').val('Kemarau');

    }

});

</script>


<!-- AJAX -->
<script>

$('#filterPrediksiForm').submit(function(e){

    e.preventDefault();

    $.ajax({

        url: "{{ route('superadmin.forecast.predict') }}",

        type: "POST",

        data: $(this).serialize(),

        beforeSend: function(){

            $('#btnPrediksi')
                .prop('disabled', true)
                .html(
                    '<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...'
                );

        },

        success: function(response){

            alert(
                'Prediksi berhasil\n\n' +
                'Hasil Prediksi : ' +
                response.prediksi +
                ' Unit'
            );

            location.reload();

        },

        error: function(xhr){

            console.log(xhr.responseText);

            let pesan = 'Gagal melakukan prediksi';

            if(xhr.responseJSON){

                if(xhr.responseJSON.message){

                    pesan += '\n\n' + xhr.responseJSON.message;

                }

            }

            alert(pesan);

        },

        complete: function(){

            $('#btnPrediksi')
                .prop('disabled', false)
                .html(
                    '<i class="fas fa-chart-line mr-1"></i> Prediksi'
                );

        }

    });

});

</script>