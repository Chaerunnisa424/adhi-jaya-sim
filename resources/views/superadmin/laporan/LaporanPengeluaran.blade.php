@extends('layouts.superadmin')

@section('title', 'Adhi Rekso - Laporan Pengeluaran')

@section('content')

    <!-- Page Heading + Dropdown Export -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
            Laporan Pengeluaran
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
               href="{{ route('superadmin.laporan.pengeluaran.pdf', request()->query()) }}">

                <i class="fas fa-file-pdf mr-2 text-danger"></i>
                Export PDF
            </a>

            {{-- EXPORT EXCEL --}}
            <a class="dropdown-item"
               href="{{ route('superadmin.laporan.pengeluaran.excel', request()->query()) }}">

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
                <i class="fas fa-filter mr-1"></i>
                Filter Laporan Pengeluaran
            </h5>

            <form method="GET" action="{{ route('superadmin.laporan.LaporanPengeluaran') }}">

                <div class="form-row">

                    <!-- TANGGAL AWAL -->
                    <div class="form-group col-md-3">
                        <label for="tanggal_awal">Tanggal Awal</label>
                        <input
                            type="date"
                            class="form-control"
                            id="tanggal_awal"
                            name="tanggal_awal"
                            value="{{ request('tanggal_awal') }}"
                        >
                    </div>

                    <!-- TANGGAL AKHIR -->
                    <div class="form-group col-md-3">
                        <label for="tanggal_akhir">Tanggal Akhir</label>
                        <input
                            type="date"
                            class="form-control"
                            id="tanggal_akhir"
                            name="tanggal_akhir"
                            value="{{ request('tanggal_akhir') }}"
                        >
                    </div>

                    <!-- FILTER CABANG -->
                    <div class="form-group col-md-3">
                        <label for="id_cabang">Cabang</label>
                        <select class="form-control" id="id_cabang" name="id_cabang">

                            <option value="">Semua Cabang</option>

                            @foreach($cabang as $cb)
                                <option
                                    value="{{ $cb->id_cabang }}"
                                    {{ request('id_cabang') == $cb->id_cabang ? 'selected' : '' }}
                                >
                                    {{ $cb->nama_cabang }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- BUTTON -->
                    <div class="form-group col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search mr-1"></i>
                            Terapkan Filter
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

    <!-- CARD -->
    <div class="row">

        <!-- TOTAL PENGELUARAN -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-primary shadow h-100 py-2">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Pengeluaran
                        </div>

                        <div class="h5 font-weight-bold text-gray-800">
                            Rp {{ number_format($totalPengeluaran,0,',','.') }}
                        </div>

                    </div>

                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center"
                         style="width:45px; height:45px;">

                        <i class="fas fa-money-bill-wave text-white"></i>

                    </div>

                </div>

            </div>

        </div>

        <!-- TOTAL TRANSAKSI -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-success shadow h-100 py-2">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Transaksi
                        </div>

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

        <!-- KATEGORI TERBESAR -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-info shadow h-100 py-2">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Kategori Terbesar
                        </div>

                        <div class="h5 font-weight-bold text-gray-800">
                            {{ $kategoriTerbesar->kategori ?? '-' }}
                        </div>

                    </div>

                    <div class="rounded-circle bg-info d-flex align-items-center justify-content-center"
                         style="width:45px; height:45px;">

                        <i class="fas fa-user-tie text-white"></i>

                    </div>

                </div>

            </div>

        </div>

        <!-- RATA HARIAN -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-warning shadow h-100 py-2">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Rata-rata Harian
                        </div>

                        <div class="h5 font-weight-bold text-gray-800">
                            Rp {{ number_format($rataHarian,0,',','.') }}
                        </div>

                    </div>

                    <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center"
                         style="width:45px; height:45px;">

                        <i class="fas fa-chart-line text-white"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- GRAFIK -->
    <div class="row d-flex align-items-stretch mb-4">

        <!-- LINE CHART -->
        <div class="col-xl-8 col-lg-7">

            <div class="card shadow card-line-chart">

                <div class="card-header">

                    <h6 class="font-weight-bold m-0" style="color:#609966;">
                        Tren Pengeluaran Bulanan
                    </h6>

                </div>

                <div class="card-body" style="height:350px;">

                    <canvas id="chartPengeluaran"></canvas>

                </div>

            </div>

        </div>

        <!-- BAR CHART -->
        <div class="col-xl-4 col-lg-5">

            <div class="card shadow h-100">

                <div class="card-header">

                    <h6 class="font-weight-bold m-0" style="color:#609966;">
                        Pengeluaran Berdasarkan Kategori
                    </h6>

                </div>

                <div class="card-body" style="height:350px;">

                    <canvas id="chartPengeluaranKategori"></canvas>

                </div>

            </div>

        </div>

    </div>

    <!-- TABEL -->
    <div class="card shadow mb-4 mt-4">

        <div class="card-header py-3 d-flex justify-content-between align-items-center">

            <h6 class="font-weight-bold m-0" style="color:#609966;">
                Daftar Transaksi Pengeluaran
            </h6>

            <!-- Show Entries -->
            <form method="GET" action="{{ route('superadmin.laporan.LaporanPengeluaran') }}" class="d-flex align-items-center mb-0">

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
                <table class="table table-bordered">

                    <thead class="thead-light">

                        <tr>

                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Keterangan</th>
                            <th>Nominal (Rp)</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($riwayatPengeluaran as $index => $item)

                            <tr>

                                <td>{{ $riwayatPengeluaran->firstItem() + $index }}</td>

                                <td>
                                    {{ date('d/m/Y', strtotime($item->tgl_pengeluaran)) }}
                                </td>

                                <td>{{ $item->kategori }}</td>

                                <td>{{ $item->keterangan }}</td>

                                <td>
                                    Rp {{ number_format($item->nominal,0,',','.') }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center">
                                    Data pengeluaran belum tersedia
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
                    {{ $riwayatPengeluaran->firstItem() ?? 0 }}
                    to
                    {{ $riwayatPengeluaran->lastItem() ?? 0 }}
                    of
                    {{ $riwayatPengeluaran->total() ?? 0 }}
                    entries
                </div>

                <nav>
                    {{ $riwayatPengeluaran->appends(request()->query())->links('pagination::bootstrap-4') }}
                </nav>

            </div>

        </div>

    </div>

@endsection

@push('scripts')

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0"></script>

<script>

const labelBulan = @json($labelBulan);
const dataPengeluaran = @json($dataPengeluaran);

const labelKategori = @json($labelKategori);
const dataKategori = @json($dataKategori);

</script>

<!-- File JS grafik -->
<script src="{{ asset('js/superadmin/laporan_pengeluaran.js') }}"></script>

@endpush