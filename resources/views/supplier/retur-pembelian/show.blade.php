@extends('layouts.supplier')

@section('title', 'Detail Retur ' . $retur->kode_transaksi . ' - ' . (Auth::user()->nama_lengkap ?? 'Supplier'))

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
            Detail Retur Pembelian
        </h1>
        <a href="{{ route('supplier.retur-pembelian.index') }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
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

    <!-- Info Retur -->
    <div class="card shadow mb-4">
        <div class="card-header dashboard-card-header d-flex justify-content-between align-items-center">
            <h6 class="font-weight-bold text-primary m-0">
                Informasi Retur
            </h6>
            @if($retur->status == 'menunggu')
                <span class="badge badge-warning">Menunggu</span>
            @elseif($retur->status == 'disetujui')
                <span class="badge badge-success">Disetujui</span>
            @elseif($retur->status == 'diganti')
                <span class="badge badge-primary">Selesai (Diganti)</span>
            @elseif($retur->status == 'ditolak')
                <span class="badge badge-danger">Ditolak</span>
            @else
                <span class="badge badge-secondary">{{ ucfirst($retur->status) }}</span>
            @endif
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th width="180">Kode Transaksi</th>
                            <td>: {{ $retur->kode_transaksi }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Retur</th>
                            <td>: {{ \Carbon\Carbon::parse($retur->created_at)->format('d M Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th width="180">Cabang Asal</th>
                            <td>: {{ $retur->nama_cabang }}</td>
                        </tr>
                        <tr>
                            <th>Alamat Cabang</th>
                            <td>: {{ $retur->alamat_cabang }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            @if(isset($retur->keterangan) && $retur->keterangan)
                <hr>
                <strong>Keterangan:</strong>
                <p class="mb-0">{{ $retur->keterangan }}</p>
            @endif
        </div>
    </div>

    <!-- Detail Produk -->
    <div class="card shadow mb-4">
        <div class="card-header dashboard-card-header">
            <h6 class="font-weight-bold text-primary m-0">
                Produk yang Diretur
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>Kode Produk</th>
                            <th>Nama Produk</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($detail as $item)
                            <tr>
                                <td>{{ $item->kode_produk }}</td>
                                <td>{{ $item->nama_produk }}</td>
                                <td class="text-center">{{ $item->jumlah }}</td>
                                <td class="text-end">Rp {{ number_format($item->harga,0,',','.') }}</td>
                                <td class="text-end">Rp {{ number_format($item->subtotal,0,',','.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Tidak ada produk pada retur ini
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($detail->isNotEmpty())
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Total</th>
                                <th class="text-end">Rp {{ number_format($retur->total_retur,0,',','.') }}</th>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- Aksi -->
    @if($retur->status == 'menunggu')
        <div class="card shadow mb-4">
            <div class="card-body d-flex justify-content-end">
                <form action="{{ route('supplier.retur-pembelian.tolak', $retur->id_retur) }}"
                      method="POST" class="mr-2"
                      onsubmit="return confirm('Tolak retur untuk {{ $retur->kode_transaksi }}? Stok akan dikembalikan ke cabang.');">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times mr-1"></i> Tolak Retur
                    </button>
                </form>

                <form action="{{ route('supplier.retur-pembelian.setuju', $retur->id_retur) }}"
                      method="POST"
                      onsubmit="return confirm('Setujui retur untuk {{ $retur->kode_transaksi }}? Pastikan Anda siap mengirim barang pengganti ke cabang tujuan.');">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check mr-1"></i> Setuju &amp; Kirim Pengganti
                    </button>
                </form>
            </div>
        </div>
    @endif

@endsection