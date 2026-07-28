@extends('layouts.superadmin')

@section('title', 'Adhi Rekso - Daftar Pengeluaran')

@push('styles')
<style>
    .detail-table th { width: 140px; }
</style>
@endpush

@section('content')

    <!-- PAGE HEADER -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
            Daftar Pengeluaran
        </h1>

        <a href="{{ route('superadmin.pengeluaran.create') }}"
           class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus mr-1"></i> Tambah Pengeluaran
        </a>
    </div>

    <!-- FILTER -->
    <div class="card shadow mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('superadmin.pengeluaran.index') }}">
                <div class="form-row align-items-end">

                    <!-- TANGGAL -->
                    <div class="form-group col-md-3">
                        <label>Tanggal</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                            </div>
                            <input type="date"
                                   name="tgl"
                                   class="form-control"
                                   value="{{ request('tgl') }}">
                        </div>
                    </div>

                    <!-- BUTTON -->
                    <div class="form-group col-md-2">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <!-- TABLE -->
    <div class="card shadow mb-4">

        <!-- HEADER TABLE -->
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                Data Pengeluaran
            </h6>

            <div class="form-inline">
                <label class="mr-2">Show</label>
                <select class="form-control form-control-sm mr-2">
                    <option>5</option>
                    <option>10</option>
                    <option>15</option>
                </select>
                <label>entries</label>
            </div>
        </div>

        <!-- BODY TABLE -->
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered align-middle">

                    <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>

                        {{-- CABANG HANYA SUPER ADMIN --}}
                        @if(auth()->user()->role === 'Super Admin')
                            <th>Cabang</th>
                        @endif

                        <th>Nominal</th>
                        <th class="text-left">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($pengeluaran as $index => $row)
                <tr>

                    <td>{{ $pengeluaran->firstItem() + $index }}</td>

                    <td>{{ $row->tgl_pengeluaran }}</td>

                    <td>
                        <span class="badge badge-secondary">
                            {{ $row->kategori }}
                        </span>
                    </td>

                    {{-- CABANG ONLY SUPER ADMIN --}}
                    @if(auth()->user()->role === 'Super Admin')
                        <td>
                            <span class="badge badge-info">
                                {{ $row->cabang->nama_cabang ?? '-' }}
                            </span>
                        </td>
                    @endif

                    <td class="font-weight-bold text-success">
                        Rp {{ number_format($row->nominal, 0, ',', '.') }}
                    </td>

                    <td class="text-left">

                        <button class="btn btn-sm btn-info p-1 btn-detail"
                            data-tgl="{{ $row->tgl_pengeluaran }}"
                            data-kategori="{{ $row->kategori }}"
                            data-keterangan="{{ $row->keterangan }}"
                            data-nominal="{{ $row->nominal }}"
                            data-user="{{ $row->user->nama ?? '-' }}"
                            data-cabang="{{ $row->cabang->nama_cabang ?? '-' }}"
                            style="background-color:#558049; color:#fff; border:none;"
                            title="Detail">
                            <i class="fas fa-eye"></i>
                        </button>

                        <a href="{{ route('superadmin.pengeluaran.edit', $row->id_pengeluaran) }}"
                        class="btn btn-sm btn-warning p-1"
                        title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>

                        {{-- <form action="{{ route('superadmin.pengeluaran.destroy', $row->id_pengeluaran) }}"
                            method="POST"
                            class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger p-1"
                                    onclick="return confirm('Hapus data ini?')"
                                    title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form> --}}

                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        Tidak ada data pengeluaran
                    </td>
                </tr>
                @endforelse
                </tbody>

                </table>
            </div>

            <!-- PAGINATION -->
            <div class="d-flex justify-content-between mt-3">

                <div>
                    Showing {{ $pengeluaran->firstItem() ?? 0 }}
                    to {{ $pengeluaran->lastItem() ?? 0 }}
                    of {{ $pengeluaran->total() ?? 0 }} entries
                </div>

                {{ $pengeluaran->links('pagination::bootstrap-4') }}

            </div>

        </div>
    </div>

    <!-- ========================= -->
    <!-- MODAL DETAIL PENGELUARAN -->
    <!-- ========================= -->
    <div class="modal fade" id="modalDetailPengeluaran" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header bg-gradient-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-receipt mr-2"></i>
                        Detail Pengeluaran
                    </h5>

                    <button type="button"
                            class="close text-white"
                            data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <table class="table table-borderless detail-table">

                        <tr>
                            <th>Tanggal</th>
                            <td id="d_tgl"></td>
                        </tr>

                        <tr>
                            <th>Kategori</th>
                            <td id="d_kategori"></td>
                        </tr>

                        <tr>
                            <th>Keterangan</th>
                            <td id="d_keterangan"></td>
                        </tr>

                        <tr class="row-nominal">
                            <th>Nominal</th>
                            <td id="d_nominal" class="nominal-value"></td>
                        </tr>

                        <tr>
                            <th>User</th>
                            <td id="d_user"></td>
                        </tr>

                        <tr>
                            <th>Cabang</th>
                            <td id="d_cabang"></td>
                        </tr>

                    </table>

                </div>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
$(document).on("click", ".btn-detail", function () {

    $("#d_tgl").text($(this).data("tgl"));
    $("#d_kategori").text($(this).data("kategori"));
    $("#d_keterangan").text($(this).data("keterangan"));
    $("#d_user").text($(this).data("user"));
    $("#d_cabang").text($(this).data("cabang"));

    let nominal = $(this).data("nominal") || 0;
    $("#d_nominal").text("Rp " + Number(nominal).toLocaleString("id-ID"));

    $("#modalDetailPengeluaran").modal("show");
});
</script>
@endpush