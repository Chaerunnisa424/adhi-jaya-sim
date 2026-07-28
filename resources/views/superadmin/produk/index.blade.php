@extends('layouts.superadmin')

@section('title', 'Adhi Jaya Tani - Data Produk')

@push('styles')
    <!-- DataTables CSS -->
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
            <i class="fas fa-box mr-2"></i> Data Produk
        </h1>

        <div>
            <a href="{{ route('superadmin.produk.create') }}"
            class="btn btn-primary btn-sm shadow-sm">
                <i class="fas fa-plus fa-sm mr-2"></i>
                Tambah Produk
            </a>
            <a href="{{ route('superadmin.produk.barcode') }}"
            class="btn btn-outline-primary btn-sm shadow-sm">
                <i class="fas fa-barcode fa-sm mr-2"></i>
                Cetak Barcode
            </a>
        </div>
    </div>

    <!-- Sort -->
    <select id="sortProduk"
            class="form-control mb-3"
            style="width: 200px;">
        <option value="1-asc">Nama A-Z</option>
        <option value="1-desc">Nama Z-A</option>
        <option value="7-desc">Harga Tertinggi</option>
    </select>

    <!-- Tabel -->
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list mr-2"></i>
                Daftar Produk
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover" id="dataTable">

                    <thead class="thead-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Produk</th>
                            <th>Kode Produk</th>
                            <th>Barcode</th>
                            <th>Supplier</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Harga Beli (Rp)</th>
                            <th>Harga Jual (Rp)</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse ($produk as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->nama_produk }}</td>

                            <td>{{ $item->kode_produk }}</td>

                            <td>{{ $item->barcode ?? '-' }}</td>

                            <td>{{ $item->nama_supplier ?? '-' }}</td>

                            <td>{{ $item->nama_kategori ?? '-' }}</td>

                            <td>{{ $item->nama_satuan ?? '-' }}</td>

                            <td>
                                Rp {{ number_format($item->harga_beli ?? 0, 0, ',', '.') }}
                            </td>

                            <td>
                                Rp {{ number_format($item->harga_jual ?? 0, 0, ',', '.') }}
                            </td>

                            <td>

                                <a href="{{ route('superadmin.produk.edit', $item->id_produk) }}"
                                   class="btn btn-warning btn-sm text-white">
                                    <i class="fas fa-edit"></i>
                                </a>

                                {{-- <button type="button"
                                        class="btn btn-danger btn-sm"
                                        onclick="hapusProduk('{{ $item->id_produk }}')">
                                    <i class="fas fa-trash"></i>
                                </button> --}}

                                <form id="formHapus-{{ $item->id_produk }}"
                                      action="{{ route('superadmin.produk.destroy', $item->id_produk) }}"
                                      method="POST"
                                      class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10"
                                class="text-center text-muted py-4">

                                <i class="fas fa-box-open mr-2"></i>
                                Belum ada data produk.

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

    <!-- Page level plugins -->
    <script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    function hapusProduk(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus produk ini?',
            text: 'Data yang dihapus tidak bisa dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'OK',
            cancelButtonText: 'Batal',
            customClass: {
                confirmButton: 'btn btn-primary mx-2 swal-btn',
                cancelButton: 'btn btn-primary mx-2 swal-btn'
            },
            buttonsStyling: false
        }).then((result) => {

            if (result.isConfirmed) {

                Swal.fire({
                    title: 'Terhapus!',
                    text: 'Produk berhasil dihapus.',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    customClass: {
                        confirmButton: 'btn btn-primary swal-btn'
                    },
                    buttonsStyling: false
                }).then(() => {
                    document.getElementById('formHapus-' + id).submit();
                });

            } else if (result.dismiss === Swal.DismissReason.cancel) {

                Swal.fire({
                    title: 'Dibatalkan',
                    text: 'Penghapusan produk dibatalkan.',
                    icon: 'info',
                    confirmButtonText: 'OK',
                    customClass: {
                        confirmButton: 'btn btn-primary swal-btn'
                    },
                    buttonsStyling: false
                });

            }

        });
    }
    </script>

    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script>
    $(document).ready(function () {

        var table = $('#dataTable').DataTable({
            "dom": 'lrtip',
            "order": [[1, "asc"]],
            "columnDefs": [
                { "orderable": false, "targets": [0, 7] }
            ]
        });

        // AUTO NUMBERING
        table.on('order.dt search.dt', function () {
            table.column(0, { search: 'applied', order: 'applied' }).nodes()
                .each(function (cell, i) {
                    cell.innerHTML = i + 1;
                });
        }).draw();

        // DROPDOWN SORT
        $('#sortProduk').on('change', function () {
            var val = $(this).val().split('-');
            table.order([parseInt(val[0]), val[1]]).draw();
        });

        // HUBUNGKAN SEARCH TOPBAR KE DATATABLE
        $('#topbarSearch').on('keyup', function () {
            table.search(this.value).draw();
        });

    });
    </script>

@endpush