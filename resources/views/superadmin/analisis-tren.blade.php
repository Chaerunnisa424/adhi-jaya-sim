<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Adhi Rekso - Superadmin</title>

    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">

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
</head>

<body id="page-top">

    <div id="wrapper">

        <!-- ============================================================ -->
        <!-- SIDEBAR                                                       -->
        <!-- ============================================================ -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/superadmin/dashboard') }}">
                <div class="sidebar-brand-text mx-3">Adhi Jaya Tani</div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">MASTER DATA</div>

            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/kategoriproduk') }}">
                    <i class="fas fa-tags"></i><span>Kategori Produk</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/produk') }}">
                    <i class="fas fa-box-open"></i><span>Data Produk</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/supplier') }}">
                    <i class="fas fa-truck-loading"></i><span>Data Supplier</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/user') }}">
                    <i class="fas fa-users"></i><span>Data User</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/cabang') }}">
                    <i class="fas fa-building"></i><span>Data Cabang</span>
                </a>
            </li>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">TRANSAKSI</div>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePembelian" aria-expanded="true" aria-controls="collapsePembelian">
                    <i class="fas fa-shopping-basket"></i><span>Pembelian</span>
                </a>
                <div id="collapsePembelian" class="collapse" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Kelola Pembelian:</h6>
                        <a class="collapse-item" href="{{ url('/superadmin/pembelian/create') }}">Catat Transaksi</a>
                        <a class="collapse-item" href="{{ url('/superadmin/pembelian') }}">Daftar Transaksi</a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePenjualan" aria-expanded="true" aria-controls="collapsePenjualan">
                    <i class="fas fa-cash-register"></i><span>Penjualan</span>
                </a>
                <div id="collapsePenjualan" class="collapse" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Kelola Penjualan:</h6>
                        <a class="collapse-item" href="{{ url('/superadmin/penjualan/create') }}">Catat Transaksi</a>
                        <a class="collapse-item" href="{{ url('/superadmin/penjualan') }}">Daftar Transaksi</a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/pengeluaran') }}">
                    <i class="fas fa-money-bill-wave"></i><span>Pengeluaran</span>
                </a>
            </li>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">LAPORAN</div>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLaporan" aria-expanded="true" aria-controls="collapseLaporan">
                    <i class="fas fa-file-alt"></i><span>Laporan Transaksi</span>
                </a>
                <div id="collapseLaporan" class="collapse" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ url('/superadmin/laporan/LaporanPembelian') }}">Laporan Pembelian</a>
                        <a class="collapse-item" href="{{ url('/superadmin/laporan/LaporanPenjualan') }}">Laporan Penjualan</a>
                        <a class="collapse-item" href="{{ url('/superadmin/laporan/LaporanPengeluaran') }}">Laporan Pengeluaran</a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/laporan/Laporan-labarugi') }}">
                    <i class="fas fa-chart-line"></i><span>Laporan Laba & Rugi</span>
                </a>
            </li>

            <hr class="sidebar-divider d-none d-md-block">
            <div class="sidebar-heading">ANALISIS</div>

            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/analisis-keuntungan') }}">
                    <i class="fas fa-balance-scale"></i><span>Keuntungan Produk</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/superadmin/analisis-permintaan') }}">
                    <i class="fas fa-chart-bar"></i><span>Prediksi Permintaan Produk</span>
                </a>
            </li>
            <li class="nav-item active">
                <a class="nav-link" href="{{ url('/superadmin/analisis-tren') }}">
                    <i class="fas fa-chart-area"></i><span>Tren Penjualan</span>
                </a>
            </li>

        </ul>
        <!-- ===================== END SIDEBAR ===================== -->

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                <!-- ============================================================ -->
                <!-- TOPBAR                                                        -->
                <!-- ============================================================ -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border small" placeholder="Cari..." aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button"><i class="fas fa-search fa-sm"></i></button>
                            </div>
                        </div>
                    </form>

                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-bell fa-fw"></i>
                                <span class="badge badge-danger badge-counter">3+</span>
                            </a>
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in">
                                <h6 class="dropdown-header">Alerts Center</h6>
                            </div>
                        </li>
                        <div class="topbar-divider d-none d-sm-block"></div>
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Super Admin</span>
                                <img class="img-profile rounded-circle" src="{{ asset('img/undraw_profile.svg') }}">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">
                                <a class="dropdown-item" href="{{ route('superadmin.profile.index') }}">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>Profile
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- ===================== END TOPBAR ===================== -->

                <!-- ============================================================ -->
                <!-- KONTEN HALAMAN                                                -->
                <!-- ============================================================ -->
                <div class="container-fluid">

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

                </div>
                <!-- ===================== END KONTEN ===================== -->

            </div>

            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Chaerunnisa Salsabila 2026</span>
                    </div>
                </div>
            </footer>

        </div>
    </div>

    <a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

    <div class="modal fade" id="logoutModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Keluar dari Aplikasi?</h5>
                    <button class="close" type="button" data-dismiss="modal"><span>×</span></button>
                </div>
                <div class="modal-body">Pilih logout jika ingin keluar dari aplikasi.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <a class="btn btn-primary" href="/">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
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

</body>
</html>