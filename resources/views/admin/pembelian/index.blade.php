@extends('layouts.admin')

@section('title', 'Adhi Jaya Tani - Daftar Transaksi Pembelian')

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Daftar Transaksi Pembelian</h1>
</div>

<!-- FILTER HEADER -->
<div class="card shadow mb-4 card-header-transaksi">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.pembelian.index') }}">
            <div class="form-row align-items-end">

                <div class="form-group col-auto mr-3">
                    <label>Supplier</label>
                    <select class="form-control" name="supplier" style="width:220px;">
                        <option value="">Semua Supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id_supplier }}"
                                {{ request('supplier') == $supplier->id_supplier ? 'selected' : '' }}>
                                {{ $supplier->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @if(auth()->user()->role === 'Super Admin')
                <div class="form-group col-auto mr-3">
                    <label>Cabang</label>
                    <select class="form-control" name="cabang" style="width:220px;">
                        <option value="">Semua Cabang</option>
                        @foreach($cabang as $c)
                            <option value="{{ $c->id_cabang }}"
                                {{ request('cabang') == $c->id_cabang ? 'selected' : '' }}>
                                {{ $c->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="form-group col-auto mr-3">
                    <label>Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" style="width:180px;"
                        value="{{ request('tanggal') }}">
                </div>

                <div class="form-group col-auto">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter mr-1"></i> Filter
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<!-- TABEL TRANSAKSI -->
<div class="card shadow mb-4">

    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Pembelian</h6>

        <div class="form-inline">
            <label class="mr-2">Show</label>
            <form method="GET" action="{{ route('admin.pembelian.index') }}">
                <select name="limit" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                    <option value="5" {{ request('limit') == 5 ? 'selected' : '' }}>5</option>
                    <option value="10" {{ request('limit') == 10 ? 'selected' : '' }}>10</option>
                    <option value="15" {{ request('limit') == 15 ? 'selected' : '' }}>15</option>
                </select>
            </form>
            <label>entries</label>
        </div>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered text-left" width="100%" cellspacing="0">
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
                        <td>{{ $pembelian->firstItem() + $index }}</td>
                        <td><span class="font-weight-bold text-primary">{{ $row->kode_transaksi }}</span></td>
                        <td>{{ $row->tgl_pembelian }}</td>
                        <td><span class="badge badge-secondary">{{ $row->supplier->nama_supplier ?? '-' }}</span></td>
                        @if(auth()->user()->role === 'Super Admin')
                        <td><span class="badge badge-info">{{ $row->cabang->nama_cabang ?? '-' }}</span></td>
                        @endif
                        <td>{{ $row->detail->count() }}</td>
                        <td><span class="font-weight-bold text-success">Rp {{ number_format($row->total_bayar, 0, ',', '.') }}</span></td>
                        <td class="text-left">
                            <button type="button" class="btn btn-sm p-1 btn-detail"
                                data-id="{{ $row->id_pembelian }}"
                                style="background-color:#558049;color:#fff;border:none;" title="Detail">
                                <i class="fas fa-eye"></i>
                            </button>
                            <a href="{{ route('admin.retur.pembelian.create', $row->id_pembelian) }}"
                               class="btn btn-info btn-sm p-1" title="Retur">
                                <i class="fas fa-undo"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'Super Admin' ? 7 : 6 }}" class="text-center text-danger">
                            Tidak ada data ditemukan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                Showing {{ $pembelian->firstItem() ?? 0 }} to {{ $pembelian->lastItem() ?? 0 }}
                of {{ $pembelian->total() ?? 0 }} entries
            </div>
            <nav>{{ $pembelian->appends(request()->query())->links('pagination::bootstrap-4') }}</nav>
        </div>

    </div>
</div>

<!-- MODAL DETAIL PEMBELIAN -->
<div class="modal fade" id="modalDetailPembelian" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-file-invoice mr-2"></i>Detail Pembelian
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <div class="row">
                    <div class="col-md-6">
                        <div class="card border-left-primary shadow-sm mb-3">
                            <div class="card-header py-2"><strong><i class="fas fa-receipt mr-1"></i>Informasi Transaksi</strong></div>
                            <div class="card-body py-3">
                                <table class="table table-sm table-borderless mb-0">
                                    <tr><th width="150">Kode Transaksi</th><td id="d_kode_pembelian"></td></tr>
                                    <tr><th>Tanggal Pembelian</th><td id="d_tanggal_pembelian"></td></tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-left-success shadow-sm mb-3">
                            <div class="card-header py-2"><strong><i class="fas fa-truck-loading mr-1"></i>Informasi Supplier</strong></div>
                            <div class="card-body py-3">
                                <table class="table table-sm table-borderless mb-0">
                                    <tr><th width="150">Supplier</th><td id="d_supplier"></td></tr>
                                    <tr><th>Total Pembelian</th><td>Rp <span id="d_total_pembelian">0</span></td></tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light"><strong><i class="fas fa-boxes mr-1"></i>Detail Produk Pembelian</strong></div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead class="thead-light">
                                    <tr><th>Kode</th><th>Nama Produk</th><th width="100">Qty</th><th width="150">Harga</th><th width="150">Subtotal</th></tr>
                                </thead>
                                <tbody id="tabelDetailPembelian">
                                    <tr><td colspan="5" class="text-center text-muted">Tidak ada data</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <strong><i class="fas fa-undo-alt mr-1"></i>Riwayat Retur Supplier</strong>
                        <span class="badge badge-secondary">Histori Retur</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead class="thead-light">
                                    <tr><th width="90">ID Retur</th><th width="120">Tanggal</th><th width="150">Total Retur</th><th width="120">Status</th><th>Keterangan</th><th width="200">Tindak Lanjut</th></tr>
                                </thead>
                                <tbody id="tabelReturPembelian">
                                    <tr><td colspan="6" class="text-center text-muted">Belum ada retur</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card mt-3 border-0 bg-light">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center">
                            <strong class="mr-2"><i class="fas fa-info-circle mr-1"></i>Keterangan Status Retur</strong>
                            <button type="button" class="btn btn-sm p-0 ml-1 border-0 bg-transparent shadow-none"
                                data-toggle="collapse" data-target="#legendStatusRetur" aria-expanded="false" aria-controls="legendStatusRetur">
                                <i class="fas fa-chevron-down"></i>
                            </button>
                        </div>
                        <div class="collapse mt-3" id="legendStatusRetur">
                            <div class="mb-2"><span class="badge badge-warning mr-2">Menunggu</span>Menunggu konfirmasi supplier</div>
                            <div class="mb-2"><span class="badge badge-success mr-2">Diganti</span>Barang pengganti sudah diterima</div>
                            <div><span class="badge badge-danger mr-2">Ditolak</span>Retur tidak disetujui supplier</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT PEMBELIAN -->
<div class="modal fade" id="modalEditPembelian" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Edit Pembelian</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit_id_pembelian">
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
                        <select id="edit_supplier_id" class="form-control"></select>
                    </div>
                </div>
                <hr>
                <div class="table-responsive">
                    <table class="table table-bordered" id="tabelEditPembelian">
                        <thead class="thead-light">
                            <tr><th>Kode</th><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th><th>Aksi</th></tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <h5 class="text-right">Total: <span id="editTotalPembelian">Rp 0</span></h5>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button class="btn btn-primary" id="btnUpdatePembelian"><i class="fas fa-save"></i> Update</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
const URL_DETAIL_PEMBELIAN = "{{ route('admin.pembelian.show', ['pembelian' => '__ID__']) }}";
const URL_EDIT_PEMBELIAN   = "{{ route('admin.pembelian.edit', ['pembelian' => '__ID__']) }}";
const URL_UPDATE_PEMBELIAN = "{{ route('admin.pembelian.update', ['pembelian' => '__ID__']) }}";
const BASE_URL = "{{ url('admin/pembelian') }}";
</script>

<script src="{{ asset('js/adminreturn.js') }}"></script>
@endpush