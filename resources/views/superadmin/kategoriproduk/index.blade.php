@extends('layouts.superadmin')

@section('title', 'Adhi Jaya Tani - Data Kategori Produk')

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
                placeholder="Cari kategori..."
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
            <i class="fas fa-tags mr-2"></i> Data Kategori Produk
        </h1>

        <button class="btn btn-primary btn-sm shadow-sm"
                data-toggle="modal"
                data-target="#tambahKategoriModal">
            <i class="fas fa-plus fa-sm mr-2"></i> Tambah Kategori
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    <!-- Tabel -->
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list mr-2"></i> Daftar Kategori Produk
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle" id="dataTable" width="100%">

                    <thead class="thead-light">
                        <tr>
                            <th style="width:5%;">No</th>
                            <th>Nama Kategori</th>
                            <th style="width:15%;">Kode Prefix</th>
                            <th style="width:15%;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse ($kategoriproduk as $index => $item)

                        <tr>
                            <td class="text-center text-muted">{{ $index + 1 }}</td>
                            <td>{{ $item->nama_kategori }}</td>
                            <td>
                                <span class="badge badge-secondary">{{ $item->kode_prefix ?? '-' }}</span>
                            </td>

                            <td>

                                <div class="d-flex flex-wrap" style="gap:4px;">

                                    <button type="button"
                                            class="btn btn-warning btn-sm p-1 editBtn"
                                            data-id="{{ $item->id_kategori }}"
                                            data-nama="{{ $item->nama_kategori }}"
                                            data-prefix="{{ $item->kode_prefix }}"
                                            data-toggle="tooltip" data-placement="top" title="Edit Kategori">
                                        <i class="fas fa-edit"></i>
                                    </button>
{{-- 
                                    <button type="button"
                                            class="btn btn-sm p-1"
                                            style="background-color:#c0392b;color:#fff;border:none;"
                                            onclick="hapusKategori('{{ $item->id_kategori }}')"
                                            data-toggle="tooltip" data-placement="top" title="Hapus Kategori">
                                        <i class="fas fa-trash"></i>
                                    </button> --}}

                                </div>

                                <form id="delete-form-{{ $item->id_kategori }}"
                                      action="{{ route('superadmin.kategoriproduk.delete', $item->id_kategori) }}"
                                      method="POST"
                                      style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Belum ada data kategori.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <!-- Modal Tambah Kategori -->
    <div class="modal fade" id="tambahKategoriModal" tabindex="-1" role="dialog" aria-labelledby="tambahKategoriModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form action="{{ route('superadmin.kategoriproduk.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahKategoriModalLabel">Tambah Kategori Produk</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <!-- Nama Kategori -->
                        <div class="form-group">
                            <label for="nama_kategori">Nama Kategori</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <i class="fas fa-tags"></i>
                                    </span>
                                </div>
                                <input type="text" class="form-control" id="nama_kategori" name="nama_kategori"
                                    placeholder="Masukkan nama kategori" required>
                            </div>
                        </div>

                        <!-- Kode Prefix -->
                        <div class="form-group">
                            <label for="kode_prefix">Kode Prefix</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <i class="fas fa-barcode"></i>
                                    </span>
                                </div>
                                <input type="text" class="form-control text-uppercase" id="kode_prefix" name="kode_prefix"
                                    placeholder="Contoh: FNG" maxlength="10" required>
                            </div>
                            <small class="text-muted">Dipakai untuk membuat kode produk otomatis (contoh: FNG-0001)</small>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary ml-auto">
                            <i class="fas fa-save mr-2"></i> Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <!-- Modal Edit Kategori -->
    <div class="modal fade" id="editKategoriModal" tabindex="-1" role="dialog" aria-labelledby="editKategoriModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editKategoriModalLabel">Edit Kategori Produk</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <!-- Nama Kategori -->
                        <div class="form-group">
                            <label for="edit_nama_kategori">Nama Kategori</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-tags"></i></span>
                                </div>
                                <input type="text" class="form-control" id="edit_nama_kategori" name="nama_kategori" required>
                            </div>
                        </div>

                        <!-- Kode Prefix -->
                        <div class="form-group">
                            <label for="edit_kode_prefix">Kode Prefix</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                </div>
                                <input type="text" class="form-control text-uppercase" id="edit_kode_prefix" name="kode_prefix" maxlength="10" required>
                            </div>
                            <small class="text-muted">Dipakai untuk membuat kode produk otomatis (contoh: FNG-0001)</small>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary ml-auto">
                            <i class="fas fa-save mr-2"></i> Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <script>
        $(function () {

            $('[data-toggle="tooltip"]').tooltip();

            var table = $('#dataTable').DataTable({
                dom: 'lrtip'
            });

            // Search dari topbar
            $('#topbarSearch').on('keyup', function () {
                table.search(this.value).draw();
            });

            // Isi modal edit dari data tombol
            $('.editBtn').on('click', function () {
                var id     = $(this).data('id');
                var nama   = $(this).data('nama');
                var prefix = $(this).data('prefix');

                $('#edit_nama_kategori').val(nama);
                $('#edit_kode_prefix').val(prefix);

                $('#editForm').attr('action', "{{ url('superadmin/kategoriproduk/update') }}/" + id);

                $('#editKategoriModal').modal('show');
            });

        });

        function hapusKategori(id) {
            Swal.fire({
                title: 'Yakin ingin menghapus kategori ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'OK',
                cancelButtonText: 'Batal',
                customClass: {
                    confirmButton: 'btn btn-primary mx-2 swal-btn',
                    cancelButton: 'btn btn-cancel mx-2 swal-btn'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endpush