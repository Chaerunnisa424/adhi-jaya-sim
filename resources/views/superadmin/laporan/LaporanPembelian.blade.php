@extends('layouts.superadmin')

@section('title', 'Adhi Rekso - Laporan Pembelian')

@section('content')

    <!-- Page Heading + Dropdown Export -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
            Laporan Pembelian
        </h1>

        <div class="dropdown">

            <button class="btn btn-primary btn-sm dropdown-toggle"
                    data-toggle="dropdown">

                <i class="fas fa-file-export mr-1"></i>
                Export
            </button>

            <div class="dropdown-menu dropdown-menu-right shadow">

                {{-- EXPORT PDF --}}
                <a class="dropdown-item"
                   href="{{ route('superadmin.laporan.pembelian.pdf', request()->query()) }}">

                    <i class="fas fa-file-pdf mr-2 text-danger"></i>
                    Export PDF
                </a>

                {{-- EXPORT EXCEL --}}
                <a class="dropdown-item"
                   href="{{ route('superadmin.laporan.pembelian.excel', request()->query()) }}">

                    <i class="fas fa-file-excel mr-2 text-success"></i>
                    Export Excel
                </a>

            </div>
        </div>
    </div>

    <!-- FILTER LAPORAN -->
    <div class="card shadow mb-4 card-header-transaksi">
        <div class="card-body">

            <h5 class="font-weight-bold mb-3 text-primary">
                <i class="fas fa-filter mr-1"></i> Filter Laporan
            </h5>

            <form 
                action="{{ route('superadmin.laporan.LaporanPembelian') }}" 
                method="GET"
                id="filterLaporanForm"
            >

                <div class="form-row">

                    <!-- Dari Tanggal -->
                    <div class="form-group col-md-3">
                        <label for="tanggal_awal">Dari Tanggal</label>
                        <input
                            type="date"
                            class="form-control"
                            id="tanggal_awal"
                            name="tanggal_awal"
                            value="{{ request('tanggal_awal') }}"
                        >
                    </div>

                    <!-- Sampai Tanggal -->
                    <div class="form-group col-md-3">
                        <label for="tanggal_akhir">Sampai Tanggal</label>
                        <input
                            type="date"
                            class="form-control"
                            id="tanggal_akhir"
                            name="tanggal_akhir"
                            value="{{ request('tanggal_akhir') }}"
                            min="{{ request('tanggal_awal') }}"
                        >
                    </div>

                    <!-- Filter Cabang -->
                    <div class="form-group col-md-3">
                        <label for="id_cabang">Cabang</label>
                        <select class="form-control" id="id_cabang" name="id_cabang">
                            <option value="">Semua Cabang</option>
                            @foreach($cabang as $c)
                                <option
                                    value="{{ $c->id_cabang }}"
                                    {{ request('id_cabang') == $c->id_cabang ? 'selected' : '' }}
                                >
                                    {{ $c->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tombol -->
                    <div class="form-group col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search mr-1"></i>
                            Terapkan Filter
                        </button>
                    </div>

                </div>

                @if(request('tanggal_awal') || request('tanggal_akhir') || request('id_cabang'))
                    <div class="mt-2">
                        <a href="{{ route('superadmin.laporan.LaporanPembelian') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-times mr-1"></i> Reset Filter
                        </a>
                    </div>
                @endif

            </form>

        </div>
    </div>

    <!-- 4 Cards -->
    <div class="row">

        <!-- Total Pembelian -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pembelian</div>
                        <div class="h5 font-weight-bold text-gray-800">
                            Rp {{ number_format($totalPembelian,0,',','.') }}
                        </div>
                    </div>

                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center"
                         style="width:45px; height:45px;">
                        <i class="fas fa-shopping-cart text-white"></i>
                    </div>

                </div>
            </div>
        </div>

        <!-- Total Transaksi -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Transaksi</div>
                        <div class="h5 font-weight-bold text-gray-800">
                            {{ $totalTransaksi }} Transaksi
                        </div>
                    </div>

                    <div class="rounded-circle bg-success d-flex align-items-center justify-content-center"
                         style="width:45px; height:45px;">
                        <i class="fas fa-file-invoice text-white"></i>
                    </div>

                </div>
            </div>
        </div>

       <!-- Supplier Aktif -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Supplier Aktif</div>
                        <div class="h5 font-weight-bold text-gray-800">
                            {{ $supplierAktif }} Supplier
                        </div>
                    </div>

                    <div class="rounded-circle bg-info d-flex align-items-center justify-content-center"
                        style="width:45px; height:45px;">
                        <i class="fas fa-users text-white"></i>
                    </div>

                </div>
            </div>
        </div>

        <!-- Total Item Dibeli -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Item Dibeli</div>
                        <div class="h5 font-weight-bold text-gray-800">
                            {{ number_format($totalItemDibeli,0,',','.') }} Item
                        </div>
                    </div>

                    <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center"
                         style="width:45px; height:45px;">
                        <i class="fas fa-box-open text-white"></i>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <!-- Grafik Row -->
    <div class="row d-flex align-items-stretch mb-4">

        <!-- Tren Pembelian (Line Chart) -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow card-line-chart">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="font-weight-bold text-primary m-0">
                        Tren Pembelian Bulanan ({{ date('Y') }})
                    </h6>
                </div>

                <div class="card-body">
                    <canvas id="chartPembelian"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Supplier -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow h-80">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="font-weight-bold text-primary m-0">
                        Top 5 Supplier
                    </h6>
                </div>

                <div class="card-body">

                    <style>
                        .supplier-item {
                            margin-bottom: 18px;
                        }

                        .supplier-name {
                            font-weight: 600;
                            color: #333;
                            display: block;
                        }

                        .progress-bar-custom {
                            width: 100%;
                            height: 10px;
                            background: #eaeaea;
                            border-radius: 10px;
                            overflow: hidden;
                            margin: 6px 0;
                        }

                        .progress-fill {
                            height: 100%;
                            border-radius: 10px;
                        }

                        .supplier-value {
                            font-size: 13px;
                            color: #666;
                        }
                    </style>

                    @php
                        $maxSupplier = $topSupplier->max('total_pembelian') ?: 1;
                        $warna = [
                            '#40513B',
                            '#506649',
                            '#558049',
                            '#9DC08B',
                            '#B0CE88'
                        ];
                    @endphp

                    @forelse($topSupplier as $index => $supplier)

                        @php
                            $persen = ($supplier->total_pembelian / $maxSupplier) * 100;
                        @endphp

                        <div class="supplier-item">

                            <span class="supplier-name">
                                {{ $supplier->nama_supplier }}
                            </span>

                            <div class="progress-bar-custom">
                                <div class="progress-fill"
                                    style="
                                        width: {{ $persen }}%;
                                        background-color: {{ $warna[$index] ?? '#609966' }};
                                    ">
                                </div>
                            </div>

                            <span class="supplier-value">
                                Rp {{ number_format($supplier->total_pembelian,0,',','.') }}
                            </span>

                        </div>

                    @empty

                        <div class="text-center text-muted py-4">
                            Data supplier belum tersedia
                        </div>

                    @endforelse

                </div>
            </div>
        </div>

    </div>
    <!-- row end -->

    <!-- Tabel dengan jarak besar dari grafik -->
    <div class="card shadow mb-4 mt-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">

            <h6 class="font-weight-bold text-primary m-0">
                <i class="fas fa-history mr-2"></i> Riwayat Pembelian
            </h6>

            <!-- Show Entries -->
            <form method="GET" action="{{ route('superadmin.laporan.LaporanPembelian') }}" class="d-flex align-items-center mb-0">

                <input type="hidden" name="tanggal_awal" value="{{ request('tanggal_awal') }}">
                <input type="hidden" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}">
                <input type="hidden" name="id_cabang" value="{{ request('id_cabang') }}">

                <span class="mr-2 text-gray-600">Show</span>

                <select class="custom-select custom-select-sm w-auto" name="limit" onchange="this.form.submit()">
                    <option value="10" {{ request('limit', 10) == 10 ? 'selected' : '' }}>10</option>
                    <option value="25" {{ request('limit') == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ request('limit') == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ request('limit') == 100 ? 'selected' : '' }}>100</option>
                </select>

                <span class="ml-2 text-gray-600">entries</span>
            </form>

        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered text-left">

                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Kode Transaksi</th>
                            <th>Supplier</th>
                            <th>Cabang</th>
                            <th>Total Bayar (Rp)</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($riwayatPembelian as $index => $item)

                        <tr>
                            <td>{{ $riwayatPembelian->firstItem() + $index }}</td>

                            <td>
                                {{ date('d/m/Y', strtotime($item->tgl_pembelian)) }}
                            </td>

                            <td class="font-weight-bold text-primary">
                                {{ $item->kode_transaksi }}
                            </td>

                            <td>
                                {{ $item->nama_supplier }}
                            </td>

                            <td>
                                @if(isset($item->nama_cabang))
                                    <span class="badge badge-info">
                                        {{ $item->nama_cabang }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                <span class="font-weight-bold text-success">
                                    Rp {{ number_format($item->total_bayar,0,',','.') }}
                                </span>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="6" class="text-center text-danger">
                                Tidak ada data ditemukan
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
                    {{ $riwayatPembelian->firstItem() ?? 0 }}
                    to
                    {{ $riwayatPembelian->lastItem() ?? 0 }}
                    of
                    {{ $riwayatPembelian->total() ?? 0 }}
                    entries
                </div>

                <nav>
                    {{ $riwayatPembelian->appends(request()->query())->links('pagination::bootstrap-4') }}
                </nav>

            </div>

        </div>
    </div>

@endsection

@push('scripts')

<!-- Chart JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0"></script>

<!-- DATA DARI DATABASE -->
<script>

    window.chartLabels = @json($labelBulan);

    window.chartData = @json($dataPembelian);

</script>

<script>
    document.getElementById('tanggal_awal').addEventListener('change', function () {
        document.getElementById('tanggal_akhir').setAttribute('min', this.value);
    });
</script>

<!-- FILE JS -->
<script src="{{ asset('js/superadmin/laporan_pembelian.js') }}"></script>

@endpush