@extends('layouts.admin')

@section('title', 'Adhi Jaya Tani - Daftar Penjualan')

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Daftar Penjualan</h1>
</div>

<div class="card shadow mb-4 card-header-transaksi">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.penjualan.index') }}">
            <div class="form-row align-items-end">

                <div class="form-group col-auto mr-3">
                    <label for="filter_kode">Kode Transaksi</label>
                    <input type="text" name="filter_kode" class="form-control" style="width:250px;"
                        placeholder="Masukkan kode transaksi" value="{{ request('filter_kode') }}">
                </div>

                <div class="form-group col-auto mr-3">
                    <label for="filter_tanggal">Tanggal</label>
                    <input type="date" name="filter_tanggal" class="form-control" style="width:250px;"
                        value="{{ request('filter_tanggal') }}">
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

<div class="card shadow mb-4">

    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Penjualan</h6>

        <div class="form-inline">
            <label class="mr-2">Show</label>
            <form method="GET" action="{{ route('admin.penjualan.index') }}">
                <select name="show" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                    <option value="5"  {{ request('show') == 5  ? 'selected' : '' }}>5</option>
                    <option value="10" {{ request('show') == 10 ? 'selected' : '' }}>10</option>
                    <option value="15" {{ request('show') == 15 ? 'selected' : '' }}>15</option>
                </select>
                <input type="hidden" name="filter_kode" value="{{ request('filter_kode') }}">
                <input type="hidden" name="filter_tanggal" value="{{ request('filter_tanggal') }}">
            </form>
            <label>entries</label>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered text-left" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>No</th><th>Kode Transaksi</th><th>Tanggal</th><th>User</th>
                        <th>Metode</th><th>Item</th><th>Total Bayar (Rp)</th><th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $index => $row)
                    <tr>
                        <td>{{ $data->firstItem() + $index }}</td>
                        <td><span class="font-weight-bold text-primary">{{ $row->kode_transaksi }}</span></td>
                        <td>{{ $row->tgl_penjualan }}</td>
                        <td>{{ $row->user->nama_lengkap ?? '-' }}</td>
                        <td>
                            @if($row->metode_pembayaran == 'cash')
                                <span class="badge badge-success">Cash</span>
                            @elseif($row->metode_pembayaran == 'transfer')
                                <span class="badge badge-primary">Transfer</span>
                            @else
                                <span class="badge badge-secondary">-</span>
                            @endif
                        </td>
                        <td>{{ $row->detailProduk && $row->detailProduk->count() ? $row->detailProduk->count() : '-' }}</td>
                        <td><span class="font-weight-bold text-success">Rp {{ number_format($row->total_bayar, 0, ',', '.') }}</span></td>
                        <td class="text-left">
                            <a href="javascript:void(0)" class="btn btn-sm p-1 btn-detail"
                               data-id="{{ $row->id_penjualan }}"
                               style="background-color:#558049; color:#fff;" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route($prefix . '.penjualan.struk', $row->id_penjualan) }}"
                               class="btn btn-sm p-1 btn-print" target="_blank"
                               style="background-color:#4e73df; color:#fff;" title="Cetak Ulang Struk">
                                <i class="fas fa-print"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-danger">Tidak ada data ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                Showing {{ $data->firstItem() }} to {{ $data->lastItem() }} of {{ $data->total() }} entries
            </div>
            <nav>{{ $data->links('pagination::bootstrap-4') }}</nav>
        </div>
    </div>
</div>

<!-- MODAL DETAIL PENJUALAN -->
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Detail Penjualan</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="border p-3 rounded">
                            <p class="mb-1"><b>Kode Transaksi:</b></p>
                            <p id="d_kode" class="text-dark"></p>
                            <p class="mb-1"><b>Tanggal:</b></p>
                            <p id="d_tanggal" class="text-dark"></p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="border p-3 rounded">
                            <p class="mb-1"><b>User:</b></p>
                            <p id="d_user" class="text-dark"></p>
                            <p class="mb-1"><b>Total Bayar:</b></p>
                            <p class="text-dark">Rp <span id="d_total"></span></p>
                        </div>
                    </div>
                </div>
                <hr>
                <h6 class="font-weight-bold mb-3">Detail Produk</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr><th>Kode</th><th>Nama Produk</th><th>Qty</th><th>Subtotal</th></tr>
                        </thead>
                        <tbody id="tabelDetailProduk"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT PENJUALAN -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Edit Penjualan</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit_id_penjualan">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Kode Transaksi</label>
                        <input type="text" id="edit_kode_transaksi" class="form-control" readonly>
                    </div>
                    <div class="col-md-6">
                        <label>Tanggal</label>
                        <input type="date" id="edit_tgl_transaksi" class="form-control">
                    </div>
                </div>
                <hr>
                <div class="table-responsive">
                    <table class="table table-bordered" id="tabelEditTransaksi">
                        <thead class="thead-light">
                            <tr><th>Kode</th><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th><th>Aksi</th></tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <h5 class="text-right">Total: <span id="editTotalBayar">Rp 0</span></h5>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button class="btn btn-primary" id="btnUpdateTransaksi"><i class="fas fa-save"></i> Update</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/demo/chart-area-demo.js') }}"></script>
<script src="{{ asset('js/demo/chart-pie-demo.js') }}"></script>

<script>
const BASE_URL = "{{ url('/') }}";
const ROLE_PREFIX = "{{ auth()->user()->role === 'Super Admin' ? 'superadmin' : 'admin' }}";
const URL_DETAIL_PENJUALAN = `${BASE_URL}/${ROLE_PREFIX}/penjualan/:id`;
</script>

<script src="{{ asset('js/superadmin/penjualan.js') }}"></script>
@endpush