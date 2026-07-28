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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                        <a class="collapse-item active" href="{{ route('admin.purchase-order.create') }}">Buat PO</a>
                        <a class="collapse-item" href="{{ route('admin.purchase-order.index') }}">Daftar PO</a>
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

                    <!-- Topbar Search -->
                    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search"
                          method="GET" action="{{ route('admin.purchase-order.index') }}">
                        <div class="input-group">
                            <input type="text"
                                name="cari"
                                class="form-control bg-light border small"
                                placeholder="Cari Kode PO..."
                                aria-label="Search">

                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>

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
                        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Buat Purchase Order</h1>
                        <a href="{{ route('admin.purchase-order.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.purchase-order.store') }}" method="POST" id="formPO">
                        @csrf

                        <div class="card shadow mb-4">
                            <div class="card-header dashboard-card-header">
                                <h6 class="font-weight-bold text-primary m-0">Informasi PO</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">

                                    <div class="col-md-6 form-group">
                                        <label>Supplier <span class="text-danger">*</span></label>
                                        <select name="id_supplier" id="id_supplier" class="form-control" required>
                                            <option value="">-- Pilih Supplier --</option>
                                            @foreach($suppliers as $supplier)
                                                <option value="{{ $supplier->id_supplier }}">
                                                    {{ $supplier->nama_supplier }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6 form-group">
                                        <label>Tanggal PO <span class="text-danger">*</span></label>
                                        <input type="date" name="tgl_po" class="form-control"
                                               value="{{ date('Y-m-d') }}" required>
                                    </div>

                                </div>

                                <div class="form-group">
                                    <label>Catatan (opsional)</label>
                                    <textarea name="catatan" class="form-control" rows="2"
                                              placeholder="Contoh: mohon dikirim sebelum akhir bulan"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow mb-4">
                            <div class="card-header dashboard-card-header d-flex justify-content-between align-items-center flex-wrap">
                                <h6 class="font-weight-bold text-primary m-0">Pilih Produk</h6>

                                <input type="text" id="cariProduk" class="form-control form-control-sm"
                                       style="width:250px; display:none;" placeholder="Cari nama/kode produk...">
                            </div>
                            <div class="card-body">

                                <div id="alertPilihSupplier" class="text-muted">
                                    Pilih supplier terlebih dahulu untuk menampilkan daftar produknya.
                                </div>

                                <div class="table-responsive" id="wrapperTabelProduk" style="display:none;">
                                    <table class="table table-bordered" id="tabelProduk">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="40">Pilih</th>
                                                <th>Kode</th>
                                                <th>Nama Produk</th>
                                                <th width="120">Jumlah</th>
                                                <th width="150">Harga Beli (Rp)</th>
                                                <th width="150">Subtotal (Rp)</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbodyProduk"></tbody>
                                    </table>
                                </div>

                                <div id="alertTidakDitemukan" class="text-muted text-center py-3" style="display:none;">
                                    Produk tidak ditemukan.
                                </div>

                                <h5 class="text-right mt-3">
                                    Total: <span id="totalPo">Rp 0</span>
                                </h5>

                            </div>
                        </div>

                        <div class="text-right mb-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane mr-1"></i> Kirim PO ke Supplier
                            </button>
                        </div>

                    </form>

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

    <a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

    <script>
    $(document).ready(function () {

        const urlProdukSupplier = "{{ url('admin/purchase-order/produk-supplier') }}/";

        // Ambil produk saat supplier dipilih
        $('#id_supplier').on('change', function () {
            const idSupplier = $(this).val();
            $('#tbodyProduk').empty();
            $('#cariProduk').val('').hide();
            $('#alertTidakDitemukan').hide();
            hitungTotal();

            if (!idSupplier) {
                $('#wrapperTabelProduk').hide();
                $('#alertPilihSupplier').text('Pilih supplier terlebih dahulu untuk menampilkan daftar produknya.').show();
                return;
            }

            $.get(urlProdukSupplier + idSupplier, function (produkList) {
                if (!produkList.length) {
                    $('#alertPilihSupplier')
                        .text('Supplier ini belum punya produk terdaftar.')
                        .show();
                    $('#wrapperTabelProduk').hide();
                    return;
                }

                $('#alertPilihSupplier').hide();
                $('#wrapperTabelProduk').show();
                $('#cariProduk').show();

                produkList.forEach(function (p, i) {
                    const row = `
                        <tr data-nama="${p.nama_produk.toLowerCase()}" data-kode="${p.kode_produk.toLowerCase()}">
                            <td class="text-center">
                                <input type="checkbox" class="chk-produk" data-index="${i}">
                            </td>
                            <td>${p.kode_produk}</td>
                            <td>
                                ${p.nama_produk}
                                <input type="hidden" name="produk[${i}][id_produk]" value="${p.id_produk}">
                            </td>
                            <td>
                                <input type="number" min="1" value="1" class="form-control form-control-sm input-jumlah"
                                       name="produk[${i}][jumlah]" data-index="${i}" disabled>
                            </td>
                            <td>
                                <input type="number" min="0" value="${p.harga_beli ?? 0}" class="form-control form-control-sm input-harga"
                                       name="produk[${i}][harga]" data-index="${i}" disabled>
                            </td>
                            <td class="text-right subtotal-${i}">Rp 0</td>
                        </tr>
                    `;
                    $('#tbodyProduk').append(row);
                });
            }).fail(function () {
                $('#alertPilihSupplier')
                    .text('Gagal mengambil data produk. Coba pilih ulang supplier.')
                    .show();
                $('#wrapperTabelProduk').hide();
            });
        });

        // Filter/cari produk di dalam tabel yang sedang tampil
        $('#cariProduk').on('input', function () {
            const kata = $(this).val().toLowerCase().trim();
            let adaHasil = false;

            $('#tbodyProduk tr').each(function () {
                const cocok = $(this).data('nama').includes(kata) || $(this).data('kode').includes(kata);
                $(this).toggle(cocok);
                if (cocok) adaHasil = true;
            });

            $('#alertTidakDitemukan').toggle(!adaHasil);
        });

        // Checkbox: aktifkan/nonaktifkan input jumlah & harga
        $(document).on('change', '.chk-produk', function () {
            const i = $(this).data('index');
            const checked = $(this).is(':checked');
            $(`input[name="produk[${i}][jumlah]"]`).prop('disabled', !checked);
            $(`input[name="produk[${i}][harga]"]`).prop('disabled', !checked);
            hitungSubtotal(i);
        });

        // Update subtotal & total saat jumlah/harga berubah
        $(document).on('input', '.input-jumlah, .input-harga', function () {
            const i = $(this).data('index');
            hitungSubtotal(i);
        });

        function hitungSubtotal(i) {
            const jumlah = parseFloat($(`input[name="produk[${i}][jumlah]"]`).val()) || 0;
            const harga = parseFloat($(`input[name="produk[${i}][harga]"]`).val()) || 0;
            const subtotal = jumlah * harga;
            $(`.subtotal-${i}`).text('Rp ' + subtotal.toLocaleString('id-ID'));
            hitungTotal();
        }

        function hitungTotal() {
            let total = 0;
            $('.chk-produk:checked').each(function () {
                const i = $(this).data('index');
                const jumlah = parseFloat($(`input[name="produk[${i}][jumlah]"]`).val()) || 0;
                const harga = parseFloat($(`input[name="produk[${i}][harga]"]`).val()) || 0;
                total += jumlah * harga;
            });
            $('#totalPo').text('Rp ' + total.toLocaleString('id-ID'));
        }

        // Validasi sebelum submit: hapus baris produk yang TIDAK dicentang
        // supaya tidak ikut terkirim ke server, dan pastikan minimal 1 dicentang
        $('#formPO').on('submit', function (e) {
            const jumlahDicentang = $('.chk-produk:checked').length;

            if (jumlahDicentang === 0) {
                e.preventDefault();
                Swal.fire('Belum ada produk dipilih', 'Centang minimal 1 produk untuk dipesan.', 'warning');
                return;
            }

            $('.chk-produk:not(:checked)').each(function () {
                $(this).closest('tr').find('input').remove();
            });
        });

    });
    </script>

</body>
</html>