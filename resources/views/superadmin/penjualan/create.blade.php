<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">   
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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />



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
                        <a class="collapse-item " href="{{ url('/superadmin/pembelian/create') }}">Catat Transaksi</a>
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
                        <a class="collapse-item active" href="{{ url('/superadmin/penjualan/create') }}">Catat Transaksi</a>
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
        <h1 class="h3 mb-0 text-gray-800 text-left font-weight-bold">
            Catat Transaksi Penjualan
        </h1>
    </div>

    <!-- Form Header Transaksi -->
    <div class="card shadow mb-4 card-header-transaksi">
        <div class="card-body">
            <form id="headerForm">
                <div class="form-row">

                    <div class="form-group col-md-3">
                        <label>Kode Transaksi</label>
                        <input type="text" class="form-control"
                            id="kode_transaksi"
                            value="{{ $kodeTransaksi }}" readonly>
                    </div>

                    <div class="form-group col-md-3">
                        <label>Tanggal</label>
                        <input type="text" class="form-control"
                            id="tgl_transaksi"
                            value="{{ now()->format('Y-m-d') }}" readonly>
                    </div>

                    <!-- CABANG -->
                    @php
                        $isSuperAdmin = auth()->user()->role === 'Super Admin';
                    @endphp

                    <div class="form-group col-md-3">
                        <label>Cabang</label>

                        @if($isSuperAdmin)
                            <select class="form-control" id="id_cabang">
                                <option value="">-- Pilih Cabang --</option>
                                @foreach($cabang as $c)
                                    <option value="{{ $c->id_cabang }}">
                                        {{ $c->nama_cabang }}
                                    </option>
                                @endforeach
                            </select>
                        @else
                            <input type="text" class="form-control"
                                value="{{ auth()->user()->cabang->nama_cabang ?? '-' }}" readonly>

                            <!-- 🔥 FIX: pastikan ID ADA -->
                            <input type="hidden" id="id_cabang"
                                value="{{ auth()->user()->id_cabang }}">
                        @endif
                    </div>

                    <!-- Catatan -->
                    <div class="form-group col-md-3">
                        <label>Catatan</label>
                        <input type="text" class="form-control" id="catatan_transaksi"
                            placeholder="Catatan tambahan...">
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="row">

    <!-- Form Tambah Produk -->
    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tambah Produk</h6>
            </div>
            <div class="card-body">
                <form id="formTambahProduk" onsubmit="return false;">
                    
                    <div class="form-group">
                        <label class="font-weight-bold">Produk</label>
                        <select class="form-control select2" id="kode_produk" style="width: 100%;" required>
                            <option></option>
                            @foreach($produk as $p)
                               <option value="{{ $p->kode_produk }}"
                                    data-nama="{{ $p->nama_produk }}"
                                    data-harga="{{ $p->harga_jual }}"
                                    data-stok="{{ $p->stok }}"
                                    data-stokminimum="{{ $p->stok_minimum }}">
                                    {{ $p->kode_produk }} - {{ $p->nama_produk }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jumlah</label>
                        <input type="number" class="form-control" id="jumlah"
                            placeholder="Qty" required>
                        <small id="infoStok" class="text-muted"></small>
                    </div>

                    <button type="button" id="btnTambah" class="btn btn-primary btn-block">
                        Tambah
                    </button>

                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Output -->
    <div class="col-md-8">
        <div class="card shadow mb-4">

            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Produk</h6>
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

                <!-- ================= METODE ================= -->
                <div class="row mt-3">

                    <div class="col-md-6">
                        <div class="card shadow-sm border-left-success">
                            <div class="card-header bg-success text-white py-2">
                                Metode Pembayaran
                            </div>

                            <div class="card-body">

                                <select class="form-control mb-3" id="metode_pembayaran">
                                    <option value="">-- Pilih Metode --</option>
                                    <option value="cash">Cash</option>
                                    <option value="transfer">Transfer</option>
                                </select>

                                <!-- CASH -->
                                <div id="formCash" style="display:none;">
                                    <input type="number" id="uangDiterima"
                                        class="form-control mb-3"
                                        placeholder="Uang diterima">

                                    <div class="p-3 rounded" style="background:#f0faf5;">
                                        <div class="d-flex justify-content-between">
                                            <span>Total</span>
                                            <span id="totalDisplayCash">Rp 0</span>
                                        </div>

                                        <div class="d-flex justify-content-between mt-2 font-weight-bold text-success">
                                            <span>Kembalian</span>
                                            <span id="kembalianDisplay">Rp 0</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- TRANSFER -->
                                <div id="formTransfer" style="display:none;">
                                    <div class="alert alert-info">Pembayaran via transfer</div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- RINGKASAN -->
                    <div class="col-md-6">
                        <div class="card shadow-sm border-left-primary">
                            <div class="card-header bg-primary text-white py-2">
                                Ringkasan
                            </div>

                            <div class="card-body text-right">
                                <div id="totalRingkasan"
                                    style="font-size:28px; font-weight:bold; color:#1cc88a;">
                                    Rp 0,-
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- BUTTON -->
                <div class="mt-3 text-right">
                    <button type="button" class="btn btn-primary" id="btnSimpan">
                        Simpan
                    </button>
                    <button type="button" class="btn btn-warning" id="btnReset">
                        Reset
                    </button>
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
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Keluar dari Aplikasi?</h5>
                <button class="close" type="button" data-dismiss="modal">
                    <span>×</span>
                </button>
            </div>

            <div class="modal-body">
                Pilih "Logout" jika ingin keluar.
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <a class="btn btn-primary" href="/">Logout</a>
            </div>

        </div>
    </div>
</div>
<!-- ================= JS WAJIB ================= -->

<!-- jQuery (HARUS PALING ATAS) -->
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>

<!-- Bootstrap -->
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<!-- Plugin -->
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>

<!-- Chart (opsional) -->
<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>

<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- ================= INIT ================= -->
<script>
$(document).ready(function () {

    // INIT SELECT2
    $('#kode_produk').select2({
        placeholder: "Cari produk...",
        allowClear: true,
        width: '100%'
    });

    // EVENT PRODUK
    $('#kode_produk').on('change', function () {

        let selected = $(this).find(':selected');

        // BELUM PILIH PRODUK
        if (!selected.val()) {
            $('#infoStok').html('');
            $("#jumlah").attr("max", 1);
            return;
        }

        // AMBIL DATA
        let stok = parseInt(selected.attr('data-stok')) || 0;
        let stokMinimum = parseInt(selected.attr('data-stokminimum')) || 0;

        console.log("STOK:", stok);
        console.log("STOK MINIMUM:", stokMinimum);

        // SET MAX
        $("#jumlah").attr("max", stok || 1);

        let info = '';

        // STOK HABIS
        if (stok <= 0) {

            info = `
                <span class="text-danger font-weight-bold">
                    Stok habis
                </span>
            `;

        }

        // STOK MENIPIS
        else if (stok <= stokMinimum) {

                        info = `
    <span style="color:#6c757d; font-weight:600;">
        ⚠ Stok menipis - sisa stok ${stok}
    </span>
            `;

        }

        // STOK AMAN
        else {

            info = `
                <span style="color:#6c757d;">
                    Stok tersedia: ${stok}
                </span>
            `;

        }

        $('#infoStok').html(info);

    });

    // Sidebar fix
    $('.collapse').collapse({ toggle: false });

    $('[data-toggle="collapse"]').on('click', function (e) {
        e.preventDefault();
        let target = $(this).data('target');
        $(target).collapse('toggle');
    });

});
</script>

<script>
    const BASE_URL = "{{ url('/') }}";
    const ROLE_PREFIX = "{{ auth()->user()->role === 'Super Admin' ? 'superadmin' : 'admin' }}";
</script>

<!-- JS Penjualan -->
<script src="{{ asset('js/superadmin/penjualan.js') }}"></script>

</body>
</html>