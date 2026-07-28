@extends('layouts.superadmin')

@section('title', 'Analisis Keuntungan Produk - Adhi Jaya Tani')

@section('topbar-search')
<form id="topbarSearchForm" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search" onsubmit="return false;">
    <div class="input-group">
        <input type="text" id="topbarSearchInput" class="form-control bg-light border small" placeholder="Cari produk..."
            aria-label="Search" aria-describedby="basic-addon2">
        <div class="input-group-append">
            <button class="btn btn-primary" type="button" id="topbarSearchBtn">
                <i class="fas fa-search fa-sm"></i>
            </button>
        </div>
    </div>
</form>
@endsection

@push('styles')
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css" rel="stylesheet">
@endpush

@section('content')

    <!-- Page Heading + Export -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
            Analisis Keuntungan Produk
        </h1>

        <div class="dropdown">
            <button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
                <i class="fas fa-file-export mr-1"></i> Export
            </button>
            <div class="dropdown-menu dropdown-menu-right shadow">
                <a class="dropdown-item" href="{{ route('superadmin.analisis-keuntungan.export-pdf', request()->query()) }}">
                    <i class="fas fa-file-pdf mr-2 text-danger"></i>
                    Export PDF
                </a>
                <a class="dropdown-item" href="{{ route('superadmin.analisis-keuntungan.export-excel', request()->query()) }}">
                    <i class="fas fa-file-excel mr-2 text-success"></i>
                    Export Excel
                </a>
            </div>
        </div>
    </div>

    <!-- FILTER -->
    <div class="card shadow mb-4 card-header-transaksi">
        <div class="card-body">

            <h5 class="font-weight-bold mb-3 text-primary">
                <i class="fas fa-filter mr-1"></i>
                Filter Keuntungan Produk
            </h5>

            <form method="GET" action="{{ route('superadmin.analisis-keuntungan') }}">
                <div class="form-row align-items-end">

                    <!-- Dari Tanggal -->
                    <div class="form-group col-md-3">
                        <label>Dari Tanggal</label>
                        <input type="date" name="tanggal_mulai" class="form-control"
                               value="{{ request('tanggal_mulai') }}">
                    </div>

                    <!-- Sampai Tanggal -->
                    <div class="form-group col-md-3">
                        <label>Sampai Tanggal</label>
                        <input type="date" name="tanggal_selesai" class="form-control"
                               value="{{ request('tanggal_selesai') }}">
                    </div>

                    <!-- Cabang -->
                    <div class="form-group col-md-3">
                        <label>Cabang</label>
                        <select name="id_cabang" class="form-control">
                            <option value="">Semua Cabang</option>
                            @foreach($cabangList as $cabang)
                                <option value="{{ $cabang->id_cabang }}"
                                    {{ request('id_cabang') == $cabang->id_cabang ? 'selected' : '' }}>
                                    {{ $cabang->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Kategori Produk -->
                    <div class="form-group col-md-2">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoriList as $kategori)
                                <option value="{{ $kategori->id_kategori }}"
                                    {{ request('kategori') == $kategori->id_kategori ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Button -->
                    <div class="form-group col-md-1">
                        <label class="d-block">&nbsp;</label>
                        <button type="submit" class="btn btn-primary btn-block" title="Terapkan Filter">
                            <i class="fas fa-filter"></i>
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <!-- CARD SUMMARY -->
    <div class="row">

        <!-- Total Produk -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Produk Terjual
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $analisis->count() }}
                            </div>
                        </div>
                        <div class="icon-circle bg-primary">
                            <i class="fas fa-box text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Terjual -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Item Terjual
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($analisis->sum('total_terjual')) }}
                            </div>
                        </div>
                        <div class="icon-circle bg-success">
                            <i class="fas fa-shopping-cart text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Keuntungan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Keuntungan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp {{ number_format($analisis->sum('keuntungan_total'),0,',','.') }}
                            </div>
                        </div>
                        <div class="icon-circle bg-info">
                            <i class="fas fa-wallet text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Margin Rata-rata -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Margin Rata-rata
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($analisis->avg('margin'),1) }}%
                            </div>
                        </div>
                        <div class="icon-circle bg-warning">
                            <i class="fas fa-chart-line text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- TABLE -->
    <div class="card shadow mb-4">

        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="font-weight-bold m-0 text-primary">
                Daftar Keuntungan Produk
            </h6>
            <div class="d-flex align-items-center">
                <span class="mr-2 text-gray-600">Total Data:</span>
                <span class="badge badge-primary px-3 py-2">
                    {{ $analisis->count() }}
                </span>
            </div>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <!-- id="tableKeuntungan" dipakai DataTables untuk show entries + pencarian + sorting abjad -->
                <table class="table table-bordered table-hover" id="tableKeuntungan" width="100%" cellspacing="0">

                    <thead class="thead-light">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Cabang</th>
                            <th>Total Terjual</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th>Keuntungan / Item</th>
                            <th>Keuntungan Total</th>
                            <th>Margin</th>
                            <th>Stok Saat Ini</th>
                            <th>Periode</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($analisis as $item)

                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td><strong>{{ $item->nama_produk }}</strong></td>
                            <td>{{ $item->nama_kategori }}</td>
                            <td>{{ $item->nama_cabang ?? 'Semua Cabang' }}</td>
                            <td class="text-center">{{ number_format($item->total_terjual) }}</td>
                            <td>Rp {{ number_format($item->harga_beli,0,',','.') }}</td>
                            <td>Rp {{ number_format($item->harga_jual,0,',','.') }}</td>
                            <td class="text-success font-weight-bold">
                                Rp {{ number_format($item->keuntungan_per_item,0,',','.') }}
                            </td>
                            <td class="text-primary font-weight-bold">
                                Rp {{ number_format($item->keuntungan_total,0,',','.') }}
                            </td>
                            <td class="text-center">
                                @if($item->margin >= 30)
                                    <span class="badge badge-success">{{ number_format($item->margin,1) }}%</span>
                                @elseif($item->margin >= 15)
                                    <span class="badge badge-warning">{{ number_format($item->margin,1) }}%</span>
                                @else
                                    <span class="badge badge-danger">{{ number_format($item->margin,1) }}%</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($item->stok <= 5)
                                    <span class="badge badge-danger">{{ $item->stok }}</span>
                                @elseif($item->stok <= 15)
                                    <span class="badge badge-warning">{{ $item->stok }}</span>
                                @else
                                    <span class="badge badge-success">{{ $item->stok }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if(request('periode'))
                                    {{ ucfirst(str_replace('_', ' ', request('periode'))) }}
                                @else
                                    Semua Periode
                                @endif
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="12" class="text-center text-muted py-4">
                                Data keuntungan produk tidak ditemukan
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection

@push('scripts')
<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- DataTables (show entries + pencarian + sorting abjad) -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>

<script>
    $(document).ready(function () {

        // Aktifkan DataTables pada tabel Keuntungan Produk:
        // - "Show X entries" (dropdown jumlah baris per halaman)
        // - Kotak pencarian bawaan DataTables ('f') sebagai satu-satunya pencarian tabel
        // - Pengurutan abjad (klik header kolom, default urut abjad Nama Produk)
        var tableKeuntungan = $('#tableKeuntungan').DataTable({
            // Bungkus tiap elemen (length, table, info, pagination) dengan row/col Bootstrap
            // supaya "Show entries" tidak tumpang tindih dengan tabel. Tanpa 'f' = tanpa kotak
            // search bawaan di dalam card tabel, karena pencarian sudah difungsikan lewat
            // kotak "Cari..." di Topbar.
            dom: "<'row mb-2'<'col-sm-12 col-md-4'l><'col-sm-12 col-md-8'>>" +
                 "<'row'<'col-sm-12't>>" +
                 "<'row mt-2'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
            pageLength: 10,
            order: [[1, 'asc']], // urut abjad berdasarkan kolom "Nama Produk"
            columnDefs: [
                { orderable: false, targets: 0 } // kolom "No" tidak perlu di-sort
            ],
            language: {
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data yang ditampilkan",
                infoFiltered: "(disaring dari _MAX_ total data)",
                zeroRecords: "Data tidak ditemukan",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Berikutnya"
                }
            },
            // Nomor urut "No" selalu 1, 2, 3, ... mengikuti urutan/hasil filter yang tampil
            drawCallback: function () {
                this.api().column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
                    cell.innerHTML = i + 1;
                });
            }
        });

        // Fungsikan kotak "Cari..." di Topbar sebagai pencarian tabel Keuntungan Produk
        // (mencari berdasarkan seluruh kolom tabel, bukan hanya nama produk)
        $('#topbarSearchInput').on('keyup', function () {
            tableKeuntungan.search(this.value).draw();
        });

        $('#topbarSearchBtn').on('click', function () {
            tableKeuntungan.search($('#topbarSearchInput').val()).draw();
        });

    });
</script>
@endpush