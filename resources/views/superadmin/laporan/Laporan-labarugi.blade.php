@extends('layouts.superadmin')

@section('title', 'Adhi Rekso - Laporan Laba & Rugi')

@section('content')

    <!-- HEADING -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
            Laporan Laba & Rugi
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
                   href="{{ route('superadmin.laporan.labarugi.pdf', request()->query()) }}">

                    <i class="fas fa-file-pdf mr-2 text-danger"></i>
                    Export PDF
                </a>

                {{-- EXPORT EXCEL --}}
                <a class="dropdown-item"
                   href="{{ route('superadmin.laporan.labarugi.excel', request()->query()) }}">

                    <i class="fas fa-file-excel mr-2 text-success"></i>
                    Export Excel
                </a>

            </div>

        </div>

    </div>

    <!-- FILTER LAPORAN -->
    <div class="card shadow mb-4 border-0">

        <div class="card-body">

            <h5 class="font-weight-bold mb-3 text-primary">
                <i class="fas fa-filter mr-1"></i>
                Filter Laporan
            </h5>

            <form method="GET"
                  action="{{ route('superadmin.laporan.LaporanLabaRugi') }}">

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

                    <!-- CABANG -->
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
                        <button class="btn btn-primary btn-block">
                            <i class="fas fa-search mr-1"></i>
                            Terapkan Filter
                        </button>
                    </div>

                </div>

            </form>

        </div>

    </div>

    <!-- CARDS -->
    <div class="row">

        <!-- TOTAL PENJUALAN -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-primary shadow h-100 py-2 border-0">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Penjualan
                        </div>

                        <div class="h5 font-weight-bold text-gray-800">
                            Rp {{ number_format($totalPenjualan,0,',','.') }}
                        </div>

                    </div>

                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center"
                         style="width:50px; height:50px;">

                        <i class="fas fa-cash-register text-white"></i>

                    </div>

                </div>

            </div>

        </div>

        <!-- TOTAL PEMBELIAN -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-success shadow h-100 py-2 border-0">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Pembelian (HPP)
                        </div>

                        <div class="h5 font-weight-bold text-gray-800">
                            Rp {{ number_format($totalPembelian,0,',','.') }}
                        </div>

                    </div>

                    <div class="rounded-circle bg-success d-flex align-items-center justify-content-center"
                         style="width:50px; height:50px;">

                        <i class="fas fa-shopping-cart text-white"></i>

                    </div>

                </div>

            </div>

        </div>

        <!-- KATEGORI -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-info shadow h-100 py-2 border-0">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Pengeluaran Terbesar
                        </div>

                        <div class="h6 font-weight-bold text-gray-800">
                            {{ $kategoriTerbesar->kategori ?? '-' }}
                        </div>

                    </div>

                    <div class="rounded-circle bg-info d-flex align-items-center justify-content-center"
                         style="width:50px; height:50px;">

                        <i class="fas fa-wallet text-white"></i>

                    </div>

                </div>

            </div>

        </div>

        <!-- LABA -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-warning shadow h-100 py-2 border-0">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Laba Bersih
                        </div>

                        <div class="h5 font-weight-bold
                            {{ $labaBersih < 0 ? 'text-danger' : 'text-success' }}">

                            Rp {{ number_format($labaBersih,0,',','.') }}

                        </div>

                    </div>

                    <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center"
                         style="width:50px; height:50px;">

                        <i class="fas fa-chart-line text-white"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- GRAFIK -->
    <div class="row mb-4">

        <!-- LINE -->
        <div class="col-xl-8 col-lg-7">

            <div class="card shadow border-0">

                <div class="card-header bg-white border-0 py-3">

                    <h6 class="font-weight-bold text-primary m-0">
                        Tren Laba Bersih Bulanan
                    </h6>

                </div>

                <div class="card-body"
                     style="height: 370px;">

                    <canvas id="chartLabaBersih"></canvas>

                </div>

            </div>

        </div>

        <!-- PIE -->
        <div class="col-xl-4 col-lg-5">

            <div class="card shadow border-0">

                <div class="card-header bg-white border-0 py-3">

                    <h6 class="font-weight-bold text-primary m-0">
                        Penjualan per Kategori
                    </h6>

                </div>

                <div class="card-body"
                     style="height: 370px;">

                    <canvas id="chartKategori"></canvas>

                </div>

            </div>

        </div>

    </div>

    <!-- TABLE -->
    <div class="card shadow mb-4 border-0">

        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">

            <h6 class="font-weight-bold text-primary m-0">
                Rincian Laba Rugi
            </h6>

            <!-- Show Entries -->
            <form method="GET" action="{{ route('superadmin.laporan.LaporanLabaRugi') }}" class="d-flex align-items-center mb-0">

                <input type="hidden" name="tanggal_awal" value="{{ request('tanggal_awal') }}">
                <input type="hidden" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}">
                <input type="hidden" name="id_cabang" value="{{ request('id_cabang') }}">

                <span class="mr-2 text-gray-600">Show</span>

                <select class="custom-select custom-select-sm w-auto" name="limit" onchange="this.form.submit()">
                    <option value="5"  {{ request('limit', 10) == 5  ? 'selected' : '' }}>5</option>
                    <option value="10" {{ request('limit', 10) == 10 ? 'selected' : '' }}>10</option>
                    <option value="all" {{ request('limit') == 'all' ? 'selected' : '' }}>All</option>
                </select>

                <span class="ml-2 text-gray-600">entries</span>
            </form>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover table-bordered">

                    <thead class="thead-light">

                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th>Bulan</th>
                            <th>Total Penjualan</th>
                            <th>Harga Pokok Penjualan (HPP)</th>
                            <th>Laba Kotor</th>
                            <th>Total Pengeluaran</th>
                            <th>Laba Bersih</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($laporanTable as $index => $item)

                            <tr>

                                <td class="text-center">
                                    {{ $laporanTable->firstItem() + $index }}
                                </td>

                                <td>
                                    {{ $item['bulan'] }}
                                </td>

                                <td>
                                    Rp {{ number_format($item['penjualan'],0,',','.') }}
                                </td>

                                <td>
                                    Rp {{ number_format($item['hpp'],0,',','.') }}
                                </td>

                                <td class="font-weight-bold text-primary">
                                    Rp {{ number_format($item['laba_kotor'],0,',','.') }}
                                </td>

                                <td>
                                    Rp {{ number_format($item['pengeluaran'],0,',','.') }}
                                </td>

                                <td class="font-weight-bold
                                {{ $item['laba_bersih'] < 0 ? 'text-danger' : 'text-success' }}">
                                    Rp {{ number_format($item['laba_bersih'],0,',','.') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Tidak ada data laba rugi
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
                    {{ $laporanTable->firstItem() ?? 0 }}
                    to
                    {{ $laporanTable->lastItem() ?? 0 }}
                    of
                    {{ $laporanTable->total() ?? 0 }}
                    entries
                </div>

                <nav>
                    {{ $laporanTable->appends(request()->query())->links('pagination::bootstrap-4') }}
                </nav>

            </div>

        </div>

    </div>

@endsection

@push('scripts')

<!-- Chart JS -->
<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>

<!-- DATA CHART -->
<script>

    window.chartLabaRugi = {

        labels: @json($chartLabels),

        labaBersih: @json($chartLabaBersih),

        kategoriLabels: @json($kategoriLabels),

        kategoriData: @json($kategoriData)

    };

</script>

<!-- CHART SCRIPT -->
<script>

  /* ======================================================
   FILTER DATA KOSONG
====================================================== */

const labels = [];
const labaData = [];

window.chartLabaRugi.labels.forEach((label, index) => {

    const value =
        window.chartLabaRugi.labaBersih[index];

    if (value !== 0) {

        labels.push(label);
        labaData.push(value);

    }

});

/* ======================================================
   AREA CHART - LABA BERSIH
====================================================== */

const ctxLaba =
    document.getElementById('chartLabaBersih');

new Chart(ctxLaba, {

    type: 'line',

    data: {

        labels: labels,

        datasets: [{

            label: 'Laba Bersih',

            data: labaData,

            tension: 0.35,

            borderWidth: 3,

            borderColor: '#609966',

            backgroundColor: 'rgba(96,153,102,0.12)',

            pointRadius: 4,

            pointBackgroundColor: '#609966',

            pointBorderColor: '#609966',

            pointHoverRadius: 6,

            pointHoverBackgroundColor: '#4E7C59',

            fill: true

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {

                labels: {

                    color: '#609966',

                    font: {

                        size: 13,
                        weight: 'bold'

                    }

                }

            },

            title: {

                display: true,

                text: 'Grafik Laba Bersih Bulanan',

                color: '#609966',

                font: {

                    size: 16,
                    weight: 'bold'

                }

            }

        },

        scales: {

            x: {

                ticks: {

                    color: '#609966'

                },

                grid: {

                    color: '#e0e0e0'

                }

            },

            y: {

                beginAtZero: true,

                ticks: {

                    color: '#609966',

                    callback: function(value) {

                        return 'Rp ' +
                            value.toLocaleString('id-ID');

                    }

                },

                grid: {

                    color: '#e0e0e0'

                }

            }

        }

    }

});

/* ======================================================
   PIE CHART - KATEGORI
====================================================== */

const ctxKategori =
    document.getElementById('chartKategori');

new Chart(ctxKategori, {

    type: 'doughnut',

    data: {

        labels:
            window.chartLabaRugi.kategoriLabels,

        datasets: [{

            data:
                window.chartLabaRugi.kategoriData,

            backgroundColor: [

                '#609966',
                '#88B788',
                '#A3C9A8',
                '#C1E1C1',
                '#D9EED9',
                '#EDF6ED'

            ],

            borderWidth: 2,

            borderColor: '#fff',

            hoverOffset: 10

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        cutout: '58%',

        plugins: {

            legend: {

                position: 'bottom',

                labels: {

                    color: '#609966',

                    padding: 18,

                    font: {

                        size: 12,
                        weight: 'bold'

                    }

                }

            },

            title: {

                display: true,

                text: 'Proporsi Penjualan per Kategori',

                color: '#609966',

                font: {

                    size: 16,
                    weight: 'bold'

                }

            }

        }

    }

});
</script>

@endpush