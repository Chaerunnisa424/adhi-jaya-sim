@extends('layouts.supplier')

@section('title', 'Adhi Jaya Tani - Dashboard Supplier')

@section('content')

<!-- Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
        Dashboard Supplier
    </h1>
    <div class="text-muted">
        <i class="fas fa-calendar-alt mr-1"></i>
        Periode: <strong>{{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</strong>
    </div>
</div>

<!-- CARD SUMMARY -->
<div class="row">

    <!-- Total PO -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Total PO
                    </div>
                    <div class="h5 font-weight-bold text-gray-800 mb-1">
                        {{ $totalPo }}
                    </div>
                    <small class="text-muted">Sepanjang waktu</small>
                </div>
                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center"
                    style="width:50px;height:50px;">
                    <i class="fas fa-file-invoice text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- PO Menunggu Konfirmasi -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                        Menunggu Konfirmasi
                    </div>
                    <div class="h5 font-weight-bold text-gray-800 mb-1">
                        {{ $poMenunggu }}
                    </div>
                    <small class="text-muted">Perlu direspon</small>
                </div>
                <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center"
                    style="width:50px;height:50px;">
                    <i class="fas fa-hourglass-half text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- PO Diterima -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        PO Diterima
                    </div>
                    <div class="h5 font-weight-bold text-gray-800 mb-1">
                        {{ $poDiterima }}
                    </div>
                    <small class="text-muted">
                        Nilai bulan ini: Rp {{ number_format($totalNilaiPoBulanIni,0,',','.') }}
                    </small>
                </div>
                <div class="rounded-circle bg-success d-flex align-items-center justify-content-center"
                    style="width:50px;height:50px;">
                    <i class="fas fa-check-circle text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- PO Ditolak -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                        PO Ditolak
                    </div>
                    <div class="h5 font-weight-bold text-gray-800 mb-1">
                        {{ $poDitolak }}
                    </div>
                    <small class="text-muted">Sepanjang waktu</small>
                </div>
                <div class="rounded-circle bg-danger d-flex align-items-center justify-content-center"
                    style="width:50px;height:50px;">
                    <i class="fas fa-times-circle text-white"></i>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- /CARD SUMMARY -->

<!-- ROW: PO TERBARU & PRODUK PALING SERING DIPESAN -->
<div class="row d-flex align-items-stretch mb-4">

    <!-- PO TERBARU -->
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow h-100 d-flex flex-column">
            <div class="card-header dashboard-card-header">
                <h6 class="font-weight-bold text-primary m-0">
                    Purchase Order Terbaru
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Kode PO</th>
                                <th>Tanggal</th>
                                <th>Cabang Tujuan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($poTerbaru as $po)
                                <tr>
                                    <td>{{ $po->kode_po }}</td>
                                    <td>{{ \Carbon\Carbon::parse($po->tgl_po)->format('d M Y') }}</td>
                                    <td>{{ $po->nama_cabang }}</td>
                                    <td>Rp {{ number_format($po->total_po,0,',','.') }}</td>
                                    <td>
                                        @if($po->status == 'Menunggu Konfirmasi')
                                            <span class="badge badge-warning">Menunggu</span>
                                        @elseif($po->status == 'Diterima')
                                            <span class="badge badge-success">Diterima</span>
                                        @else
                                            <span class="badge badge-danger">Ditolak</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('supplier.purchase-order.show', $po->id_po) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        Belum ada Purchase Order masuk
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <a href="{{ route('supplier.purchase-order.index') }}" class="small text-primary">
                    Lihat semua PO &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- PRODUK PALING SERING DIPESAN -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow h-100 d-flex flex-column">
            <div class="card-header dashboard-card-header">
                <h6 class="font-weight-bold text-primary m-0">
                    Produk Paling Sering Dipesan
                </h6>
            </div>
            <div class="card-body" style="overflow-y:auto; max-height: 380px;">
                @forelse($produkPalingSeringDipesan as $i => $p)
                    <div class="d-flex justify-content-between align-items-center py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <span class="text-gray-800 font-weight-bold" style="font-size: 0.95rem;">
                            <span class="badge badge-pill badge-light border mr-2">{{ $i + 1 }}</span>
                            {{ $p->nama_produk }}
                        </span>
                        <span class="text-muted" style="font-size: 0.95rem;">
                            {{ $p->total_dipesan }} unit
                        </span>
                    </div>
                @empty
                    <div class="text-muted" style="font-size: 0.95rem;">
                        Belum ada PO yang diterima
                    </div>
                @endforelse
            </div>
        </div>
    </div>

</div>
<!-- /ROW -->

@endsection