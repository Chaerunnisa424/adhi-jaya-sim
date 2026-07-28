@extends('layouts.superadmin')

@section('title', 'Adhi Rekso - Data Cabang')

@push('styles')
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
@endpush

@section('topbar-search')
    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
        <div class="input-group">
            <input type="text"
                id="topbarSearch"
                class="form-control bg-light border small"
                placeholder="Cari cabang..."
                aria-label="Search"
                aria-describedby="basic-addon2">
            <div class="input-group-append">
                <button class="btn btn-primary" type="button">
                    <i class="fas fa-search fa-sm"></i>
                </button>
            </div>
        </div>
    </form>
@endsection

@section('content')

<!-- TITLE -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-building mr-2"></i> Data Cabang
    </h1>

    <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah">
        <i class="fas fa-plus mr-2"></i> Tambah Cabang
    </button>
</div>

<!-- CARD -->
<div class="card shadow mb-4">

    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-list mr-2"></i> Daftar Cabang
        </h6>
    </div>

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Gagal menyimpan:</strong>
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="table-responsive">

            <table class="table table-bordered" id="dataTable">

                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Cabang</th>
                        <th>Alamat</th>
                        <th>No Telepon</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($cabang as $i => $c)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $c->nama_cabang }}</td>
                    <td>{{ $c->alamat }}</td>
                    <td>{{ $c->no_telp }}</td>
                    <td>
                        @if($c->trashed())
                            <span class="badge badge-danger">Nonaktif</span>
                        @else
                            <span class="badge badge-success">Aktif</span>
                        @endif
                    </td>
                    <td>

                        <!-- DETAIL (LIHAT STOK CABANG) -->
                        <a href="{{ route('superadmin.cabang.stok', $c->id_cabang) }}"
                            class="btn btn-info btn-sm" title="Lihat Stok Cabang">
                            <i class="fas fa-eye"></i>
                        </a>

                        <!-- EDIT -->
                        <button type="button" class="btn btn-warning btn-sm editBtn"
                            data-id="{{ $c->id_cabang }}"
                            data-nama="{{ $c->nama_cabang }}"
                            data-alamat="{{ $c->alamat }}"
                            data-telp="{{ $c->no_telp }}">
                            <i class="fas fa-edit"></i>
                        </button>

                        @if(!$c->trashed())

                            <!-- Nonaktifkan -->
                            <form id="delete-form-{{ $c->id_cabang }}"
                                action="{{ route('superadmin.cabang.delete', $c->id_cabang) }}"
                                method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="button"
                                        class="btn btn-danger btn-sm"
                                        title="Nonaktifkan Cabang"
                                        onclick="nonaktifkanCabang('{{ $c->id_cabang }}')">
                                    <i class="fas fa-ban"></i>
                                </button>
                            </form>

                        @else

                            <!-- Aktifkan -->
                            <form id="restore-form-{{ $c->id_cabang }}"
                                action="{{ route('superadmin.cabang.restore', $c->id_cabang) }}"
                                method="POST"
                                style="display:inline;">
                                @csrf

                                <button type="button"
                                        class="btn btn-success btn-sm"
                                        title="Aktifkan Cabang"
                                        onclick="aktifkanCabang('{{ $c->id_cabang }}')">
                                    <i class="fas fa-check-circle"></i>
                                </button>
                            </form>

                        @endif

                    </td>
                </tr>
                @endforeach
                </tbody>

            </table>

        </div>
    </div>

</div>


{{--=====================================MODAL TAMBAH===========================================--}}

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('superadmin.cabang.store') }}" method="POST">
            @csrf
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-building mr-2"></i> Tambah Cabang
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <!-- Nama Cabang -->
                    <div class="form-group">
                        <label>Nama Cabang</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-building"></i></span>
                            </div>
                            <input type="text" name="nama_cabang" class="form-control"
                                placeholder="Masukkan nama cabang" required>
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div class="form-group">
                        <label>Alamat</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                            </div>
                            <textarea name="alamat" class="form-control"
                                placeholder="Masukkan alamat"></textarea>
                        </div>
                    </div>

                    <!-- No Telp -->
                    <div class="form-group">
                        <label>No Telepon</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            </div>
                            <input type="text" name="no_telp" class="form-control"
                                placeholder="Masukkan nomor telepon">
                        </div>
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


{{--=====================================MODAL EDIT===========================================--}}

<div class="modal fade" id="editCabangModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-edit mr-2"></i> Edit Cabang
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <!-- Nama Cabang -->
                    <div class="form-group">
                        <label>Nama Cabang</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-building"></i></span>
                            </div>
                            <input type="text" id="edit_nama" name="nama_cabang" class="form-control" required>
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div class="form-group">
                        <label>Alamat</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                            </div>
                            <textarea id="edit_alamat" name="alamat" class="form-control"></textarea>
                        </div>
                    </div>

                    <!-- No Telp -->
                    <div class="form-group">
                        <label>No Telepon</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            </div>
                            <input type="text" id="edit_telp" name="no_telp" class="form-control">
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary ml-auto">
                        <i class="fas fa-save mr-2"></i> Update
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function(){

    $('.editBtn').click(function(){
        let id = $(this).data('id');

        $('#edit_nama').val($(this).data('nama'));
        $('#edit_alamat').val($(this).data('alamat'));
        $('#edit_telp').val($(this).data('telp'));

        let url = "{{ route('superadmin.cabang.update', ['id' => '__ID__']) }}";
        url = url.replace('__ID__', id);

        $('#editForm').attr('action', url);

        $('#editCabangModal').modal('show');
    });

});

function hapusCabang(id) {
    Swal.fire({
        title: 'Yakin hapus?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'OK',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}
</script>

<script>
$(document).ready(function () {
    $('#topbarSearch').on('keyup', function () {
        var value = $(this).val().toLowerCase();
        $('#dataTable tbody tr').each(function () {
            var namaCabang = $(this).find('td:eq(1)').text().toLowerCase();
            $(this).toggle(namaCabang.indexOf(value) > -1);
        });
    });
});
</script>

<script>
function nonaktifkanCabang(id) {
    Swal.fire({
        title: 'Nonaktifkan Cabang?',
        text: 'Cabang tidak akan digunakan sementara.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}

function aktifkanCabang(id) {
    Swal.fire({
        title: 'Aktifkan Cabang?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('restore-form-' + id).submit();
        }
    });
}
</script>
@endpush