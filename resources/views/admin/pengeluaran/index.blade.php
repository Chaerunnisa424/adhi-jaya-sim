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
            <li class="nav-item ">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePembelian"
                    aria-expanded="true" aria-controls="collapsePembelian">
                    <i class="fas fa-shopping-basket"></i>
                    <span>Pembelian</span>
                </a>
                <div id="collapsePembelian" class="collapse" aria-labelledby="headingPembelian" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Kelola Pembelian:</h6>
                        <a class="collapse-item " href="{{ url('/admin/pembelian/create') }}">Catat Transaksi</a>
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
            <li class="nav-item active">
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


<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- PAGE HEADER -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
            Daftar Pengeluaran
        </h1>

        <a href="{{ route('admin.pengeluaran.create') }}"
           class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus mr-1"></i> Tambah Pengeluaran
        </a>
    </div>

    <!-- FILTER -->
    <div class="card shadow mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('admin.pengeluaran.index') }}">
                <div class="form-row align-items-end">

                    <!-- TANGGAL -->
                    <div class="form-group col-md-3">
                        <label>Tanggal</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                            </div>
                            <input type="date"
                                   name="tgl"
                                   class="form-control"
                                   value="{{ request('tgl') }}">
                        </div>
                    </div>

                    <!-- BUTTON -->
                    <div class="form-group col-md-2">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <!-- TABLE -->
    <div class="card shadow mb-4">

        <!-- HEADER TABLE -->
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                Data Pengeluaran
            </h6>

            <div class="form-inline">
                <label class="mr-2">Show</label>
                <select class="form-control form-control-sm mr-2">
                    <option>5</option>
                    <option>10</option>
                    <option>15</option>
                </select>
                <label>entries</label>
            </div>
        </div>

        <!-- BODY TABLE -->
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered align-middle">

                    <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>

                        {{-- CABANG HANYA SUPER ADMIN --}}
                        @if(auth()->user()->role === 'Super Admin')
                            <th>Cabang</th>
                        @endif

                        <th>Nominal</th>
                        <th class="text-left">Aksi</th>
                    </tr>
                </thead>      

                <tbody> 
                @forelse($pengeluaran as $index => $row)
                <tr>

                    <td>{{ $pengeluaran->firstItem() + $index }}</td>

                    <td>{{ $row->tgl_pengeluaran }}</td>

                    <td>
                        <span class="badge badge-secondary">
                            {{ $row->kategori }}
                        </span>
                    </td>

                    {{-- CABANG ONLY SUPER ADMIN --}}
                    @if(auth()->user()->role === 'Super Admin')
                        <td>
                            <span class="badge badge-info">
                                {{ $row->cabang->nama_cabang ?? '-' }}
                            </span>
                        </td>
                    @endif

                    <td class="font-weight-bold text-success">
                        Rp {{ number_format($row->nominal, 0, ',', '.') }}
                    </td>

                    <td class="text-left">

                         <button class="btn btn-sm btn-info p-1 btn-detail"
                            data-tgl="{{ $row->tgl_pengeluaran }}"
                            data-kategori="{{ $row->kategori }}"
                            data-keterangan="{{ $row->keterangan }}"
                            data-nominal="{{ $row->nominal }}"
                            data-user="{{ $row->user->nama_lengkap ?? '-' }}"
                            data-cabang="{{ $row->cabang->nama_cabang ?? '-' }}"
                            title="Detail">
                            <i class="fas fa-eye"></i>
                        </button>

                        {{-- <button class="btn btn-sm btn-warning p-1" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button> --}}

                        {{-- <form action="{{ route('superadmin.pengeluaran.destroy', $row->id_pengeluaran) }}"
                            method="POST"
                            class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger p-1"
                                    onclick="return confirm('Hapus data ini?')"
                                    title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form> --}}

                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        Tidak ada data pengeluaran
                    </td>
                </tr>
                @endforelse
                </tbody>

                </table>
            </div>

            <!-- PAGINATION -->
            <div class="d-flex justify-content-between mt-3">

                <div>
                    Showing {{ $pengeluaran->firstItem() ?? 0 }}
                    to {{ $pengeluaran->lastItem() ?? 0 }}
                    of {{ $pengeluaran->total() ?? 0 }} entries
                </div>

                {{ $pengeluaran->links('pagination::bootstrap-4') }}

            </div>

        </div>
    </div>

</div>
<!-- End Page Content -->



<!-- ========================= -->
<!-- MODAL DETAIL PENGELUARAN -->
<!-- ========================= -->
<div class="modal fade" id="modalDetailPengeluaran" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-info text-white">
                <h5 class="modal-title font-weight-bold">
                    Detail Pengeluaran
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <div class="mb-2">
                    <b>Tanggal:</b>
                    <div id="d_tgl"></div>
                </div>

                <div class="mb-2">
                    <b>Kategori:</b>
                    <div id="d_kategori"></div>
                </div>

                <div class="mb-2">
                    <b>Keterangan:</b>
                    <div id="d_keterangan"></div>
                </div>

                <div class="mb-2">
                    <b>Nominal:</b>
                    <div id="d_nominal" class="text-success font-weight-bold"></div>
                </div>

                <div class="mb-2">
                    <b>User:</b>
                    <div id="d_user"></div>
                </div>

                <div class="mb-2">
                    <b>Cabang:</b>
                    <div id="d_cabang"></div>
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

    <!-- Tambahan: pastikan jQuery & Bootstrap collapse aktif -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Aktifkan semua dropdown collapse jika belum
            $('.collapse').collapse({
                toggle: false
            });

            // Tambahan: pastikan klik sidebar bekerja
            $('[data-toggle="collapse"]').on('click', function (e) {
                e.preventDefault();
                var target = $(this).attr('data-target');
                $(target).collapse('toggle');
            });
        });
    </script>
   <script>
    $(document).ready(function(){
        $('.editBtn').click(function(){
            var id = $(this).data('id');
            var nama = $(this).data('nama');

            // Set value input modal
            $('#edit_nama_kategori').val(nama);

            // Set action form ke route update dengan ID kategori
            $('#editForm').attr('action', '/superadmin/kategoriproduk/update/' + id);

            // Tampilkan modal
            $('#editKategoriModal').modal('show');
        });
    });
    </script>


<script>
$(document).on("click", ".btn-detail", function () {

    $("#d_tgl").text($(this).data("tgl"));
    $("#d_kategori").text($(this).data("kategori"));
    $("#d_keterangan").text($(this).data("keterangan"));
    $("#d_user").text($(this).data("user"));
    $("#d_cabang").text($(this).data("cabang"));

    let nominal = $(this).data("nominal") || 0;
    $("#d_nominal").text("Rp " + Number(nominal).toLocaleString("id-ID"));

    $("#modalDetailPengeluaran").modal("show");
});
</script>



</body>
</html>
