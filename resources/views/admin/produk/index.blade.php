<!-- VIEW: admin/produk/index.blade.php -->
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">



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
           <li class="nav-item active">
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
                <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search"
                    onsubmit="return false;">
                    
                    <div class="input-group">
                        
                        <input type="text"
                            id="topbarSearch"
                            class="form-control bg-light border small"
                            placeholder="Cari produk / kode..."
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

    <!-- Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-box mr-2"></i>
            Data Produk
        </h1>
    </div>

    <!-- Sort -->
    <select id="sortProduk"
            class="form-control mb-3"
            style="width:200px;">
        <option value="1-asc">Nama A-Z</option>
        <option value="1-desc">Nama Z-A</option>
        <option value="6-desc">Harga Tertinggi</option>
    </select>

    <!-- Card -->
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list mr-2"></i>
                Daftar Produk
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover"
                       id="dataTable">

                    <thead class="thead-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Produk</th>
                            <th>Kode Produk</th>
                            <th>Supplier</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Harga Beli (Rp)</th>
                            <th>Harga Jual (Rp)</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($produk as $item)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->nama_produk }}</td>

                            <td>{{ $item->kode_produk }}</td>

                            <td>{{ $item->nama_supplier ?? '-' }}</td>

                            <td>{{ $item->nama_kategori ?? '-' }}</td>

                            <td>{{ $item->nama_satuan ?? '-' }}</td>

                            <td>
                                Rp {{ number_format($item->harga_beli,0,',','.') }}
                            </td>

                            <td>
                                Rp {{ number_format($item->harga_jual,0,',','.') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8"
                                class="text-center text-muted py-4">

                                <i class="fas fa-box-open mr-2"></i>
                                Belum ada data produk.

                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3 text-muted small">
                Total Produk : {{ $produk->count() }}
            </div>

        </div>

    </div>

</div>
<!-- End Page Content -->

<!-- ===================================================================================================================================================== -->

<!-- ================= FOOTER ================= -->
<footer class="sticky-footer bg-white">
    <div class="container my-auto">
        <div class="copyright text-center my-auto">
            <span>Copyright &copy; Chaerunnisa Salsabila 2026</span>
        </div>
    </div>
</footer>

</div>
<!-- End Content Wrapper -->
</div>
<!-- End Page Wrapper -->

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- ================= LOGOUT MODAL ================= -->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Keluar dari Aplikasi?</h5>
                <button class="close" type="button" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">
                Pilih "Logout" jika Anda yakin ingin mengakhiri sesi saat ini.
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <a class="btn btn-primary" href="/">Logout</a>
            </div>

        </div>
    </div>
</div>

<!-- ================= JS CORE ================= -->
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<!-- ================= SIDEBAR FIX ================= -->
<script>
$(function () {
    $('.collapse').collapse({ toggle: false });

    $('[data-toggle="collapse"]').on('click', function (e) {
        e.preventDefault();
        $($(this).data('target')).collapse('toggle');
    });
});
</script>

<!-- ================= SWEETALERT DELETE ================= -->
<script>
function hapusProduk(id) {
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: 'Data tidak bisa dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal',
        customClass: {
            confirmButton: 'btn btn-primary mx-2',
            cancelButton: 'btn btn-secondary mx-2'
        },
        buttonsStyling: false
    }).then((result) => {

        if (result.isConfirmed) {
            Swal.fire({
                title: 'Berhasil!',
                text: 'Data telah dihapus.',
                icon: 'success',
                confirmButtonText: 'OK',
                customClass: { confirmButton: 'btn btn-primary' },
                buttonsStyling: false
            }).then(() => {
                document.getElementById('formHapus-' + id).submit();
            });
        }

    });
}
</script>



<script>
$(document).ready(function () {

    // Hindari error Cannot reinitialise DataTable
    if ($.fn.DataTable.isDataTable('#dataTable')) {
        $('#dataTable').DataTable().destroy();
    }

    var table = $('#dataTable').DataTable({
        dom: 'lrtip',
        order: [[1, 'asc']],
        columnDefs: [
            { orderable: false, targets: [0] }
        ],
        language: {
            paginate: {
                previous: "Previous",
                next: "Next"
            }
        }
    });

    // Auto numbering
    table.on('order.dt search.dt', function () {
        table.column(0, {
            search: 'applied',
            order: 'applied'
        }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1;
        });
    }).draw();

    // Dropdown sort
    $('#sortProduk').on('change', function () {
        let val = $(this).val().split('-');
        table.order([
            parseInt(val[0]),
            val[1]
        ]).draw();
    });

    // Search dari topbar
    $('#topbarSearch').on('keyup', function () {
        table.search($(this).val()).draw();
    });

});
</script>

</body>
</html>