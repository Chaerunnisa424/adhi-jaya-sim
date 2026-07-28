@extends('layouts.superadmin')

@section('title', 'Retur Pembelian - Superadmin')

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

    <!-- HEADER -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
            Retur Pembelian
        </h1>

        <a href="{{ route('superadmin.pembelian.index') }}"
           class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

    </div>

    <!-- INFO STATUS -->
    <div class="alert alert-warning shadow-sm">

        <strong>Status Awal :</strong>

        Menunggu Persetujuan Supplier

        <br>

        <small>
            Retur yang disimpan akan memiliki status
            <strong>menunggu</strong>
            sampai supplier memberikan keputusan.
        </small>

    </div>

    <!-- CARD PEMBELIAN -->
    <div class="card shadow mb-4">

        <div class="card-header">

            <h6 class="font-weight-bold text-primary mb-0">
                Informasi Pembelian
            </h6>

        </div>

        <div class="card-body">

            <input type="hidden"
                   id="id_pembelian"
                   value="{{ $pembelian->id_pembelian }}">

            <div class="row">

                <div class="col-md-3">

                    <label>Kode Transaksi</label>

                    <input type="text"
                           class="form-control"
                           value="{{ $pembelian->kode_transaksi }}"
                           readonly>

                </div>

                <div class="col-md-3">

                    <label>Tanggal Pembelian</label>

                    <input type="text"
                           class="form-control"
                           value="{{ $pembelian->tgl_pembelian }}"
                           readonly>

                </div>

                <div class="col-md-3">

                    <label>Supplier</label>

                    <input type="text"
                           class="form-control"
                           value="{{ $pembelian->nama_supplier }}"
                           readonly>

                </div>

                <div class="col-md-3">

                    <label>Tanggal Retur</label>

                    <input type="date"
                           id="tanggal_retur"
                           class="form-control"
                           value="{{ date('Y-m-d') }}">

                </div>

            </div>

        </div>

    </div>

    <!-- DETAIL PRODUK -->
    <div class="card shadow">

        <div class="card-header">

            <h6 class="font-weight-bold text-primary mb-0">
                Pilih Produk Yang Akan Diretur
            </h6>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="thead-light">

                        <tr>
                            <th width="60">Pilih</th>
                            <th>Kode</th>
                            <th>Produk</th>
                            <th width="90">Qty Dibeli</th>
                            <th width="90">Sudah Retur</th>
                            <th width="90">Maks Retur</th>
                            <th width="120">Qty Retur</th>
                            <th width="120">Harga</th>
                            <th width="140">Subtotal</th>
                        </tr>

                    </thead>

                    <tbody id="tabelProdukRetur">

                        {{-- Diisi AJAX dari getPembelian() --}}

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- ALASAN RETUR -->
    <div class="card shadow mt-4">

        <div class="card-header">

            <h6 class="font-weight-bold text-primary mb-0">
                Keterangan Retur
            </h6>

        </div>

        <div class="card-body">

            <textarea
                id="keterangan"
                rows="4"
                class="form-control"
                placeholder="Contoh: barang rusak, kemasan bocor, salah kirim, kadaluarsa, dll"></textarea>

        </div>

    </div>

    <!-- TOTAL -->
    <div class="card border-primary shadow mt-4">

        <div class="card-body">

            <div class="row">

                <div class="col-md-6">

                    <strong>
                        Jumlah Item Diretur :
                    </strong>

                    <span id="jumlahItem">
                        0
                    </span>

                </div>

                <div class="col-md-6 text-right">

                    <h5 class="mb-0 text-danger">

                        Total Retur :

                        <span id="totalRetur">
                            Rp 0
                        </span>

                    </h5>

                </div>

            </div>

        </div>

    </div>

    <!-- BUTTON -->
    <div class="text-right mt-4 mb-5">

        <button
            id="btnSimpanRetur"
            class="btn btn-warning">

            <i class="fas fa-undo"></i>

            Ajukan Retur

        </button>

    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- ROUTE HELPER JS -->
    <script>
        const BASE_URL = "{{ url('/superadmin/pembelian') }}";

        const URL_DETAIL_PEMBELIAN = "{{ route('superadmin.pembelian.show', ['pembelian' => '__ID__']) }}";
        const URL_EDIT_PEMBELIAN   = "{{ route('superadmin.pembelian.edit', ['pembelian' => '__ID__']) }}";
        const URL_UPDATE_PEMBELIAN = "{{ route('superadmin.pembelian.update', ['pembelian' => '__ID__']) }}";

        /* RETUR (IMPORTANT FIX) */
        const URL_RETURN_STORE = "{{ route('superadmin.retur.pembelian.store') }}";
    </script>

    <!-- MAIN JS -->
    <script src="{{ asset('js/superadmin/returpembelian.js') }}"></script>
@endpush