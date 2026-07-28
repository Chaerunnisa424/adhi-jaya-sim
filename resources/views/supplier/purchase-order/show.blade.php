@extends('layouts.supplier')

@section('title', 'Detail PO ' . $po->kode_po . ' - ' . (Auth::user()->nama_lengkap ?? 'Supplier'))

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

    <!-- Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
            Detail Purchase Order
        </h1>
        <a href="{{ route('supplier.purchase-order.index') }}" class="btn btn-sm btn-outline-secondary">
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

    <!-- Card Header Info PO -->
    <div class="card shadow mb-4">
        <div class="card-header dashboard-card-header d-flex justify-content-between align-items-center">
            <h6 class="font-weight-bold text-primary m-0">
                {{ $po->kode_po }}
            </h6>
            @if($po->status == 'Menunggu Konfirmasi')
                <span class="badge badge-warning">Menunggu Konfirmasi</span>
            @elseif($po->status == 'Diterima')
                <span class="badge badge-success">Diterima</span>
            @else
                <span class="badge badge-danger">Ditolak</span>
            @endif
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="text-gray-500 text-uppercase font-weight-bold" style="font-size: 0.8rem;">
                        Tanggal PO
                    </div>
                    <div class="font-weight-bold text-gray-800">
                        {{ \Carbon\Carbon::parse($po->tgl_po)->translatedFormat('d F Y') }}
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="text-gray-500 text-uppercase font-weight-bold" style="font-size: 0.8rem;">
                        Cabang Tujuan
                    </div>
                    <div class="font-weight-bold text-gray-800">
                        {{ $po->nama_cabang }}
                    </div>
                    <div class="text-muted" style="font-size: 0.85rem;">
                        {{ $po->alamat_cabang }}
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="text-gray-500 text-uppercase font-weight-bold" style="font-size: 0.8rem;">
                        Total PO
                    </div>
                    <div class="font-weight-bold text-gray-800" style="font-size: 1.1rem;">
                        Rp {{ number_format($po->total_po,0,',','.') }}
                    </div>
                </div>
            </div>

            @if($po->catatan)
                <div class="mt-2">
                    <div class="text-gray-500 text-uppercase font-weight-bold" style="font-size: 0.8rem;">
                        Catatan
                    </div>
                    <div class="text-gray-800">
                        {{ $po->catatan }}
                    </div>
                </div>
            @endif

            @if($po->tgl_konfirmasi)
                <div class="mt-2">
                    <div class="text-gray-500 text-uppercase font-weight-bold" style="font-size: 0.8rem;">
                        Tanggal Konfirmasi
                    </div>
                    <div class="text-gray-800">
                        {{ \Carbon\Carbon::parse($po->tgl_konfirmasi)->translatedFormat('d F Y, H:i') }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Card Detail Produk -->
    <div class="card shadow mb-4">
        <div class="card-header dashboard-card-header">
            <h6 class="font-weight-bold text-primary m-0">
                Daftar Produk Dipesan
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
                            <th class="text-end">Harga Beli</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($detail as $item)
                            <tr>
                                <td>{{ $item->kode_produk }}</td>
                                <td>{{ $item->nama_produk }}</td>
                                <td class="text-center">{{ $item->jumlah }}</td>
                                <td class="text-end">Rp {{ number_format($item->harga_beli,0,',','.') }}</td>
                                <td class="text-end">Rp {{ number_format($item->subtotal,0,',','.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Tidak ada produk dalam PO ini
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Total</th>
                            <th class="text-end">Rp {{ number_format($po->total_po,0,',','.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Aksi Terima / Tolak (hanya tampil kalau masih Menunggu Konfirmasi) -->
    @if($po->status == 'Menunggu Konfirmasi')
        <div class="card shadow mb-4">
            <div class="card-body d-flex justify-content-end">

                <form action="{{ route('supplier.purchase-order.tolak', $po->id_po) }}"
                      method="POST" class="mr-2"
                      onsubmit="return confirm('Yakin tolak PO {{ $po->kode_po }}?');">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times-circle mr-1"></i> Tolak PO
                    </button>
                </form>

                <form action="{{ route('supplier.purchase-order.terima', $po->id_po) }}"
                      method="POST"
                      onsubmit="return confirm('Terima PO {{ $po->kode_po }}? Stok dan data pembelian akan otomatis tercatat, dan aksi ini tidak bisa dibatalkan.');">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check-circle mr-1"></i> Terima PO
                    </button>
                </form>

            </div>
        </div>
    @endif

@endsection