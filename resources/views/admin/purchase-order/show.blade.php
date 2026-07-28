<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ Auth::user()->cabang->nama_cabang ?? '' }}</title>

    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body id="page-top">
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/admin/dashboard') }}">
                <div class="sidebar-brand-text mx-3">{{ Auth::user()->cabang->nama_cabang ?? 'Adhi Jaya Tani' }}</div>
            </a>
            <hr class="sidebar-divider my-0">

            <li class="nav-item">
               <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span></a>
            </li>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">MASTER DATA</div>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.produk.index') }}">
                    <i class="fas fa-box-open"></i><span>Data Produk</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.stok') }}">
                    <i class="fas fa-box-open"></i><span>Data Stok</span></a>
            </li>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">TRANSAKSI</div>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePembelian">
                    <i class="fas fa-shopping-basket"></i><span>Pembelian</span></a>
                <div id="collapsePembelian" class="collapse" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Kelola Pembelian:</h6>
                        <a class="collapse-item" href="{{ url('/admin/pembelian/create') }}">Catat Transaksi</a>
                        <a class="collapse-item" href="{{ url('/admin/pembelian') }}">Daftar Transaksi</a>
                    </div>
                </div>
            </li>

            <li class="nav-item active">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePO">
                    <i class="fas fa-file-invoice"></i><span>Purchase Order</span></a>
                <div id="collapsePO" class="collapse show" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Kelola PO:</h6>
                        <a class="collapse-item" href="{{ route('admin.purchase-order.create') }}">Buat PO</a>
                        <a class="collapse-item active" href="{{ route('admin.purchase-order.index') }}">Daftar PO</a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePenjualan">
                    <i class="fas fa-cash-register"></i><span>Penjualan</span></a>
                <div id="collapsePenjualan" class="collapse" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Kelola Penjualan:</h6>
                        <a class="collapse-item" href="{{ url('/admin/penjualan/create') }}">Catat Transaksi</a>
                        <a class="collapse-item" href="{{ url('/admin/penjualan') }}">Daftar Transaksi</a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ url('/admin/pengeluaran') }}">
                    <i class="fas fa-money-bill-wave"></i><span>Pengeluaran</span></a>
            </li>
        </ul>
        <!-- End of Sidebar -->

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Admin</span>
                                <img class="img-profile rounded-circle" src="{{ asset('img/undraw_profile.svg') }}">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">
                                <a class="dropdown-item" href="{{ route('admin.profile.index') }}">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>Profile</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>Logout</a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->

                <div class="container-fluid">

                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Detail Purchase Order</h1>
                        <a href="{{ route('admin.purchase-order.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-left-primary shadow-sm mb-3">
                                <div class="card-header py-2">
                                    <strong><i class="fas fa-receipt mr-1"></i> Informasi PO</strong>
                                </div>
                                <div class="card-body py-3">
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr>
                                            <th width="150">Kode PO</th>
                                            <td>{{ $po->kode_po }}</td>
                                        </tr>
                                        <tr>
                                            <th>Tanggal PO</th>
                                            <td>{{ \Carbon\Carbon::parse($po->tgl_po)->format('d M Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Status</th>
                                            <td>
                                                @if($po->status == 'Menunggu Konfirmasi')
                                                    <span class="badge badge-warning">Menunggu Konfirmasi</span>
                                                @elseif($po->status == 'Diterima')
                                                    <span class="badge badge-success">Diterima</span>
                                                @else
                                                    <span class="badge badge-danger">Ditolak</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Catatan</th>
                                            <td>{{ $po->catatan ?? '-' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card border-left-success shadow-sm mb-3">
                                <div class="card-header py-2">
                                    <strong><i class="fas fa-truck-loading mr-1"></i> Informasi Supplier</strong>
                                </div>
                                <div class="card-body py-3">
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr>
                                            <th width="150">Supplier</th>
                                            <td>{{ $po->nama_supplier }}</td>
                                        </tr>
                                        <tr>
                                            <th>Total PO</th>
                                            <td>Rp {{ number_format($po->total_po, 0, ',', '.') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <strong><i class="fas fa-boxes mr-1"></i> Detail Produk</strong>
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
                                    <tbody>
                                        @forelse($detail as $item)
                                        <tr>
                                            <td>{{ $item->kode_produk }}</td>
                                            <td>{{ $item->nama_produk }}</td>
                                            <td>{{ $item->jumlah }}</td>
                                            <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">Tidak ada data</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>

                <footer class="sticky-footer bg-white">
                    <div class="container my-auto">
                        <div class="copyright text-center my-auto">
                            <span>Copyright &copy; Chaerunnisa Salsabila 2026</span>
                        </div>
                    </div>
                </footer>
            </div>
        </div>

        <div class="modal fade" id="logoutModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Keluar dari Aplikasi?</h5>
                        <button class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">Pilih "Logout" jika ingin keluar dari sesi ini.</div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <a class="btn btn-primary" href="/">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>