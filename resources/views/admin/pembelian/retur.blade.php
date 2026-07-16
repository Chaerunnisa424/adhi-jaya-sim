<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Adhi Rekso - admin</title>

    <!-- Custom fonts for this template -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <!-- di dalam <head> -->
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

    <!-- HEADER -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
            Retur Pembelian
        </h1>

        <a href="{{ route('admin.pembelian.index') }}"
           class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

    </div>

    <!-- INFO STATUS -->
    <div class="alert alert-warning shadow-sm">

        <strong>Status Awal :</strong>

        Menunggu Persetujuan Supplier

        <br>

        <small>
            Retur yang disimpan akan memiliki status
            <strong>menunggu</strong>
            sampai supplier memberikan keputusan.
        </small>

    </div>

    <!-- CARD PEMBELIAN -->
    <div class="card shadow mb-4">

        <div class="card-header">

            <h6 class="font-weight-bold text-primary mb-0">
                Informasi Pembelian
            </h6>

        </div>

        <div class="card-body">

            <input type="hidden"
                   id="id_pembelian"
                   value="{{ $pembelian->id_pembelian }}">

            <div class="row">

                <div class="col-md-3">

                    <label>Kode Transaksi</label>

                    <input type="text"
                           class="form-control"
                           value="{{ $pembelian->kode_transaksi }}"
                           readonly>

                </div>

                <div class="col-md-3">

                    <label>Tanggal Pembelian</label>

                    <input type="text"
                           class="form-control"
                           value="{{ $pembelian->tgl_pembelian }}"
                           readonly>

                </div>

                <div class="col-md-3">

                    <label>Supplier</label>

                    <input type="text"
                           class="form-control"
                           value="{{ $pembelian->nama_supplier }}"
                           readonly>

                </div>

                <div class="col-md-3">

                    <label>Tanggal Retur</label>

                    <input type="date"
                           id="tanggal_retur"
                           class="form-control"
                           value="{{ date('Y-m-d') }}">

                </div>

            </div>

        </div>

    </div>

    <!-- DETAIL PRODUK -->
    <div class="card shadow">

        <div class="card-header">

            <h6 class="font-weight-bold text-primary mb-0">
                Pilih Produk Yang Akan Diretur
            </h6>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="thead-light">

                        <tr>
                            <th width="60">Pilih</th>
                            <th>Kode</th>
                            <th>Produk</th>
                            <th width="90">Qty Dibeli</th>
                            <th width="90">Sudah Retur</th>
                            <th width="90">Maks Retur</th>
                            <th width="120">Qty Retur</th>
                            <th width="120">Harga</th>
                            <th width="140">Subtotal</th>
                        </tr>

                    </thead>

                    <tbody id="tabelProdukRetur">

                        {{-- Diisi AJAX dari getPembelian() --}}

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- ALASAN RETUR -->
    <div class="card shadow mt-4">

        <div class="card-header">

            <h6 class="font-weight-bold text-primary mb-0">
                Keterangan Retur
            </h6>

        </div>

        <div class="card-body">

            <textarea
                id="keterangan"
                rows="4"
                class="form-control"
                placeholder="Contoh: barang rusak, kemasan bocor, salah kirim, kadaluarsa, dll"></textarea>

        </div>

    </div>

    <!-- TOTAL -->
    <div class="card border-primary shadow mt-4">

        <div class="card-body">

            <div class="row">

                <div class="col-md-6">

                    <strong>
                        Jumlah Item Diretur :
                    </strong>

                    <span id="jumlahItem">
                        0
                    </span>

                </div>

                <div class="col-md-6 text-right">

                    <h5 class="mb-0 text-danger">

                        Total Retur :

                        <span id="totalRetur">
                            Rp 0
                        </span>

                    </h5>

                </div>

            </div>

        </div>

    </div>

    <!-- BUTTON -->
    <div class="text-right mt-4 mb-5">

        <button
            id="btnSimpanRetur"
            class="btn btn-warning">

            <i class="fas fa-undo"></i>

            Ajukan Retur

        </button>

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

<!-- ========================= -->
<!-- ROUTE HELPER JS -->
<!-- ========================= -->
<script>
const BASE_URL = "{{ url('/admin/pembelian') }}";

const URL_DETAIL_PEMBELIAN = "{{ route('admin.pembelian.show', ['pembelian' => '__ID__']) }}";
const URL_EDIT_PEMBELIAN   = "{{ route('admin.pembelian.edit', ['pembelian' => '__ID__']) }}";
const URL_UPDATE_PEMBELIAN = "{{ route('admin.pembelian.update', ['pembelian' => '__ID__']) }}";

/* =========================
   RETUR (IMPORTANT FIX)
   ========================= */
const URL_RETURN_STORE = "{{ route('admin.retur.pembelian.store') }}";
</script>

<!-- ========================= -->
<!-- MAIN JS -->
<!-- ========================= -->
<script src="{{ asset('js/adminreturn.js') }}"></script>

</body>
</html>