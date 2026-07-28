@extends('layouts.supplier')

@section('title', 'Daftar PO Masuk - ' . (Auth::user()->nama_lengkap ?? 'Supplier'))

@section('topbar-search')
    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search"
        onsubmit="return false;">
        <div class="input-group">
            <input type="text"
                id="topbarSearch"
                class="form-control bg-light border small"
                placeholder="Cari..."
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

    <!-- Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
            Daftar PO Masuk
        </h1>
    </div>

    <!-- Alert sukses / error -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- =========================
         FILTER HEADER
    ========================== -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('supplier.purchase-order.index') }}">
                <div class="form-row align-items-end">

                    <!-- PENCARIAN (Kode PO / Cabang) -->
                    <div class="form-group col-auto mr-3" style="min-width:220px;">
                        <label>Cari</label>
                        <input type="text"
                               name="cari"
                               class="form-control"
                               placeholder="Kode PO atau Cabang..."
                               value="{{ request('cari') }}">
                    </div>

                    <!-- STATUS -->
                    <div class="form-group col-auto mr-3">
                        <label>Status</label>
                        <select class="form-control" name="status" style="width:200px;">
                            <option value="">Semua Status</option>
                            <option value="Menunggu Konfirmasi" {{ request('status') == 'Menunggu Konfirmasi' ? 'selected' : '' }}>
                                Menunggu Konfirmasi
                            </option>
                            <option value="Diterima" {{ request('status') == 'Diterima' ? 'selected' : '' }}>
                                Diterima
                            </option>
                            <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>
                                Ditolak
                            </option>
                        </select>
                    </div>

                    <!-- TANGGAL -->
                    <!-- RENTANG TANGGAL -->
                    <div class="form-group col-auto mr-3">
                        <label>Dari Tanggal</label>
                        <input type="date"
                            class="form-control"
                            name="tanggal_awal"
                            style="width:170px;"
                            value="{{ request('tanggal_awal') }}">
                    </div>

                    <div class="form-group col-auto mr-3">
                        <label>Sampai Tanggal</label>
                        <input type="date"
                            class="form-control"
                            name="tanggal_akhir"  
                            style="width:170px;"
                            value="{{ request('tanggal_akhir') }}">
                    </div>                  

                    <!-- BUTTON -->
                    <div class="form-group col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                        @if(request()->hasAny(['cari', 'status', 'tanggal']))
                            <a href="{{ route('supplier.purchase-order.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times mr-1"></i> Reset
                            </a>
                        @endif
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- Card Tabel -->
    <div class="card shadow mb-4">
        <div class="card-header dashboard-card-header d-flex justify-content-between align-items-center">
            <h6 class="font-weight-bold text-primary m-0">
                Semua Purchase Order
            </h6>

            <div class="form-inline">
                <label class="mr-2 mb-0">Show</label>

                <form method="GET" action="{{ route('supplier.purchase-order.index') }}">
                    @foreach(request()->except('limit', 'page') as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <select name="limit"
                            class="form-control form-control-sm mr-2"
                            onchange="this.form.submit()">
                        <option value="5" {{ request('limit') == 5 ? 'selected' : '' }}>5</option>
                        <option value="10" {{ request('limit', 10) == 10 ? 'selected' : '' }}>10</option>
                        <option value="15" {{ request('limit') == 15 ? 'selected' : '' }}>15</option>
                        <option value="25" {{ request('limit') == 25 ? 'selected' : '' }}>25</option>
                    </select>
                </form>

                <label class="mb-0">entries</label>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>Kode PO</th>
                            <th>Tanggal</th>
                            <th>Cabang Tujuan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($poList as $po)
                            <tr>
                                <td>{{ $po->kode_po }}</td>
                                <td>{{ \Carbon\Carbon::parse($po->tgl_po)->format('d M Y') }}</td>
                                <td>{{ $po->nama_cabang }}</td>
                                <td>Rp {{ number_format($po->total_po,0,',','.') }}</td>
                                <td>
                                    @if($po->status == 'Menunggu Konfirmasi')
                                        <span class="badge badge-warning">Menunggu Konfirmasi</span>
                                    @elseif($po->status == 'Diterima')
                                        <span class="badge badge-success">Diterima</span>
                                    @else
                                        <span class="badge badge-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('supplier.purchase-order.show', $po->id_po) }}"
                                       class="btn btn-sm btn-outline-primary mb-1"
                                       title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    @if($po->status == 'Menunggu Konfirmasi')
                                        <form action="{{ route('supplier.purchase-order.terima', $po->id_po) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Terima PO {{ $po->kode_po }}? Ini menandakan Anda sanggup memenuhi pesanan ini. Admin cabang tujuan akan diberi tahu untuk menindaklanjuti saat barang sampai.');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success mb-1" title="Terima">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('supplier.purchase-order.tolak', $po->id_po) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Tolak PO {{ $po->kode_po }}?');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger mb-1" title="Tolak">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada Purchase Order masuk
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Showing
                    {{ $poList->firstItem() ?? 0 }}
                    to
                    {{ $poList->lastItem() ?? 0 }}
                    of
                    {{ $poList->total() ?? 0 }}
                    entries
                </div>

                <nav>
                    {{ $poList->appends(request()->query())->links() }}
                </nav>
            </div>
        </div>
    </div>

@endsection