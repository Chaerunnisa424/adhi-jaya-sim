@extends('layouts.superadmin')

@section('title', 'Adhi Jaya Tani - Dashboard Superadmin')

@section('content')

    <!-- Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
            Dashboard
        </h1>
        <div class="text-muted">
            <i class="fas fa-calendar-alt mr-1"></i>
            Periode: <strong>{{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</strong>
        </div>
    </div>

    <!-- CARD SUMMARY -->
    <div class="row">

        <!-- Total Penjualan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Penjualan
                        </div>
                        <div class="h5 font-weight-bold text-gray-800 mb-1">
                            Rp {{ number_format($totalPenjualan,0,',','.') }}
                        </div>
                        <small>
                            @if($growthPenjualan >= 0)
                                <span class="text-success">
                                    <i class="fas fa-arrow-up"></i>
                                    {{ number_format($growthPenjualan,1) }}%
                                </span>
                            @else
                                <span class="text-danger">
                                    <i class="fas fa-arrow-down"></i>
                                    {{ number_format(abs($growthPenjualan),1) }}%
                                </span>
                            @endif
                            <span class="text-muted">vs bulan lalu</span>
                        </small>
                    </div>
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center"
                        style="width:50px;height:50px;">
                        <i class="fas fa-cash-register text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pembelian -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Pembelian
                        </div>
                        <div class="h5 font-weight-bold text-gray-800 mb-1">
                            Rp {{ number_format($totalPembelian,0,',','.') }}
                        </div>
                        <small>
                            @if($growthPembelian >= 0)
                                <span class="text-success">
                                    <i class="fas fa-arrow-up"></i>
                                    {{ number_format($growthPembelian,1) }}%
                                </span>
                            @else
                                <span class="text-danger">
                                    <i class="fas fa-arrow-down"></i>
                                    {{ number_format(abs($growthPembelian),1) }}%
                                </span>
                            @endif
                            <span class="text-muted">vs bulan lalu</span>
                        </small>
                    </div>
                    <div class="rounded-circle bg-success d-flex align-items-center justify-content-center"
                        style="width:50px;height:50px;">
                        <i class="fas fa-shopping-cart text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laba Bersih -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Laba Bersih
                        </div>
                        <div class="h5 font-weight-bold text-gray-800 mb-1">
                            Rp {{ number_format($labaBersih,0,',','.') }}
                        </div>
                        <small>
                            @if($growthLaba >= 0)
                                <span class="text-success">
                                    <i class="fas fa-arrow-up"></i>
                                    {{ number_format($growthLaba,1) }}%
                                </span>
                            @else
                                <span class="text-danger">
                                    <i class="fas fa-arrow-down"></i>
                                    {{ number_format(abs($growthLaba),1) }}%
                                </span>
                            @endif
                            <span class="text-muted">vs bulan lalu</span>
                        </small>
                    </div>
                    <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center"
                        style="width:50px;height:50px;">
                        <i class="fas fa-wallet text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stok Menipis -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Stok Menipis
                        </div>
                        <div class="h5 font-weight-bold text-gray-800 mb-1">
                            {{ $stokMenipis }} Produk
                        </div>
                        <small class="text-muted">
                            Perlu segera restok
                        </small>
                    </div>
                    <div class="rounded-circle bg-danger d-flex align-items-center justify-content-center"
                        style="width:50px;height:50px;">
                        <i class="fas fa-exclamation-triangle text-white"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- CHART ROW -->
    <div class="row d-flex align-items-stretch mb-4">

        <!-- AREA CHART -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow h-100 d-flex flex-column">
                <div class="card-header dashboard-card-header">
                    <h6 id="titleChart" class="font-weight-bold text-primary m-0">
                        Top 10 Produk Terlaris
                    </h6>
                    <select id="modeChart" class="form-control form-control-sm">
                        <option value="terlaris">Terlaris</option>
                        <option value="terendah">Terendah</option>
                    </select>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 380px;">
                        <canvas id="myAreaChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- KONTRIBUSI LABA PRODUK -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow h-100 d-flex flex-column">
                <div class="card-header dashboard-card-header">
                    <h6 class="font-weight-bold text-primary m-0">
                        Top 10 Produk Penyumbang Laba
                    </h6>
                    <select id="modeLaba" class="form-control form-control-sm">
                        <option value="tinggi">Tertinggi</option>
                        <option value="rendah">Terendah</option>
                    </select>
                </div>
                <div class="card-body" style="overflow-y:auto; max-height: 380px;">

                    @php
                        $maxLaba = $kontribusiLaba->max('total_laba') ?: 1;

                        $warna = [
                            '#40513B',
                            '#506649',
                            '#558049',
                            '#9DC08B',
                            '#B0CE88'
                        ];
                    @endphp

                    <div id="labaContainer"></div>

                </div>
            </div>
        </div>

    </div>
    <!-- /CHART ROW -->


    <!-- INSIGHT BULAN INI -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card shadow">
                <div class="card-header dashboard-card-header py-3">
                    <h5 class="font-weight-bold text-primary m-0">
                        <i class="fas fa-lightbulb mr-2"></i> Insight & Rekomendasi Bulan Ini
                    </h5>
                </div>
                <div class="card-body p-4">

                    @php
                        $produkPerhatian = $kontribusiLabaTerendah->take(3);
                        $adaProdukRugi = $produkPerhatian->count() && $produkPerhatian->first()->total_laba < 0;
                    @endphp

                    <div class="row">

                        <!-- KIRI: Ranking Kategori Terlaris -->
                        <div class="col-lg-4 mb-4 mb-lg-0">
                            <div class="border rounded p-3 h-100">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas fa-layer-group text-info fa-lg mr-2"></i>
                                    <span class="text-gray-500 text-uppercase font-weight-bold" style="font-size: 0.85rem;">
                                        Ranking Kategori Terlaris
                                    </span>
                                </div>
                                <div style="max-height: 260px; overflow-y: auto;">
                                    @forelse($rankingKategori as $i => $kat)
                                        <div class="d-flex justify-content-between align-items-center py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                            <span class="text-gray-800 font-weight-bold" style="font-size: 0.95rem;">
                                                <span class="badge badge-pill badge-light border mr-2">{{ $i + 1 }}</span>
                                                {{ $kat->nama_kategori }}
                                            </span>
                                            <span class="text-muted" style="font-size: 0.95rem;">
                                                {{ $kat->total_terjual }} unit
                                            </span>
                                        </div>
                                    @empty
                                        <div class="text-muted" style="font-size: 0.95rem;">Belum ada data</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- TENGAH: Produk Perlu Ditinjau -->
                        <div class="col-lg-4 mb-4 mb-lg-0">
                            <div class="border rounded p-3 h-100">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas fa-magnifying-glass-chart text-danger fa-lg mr-2"></i>
                                    <span class="text-gray-500 text-uppercase font-weight-bold" style="font-size: 0.85rem;">
                                        Produk Perlu Ditinjau
                                    </span>
                                </div>
                                <div style="max-height: 260px; overflow-y: auto;">
                                    @forelse($produkPerhatian as $p)
                                        <div class="d-flex justify-content-between align-items-center py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                            <span class="text-gray-800 font-weight-bold" style="font-size: 0.95rem;">
                                                {{ $p->nama_produk }}
                                            </span>
                                            <span class="{{ $p->total_laba < 0 ? 'text-danger' : 'text-muted' }}" style="font-size: 0.95rem;">
                                                Rp {{ number_format($p->total_laba,0,',','.') }}
                                            </span>
                                        </div>
                                    @empty
                                        <div class="text-muted" style="font-size: 0.95rem;">Belum ada data</div>
                                    @endforelse
                                </div>
                                <div class="text-muted mt-2" style="font-size: 0.8rem;">
                                    Kontribusi laba terendah bulan ini &mdash; pertimbangkan evaluasi harga jual atau strategi promosinya.
                                </div>
                            </div>
                        </div>

                        <!-- KANAN: Grid metrik -->
                        <div class="col-lg-4">
                            <div class="row">

                                <!-- Margin Keuntungan Rata-rata -->
                                <div class="col-12 mb-3">
                                    <div class="d-flex align-items-start">
                                        <div class="rounded-circle bg-success d-flex align-items-center justify-content-center mr-3 flex-shrink-0"
                                            style="width:44px;height:44px;">
                                            <i class="fas fa-percentage text-white"></i>
                                        </div>
                                        <div>
                                            <div class="text-gray-500 text-uppercase font-weight-bold mb-1" style="font-size: 0.8rem;">Margin Keuntungan Rata-rata</div>
                                            <div class="font-weight-bold text-gray-800" style="font-size: 1.25rem; line-height: 1.2;">
                                                {{ number_format($marginKeuntungan, 1) }}%
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Rata-rata Nilai Transaksi -->
                                <div class="col-12 mb-3">
                                    <div class="d-flex align-items-start">
                                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center mr-3 flex-shrink-0"
                                            style="width:44px;height:44px;">
                                            <i class="fas fa-receipt text-white"></i>
                                        </div>
                                        <div>
                                            <div class="text-gray-500 text-uppercase font-weight-bold mb-1" style="font-size: 0.8rem;">Rata-rata Nilai Transaksi</div>
                                            <div class="font-weight-bold text-gray-800" style="font-size: 1.25rem; line-height: 1.2;">
                                                Rp {{ number_format($rataRataTransaksi, 0, ',', '.') }}
                                            </div>
                                            <div class="text-muted" style="font-size: 0.8rem;">
                                                dari {{ $jumlahTransaksi ?? 0 }} transaksi bulan ini
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Status Stok -->
                                <div class="col-12 mb-3">
                                    <div class="d-flex align-items-start">
                                        <div class="rounded-circle {{ $stokMenipis > 0 ? 'bg-danger' : 'bg-secondary' }} d-flex align-items-center justify-content-center mr-3 flex-shrink-0"
                                            style="width:44px;height:44px;">
                                            <i class="fas fa-exclamation-triangle text-white"></i>
                                        </div>
                                        <div>
                                            <div class="text-gray-500 text-uppercase font-weight-bold mb-1" style="font-size: 0.8rem;">Stok Menipis</div>
                                            <div class="font-weight-bold text-gray-800" style="font-size: 1.25rem; line-height: 1.2;">
                                                {{ $stokMenipis }} Produk
                                            </div>
                                            <div class="text-muted" style="font-size: 0.8rem;">
                                                @if($stokMenipis > 0)
                                                    segera lakukan restok
                                                @else
                                                    stok seluruh produk aman
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @isset($cabangTerlaris)
                                <div class="col-12">
                                    <div class="d-flex align-items-start">
                                        <div class="rounded-circle bg-info d-flex align-items-center justify-content-center mr-3 flex-shrink-0"
                                            style="width:44px;height:44px;">
                                            <i class="fas fa-map-marker-alt text-white"></i>
                                        </div>
                                        <div>
                                            <div class="text-gray-500 text-uppercase font-weight-bold mb-1" style="font-size: 0.8rem;">Cabang Penjualan Tertinggi</div>
                                            <div class="font-weight-bold text-gray-800" style="font-size: 1.25rem; line-height: 1.2;">
                                                {{ $cabangTerlaris->nama_cabang ?? '-' }}
                                            </div>
                                            <div class="text-muted" style="font-size: 0.8rem;">
                                                Rp {{ number_format($cabangTerlaris->total ?? 0, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endisset

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /INSIGHT BULAN INI -->

@endsection

@push('scripts')
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0"></script>
    <script>
    window.dashboardData = {
        produkTerlaris: @json($produkTerlaris),
        produkTerendah: @json($produkTerendah),
        labaTinggi: @json($kontribusiLaba),
        labaRendah: @json($kontribusiLabaTerendah)
    };
    </script>
    <script src="{{ asset('js/superadmin/dashboard.js') }}"></script>
@endpush