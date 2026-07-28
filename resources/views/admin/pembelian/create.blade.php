@extends('layouts.admin')

@section('title', 'Adhi Jaya Tani - Catat Transaksi Pembelian')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@section('content')

@php
    $user = auth()->user();
    $isSuperAdmin = $user->role === 'Super Admin';
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 text-gray-800 font-weight-bold mb-0">Catat Transaksi Pembelian</h1>
</div>

<!-- ================= HEADER ================= -->
<div class="card shadow mb-4">
    <div class="card-body">

        @if($prefillPO)
            <div class="alert alert-info">
                <i class="fas fa-info-circle mr-1"></i>
                Mencatat pembelian dari <strong>PO {{ $prefillPO['kode_po'] }}</strong>.
                Sesuaikan jumlah produk dengan kondisi fisik barang yang benar-benar diterima.
            </div>
            <input type="hidden" id="id_po" value="{{ $prefillPO['id_po'] }}">
        @endif

        <div class="form-row">

            <!-- KODE -->
            <div class="form-group col-md-4">
                <label>Kode Transaksi</label>
                <input type="text" class="form-control"
                    id="kode_transaksi"
                    name="kode_transaksi"
                    value="{{ $kodeTransaksi }}"
                    readonly>
            </div>

            <!-- CATATAN -->
            <div class="form-group col-md-8">
                <label>Catatan</label>
                <input type="text"
                       class="form-control"
                       id="catatan_transaksi"
                       placeholder="Catatan tambahan...">
            </div>

        </div>

        <div class="form-row mt-2">

            <!-- TANGGAL -->
            <div class="form-group col-md-3">
                <label>Tanggal</label>
                <input type="text"
                       class="form-control bg-light"
                       id="tgl_transaksi"
                       value="{{ date('Y-m-d') }}"
                       readonly>
            </div>

            <!-- SUPPLIER -->
            <div class="form-group col-md-4">
                <label>Supplier</label>
                <select class="form-control" id="supplier" {{ $prefillPO ? 'disabled' : '' }} required>
                    <option value="">-- Pilih Supplier --</option>
                    @foreach($suppliers as $s)
                        <option value="{{ $s->id_supplier }}"
                            {{ $prefillPO && $prefillPO['id_supplier'] == $s->id_supplier ? 'selected' : '' }}>
                            {{ $s->nama_supplier }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- CABANG (ROLE BASED) -->
            <div class="form-group col-md-5" id="cabangField">

                <label>Cabang</label>

                @if($isSuperAdmin)
                    <select class="form-control" id="id_cabang" name="id_cabang">
                        <option value="">-- Pilih Cabang --</option>
                        @foreach($cabang as $c)
                            <option value="{{ $c->id_cabang }}"
                                {{ $prefillPO && $prefillPO['id_cabang'] == $c->id_cabang ? 'selected' : '' }}>
                                {{ $c->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                @else
                    <input type="text"
                           class="form-control bg-light"
                           value="{{ $user->cabang->nama_cabang ?? '-' }}"
                           readonly>

                    <input type="hidden"
                           id="id_cabang"
                           name="id_cabang"
                           value="{{ $user->id_cabang }}">
                @endif

            </div>

        </div>

    </div>
</div>

<!-- ================= BODY ================= -->
<div class="row">

   <!-- FORM PRODUK -->
    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header">
                <strong>Tambah Produk</strong>
            </div>

            <div class="card-body">

                <form id="formTambahProduk">

                    <div class="form-group">
                        <label>Produk</label>
                        <select class="form-control select2" id="kode_produk">
                            <option value="">-- Pilih Produk --</option>
                            @foreach($produk as $p)
                                <option value="{{ $p->kode_produk }}"
                                        data-harga="{{ $p->harga_beli }}"
                                        data-nama="{{ $p->nama_produk }}">
                                    {{ $p->kode_produk }} - {{ $p->nama_produk }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jumlah</label>
                        <input type="number" class="form-control" id="jumlah" min="1" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Beli</label>
                        <input type="number" class="form-control" id="harga_beli" min="0" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        Tambah
                    </button>

                </form>

            </div>
        </div>
    </div>

    <!-- TABEL -->
    <div class="col-md-8">
        <div class="card shadow mb-4">

            <div class="card-header">
                <strong>Daftar Produk</strong>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered" id="tabelTransaksi">
                        <thead class="thead-light">
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <div class="mt-3 p-3 text-right"
                     style="background:#EBF2E8; font-weight:bold; font-size:2rem;">
                    Total Bayar: <span id="totalBayar">Rp 0,-</span>
                </div>

                <div class="mt-3 text-right">
                    <button class="btn btn-primary" id="btnSimpan">Simpan</button>
                    <button class="btn btn-warning" id="btnReset">Reset</button>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
window.BASE_URL = "{{ url('/admin') }}";
window.STORE_URL = "{{ route('admin.pembelian.store') }}";
</script>

<script src="{{ asset('js/pembelian.js') }}"></script>

<script>
$(document).ready(function () {

    $('#kode_produk').select2({
        placeholder: "Cari produk...",
        allowClear: true,
        width: "100%"
    });

    $('#kode_produk').on('change', function () {
        let harga = $(this).find(':selected').data('harga');
        $('#harga_beli').val(harga ?? 0);
    });

    let role = "{{ auth()->user()->role ?? '' }}";

    if (role === 'Admin') {
        $('#cabangField').hide();
    } else {
        $('#cabangField').show();
    }

    // ========================
    // PREFILL DARI PURCHASE ORDER
    // ========================
    @if($prefillPO)
        const produkPO = @json($prefillPO['produk']);

        produkPO.forEach(function (item) {
            const index = daftarProduk.findIndex(p => p.kode === item.kode_produk);

            if (index !== -1) {
                daftarProduk[index].jumlah += item.jumlah;
            } else {
                daftarProduk.push({
                    kode:   item.kode_produk,
                    nama:   item.nama_produk,
                    jumlah: item.jumlah,
                    harga:  item.harga_beli
                });
            }
        });

        updateTabel();
        $('#formTambahProduk').closest('.card').hide();
    @endif

});
</script>

<script>
window.BASE_URL = "{{ url('/admin') }}";
window.STORE_URL = "{{ route('admin.pembelian.store') }}";
window.CREATE_URL = "{{ route('admin.pembelian.create') }}";
</script>


@endpush