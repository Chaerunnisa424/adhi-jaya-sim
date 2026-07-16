<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />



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
            <li class="nav-item">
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
                <a class="nav-link" href="{{ url('/admin/produk') }}">
                    <i class="fas fa-box-open"></i>
                    <span>Data Produk</span>
                </a>
            </li>

            <li class="nav-item">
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
            <li class="nav-item active">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePembelian"
                    aria-expanded="true" aria-controls="collapsePembelian">
                    <i class="fas fa-shopping-basket"></i>
                    <span>Pembelian</span>
                </a>
                <div id="collapsePembelian" class="collapse" aria-labelledby="headingPembelian" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Kelola Pembelian:</h6>
                        <a class="collapse-item active" href="{{ url('/admin/pembelian/create') }}">Catat Transaksi</a>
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
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/admin/pengeluaran') }}">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Pengeluaran</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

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

@php
    $user = auth()->user();
    $isSuperAdmin = $user->role === 'Super Admin';
@endphp

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800 font-weight-bold mb-0">
            Catat Transaksi Pembelian
        </h1>
    </div>

    <!-- ================= HEADER ================= -->
    <div class="card shadow mb-4">
        <div class="card-body">

            <div class="form-row">

                <!-- KODE -->
                  <div class="form-group col-md-4">
                        <label>Kode Transaksi</label>
                        <input type="text" class="form-control"
                            id="kode_transaksi"
                            name="kode_transaksi"
                            value="{{ $kodeTransaksi }}"
                            readonly>
                </div>

                <!-- CATATAN -->
                <div class="form-group col-md-8">
                    <label>Catatan</label>
                    <input type="text"
                           class="form-control"
                           id="catatan_transaksi"
                           placeholder="Catatan tambahan...">
                </div>

            </div>

            <div class="form-row mt-2">

                <!-- TANGGAL -->
                <div class="form-group col-md-3">
                    <label>Tanggal</label>
                    <input type="text"
                           class="form-control bg-light"
                           id="tgl_transaksi"
                           value="{{ date('Y-m-d') }}"
                           readonly>
                </div>

                <!-- SUPPLIER -->
                <div class="form-group col-md-4">
                    <label>Supplier</label>
                    <select class="form-control" id="supplier" required>
                        <option value="">-- Pilih Supplier --</option>
                        @foreach($suppliers as $s)
                            <option value="{{ $s->id_supplier }}">
                                {{ $s->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- CABANG (ROLE BASED) -->
                <div class="form-group col-md-5">

                    <label>Cabang</label>

                    @if($isSuperAdmin)
                        <select class="form-control" id="id_cabang" name="id_cabang">
                            <option value="">-- Pilih Cabang --</option>
                            @foreach($cabang as $c)
                                <option value="{{ $c->id_cabang }}">
                                    {{ $c->nama_cabang }}
                                </option>
                            @endforeach
                        </select>

                    @else
                        <input type="text"
                               class="form-control bg-light"
                               value="{{ $user->cabang->nama_cabang ?? '-' }}"
                               readonly>

                        <!-- AUTO LOGIN CABANG -->
                        <input type="hidden"
                               id="id_cabang"
                               name="id_cabang"
                               value="{{ $user->id_cabang }}">
                    @endif

                </div>

            </div>

        </div>
    </div>

    <!-- ================= BODY ================= -->
    <div class="row">

       <!-- FORM PRODUK -->
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header">
                    <strong>Tambah Produk</strong>
                </div>

                <div class="card-body">

                    <!-- ✅ WAJIB pakai FORM biar JS jalan -->
                    <form id="formTambahProduk">

                        <!-- PRODUK -->
                        <div class="form-group">
                            <label>Produk</label>
                            <select class="form-control select2" id="kode_produk">
                                <option value="">-- Pilih Produk --</option>
                                @foreach($produk as $p)
                                    <option value="{{ $p->kode_produk }}"
                                            data-harga="{{ $p->harga_beli }}"
                                            data-nama="{{ $p->nama_produk }}">
                                        {{ $p->kode_produk }} - {{ $p->nama_produk }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- JUMLAH -->
                        <div class="form-group">
                            <label>Jumlah</label>
                            <input type="number" class="form-control" id="jumlah" min="1" required>
                        </div>

                        <!-- HARGA -->
                        <div class="form-group">
                            <label>Harga Beli</label>
                            <input type="number" class="form-control" id="harga_beli" min="0" required>
                        </div>

                        <!-- BUTTON -->
                        <button type="submit" class="btn btn-primary btn-block">
                            Tambah
                        </button>

                    </form>

                </div>
            </div>
        </div>

        <!-- TABEL -->
        <div class="col-md-8">
            <div class="card shadow mb-4">

                <div class="card-header">
                    <strong>Daftar Produk</strong>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered" id="tabelTransaksi">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>

                    <!-- TOTAL -->
                    <div class="mt-3 p-3 text-right"
                         style="background:#EBF2E8; font-weight:bold; font-size:2rem;">
                        Total Bayar: <span id="totalBayar">Rp 0,-</span>
                    </div>

                    <!-- BUTTON -->
                    <div class="mt-3 text-right">
                        <button class="btn btn-primary" id="btnSimpan">Simpan</button>
                        <button class="btn btn-warning" id="btnReset">Reset</button>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<!-- ===================================================================================================================================================== -->
    <!-- Footer -->
    <footer class="sticky-footer bg-white">
        <div class="container my-auto">
            <div class="text-center my-auto">
                <span>Copyright &copy; Chaerunnisa Salsabila 2026</span>
            </div>
        </div>
    </footer>
    <!-- End Footer -->

</div>
<!-- End Content Wrapper -->

</div>
<!-- End Page Wrapper -->

<!-- Scroll to Top -->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- =========================
     LOGOUT MODAL
========================= -->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Keluar dari Aplikasi?</h5>
                <button class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">
                Pilih <b>Logout</b> jika ingin keluar dari sistem.
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">
                    Batal
                </button>
                <a class="btn btn-primary" href="/">
                    Logout
                </a>
            </div>

        </div>
    </div>
</div>

<!-- =========================
     JS LIBRARIES
========================= -->
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>


<!-- Chart -->
<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>

<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- URL -->
<script>
window.BASE_URL = "{{ url('/admin') }}";
window.STORE_URL = "{{ route('admin.pembelian.store') }}";
</script>

<script src="{{ asset('js/pembelian.js') }}"></script>


<!-- =========================
     INIT SCRIPT
========================= -->
<script>
$(document).ready(function () {

    // ========================
    // SIDEBAR FIX
    // ========================
    $('.collapse').collapse({ toggle: false });

    $('[data-toggle="collapse"]').on('click', function (e) {
        e.preventDefault();
        let target = $(this).data('target');
        $(target).collapse('toggle');
    });

    // ========================
    // SELECT2 PRODUK
    // ========================
    $('#kode_produk').select2({
        placeholder: "Cari produk...",
        allowClear: true,
        width: "100%"
    });

    // AUTO FILL HARGA
    $('#kode_produk').on('change', function () {
        let harga = $(this).find(':selected').data('harga');
        $('#harga_beli').val(harga ?? 0);
    });

    // ========================
    // ROLE CABANG VISIBILITY
    // ========================
    let role = "{{ auth()->user()->role ?? '' }}";

    if (role === 'Admin') {
        $('#cabangField').hide();
    } else {
        $('#cabangField').show();
    }

});
</script>

</body>
</html>