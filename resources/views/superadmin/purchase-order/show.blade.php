@extends('layouts.superadmin')

@section('title', 'Detail PO ' . $po->kode_po . ' - Superadmin')

@section('topbar-search')
    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search"
          method="GET" action="{{ route('superadmin.purchase-order.index') }}">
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
@endsection

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Detail Purchase Order</h1>
    <a href="{{ route('superadmin.purchase-order.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header dashboard-card-header d-flex justify-content-between align-items-center">
        <h6 class="font-weight-bold text-primary m-0">{{ $po->kode_po }}</h6>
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
            <div class="col-md-3 mb-3">
                <div class="text-gray-500 text-uppercase font-weight-bold" style="font-size:0.8rem;">Tanggal PO</div>
                <div class="font-weight-bold text-gray-800">
                    {{ \Carbon\Carbon::parse($po->tgl_po)->translatedFormat('d F Y') }}
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="text-gray-500 text-uppercase font-weight-bold" style="font-size:0.8rem;">Supplier</div>
                <div class="font-weight-bold text-gray-800">{{ $po->nama_supplier }}</div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="text-gray-500 text-uppercase font-weight-bold" style="font-size:0.8rem;">Cabang Tujuan</div>
                <div class="font-weight-bold text-gray-800">{{ $po->nama_cabang }}</div>
                <div class="text-muted" style="font-size:0.85rem;">{{ $po->alamat_cabang }}</div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="text-gray-500 text-uppercase font-weight-bold" style="font-size:0.8rem;">Total PO</div>
                <div class="font-weight-bold text-gray-800" style="font-size:1.1rem;">
                    Rp {{ number_format($po->total_po,0,',','.') }}
                </div>
            </div>
        </div>

        @if($po->catatan)
            <div class="mt-2">
                <div class="text-gray-500 text-uppercase font-weight-bold" style="font-size:0.8rem;">Catatan</div>
                <div class="text-gray-800">{{ $po->catatan }}</div>
            </div>
        @endif

        @if($po->tgl_konfirmasi)
            <div class="mt-2">
                <div class="text-gray-500 text-uppercase font-weight-bold" style="font-size:0.8rem;">Tanggal Konfirmasi Supplier</div>
                <div class="text-gray-800">
                    {{ \Carbon\Carbon::parse($po->tgl_konfirmasi)->translatedFormat('d F Y, H:i') }}
                </div>
            </div>
        @endif
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header dashboard-card-header">
        <h6 class="font-weight-bold text-primary m-0">Daftar Produk Dipesan</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-right">Harga Beli</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($detail as $item)
                        <tr>
                            <td>{{ $item->kode_produk }}</td>
                            <td>{{ $item->nama_produk }}</td>
                            <td class="text-center">{{ $item->jumlah }}</td>
                            <td class="text-right">Rp {{ number_format($item->harga_beli,0,',','.') }}</td>
                            <td class="text-right">Rp {{ number_format($item->subtotal,0,',','.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Tidak ada produk</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-right">Total</th>
                        <th class="text-right">Rp {{ number_format($po->total_po,0,',','.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

@if($po->status == 'Menunggu Konfirmasi')
    <div class="alert alert-warning">
        <i class="fas fa-hourglass-half mr-1"></i>
        PO ini masih menunggu konfirmasi dari supplier.
    </div>
@elseif($po->status == 'Diterima')
    @if($sudahDicatat)
        <div class="alert alert-success">
            <i class="fas fa-check-circle mr-1"></i>
            Barang dari PO ini sudah dicatat sebagai pembelian.
        </div>
    @else
        <div class="alert alert-info d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-truck mr-1"></i>
                Supplier sudah menerima PO ini. Kalau barang sudah sampai secara fisik, catat pembeliannya di sini.
            </div>
            <a href="{{ route('superadmin.pembelian.create', ['id_po' => $po->id_po]) }}"
            class="btn btn-primary btn-sm">
                <i class="fas fa-clipboard-check mr-1"></i> Catat Pembelian dari PO Ini
            </a>
        </div>
    @endif
@elseif($po->status == 'Ditolak')
    <div class="alert alert-danger">
        <i class="fas fa-times-circle mr-1"></i>
        PO ini ditolak oleh supplier.
    </div>
@endif

@endsection