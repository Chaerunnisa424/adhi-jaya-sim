@extends('layouts.superadmin')

@section('title', 'Adhi Rekso - Catat Transaksi Pembelian')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@section('content')

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 text-gray-800 font-weight-bold">Catat Transaksi Pembelian</h1>
    </div>

    <!-- HEADER FORM -->
    <div class="card shadow mb-4 card-header-transaksi">
        <div class="card-body">
            <form id="headerForm" onsubmit="return false;">

                @if($prefillPO)
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-1"></i>
                        Mencatat pembelian dari <strong>PO {{ $prefillPO['kode_po'] }}</strong>.
                        Sesuaikan jumlah produk dengan kondisi fisik barang yang benar-benar diterima.
                    </div>
                    <input type="hidden" id="id_po" value="{{ $prefillPO['id_po'] }}">
                @endif

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Kode Transaksi</label>
                        <input type="text" class="form-control" id="kode_transaksi" value="{{ $kodeTransaksi }}" readonly>
                    </div>
                    <div class="form-group col-md-8">
                        <label>Catatan</label>
                        <input type="text" class="form-control" id="catatan_transaksi" placeholder="Catatan tambahan...">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-3">
                        <label>Tanggal</label>
                        <input type="text" class="form-control" id="tgl_transaksi" value="{{ date('Y-m-d') }}" readonly>
                    </div>

                    <div class="form-group col-md-4">
                        <label>Supplier</label>
                        <select class="form-control" id="supplier" {{ $prefillPO ? 'disabled' : '' }} required>
                            <option value="">-- Pilih Supplier --</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id_supplier }}"
                                    {{ $prefillPO && $prefillPO['id_supplier'] == $supplier->id_supplier ? 'selected' : '' }}>
                                    {{ $supplier->nama_supplier }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group col-md-5" id="cabangField">
                        <label>Cabang</label>
                        <select class="form-control" id="id_cabang" {{ $prefillPO ? 'disabled' : '' }}>
                            <option value="">-- Pilih Cabang --</option>
                            @foreach($cabang ?? [] as $c)
                                <option value="{{ $c->id_cabang }}"
                                    {{ $prefillPO && $prefillPO['id_cabang'] == $c->id_cabang ? 'selected' : '' }}>
                                    {{ $c->nama_cabang }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <div class="row">

        <!-- FORM TAMBAH PRODUK -->
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header"><h6 class="font-weight-bold text-primary">Tambah Produk</h6></div>
                <div class="card-body">
                    <form id="formTambahProduk" onsubmit="return false;">
                        <div class="form-group">
                            <label>Produk</label>
                            <select class="form-control select2" id="kode_produk">
                                <option value="">Pilih supplier terlebih dahulu</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Jumlah</label>
                            <input type="number" class="form-control" id="jumlah" min="1">
                        </div>
                        <div class="form-group">
                            <label>Harga Beli</label>
                            <input type="number" class="form-control" id="harga_beli" min="0">
                        </div>
                        <button class="btn btn-primary btn-block" id="btnTambah">Tambah</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- TABEL PRODUK -->
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header"><h6 class="font-weight-bold text-primary">Daftar Produk</h6></div>
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered" id="tabelTransaksi">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kode</th><th>Nama</th><th style="width:110px;">Qty</th>
                                    <th>Harga</th><th>Subtotal</th><th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>

                    <div class="mt-3 p-3"
                        style="background-color:#EBF2E8;font-weight:bold;text-align:right;font-size:2rem;color:#333333;">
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
window.BASE_URL = "{{ url('/superadmin') }}";
window.STORE_URL = "{{ route('superadmin.pembelian.store') }}";
</script>

<script>
$(document).ready(function () {

    // ============================================================
    // CART PRODUK (menggantikan logic tabel di pembelian.js lama
    // supaya Qty bisa diedit langsung dan Simpan tidak bisa dobel)
    // ============================================================
    let daftarProduk = [];

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID') + ',-';
    }

    function hitungTotal() {
        return daftarProduk.reduce((t, p) => t + (p.jumlah * p.harga), 0);
    }

    function updateTabel() {
        let tbody = $('#tabelTransaksi tbody').empty();

        daftarProduk.forEach((p, i) => {
            let subtotal = p.jumlah * p.harga;
            tbody.append(`
                <tr>
                    <td>${p.kode}</td>
                    <td>${p.nama}</td>
                    <td>
                        <input type="number" min="1" value="${p.jumlah}"
                            class="form-control form-control-sm input-edit-jumlah" data-index="${i}">
                    </td>
                    <td>${formatRupiah(p.harga)}</td>
                    <td class="text-right">${formatRupiah(subtotal)}</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-danger btn-hapus-produk" data-index="${i}" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `);
        });

        $('#totalBayar').text(formatRupiah(hitungTotal()));
    }

    // Edit jumlah langsung di tabel
    $('#tabelTransaksi').on('change', '.input-edit-jumlah', function () {
        let i = $(this).data('index');
        let val = parseInt($(this).val());

        if (!val || val < 1) {
            val = 1;
            $(this).val(1);
        }

        daftarProduk[i].jumlah = val;
        updateTabel();
    });

    // Hapus produk dari tabel
    $('#tabelTransaksi').on('click', '.btn-hapus-produk', function () {
        let i = $(this).data('index');
        daftarProduk.splice(i, 1);
        updateTabel();
    });

    // Tambah produk ke tabel
    $('#btnTambah').on('click', function () {
        let select = $('#kode_produk');
        let kode = select.val();
        let nama = select.find(':selected').text();
        let jumlah = parseInt($('#jumlah').val());
        let harga = parseFloat($('#harga_beli').val());

        if (!kode || !jumlah || jumlah < 1 || !harga || harga < 0) {
            alert('Lengkapi produk, jumlah, dan harga beli terlebih dahulu.');
            return;
        }

        let existing = daftarProduk.findIndex(p => p.kode === kode);
        if (existing > -1) {
            daftarProduk[existing].jumlah += jumlah;
        } else {
            daftarProduk.push({ kode, nama, jumlah, harga });
        }

        updateTabel();

        $('#formTambahProduk')[0].reset();
        select.val('').trigger('change');
    });

    // Reset semua
    $('#btnReset').on('click', function () {
        if (daftarProduk.length && !confirm('Reset semua produk yang sudah ditambahkan?')) return;
        daftarProduk = [];
        updateTabel();
    });

    // ============================================================
    // SIMPAN - dengan guard supaya tidak bisa diklik dua kali
    // ============================================================
    let sedangMenyimpan = false;

    $('#btnSimpan').on('click', function () {

        if (sedangMenyimpan) return; // klik kedua diabaikan selagi proses berjalan

        if (!daftarProduk.length) {
            alert('Tambahkan minimal satu produk sebelum menyimpan.');
            return;
        }
        if (!$('#supplier').val()) {
            alert('Pilih supplier terlebih dahulu.');
            return;
        }

        sedangMenyimpan = true;
        let $btn = $(this).prop('disabled', true).text('Menyimpan...');
        $('#btnReset').prop('disabled', true);

        let payload = {
            kode_transaksi: $('#kode_transaksi').val(),
            catatan_transaksi: $('#catatan_transaksi').val(),
            tgl_transaksi: $('#tgl_transaksi').val(),
            supplier: $('#supplier').val(),
            id_cabang: $('#id_cabang').val(),
            id_po: $('#id_po').val() ?? null,
            produk: daftarProduk.map(p => ({
                kode: p.kode,
                jumlah: p.jumlah,
                harga_beli: p.harga
            }))
        };

        fetch(window.STORE_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            body: JSON.stringify(payload)
        })
        .then(async res => {
            let data = await res.json().catch(() => ({}));
            if (!res.ok) {
                // Tampilkan pesan asli dari Laravel (validasi/error) kalau ada,
                // biar nggak cuma "Gagal menyimpan transaksi" yang nggak jelas.
                let pesan = data.message
                    || (data.errors ? Object.values(data.errors).flat().join('\n') : null)
                    || 'Gagal menyimpan transaksi';
                throw new Error(pesan);
            }
            return data;
        })
        .then(data => {
            window.location.href = data.redirect ?? window.BASE_URL + '/pembelian';
        })
        .catch((err) => {
            alert(err.message || 'Gagal menyimpan transaksi. Silakan coba lagi.');
            sedangMenyimpan = false;
            $btn.prop('disabled', false).text('Simpan');
            $('#btnReset').prop('disabled', false);
        });
    });

    // ============================================================
    // SIDEBAR FIX
    // ============================================================
    $('.collapse').collapse({ toggle: false });
    $('[data-toggle="collapse"]').on('click', function (e) {
        e.preventDefault();
        $($(this).data('target')).collapse('toggle');
    });


    // ============================================================
// FETCH PRODUK BERDASARKAN SUPPLIER
// ============================================================
$('#supplier').on('change', function () {

    let id_supplier = $(this).val();

    $('#kode_produk').html('<option value="">Loading...</option>').trigger('change');

    if (!id_supplier) {
        $('#kode_produk').html('<option value="">Pilih supplier terlebih dahulu</option>').trigger('change');
        return;
    }

    $.ajax({
        url: window.BASE_URL + '/pembelian/produk-supplier/' + id_supplier,
        type: 'GET',
        success: function (response) {

            let option = '<option value="">-- Pilih Produk --</option>';

            $.each(response, function (i, item) {
                option += `
                    <option value="${item.kode_produk}" data-harga="${item.harga_beli}">
                        ${item.kode_produk} - ${item.nama_produk}
                    </option>
                `;
            });

            $('#kode_produk').html(option).trigger('change');
        },
        error: function () {
            alert('Gagal mengambil data produk untuk supplier ini');
            $('#kode_produk').html('<option value="">-- Pilih Produk --</option>').trigger('change');
        }
    });
});


    // ============================================================
    // SELECT2 PRODUK
    // ============================================================
    $('#kode_produk').select2({
        placeholder: "Cari produk...",
        allowClear: true,
        width: "100%"
    });

    $('#kode_produk').on('change', function () {
        let harga = $(this).find(':selected').data('harga');
        $('#harga_beli').val(harga ?? 0);
    });

    // ============================================================
    // ROLE CABANG VISIBILITY
    // ============================================================
    let role = "{{ auth()->user()->role ?? '' }}";
    if (role === 'Admin') {
        $('#cabangField').hide();
    } else {
        $('#cabangField').show();
    }

    // ============================================================
    // PREFILL DARI PURCHASE ORDER
    // ============================================================
    @if($prefillPO)
        const produkPO = @json($prefillPO['produk']);

        produkPO.forEach(function (item) {
            daftarProduk.push({
                kode: item.kode_produk,
                nama: item.nama_produk,
                jumlah: item.jumlah,
                harga: item.harga_beli
            });
        });

        updateTabel();
        $('#formTambahProduk').closest('.card').hide();
    @endif

});
</script>
@endpush