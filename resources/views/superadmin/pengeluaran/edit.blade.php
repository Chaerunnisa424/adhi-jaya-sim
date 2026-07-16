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
                        <a class="collapse-item" href="{{ url('/superadmin/pembelian/create') }}">Catat Transaksi</a>
                        <a class="collapse-item" href="{{ url('/superadmin/pembelian') }}">Daftar Transaksi</a>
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
                        <a class="collapse-item" href="{{ url('/superadmin/penjualan/create') }}">Catat Transaksi</a>
                        <a class="collapse-item" href="{{ url('/superadmin/penjualan') }}">Daftar Transaksi</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Pengeluaran -->
            <li class="nav-item active">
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


            <!-- ================================================================================= -->
            <!-- Begin Page Content -->
            <div class="container-fluid">

                <!-- PAGE HEADER -->
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
                        Edit Pengeluaran
                    </h1>

                    <a href="{{ route('superadmin.pengeluaran.index') }}"
                       class="btn btn-secondary btn-sm shadow-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                </div>

                <!-- FORM CARD -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Form Edit Pengeluaran
                        </h6>
                    </div>

                    <div class="card-body">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route(auth()->user()->role === 'Super Admin' ? 'superadmin.pengeluaran.update' : 'admin.pengeluaran.update', $pengeluaran->id_pengeluaran) }}"
                              method="POST">

                            @csrf
                            @method('PUT')

                            <div class="row">

                                <!-- TANGGAL -->
                                <div class="form-group col-md-6">
                                    <label>Tanggal</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fas fa-calendar-alt"></i>
                                            </span>
                                        </div>
                                        <input type="date"
                                               name="tgl_pengeluaran"
                                               class="form-control"
                                               value="{{ old('tgl_pengeluaran', $pengeluaran->tgl_pengeluaran) }}"
                                               required>
                                    </div>
                                </div>

                                <!-- KATEGORI -->
                                <div class="form-group col-md-6">
                                    <label>Kategori</label>
                                    <select name="kategori" class="form-control" required>
                                        <option value="operasional" {{ old('kategori', $pengeluaran->kategori) == 'operasional' ? 'selected' : '' }}>Operasional</option>
                                        <option value="gaji" {{ old('kategori', $pengeluaran->kategori) == 'gaji' ? 'selected' : '' }}>Gaji</option>
                                        <option value="listrik" {{ old('kategori', $pengeluaran->kategori) == 'listrik' ? 'selected' : '' }}>Listrik / Internet</option>
                                        <option value="pembelian" {{ old('kategori', $pengeluaran->kategori) == 'pembelian' ? 'selected' : '' }}>Pembelian Barang</option>
                                        <option value="atk" {{ old('kategori', $pengeluaran->kategori) == 'atk' ? 'selected' : '' }}>ATK</option>
                                        <option value="uang_makan" {{ old('kategori', $pengeluaran->kategori) == 'uang_makan' ? 'selected' : '' }}>Uang Makan</option>
                                        <option value="transport" {{ old('kategori', $pengeluaran->kategori) == 'transport' ? 'selected' : '' }}>Transport</option>
                                        <option value="lainnya" {{ old('kategori', $pengeluaran->kategori) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                </div>

                            </div>

                            <div class="row">

                                <!-- NOMINAL -->
                                <div class="form-group col-md-6">
                                    <label>Nominal</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rp</span>
                                        </div>
                                        <input type="number"
                                               name="nominal"
                                               class="form-control"
                                               value="{{ old('nominal', $pengeluaran->nominal) }}"
                                               required>
                                    </div>
                                </div>

                                @if(auth()->user()->role === 'Super Admin')
                                <!-- CABANG (INFO SAJA, TIDAK DIUBAH) -->
                                <div class="form-group col-md-6">
                                    <label>Cabang</label>
                                    <input type="text"
                                           class="form-control"
                                           value="{{ $pengeluaran->cabang->nama_cabang ?? '-' }}"
                                           disabled>
                                </div>
                                @endif

                            </div>

                            <!-- KETERANGAN -->
                            <div class="form-group">
                                <label>Keterangan</label>
                                <textarea name="keterangan"
                                          class="form-control"
                                          rows="4"
                                          required>{{ old('keterangan', $pengeluaran->keterangan) }}</textarea>
                            </div>

                            <hr>

                            <!-- BUTTON -->
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-1"></i> Update
                            </button>

                            <a href="{{ route(auth()->user()->role === 'Super Admin' ? 'superadmin.pengeluaran.index' : 'admin.pengeluaran.index') }}"
                               class="btn btn-secondary">
                                <i class="fas fa-times mr-1"></i> Batal
                            </a>

                        </form>

                    </div>
                </div>

            </div>
            <!-- End Page Content -->


            <!-- ================================================================================= -->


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

    <!-- Page level plugins -->
    <script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>

    <!-- Page level custom scripts -->
    <script src="{{ asset('js/demo/chart-area-demo.js') }}"></script>
    <script src="{{ asset('js/demo/chart-pie-demo.js') }}"></script>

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