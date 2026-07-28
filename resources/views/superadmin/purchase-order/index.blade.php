@extends('layouts.superadmin')

@section('title', 'Adhi Jaya Tani - Daftar Purchase Order')

@section('topbar-search')
    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search"
          method="GET" action="{{ route('superadmin.purchase-order.index') }}">
        <div class="input-group">
            <input type="text" name="cari" class="form-control bg-light border small"
                placeholder="Cari Kode PO..." value="{{ request('cari') }}" aria-label="Search">
            <div class="input-group-append">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search fa-sm"></i>
                </button>
            </div>
        </div>
    </form>
@endsection

@section('content')

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Daftar Purchase Order</h1>
        <a href="{{ route('superadmin.purchase-order.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-1"></i> Buat PO Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    <!-- FILTER -->
    <div class="card shadow mb-4 card-header-transaksi">
        <div class="card-body">
            <form method="GET" action="{{ route('superadmin.purchase-order.index') }}">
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

                    <div class="form-group col-auto mr-3">
                        <label>Cabang</label>
                        <select class="form-control" name="cabang" style="width:220px;">
                            <option value="">Semua Cabang</option>
                            @foreach($cabangList as $c)
                                <option value="{{ $c->id_cabang }}"
                                    {{ request('cabang') == $c->id_cabang ? 'selected' : '' }}>
                                    {{ $c->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group col-auto mr-3">
                        <label>Status</label>
                        <select class="form-control" name="status" style="width:200px;">
                            <option value="">Semua Status</option>
                            <option value="Menunggu Konfirmasi" {{ request('status') == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                            <option value="Diterima" {{ request('status') == 'Diterima' ? 'selected' : '' }}>Diterima</option>
                            <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>

                    <div class="form-group col-auto mr-3">
                        <label>Tanggal</label>
                        <input type="date" class="form-control" name="tanggal" style="width:180px;"
                            value="{{ request('tanggal') }}">
                    </div>

                    <div class="form-group col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                        <a href="{{ route('superadmin.purchase-order.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- TABEL -->
    <div class="card shadow mb-4">

        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Purchase Order</h6>

            <div class="form-inline">
                <label class="mr-2">Show</label>
                <form method="GET" action="{{ route('superadmin.purchase-order.index') }}">
                    <input type="hidden" name="cari" value="{{ request('cari') }}">
                    <input type="hidden" name="supplier" value="{{ request('supplier') }}">
                    <input type="hidden" name="cabang" value="{{ request('cabang') }}">
                    <input type="hidden" name="status" value="{{ request('status') }}">
                    <input type="hidden" name="tanggal" value="{{ request('tanggal') }}">
                    <select name="limit" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                        <option value="5" {{ request('limit') == 5 ? 'selected' : '' }}>5</option>
                        <option value="10" {{ request('limit') == 10 || !request('limit') ? 'selected' : '' }}>10</option>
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
                            <th>No</th><th>Kode PO</th><th>Tanggal</th><th>Supplier</th>
                            <th>Cabang Tujuan</th><th>Total</th><th>Status</th><th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($poList as $index => $po)
                            <tr>
                                <td>{{ $poList->firstItem() + $index }}</td>
                                <td><span class="font-weight-bold text-primary">{{ $po->kode_po }}</span></td>
                                <td>{{ \Carbon\Carbon::parse($po->tgl_po)->format('d M Y') }}</td>
                                <td><span class="badge badge-secondary">{{ $po->nama_supplier }}</span></td>
                                <td><span class="badge badge-info">{{ $po->nama_cabang }}</span></td>
                                <td><span class="font-weight-bold text-success">Rp {{ number_format($po->total_po,0,',','.') }}</span></td>
                                <td>
                                    @if($po->status == 'Menunggu Konfirmasi')
                                        <span class="badge badge-warning">Menunggu Konfirmasi</span>
                                    @elseif($po->status == 'Diterima')
                                        <span class="badge badge-success">Diterima</span>
                                    @else
                                        <span class="badge badge-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('superadmin.purchase-order.show', $po->id_po) }}"
                                        class="btn btn-sm p-1" style="background-color:#558049;color:#fff;border:none;" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($po->status == 'Diterima' && $po->jumlah_pembelian == 0)
                                        <a href="{{ route('superadmin.pembelian.create', ['id_po' => $po->id_po]) }}"
                                            class="btn btn-sm p-1" style="background-color:#e67e22;color:#fff;border:none;" title="Catat Pembelian dari PO Ini">
                                            <i class="fas fa-clipboard-check"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-danger py-4">Tidak ada data ditemukan</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Showing {{ $poList->firstItem() ?? 0 }} to {{ $poList->lastItem() ?? 0 }}
                    of {{ $poList->total() ?? 0 }} entries
                </div>
                <nav>{{ $poList->appends(request()->query())->links('pagination::bootstrap-4') }}</nav>
            </div>
        </div>
    </div>

@endsection