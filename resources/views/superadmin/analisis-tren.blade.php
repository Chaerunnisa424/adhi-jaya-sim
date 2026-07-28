@extends('layouts.superadmin')

@section('title', 'Tren Penjualan - Adhi Jaya Tani')

@push('styles')
<style>
    .btn-toggle-group .btn {
        border-color: #609966;
        color: #609966;
    }
    .btn-toggle-group .btn.active {
        background-color: #609966;
        border-color: #609966;
        color: #fff;
    }
</style>
@endpush

@section('content')

    <h1 class="h3 mb-4 text-gray-800 font-weight-bold">Tren Penjualan</h1>

    <!-- ============================================================ -->
    <!-- FILTER                                                        -->
    <!-- ============================================================ -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <h5 class="font-weight-bold mb-3 text-primary">
                <i class="fas fa-filter mr-1"></i> Filter Tren Penjualan
            </h5>

            <!-- Baris 1: Mode, Granularitas, Metrik (toggle button) -->
            <div class="form-row mb-3">
                <div class="col-md-3 mb-2">
                    <label class="d-block font-weight-bold small text-gray-600">Mode Tampilan</label>
                    <div class="btn-group btn-toggle-group w-100" role="group">
                        <button type="button" class="btn btn-outline active" data-group="mode" data-value="kategori">Kategori</button>
                        <button type="button" class="btn btn-outline" data-group="mode" data-value="produk">Produk</button>
                    </div>
                </div>
                <div class="col-md-5 mb-2">
                    <label class="d-block font-weight-bold small text-gray-600">Granularitas Waktu</label>
                    <div class="btn-group btn-toggle-group w-100" role="group">
                        <button type="button" class="btn btn-outline" data-group="granularitas" data-value="harian">Harian</button>
                        <button type="button" class="btn btn-outline" data-group="granularitas" data-value="mingguan">Mingguan</button>
                        <button type="button" class="btn btn-outline active" data-group="granularitas" data-value="bulanan">Bulanan</button>
                    </div>
                </div>
                <div class="col-md-4 mb-2">
                    <label class="d-block font-weight-bold small text-gray-600">Metrik Grafik</label>
                    <div class="btn-group btn-toggle-group w-100" role="group">
                        <button type="button" class="btn btn-outline active" data-group="metric" data-value="qty">Qty Terjual</button>
                        <button type="button" class="btn btn-outline" data-group="metric" data-value="rp">Total (Rp)</button>
                    </div>
                </div>
            </div>

            <!-- Baris 2: Dropdown dimensi + cabang + tanggal -->
            <div class="form-row align-items-end">
                <div class="form-group col-md-3" id="wrapKategori">
                    <label class="small font-weight-bold text-gray-600">Kategori</label>
                    <select id="kategori" class="form-control">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriList as $k)
                            <option value="{{ $k->id_kategori }}">{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col-md-3" id="wrapProduk" style="display:none;">
                    <label class="small font-weight-bold text-gray-600">Produk</label>
                    <select id="produk" class="form-control">
                        <option value="">Semua Produk</option>
                        @foreach($produkList as $p)
                            <option value="{{ $p->id_produk }}">{{ $p->nama_produk }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col-md-2">
                    <label class="small font-weight-bold text-gray-600">Cabang</label>
                    <select id="id_cabang" class="form-control">
                        <option value="">Semua Cabang</option>
                        @foreach($cabangList as $c)
                            <option value="{{ $c->id_cabang }}">{{ $c->nama_cabang }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col-md-2">
                    <label class="small font-weight-bold text-gray-600">Dari Tanggal</label>
                    <input type="date" id="tanggal_mulai" class="form-control">
                </div>
                <div class="form-group col-md-2">
                    <label class="small font-weight-bold text-gray-600">Sampai Tanggal</label>
                    <input type="date" id="tanggal_selesai" class="form-control">
                </div>
            </div>

            <small class="text-muted d-block mb-2">
                <i class="fas fa-info-circle mr-1"></i>
                Kalau tidak difilter ke kategori/produk tertentu, grafik hanya menampilkan 5 teratas berdasarkan total penjualan agar tidak terlalu ramai.
            </small>

            <div class="text-right">
                <button type="button" id="btnTampilkan" class="btn btn-primary px-4">
                    <i class="fas fa-filter mr-1"></i> Terapkan Filter
                </button>
            </div>
        </div>
    </div>
    <!-- ===================== END FILTER ===================== -->

    <!-- ============================================================ -->
    <!-- GRAFIK                                                        -->
    <!-- ============================================================ -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <canvas id="chartTren" height="90"></canvas>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- TABEL RINCIAN                                                 -->
    <!-- ============================================================ -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="font-weight-bold m-0 text-primary">Rincian Data</h6>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered" id="tabelTren">
                <thead class="thead-light">
                    <tr>
                        <th>Periode</th>
                        <th>Kategori/Produk</th>
                        <th>Cabang</th>
                        <th>Qty Terjual</th>
                        <th>Total Penjualan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="5" class="text-center text-muted py-4">Pilih filter lalu klik Terapkan Filter</td></tr>
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // =========================================
    // STATE FILTER (default: kategori, bulanan, qty)
    // =========================================
    let filterState = {
        mode: 'kategori',
        granularitas: 'bulanan',
        metric: 'qty',
    };

    let lastJson = null; // simpan hasil fetch terakhir, biar toggle metric tidak perlu fetch ulang
    let chart = null;

    // =========================================
    // TOGGLE BUTTON (Mode, Granularitas, Metrik)
    // =========================================
    document.querySelectorAll('.btn-toggle-group .btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const group = this.dataset.group;
            const value = this.dataset.value;

            document.querySelectorAll(`.btn-toggle-group .btn[data-group="${group}"]`)
                .forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            filterState[group] = value;

            if (group === 'mode') {
                document.getElementById('wrapKategori').style.display = value === 'kategori' ? '' : 'none';
                document.getElementById('wrapProduk').style.display = value === 'produk' ? '' : 'none';
            }

            // Ganti metrik tidak perlu fetch ulang, cukup render ulang dari data yang sudah ada
            if (group === 'metric' && lastJson) {
                renderChart(lastJson);
            }
        });
    });

    // =========================================
    // AMBIL DATA & RENDER
    // =========================================
    document.getElementById('btnTampilkan').addEventListener('click', function () {
        const params = new URLSearchParams({
            mode: filterState.mode,
            granularitas: filterState.granularitas,
            kategori: document.getElementById('kategori').value,
            produk: document.getElementById('produk').value,
            id_cabang: document.getElementById('id_cabang').value,
            tanggal_mulai: document.getElementById('tanggal_mulai').value,
            tanggal_selesai: document.getElementById('tanggal_selesai').value,
        });

        fetch(`{{ route('superadmin.analisis-tren.data') }}?${params}`)
            .then(res => res.json())
            .then(json => {
                lastJson = json;
                renderChart(json);
                renderTable(json);
            })
            .catch(err => console.error('Gagal ambil data tren:', err));
    });

    const palet = ['#609966', '#88B788', '#A3C9A8', '#C1E1C1', '#D9EED9'];

    function renderChart(json) {
        const ctx = document.getElementById('chartTren').getContext('2d');
        if (chart) chart.destroy();

        const isRp = filterState.metric === 'rp';

        chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: json.periodes,
                datasets: json.datasets.map((d, i) => ({
                    label: d.label,
                    data: isRp ? d.rp : d.qty,
                    tension: 0.35,
                    borderWidth: 3,
                    borderColor: palet[i % palet.length],
                    pointRadius: 4,
                    pointBackgroundColor: palet[i % palet.length],
                    pointBorderColor: palet[i % palet.length],
                    fill: false,
                })),
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom', labels: { color: '#609966' } },
                    title: {
                        display: true,
                        text: isRp ? 'Grafik Tren Penjualan (Rp)' : 'Grafik Tren Penjualan (Qty)',
                        color: '#609966',
                        font: { size: 16, weight: 'bold' },
                    },
                },
                scales: {
                    x: {
                        ticks: { color: '#609966' },
                        grid: { color: '#e0e0e0' },
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#609966',
                            callback: function (value) {
                                return isRp
                                    ? 'Rp ' + value.toLocaleString('id-ID')
                                    : value.toLocaleString('id-ID') + ' unit';
                            },
                        },
                        grid: { color: '#e0e0e0' },
                    },
                },
            },
        });
    }

    function renderTable(json) {
        const tbody = document.querySelector('#tabelTren tbody');
        tbody.innerHTML = '';

        if (json.table.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Data tidak ditemukan</td></tr>';
            return;
        }

        json.table.forEach(function (row) {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${row.periode}</td>
                <td>${row.label}</td>
                <td>${row.nama_cabang}</td>
                <td>${row.qty_terjual}</td>
                <td>${Number(row.total_penjualan).toLocaleString('id-ID')}</td>
            `;
            tbody.appendChild(tr);
        });
    }

});
</script>
@endpush