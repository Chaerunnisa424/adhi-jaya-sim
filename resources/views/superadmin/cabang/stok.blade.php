@extends('layouts.superadmin')

@section('title', 'Adhi Rekso - Stok Cabang: ' . $cabang->nama_cabang)

@section('content')

<!-- TITLE -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 text-gray-800">
        <i class="fas fa-boxes mr-2"></i>
        Stok Cabang: {{ $cabang->nama_cabang }}
    </h1>

    <a href="{{ route('superadmin.cabang.index') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left mr-2"></i> Kembali
    </a>
</div>

<!-- CARD -->
<div class="card shadow mb-4">

    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-list mr-2"></i> Daftar Stok Produk
        </h6>
    </div>

    <div class="card-body">
        <div class="table-responsive">

            <table class="table table-bordered" id="dataTable">

                <!-- HEADER -->
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Stok</th>
                        <th>Stok Minimum</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <!-- BODY -->
                <tbody>
                    @forelse($stok as $i => $s)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $s->nama_produk }}</td>

                        <!-- STOK -->
                        <td class="{{ $s->stok <= $s->stok_minimum ? 'text-danger font-weight-bold' : '' }}">
                            {{ $s->stok }}
                        </td>

                        <!-- STOK MINIMUM + EDIT -->
                        <td>
                        <div class="d-flex align-items-center">

                            <span class="mr-2 font-weight-medium">
                                {{ $s->stok_minimum }}
                            </span>

                            <button type="button"
                                class="btn btn-sm btn-light border-0 editMinimumBtn"
                                data-id="{{ $s->id_stok }}"
                                data-minimum="{{ $s->stok_minimum }}"
                                title="Edit">

                                <i class="fas fa-pen text-secondary"></i>
                            </button>

                        </div>
                    </td>

                        <!-- STATUS -->
                        <td>
                            @if($s->stok <= $s->stok_minimum)
                                <span class="badge badge-danger">
                                    <i class="fas fa-exclamation-triangle mr-1"></i> Menipis
                                </span>
                            @else
                                <span class="badge badge-success">
                                    <i class="fas fa-check mr-1"></i> Aman
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Tidak ada data stok
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>


<!-- ================= MODAL EDIT ================= -->
<div class="modal fade" id="editMinimumModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editMinimumForm" method="POST">
            @csrf

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-edit mr-2"></i> Edit Stok Minimum
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Stok Minimum</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-box"></i>
                                </span>
                            </div>
                            <input type="number"
                                id="edit_minimum"
                                name="stok_minimum"
                                class="form-control"
                                required
                                min="0">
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
<script>
$(document).ready(function(){

    $('.editMinimumBtn').click(function(){

        let id = $(this).data('id');
        let minimum = $(this).data('minimum');

        $('#edit_minimum').val(minimum);

        let url = "{{ route('superadmin.cabang.stok.updateMinimum', ['id' => '__ID__']) }}";
        url = url.replace('__ID__', id);

        $('#editMinimumForm').attr('action', url);

        $('#editMinimumModal').modal('show');
    });

});
</script>
@endpush