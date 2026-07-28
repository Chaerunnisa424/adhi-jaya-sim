@extends('layouts.superadmin')

@section('title', 'Buat Purchase Order - Superadmin')

@section('topbar-search')
    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search"
          method="GET" action="{{ route('superadmin.purchase-order.index') }}">
        <div class="input-group">
            <input type="text"
                name="cari"
                class="form-control bg-light border small"
                placeholder="Cari Kode PO..."
                aria-label="Search">

            <div class="input-group-append">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search fa-sm"></i>
                </button>
            </div>
        </div>
    </form>
@endsection

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Buat Purchase Order</h1>
    <a href="{{ route('superadmin.purchase-order.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('superadmin.purchase-order.store') }}" method="POST" id="formPO">
    @csrf

    <div class="card shadow mb-4">
        <div class="card-header dashboard-card-header">
            <h6 class="font-weight-bold text-primary m-0">Informasi PO</h6>
        </div>
        <div class="card-body">
            <div class="row">

                <div class="col-md-4 form-group">
                    <label>Supplier <span class="text-danger">*</span></label>
                    <select name="id_supplier" id="id_supplier" class="form-control" required>
                        <option value="">-- Pilih Supplier --</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id_supplier }}">
                                {{ $supplier->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 form-group">
                    <label>Cabang Tujuan <span class="text-danger">*</span></label>
                    <select name="id_cabang" class="form-control" required>
                        <option value="">-- Pilih Cabang --</option>
                        @foreach($cabangList as $c)
                            <option value="{{ $c->id_cabang }}">
                                {{ $c->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 form-group">
                    <label>Tanggal PO <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_po" class="form-control"
                           value="{{ date('Y-m-d') }}" required>
                </div>

            </div>

            <div class="form-group">
                <label>Catatan (opsional)</label>
                <textarea name="catatan" class="form-control" rows="2"
                          placeholder="Contoh: mohon dikirim sebelum akhir bulan"></textarea>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header dashboard-card-header">
            <h6 class="font-weight-bold text-primary m-0">Pilih Produk</h6>
        </div>
        <div class="card-body">

            <div id="alertPilihSupplier" class="text-muted">
                Pilih supplier terlebih dahulu untuk menampilkan daftar produknya.
            </div>

            <div class="table-responsive" id="wrapperTabelProduk" style="display:none;">
                <table class="table table-bordered" id="tabelProduk">
                    <thead class="thead-light">
                        <tr>
                            <th width="40">Pilih</th>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th width="120">Jumlah</th>
                            <th width="150">Harga Beli (Rp)</th>
                            <th width="150">Subtotal (Rp)</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyProduk"></tbody>
                </table>
            </div>

            <h5 class="text-right mt-3">
                Total: <span id="totalPo">Rp 0</span>
            </h5>

        </div>
    </div>

    <div class="text-right mb-4">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-paper-plane mr-1"></i> Kirim PO ke Supplier
        </button>
    </div>

</form>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function () {

    const urlProdukSupplier = "{{ route('superadmin.purchase-order.produkSupplier', ['id_supplier' => '__ID__']) }}"
        .replace('__ID__', '');

    // Ambil produk saat supplier dipilih
    $('#id_supplier').on('change', function () {
        const idSupplier = $(this).val();
        $('#tbodyProduk').empty();
        hitungTotal();

        if (!idSupplier) {
            $('#wrapperTabelProduk').hide();
            $('#alertPilihSupplier').show();
            return;
        }

        $.get(urlProdukSupplier + idSupplier, function (produkList) {
            if (!produkList.length) {
                $('#alertPilihSupplier')
                    .text('Supplier ini belum punya produk terdaftar.')
                    .show();
                $('#wrapperTabelProduk').hide();
                return;
            }

            $('#alertPilihSupplier').hide();
            $('#wrapperTabelProduk').show();

            produkList.forEach(function (p, i) {
                const row = `
                    <tr>
                        <td class="text-center">
                            <input type="checkbox" class="chk-produk" data-index="${i}">
                        </td>
                        <td>${p.kode_produk}</td>
                        <td>
                            ${p.nama_produk}
                            <input type="hidden" name="produk[${i}][id_produk]" value="${p.id_produk}">
                        </td>
                        <td>
                            <input type="number" min="1" value="1" class="form-control form-control-sm input-jumlah"
                                   name="produk[${i}][jumlah]" data-index="${i}" disabled>
                        </td>
                        <td>
                            <input type="number" min="0" value="${p.harga_beli ?? 0}" class="form-control form-control-sm input-harga"
                                   name="produk[${i}][harga]" data-index="${i}" disabled>
                        </td>
                        <td class="text-right subtotal-${i}">Rp 0</td>
                    </tr>
                `;
                $('#tbodyProduk').append(row);
            });
        }).fail(function () {
            $('#alertPilihSupplier')
                .text('Gagal mengambil data produk. Coba pilih ulang supplier.')
                .show();
            $('#wrapperTabelProduk').hide();
        });
    });

    // Checkbox: aktifkan/nonaktifkan input jumlah & harga
    $(document).on('change', '.chk-produk', function () {
        const i = $(this).data('index');
        const checked = $(this).is(':checked');
        $(`input[name="produk[${i}][jumlah]"]`).prop('disabled', !checked);
        $(`input[name="produk[${i}][harga]"]`).prop('disabled', !checked);
        hitungSubtotal(i);
    });

    // Update subtotal & total saat jumlah/harga berubah
    $(document).on('input', '.input-jumlah, .input-harga', function () {
        const i = $(this).data('index');
        hitungSubtotal(i);
    });

    function hitungSubtotal(i) {
        const jumlah = parseFloat($(`input[name="produk[${i}][jumlah]"]`).val()) || 0;
        const harga = parseFloat($(`input[name="produk[${i}][harga]"]`).val()) || 0;
        const subtotal = jumlah * harga;
        $(`.subtotal-${i}`).text('Rp ' + subtotal.toLocaleString('id-ID'));
        hitungTotal();
    }

    function hitungTotal() {
        let total = 0;
        $('.chk-produk:checked').each(function () {
            const i = $(this).data('index');
            const jumlah = parseFloat($(`input[name="produk[${i}][jumlah]"]`).val()) || 0;
            const harga = parseFloat($(`input[name="produk[${i}][harga]"]`).val()) || 0;
            total += jumlah * harga;
        });
        $('#totalPo').text('Rp ' + total.toLocaleString('id-ID'));
    }

    // Validasi sebelum submit: hapus baris produk yang TIDAK dicentang
    // supaya tidak ikut terkirim ke server, dan pastikan minimal 1 dicentang
    $('#formPO').on('submit', function (e) {
        const jumlahDicentang = $('.chk-produk:checked').length;

        if (jumlahDicentang === 0) {
            e.preventDefault();
            Swal.fire('Belum ada produk dipilih', 'Centang minimal 1 produk untuk dipesan.', 'warning');
            return;
        }

        // hapus <tr> yang tidak dicentang supaya inputnya tidak ikut terkirim
        $('.chk-produk:not(:checked)').each(function () {
            $(this).closest('tr').find('input').remove();
        });
    });

});
</script>
@endpush