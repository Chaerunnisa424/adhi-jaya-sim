@extends('layouts.superadmin')

@section('title', 'Daftar Transaksi Pembelian - Superadmin')

@push('styles')
    <!-- DataTables CSS (khusus halaman ini) -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
@endpush

@section('topbar-search')
    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search"
        onsubmit="return false;">
        <div class="input-group">
            <input type="text"
                id="topbarSearch"
                class="form-control bg-light border small"
                placeholder="Cari Transaksi..."
                aria-label="Search">

            <div class="input-group-append">
                <button class="btn btn-primary" type="button">
                    <i class="fas fa-search fa-sm"></i>
                </button>
            </div>
        </div>
    </form>
@endsection

@section('content')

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
            <form method="GET" action="{{ route('superadmin.pembelian.index') }}">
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
                        <a href="{{ route('superadmin.pembelian.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-redo mr-1"></i> Reset
                        </a>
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
                      action="{{ route('superadmin.pembelian.index') }}">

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

                <table class="table table-bordered table-hover align-middle text-left"
                       width="100%"
                       cellspacing="0">

                    <thead class="thead-light">

                        <tr>
                            <th style="width:4%">No</th>
                            <th style="width:14%">Kode Transaksi</th>
                            <th style="width:11%">Tanggal</th>
                            <th style="width:16%">Supplier</th>

                            @if(auth()->user()->role === 'Super Admin')
                                <th style="width:13%">Cabang</th>
                            @endif

                            <th style="width:8%" class="text-center">Item</th>
                            <th style="width:15%" class="text-right">Total Bayar (Rp)</th>
                            <th style="width:14%">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($pembelian as $index => $row)

                        <tr>

                            <td class="text-center text-muted">
                                {{ $pembelian->firstItem() + $index }}
                            </td>

                            <td class="text-nowrap">
                                <span class="font-weight-bold text-primary">
                                    {{ $row->kode_transaksi }}
                                </span>
                            </td>

                            <td class="text-nowrap">
                                {{ \Carbon\Carbon::parse($row->tgl_pembelian)->format('d M Y') }}
                            </td>

                            <td>
                                {{ $row->supplier->nama_supplier ?? '-' }}
                            </td>

                            @if(auth()->user()->role === 'Super Admin')
                            <td>
                                <span class="badge badge-info font-weight-normal">
                                    {{ $row->cabang->nama_cabang ?? '-' }}
                                </span>
                            </td>
                            @endif

                            <td class="text-center">
                                {{ $row->detail->count() }}
                            </td>

                            <td class="text-right text-nowrap">
                                <span class="font-weight-bold text-success">
                                    Rp {{ number_format($row->total_bayar, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>

                                <div class="d-flex flex-wrap" style="gap:4px;">

                                    <button type="button"
                                            class="btn btn-sm p-1 btn-detail"
                                            data-id="{{ $row->id_pembelian }}"
                                            style="background-color:#558049;color:#fff;border:none;"
                                            data-toggle="tooltip" data-placement="top"
                                            title="Lihat Detail Pembelian">

                                        <i class="fas fa-eye"></i>

                                    </button>

                                    <a href="{{ route('superadmin.retur.pembelian.create', $row->id_pembelian) }}"
                                       class="btn btn-sm p-1"
                                       style="background-color:#c0392b;color:#fff;border:none;"
                                       data-toggle="tooltip" data-placement="top"
                                       title="Ajukan Retur ke Supplier">

                                        <i class="fas fa-undo"></i>

                                    </a>

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="{{ auth()->user()->role === 'Super Admin' ? 8 : 7 }}"
                                class="text-center text-muted py-5">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Tidak ada data ditemukan

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">

                <div class="small text-gray-600">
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

                    <!-- INFO PEMBELIAN -->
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

                    <!-- DETAIL PRODUK -->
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

                    <!-- RIWAYAT RETUR -->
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
                                            <th style="min-width:150px;">Tindak Lanjut</th>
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

                    <!-- LEGEND STATUS -->
                    <div class="card mt-3 border-0 bg-light">

                        <div class="card-body py-3">

                            <div class="d-flex align-items-center">

                                <strong class="mr-2">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Keterangan Status Retur
                                </strong>

                                <button type="button"
                                        class="btn btn-sm p-0 ml-1 border-0 bg-transparent shadow-none"
                                        data-toggle="collapse"
                                        data-target="#legendStatusRetur"
                                        aria-expanded="false"
                                        aria-controls="legendStatusRetur">

                                    <i class="fas fa-chevron-down"></i>

                                </button>

                            </div>

                            <div class="collapse mt-3" id="legendStatusRetur">

                                <div class="mb-2">
                                    <span class="badge badge-warning mr-2">Menunggu</span>
                                    Menunggu konfirmasi supplier
                                </div>

                                <div class="mb-2">
                                    <span class="badge badge-primary mr-2">Disetujui</span>
                                    Supplier sudah setuju, menunggu barang pengganti dikirim ke cabang
                                </div>

                                <div class="mb-2">
                                    <span class="badge badge-success mr-2">Diganti</span>
                                    Barang pengganti sudah diterima, stok sudah masuk kembali
                                </div>

                                <div>
                                    <span class="badge badge-danger mr-2">Ditolak</span>
                                    Retur tidak disetujui supplier / dibatalkan, stok dikembalikan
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

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- DataTables JS (khusus halaman ini) -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <!-- ROUTE HELPER JS -->
    <script>
        const BASE_URL = "{{ url('/superadmin/pembelian') }}";

        const URL_DETAIL_PEMBELIAN = "{{ route('superadmin.pembelian.show', ['pembelian' => '__ID__']) }}";
        const URL_EDIT_PEMBELIAN   = "{{ route('superadmin.pembelian.edit', ['pembelian' => '__ID__']) }}";
        const URL_UPDATE_PEMBELIAN = "{{ route('superadmin.pembelian.update', ['pembelian' => '__ID__']) }}";

        /* RETUR (IMPORTANT FIX) */
        const URL_RETURN_STORE = "{{ route('superadmin.retur.pembelian.store') }}";
        const URL_RETUR_STATUS = "{{ route('superadmin.pembelian.retur.status', ['id' => '__ID__']) }}";
    </script>

    <!-- MAIN JS -->
    <script src="{{ asset('js/superadmin/pembelian.js') }}"></script>

    <script>
        $(function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@endpush