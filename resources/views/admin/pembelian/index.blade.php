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
    <meta name="csrf-token" content="{{ csrf_token() }}">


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
            <li class="nav-item  active">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePembelian"
                    aria-expanded="true" aria-controls="collapsePembelian">
                    <i class="fas fa-shopping-basket"></i>
                    <span>Pembelian</span>
                </a>
                <div id="collapsePembelian" class="collapse" aria-labelledby="headingPembelian" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Kelola Pembelian:</h6>
                        <a class="collapse-item " href="{{ url('/admin/pembelian/create') }}">Catat Transaksi</a>
                        <a class="collapse-item active" href="{{ url('/admin/pembelian') }}">Daftar Transaksi</a>
                    </div>
                </div>
            </li>



            <!-- Nav Item - Penjualan -->
            <li class="nav-item ">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePenjualan"
                    aria-expanded="true" aria-controls="collapsePenjualan">
                    <i class="fas fa-cash-register"></i>
                    <span>Penjualan</span>
                </a>
                <div id="collapsePenjualan" class="collapse" aria-labelledby="headingPenjualan" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Kelola Penjualan:</h6>
                        <a class="collapse-item" href="{{ url('/admin/penjualan/create') }}">Catat Transaksi</a>
                        <a class="collapse-item " href="{{ url('/admin/penjualan') }}">Daftar Transaksi</a>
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



<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
            Daftar Transaksi Pembelian
        </h1>
    </div>

    <!-- =========================
         FILTER HEADER
    ========================== -->
    <div class="card shadow mb-4 card-header-transaksi">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.pembelian.index') }}">
            <div class="form-row align-items-end">

                <!-- SUPPLIER -->
                <div class="form-group col-auto mr-3">
                    <label>Supplier</label>
                    <select class="form-control" name="supplier" style="width:220px;">
                        <option value=""> Semua Supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id_supplier }}"
                                {{ request('supplier') == $supplier->id_supplier ? 'selected' : '' }}>
                                {{ $supplier->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- CABANG (SUPER ADMIN) -->
                @if(auth()->user()->role === 'Super Admin')
                <div class="form-group col-auto mr-3">
                    <label>Cabang</label>
                    <select class="form-control" name="cabang" style="width:220px;">
                        <option value=""> Semua Cabang </option>
                        @foreach($cabang as $c)
                            <option value="{{ $c->id_cabang }}"
                                {{ request('cabang') == $c->id_cabang ? 'selected' : '' }}>
                                {{ $c->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                <!-- TANGGAL -->
                <div class="form-group col-auto mr-3">
                    <label>Tanggal</label>
                    <input type="date"
                           class="form-control"
                           name="tanggal"
                           style="width:180px;"
                           value="{{ request('tanggal') }}">
                </div>

                <!-- BUTTON -->
                <div class="form-group col-auto">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter mr-1"></i> Filter
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>


<!-- =========================
     TABEL TRANSAKSI
========================== -->

<div class="card shadow mb-4">

    <!-- Header -->
    <div class="card-header py-3 d-flex justify-content-between align-items-center">

        <h6 class="m-0 font-weight-bold text-primary">
            Daftar Pembelian
        </h6>

        <div class="form-inline">

            <label class="mr-2">Show</label>

            <form method="GET"
                  action="{{ route('admin.pembelian.index') }}">

                <select name="limit"
                        class="form-control form-control-sm mr-2"
                        onchange="this.form.submit()">

                    <option value="5"
                        {{ request('limit') == 5 ? 'selected' : '' }}>
                        5
                    </option>

                    <option value="10"
                        {{ request('limit') == 10 ? 'selected' : '' }}>
                        10
                    </option>

                    <option value="15"
                        {{ request('limit') == 15 ? 'selected' : '' }}>
                        15
                    </option>

                </select>

            </form>

            <label>entries</label>

        </div>

    </div>

    <!-- Body -->
    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered text-left"
                   width="100%"
                   cellspacing="0">

                <thead class="thead-light">

                    <tr>
                        <th>No</th>
                        <th>Kode Transaksi</th>
                        <th>Tanggal</th>
                        <th>Supplier</th>

                        @if(auth()->user()->role === 'Super Admin')
                            <th>Cabang</th>
                        @endif

                        <th>Item</th>
                        <th>Total Bayar (Rp)</th>
                        <th class="text-center">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($pembelian as $index => $row)

                    <tr>

                        <td>
                            {{ $pembelian->firstItem() + $index }}
                        </td>

                        <td>
                            <span class="font-weight-bold text-primary">
                                {{ $row->kode_transaksi }}
                            </span>
                        </td>

                        <td>
                            {{ $row->tgl_pembelian }}
                        </td>

                        <td>
                            <span class="badge badge-secondary">
                                {{ $row->supplier->nama_supplier ?? '-' }}
                            </span>
                        </td>

                        @if(auth()->user()->role === 'Super Admin')
                        <td>
                            <span class="badge badge-info">
                                {{ $row->cabang->nama_cabang ?? '-' }}
                            </span>
                        </td>
                        @endif

                        <td>
                            {{ $row->detail->count() }}
                        </td>
                        <td>
                            <span class="font-weight-bold text-success">
                                Rp {{ number_format($row->total_bayar, 0, ',', '.') }}
                            </span>
                        </td>

                        <td class="text-left">

                            <button type="button"
                                    class="btn btn-sm p-1 btn-detail"
                                    data-id="{{ $row->id_pembelian }}"
                                    style="background-color:#558049;color:#fff;border:none;"
                                    title="Detail">

                                <i class="fas fa-eye"></i>

                            </button>

                            <a href="{{ route('admin.retur.pembelian.create', $row->id_pembelian) }}"
                               class="btn btn-info btn-sm p-1"
                               title="Retur">

                                <i class="fas fa-undo"></i>

                            </a>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="{{ auth()->user()->role === 'Super Admin' ? 7 : 6 }}"
                            class="text-center text-danger">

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
                {{ $pembelian->firstItem() ?? 0 }}
                to
                {{ $pembelian->lastItem() ?? 0 }}
                of
                {{ $pembelian->total() ?? 0 }}
                entries
            </div>

            <nav>
                {{ $pembelian->appends(request()->query())->links('pagination::bootstrap-4') }}
            </nav>

        </div>

    </div>


</div>



<!-- ========================= -->
<!-- MODAL DETAIL PEMBELIAN -->
<!-- ========================= -->
<div class="modal fade" id="modalDetailPembelian" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-file-invoice mr-2"></i>
                    Detail Pembelian
                </h5>

                <button type="button"
                        class="close text-white"
                        data-dismiss="modal">
                    <span>&times;</span>
                </button>

            </div>

            <div class="modal-body">

                <!-- ========================= -->
                <!-- INFO PEMBELIAN -->
                <!-- ========================= -->
                <div class="row">

                    <div class="col-md-6">

                        <div class="card border-left-primary shadow-sm mb-3">

                            <div class="card-header py-2">
                                <strong>
                                    <i class="fas fa-receipt mr-1"></i>
                                    Informasi Transaksi
                                </strong>
                            </div>

                            <div class="card-body py-3">

                                <table class="table table-sm table-borderless mb-0">

                                    <tr>
                                        <th width="150">
                                            Kode Transaksi
                                        </th>
                                        <td id="d_kode_pembelian"></td>
                                    </tr>

                                    <tr>
                                        <th>
                                            Tanggal Pembelian
                                        </th>
                                        <td id="d_tanggal_pembelian"></td>
                                    </tr>

                                </table>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="card border-left-success shadow-sm mb-3">

                            <div class="card-header py-2">
                                <strong>
                                    <i class="fas fa-truck-loading mr-1"></i>
                                    Informasi Supplier
                                </strong>
                            </div>

                            <div class="card-body py-3">

                                <table class="table table-sm table-borderless mb-0">

                                    <tr>
                                        <th width="150">
                                            Supplier
                                        </th>
                                        <td id="d_supplier"></td>
                                    </tr>

                                    <tr>
                                        <th>
                                            Total Pembelian
                                        </th>

                                        <td>
                                            Rp
                                            <span id="d_total_pembelian">
                                                0
                                            </span>
                                        </td>
                                    </tr>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- ========================= -->
                <!-- DETAIL PRODUK -->
                <!-- ========================= -->

                <div class="card shadow-sm mb-4">

                    <div class="card-header bg-light">

                        <strong>
                            <i class="fas fa-boxes mr-1"></i>
                            Detail Produk Pembelian
                        </strong>

                    </div>

                    <div class="card-body p-0">

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover mb-0">

                                <thead class="thead-light">

                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Produk</th>
                                        <th width="100">Qty</th>
                                        <th width="150">Harga</th>
                                        <th width="150">Subtotal</th>
                                    </tr>

                                </thead>

                                <tbody id="tabelDetailPembelian">

                                    <tr>
                                        <td colspan="5"
                                            class="text-center text-muted">
                                            Tidak ada data
                                        </td>
                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

                <!-- ========================= -->
                <!-- RIWAYAT RETUR -->
                <!-- ========================= -->

                <div class="card shadow-sm">

                    <div class="card-header bg-light d-flex justify-content-between align-items-center">

                        <strong>
                            <i class="fas fa-undo-alt mr-1"></i>
                            Riwayat Retur Supplier
                        </strong>

                        <span class="badge badge-secondary">
                            Histori Retur
                        </span>

                    </div>

                    <div class="card-body p-0">

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover mb-0">

                                <thead class="thead-light">

                                    <tr>
                                        <th width="90">ID Retur</th>
                                        <th width="120">Tanggal</th>
                                        <th width="150">Total Retur</th>
                                        <th width="120">Status</th>
                                        <th>Keterangan</th>
                                        <th width="200">Tindak Lanjut</th>
                                    </tr>

                                </thead>

                                <tbody id="tabelReturPembelian">

                                    <tr>
                                        <td colspan="6"
                                            class="text-center text-muted">
                                            Belum ada retur
                                        </td>
                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

                <!-- ========================= -->
                <!-- LEGEND STATUS -->
                <!-- ========================= -->
                <div class="card mt-3 border-0 bg-light">

                    <div class="card-body py-3">

                        <div class="d-flex align-items-center">

                            <strong class="mr-2">
                                <i class="fas fa-info-circle mr-1"></i>
                                Keterangan Status Retur
                            </strong>

                            <!-- TOGGLE ICON -->
                            <button type="button"
                                    class="btn btn-sm p-0 ml-1 border-0 bg-transparent shadow-none"
                                    data-toggle="collapse"
                                    data-target="#legendStatusRetur"
                                    aria-expanded="false"
                                    aria-controls="legendStatusRetur">

                                <i class="fas fa-chevron-down"></i>

                            </button>

                        </div>

                        <!-- COLLAPSIBLE CONTENT -->
                        <div class="collapse mt-3" id="legendStatusRetur">

                            <div class="mb-2">
                                <span class="badge badge-warning mr-2">Menunggu</span>
                                Menunggu konfirmasi supplier
                            </div>

                            <div class="mb-2">
                                <span class="badge badge-success mr-2">Diganti</span>
                                Barang pengganti sudah diterima
                            </div>

                            <div>
                                <span class="badge badge-danger mr-2">Ditolak</span>
                                Retur tidak disetujui supplier
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
</div>



<!-- ========================= -->
<!-- MODAL EDIT PEMBELIAN -->
<!-- ========================= -->
<div class="modal fade" id="modalEditPembelian" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Edit Pembelian</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <input type="hidden" id="edit_id_pembelian">

                <!-- Info Transaksi -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Kode Transaksi</label>
                        <input type="text" id="edit_kode_pembelian" class="form-control" readonly>
                    </div>

                    <div class="col-md-4">
                        <label>Tanggal Pembelian</label>
                        <input type="date" id="edit_tgl_pembelian" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label>Supplier</label>
                        <select id="edit_supplier_id" class="form-control">
                            <!-- diisi via JS / blade -->
                        </select>
                    </div>
                </div>

                <hr>

                <!-- Tabel Produk -->
                <div class="table-responsive">
                    <table class="table table-bordered" id="tabelEditPembelian">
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
                    Total: <span id="editTotalPembelian">Rp 0</span>
                </h5>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button class="btn btn-primary" id="btnUpdatePembelian">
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

</div>
</div>

<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- Logout Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Keluar dari Aplikasi?</h5>
                <button class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Pilih "Logout" jika ingin keluar dari sesi ini.
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <a class="btn btn-primary" href="/">Logout</a>
            </div>
        </div>
    </div>
</div>



<!-- ========================= -->
<!-- JS CORE -->
<!-- ========================= -->
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<!-- ========================= -->
<!-- BASE URL (WAJIB) -->
<!-- ========================= -->
<script>
const URL_DETAIL_PEMBELIAN = "{{ route('admin.pembelian.show', ['pembelian' => '__ID__']) }}";
const URL_EDIT_PEMBELIAN   = "{{ route('admin.pembelian.edit', ['pembelian' => '__ID__']) }}";
const URL_UPDATE_PEMBELIAN = "{{ route('admin.pembelian.update', ['pembelian' => '__ID__']) }}";
</script>

<script>
const BASE_URL = "{{ url('admin/pembelian') }}";
console.log("BASE_URL:", BASE_URL);
</script>

<!-- ========================= -->
<!-- MAIN JS -->
<!-- ========================= -->
<script src="{{ asset('js/adminreturn.js') }}"></script>

</body>
</html>