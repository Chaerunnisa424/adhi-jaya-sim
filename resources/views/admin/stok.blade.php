@extends('layouts.admin')

@section('title', (Auth::user()->cabang->nama_cabang ?? '') . ' - Data Stok')

@section('topbar-search')
    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
        <div class="input-group">
            <input type="text" class="form-control bg-light border small" placeholder="Cari..."
                aria-label="Search" aria-describedby="basic-addon2">

            <div class="input-group-append">
                <button class="btn btn-primary" type="button">
                    <i class="fas fa-search fa-sm"></i>
                </button>
            </div>
        </div>
    </form>
@endsection

@section('content')

    @php
        $user = auth()->user();
        $cabangLogin = $user->cabang;
    @endphp

    <!-- TITLE -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800 font-weight-bold mb-0">
            <i class="fas fa-boxes mr-2"></i>
            Stok Cabang: {{ $cabangLogin->nama_cabang ?? '-' }}
        </h1>
    </div>

    <!-- CARD -->
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list mr-2"></i> Stok Produk
            </h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered" id="dataTable">

                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Stok</th>
                            <th>Stok Minimum</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($stok as $i => $s)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $s->nama_produk }}</td>

                            <!-- STOK -->
                            <td class="{{ $s->stok <= $s->stok_minimum ? 'text-danger font-weight-bold' : '' }}">
                                {{ $s->stok }}
                            </td>

                            <!-- STOK MINIMUM -->
                            <td>
                                {{ $s->stok_minimum }}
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
                            <td colspan="5" class="text-center text-muted">
                                Tidak ada data stok untuk cabang ini
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>

    </div>

@endsection