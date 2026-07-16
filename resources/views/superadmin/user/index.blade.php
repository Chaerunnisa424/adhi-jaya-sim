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

            <!-- Nav Item - Das bhboard -->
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
            <li class="nav-item active">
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
                <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search"
                    onsubmit="return false;">
                    <div class="input-group">

                        <input type="text"
                            id="topbarSearch"
                            class="form-control bg-light border small"
                            placeholder="Cari user..."
                            aria-label="Search">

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

   <!-- Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">

    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
        <i class="fas fa-users mr-2 text-primary"></i>
        Data User
    </h1>

    <button class="btn btn-primary btn-sm shadow-sm" data-toggle="modal" data-target="#tambahUserModal">
        <i class="fas fa-plus mr-1"></i> Tambah User
    </button>

</div>

<!-- Card -->
<div class="card shadow mb-4">

    <div class="card-header py-3 d-flex align-items-center">

        <i class="fas fa-list-ul text-primary mr-2"></i>

        <h6 class="m-0 font-weight-bold text-primary">
            Daftar User
        </h6>

    </div>
    

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered" id="dataTable">
                    <thead>
                       <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Cabang</th>
                            <th>Status</th>
                            <th width="18%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($data as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $item->nama_lengkap }}</td>
                            <td>{{ $item->username }}</td>
                            <td>{{ $item->email ?? '-' }}</td>
                            <td>{{ $item->role }}</td>

                            <td>
                                {{ $item->role == 'Admin'
                                    ? optional($item->cabang)->nama_cabang
                                    : '-' }}
                            </td>
                            <td>
                                @if($item->status == 'Aktif')
                                    <span class="badge badge-success">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge badge-danger">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

<td>

    <!-- Edit -->
    <a href="javascript:void(0)"
       class="btn btn-warning btn-sm text-white"
       data-toggle="modal"
       data-target="#editUser{{ $item->id_user }}"
       title="Edit Data User">
        <i class="fas fa-edit"></i>
    </a>

    <!-- NONAKTIF DAN AKTIF Password -->
    @if($item->status == 'Aktif')
    <form action="{{ route('superadmin.user.status', $item->id_user) }}"
          method="POST"
          style="display:inline;">
        @csrf
        @method('PUT')

        <button type="submit"
                class="btn btn-danger btn-sm"
                title="Nonaktifkan User"
                onclick="return confirm('Yakin ingin menonaktifkan user ini?')">
            <i class="fas fa-user-slash"></i>
        </button>
    </form>
@else
    <form action="{{ route('superadmin.user.status', $item->id_user) }}"
          method="POST"
          style="display:inline;">
        @csrf
        @method('PUT')

        <button type="submit"
                class="btn btn-success btn-sm"
                title="Aktifkan User"
                onclick="return confirm('Yakin ingin mengaktifkan user ini?')">
            <i class="fas fa-user-check"></i>
        </button>
    </form>
@endif


    <!-- Delete -->
    <form id="hapus-{{ $item->id_user }}"
          action="{{ route('superadmin.user.destroy', $item->id_user) }}"
          method="POST"
          class="d-none">
        @csrf
        @method('DELETE')
    </form>

</td>


                                <form id="hapus-{{ $item->id_user }}"
                                      action="{{ route('superadmin.user.destroy', $item->id_user) }}"
                                      method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>

                            </td>
                        </tr>




                        <!-- ================= EDIT MODAL ================= -->
                        <div class="modal fade" id="editUser{{ $item->id_user }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('superadmin.user.update', $item->id_user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <!-- Nama Lengkap -->
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-user"></i>
                                </span>
                            </div>
                            <input type="text"
                                   class="form-control"
                                   name="nama_lengkap"
                                   value="{{ $item->nama_lengkap }}"
                                   required>
                        </div>
                    </div>

                    <!-- Username -->
                    <div class="form-group">
                        <label>Username</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-user-circle"></i>
                                </span>
                            </div>
                            <input type="text"
                                   class="form-control"
                                   name="username"
                                   value="{{ $item->username }}"
                                   required>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label>Email</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                            </div>
                            <input type="email"
                                   class="form-control"
                                   name="email"
                                   value="{{ $item->email }}"
                                   placeholder="Masukkan email">
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label>Password (Opsional)</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                            </div>
                            <input type="password"
                                   class="form-control"
                                   name="password"
                                   placeholder="Kosongkan jika tidak diubah">
                        </div>
                    </div>

                    {{-- <!-- Role -->
                    <div class="form-group">
                        <label>Role</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-user-shield"></i>
                                </span>
                            </div>
                            <input type="text"
                                   class="form-control"
                                   value="Admin"
                                   readonly>
                            <input type="hidden" name="role" value="Admin">
                        </div>
                    </div> --}}

                    <!-- Cabang -->
                    <div class="form-group">
                        <label>Cabang</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-building"></i>
                                </span>
                            </div>
                            <select class="form-control"
                                    name="id_cabang"
                                    required>
                                <option value="">-- Pilih Cabang --</option>
                                @foreach($cabang as $c)
                                    <option value="{{ $c->id_cabang }}"
                                        {{ $item->id_cabang == $c->id_cabang ? 'selected' : '' }}>
                                        {{ $c->nama_cabang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary ml-auto">
                        <i class="fas fa-save mr-2"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>


                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    <!-- ================= TAMBAH USER ================= -->
<div class="modal fade" id="tambahUserModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('superadmin.user.store') }}" method="POST">
            @csrf

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah User</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <!-- Nama Lengkap -->
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-user"></i>
                                </span>
                            </div>
                            <input type="text"
                                   class="form-control"
                                   name="nama_lengkap"
                                   placeholder="Masukkan nama lengkap"
                                   required>
                        </div>
                    </div>

                    <!-- Username -->
                    <div class="form-group">
                        <label>Username</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-user-circle"></i>
                                </span>
                            </div>
                            <input type="text"
                                   class="form-control"
                                   name="username"
                                   placeholder="Masukkan username"
                                   required>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label>Email</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                            </div>
                            <input type="email"
                                   class="form-control"
                                   name="email"
                                   placeholder="Masukkan email">
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label>Password</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                            </div>
                            <input type="password"
                                   class="form-control"
                                   name="password"
                                   placeholder="Masukkan password"
                                   required>
                        </div>
                    </div>

                    {{-- <!-- Role -->
                    <div class="form-group">
                        <label>Role</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-user-shield"></i>
                                </span>
                            </div>
                            <input type="text"
                                   class="form-control"
                                   value="Admin"
                                   readonly>
                            <input type="hidden" name="role" value="Admin">
                        </div>
                    </div> --}}

                    <!-- Cabang -->
                    <div class="form-group">
                        <label>Cabang</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-building"></i>
                                </span>
                            </div>
                            <select class="form-control"
                                    name="id_cabang"
                                    required>
                                <option value="">-- Pilih Cabang --</option>
                                @foreach($cabang as $c)
                                    <option value="{{ $c->id_cabang }}">
                                        {{ $c->nama_cabang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary ml-auto">
                        <i class="fas fa-save mr-2"></i>
                        Simpan
                    </button>
                </div>

            </div>
        </form>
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

<!-- Scroll to Top -->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- ========================= LOGOUT MODAL ========================= -->
<div class="modal fade" id="logoutModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Keluar dari Aplikasi?</h5>
                <button class="close" data-dismiss="modal">×</button>
            </div>

            <div class="modal-body">
                Pilih "Logout" jika ingin mengakhiri sesi.
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <a class="btn btn-primary" href="/">Logout</a>
            </div>

        </div>
    </div>
</div>

<!-- ========================= CORE JS ========================= -->
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>

<!-- Template -->
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

<!-- Chart (opsional) -->
<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('js/demo/chart-area-demo.js') }}"></script>
<script src="{{ asset('js/demo/chart-pie-demo.js') }}"></script>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- ========================= GLOBAL SCRIPT ========================= -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    // =====================
    // SIDEBAR COLLAPSE
    // =====================
    $('.collapse').collapse({ toggle: false });

    $('[data-toggle="collapse"]').on('click', function (e) {
        e.preventDefault();
        let target = $(this).data('target');
        $(target).collapse('toggle');
    });

    // =====================
    // TOGGLE CABANG
    // =====================
    function toggleCabang(roleSelect, cabangField) {
        if (!roleSelect || !cabangField) return;

        let select = cabangField.querySelector('select');

        if (roleSelect.value === 'Super Admin') {
            cabangField.style.display = 'none';

            if(select){
                select.value = '';
                select.disabled = true;
            }

        } else {
            cabangField.style.display = 'block';

            if(select){
                select.disabled = false;
            }
        }
    }

    // =====================
    // TAMBAH USER
    // =====================
    let roleTambah = document.querySelector('#tambahUserModal select[name="role"]');
    let cabangTambah = document.getElementById('cabangField');

    if(roleTambah && cabangTambah){
        toggleCabang(roleTambah, cabangTambah);

        roleTambah.addEventListener('change', function() {
            toggleCabang(this, cabangTambah);
        });
    }

    // =====================
    // EDIT USER
    // =====================
    document.querySelectorAll('.modal').forEach(function(modal){
        let role = modal.querySelector('select[name="role"]');
        let cabang = modal.querySelector('.cabangEditField');

        if(role && cabang){
            toggleCabang(role, cabang);

            role.addEventListener('change', function(){
                toggleCabang(this, cabang);
            });
        }
    });

});
</script>



<script>
$(document).ready(function () {

    $('#topbarSearch').on('keyup', function () {

        var value = $(this).val().toLowerCase();

        $('#dataTable tbody tr').each(function () {

            var namaLengkap = $(this).find('td:eq(1)').text().toLowerCase();
            var username    = $(this).find('td:eq(2)').text().toLowerCase();
            var email       = $(this).find('td:eq(3)').text().toLowerCase();

            if (
                namaLengkap.indexOf(value) > -1 ||
                username.indexOf(value) > -1 ||
                email.indexOf(value) > -1
            ) {
                $(this).show();
            } else {
                $(this).hide();
            }

        });

    });

});
</script>



<!-- ========================= DELETE USER ========================= -->
<script>
function hapusUser(id) {
    Swal.fire({
        title: 'Hapus User?',
        text: 'Data tidak bisa dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'OK',
        cancelButtonText: 'Batal',
        buttonsStyling: false,
        customClass: {
            confirmButton: 'btn btn-primary mx-2',
            cancelButton: 'btn btn-secondary mx-2'
        }
    }).then((result) => {

        if (result.isConfirmed) {
            document.getElementById('hapus-' + id).submit();
        }
    });
}
</script>

</body>
</html>