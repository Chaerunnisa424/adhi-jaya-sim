@extends('layouts.admin')

@section('title', (Auth::user()->cabang->nama_cabang ?? '') . ' - Data Produk')

@push('styles')
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
@endpush

@section('topbar-search')
    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search"
        onsubmit="return false;">

        <div class="input-group">

            <input type="text"
                id="topbarSearch"
                class="form-control bg-light border small"
                placeholder="Cari produk / kode..."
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
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-box mr-2" style="color: var(--hijau-1);"></i>
            Data Produk
        </h1>
    </div>

    <!-- Sort -->
    <select id="sortProduk"
            class="form-control mb-3"
            style="width:200px;">
        <option value="1-asc">Nama A-Z</option>
        <option value="1-desc">Nama Z-A</option>
        <option value="6-desc">Harga Tertinggi</option>
    </select>

    <!-- Card -->
    <div class="card card-shadow-hijau mb-4">

        <div class="card-header card-header-hijau py-3">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-list mr-2"></i>
                Daftar Produk
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover"
                       id="dataTable">

                    <thead class="thead-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Produk</th>
                            <th>Kode Produk</th>
                            <th>Supplier</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Harga Beli (Rp)</th>
                            <th>Harga Jual (Rp)</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($produk as $item)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->nama_produk }}</td>

                            <td>{{ $item->kode_produk }}</td>

                            <td>{{ $item->nama_supplier ?? '-' }}</td>

                            <td>{{ $item->nama_kategori ?? '-' }}</td>

                            <td>{{ $item->nama_satuan ?? '-' }}</td>

                            <td>
                                Rp {{ number_format($item->harga_beli,0,',','.') }}
                            </td>

                            <td>
                                Rp {{ number_format($item->harga_jual,0,',','.') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8"
                                class="text-center text-muted py-4">

                                <i class="fas fa-box-open mr-2"></i>
                                Belum ada data produk.

                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3 text-muted small">
                Total Produk : {{ $produk->count() }}
            </div>

        </div>

    </div>

@endsection

@push('scripts')
    <script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>

    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <script>
    $(document).ready(function () {

        // Hindari error Cannot reinitialise DataTable
        if ($.fn.DataTable.isDataTable('#dataTable')) {
            $('#dataTable').DataTable().destroy();
        }

        var table = $('#dataTable').DataTable({
            dom: 'lrtip',
            order: [[1, 'asc']],
            columnDefs: [
                { orderable: false, targets: [0] }
            ],
            language: {
                paginate: {
                    previous: "Previous",
                    next: "Next"
                }
            }
        });

        // Auto numbering
        table.on('order.dt search.dt', function () {
            table.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        // Dropdown sort
        $('#sortProduk').on('change', function () {
            let val = $(this).val().split('-');
            table.order([
                parseInt(val[0]),
                val[1]
            ]).draw();
        });

        // Search dari topbar
        $('#topbarSearch').on('keyup', function () {
            table.search($(this).val()).draw();
        });

    });
    </script>
@endpush