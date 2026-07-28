@extends('layouts.pos')

@section('content')

<style>
    :root {
        --hijau-1: #40513B;   /* header & teks penting */
        --hijau-aksen: #609966; /* aksen/tombol utama */
        --abu-bg: #F4F6F3;    /* background netral */
        --abu-border: #E1E6DE;
    }

    body, .card-body { color: #33403A; }

    /* Semua header card memakai 1 gaya saja */
    .card-header-hijau {
        background: var(--hijau-1) !important;
        color: #fff !important;
        font-weight: bold;
    }

    .btn-hijau {
        background: var(--hijau-aksen);
        border: none;
        color: #fff;
        font-weight: 600;
    }

    .btn-hijau:hover {
        background: var(--hijau-1);
        color: #fff;
    }

    #btnBukaKamera {
        border-color: var(--hijau-aksen);
        color: var(--hijau-aksen);
        transition: all 0.2s ease;
    }

    #btnBukaKamera:hover {
        background: var(--hijau-aksen);
        color: #fff;
    }

    .card-shadow-hijau {
        box-shadow: 0 4px 12px rgba(64, 81, 59, 0.10) !important;
        border: none;
        border-radius: 12px;
    }

    /* ================= UANG / PECAHAN (tombol biasa, seragam) ================= */
    .btn-pecahan {
        background: #fff;
        border: 1px solid #ced4da;
        border-radius: 8px;
        padding: 8px 4px;
        color: #33403A;
        font-weight: 600;
        font-size: 0.9rem;
        text-align: center;
        transition: background 0.15s ease;
    }

    .btn-pecahan:hover {
        background: var(--abu-bg);
        color: #33403A;
    }

    #btnUangPas {
        background: var(--hijau-1);
        border: none;
        font-weight: bold;
        border-radius: 10px;
    }

    #btnUangPas:hover {
        background: #2f3e2f;
    }

    #btnClearUang {
        border-radius: 10px;
    }

    .box-kembalian {
        background: var(--abu-bg);
        border: 1px solid var(--abu-border);
        border-radius: 10px;
        padding: 14px 16px;
    }

    /* Total bayar & ringkasan: kartu putih + teks hijau, bukan blok warna penuh */
    .box-total-bayar {
        background: #fff;
        border: 1px solid var(--abu-border);
        color: var(--hijau-1);
        border-radius: 10px;
        font-weight: bold;
        font-size: 1.8rem;
    }

    #totalRingkasan {
        color: var(--hijau-1) !important;
    }
</style>

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 font-weight-bold mb-0" style="color: var(--hijau-1);">
        Catat Transaksi Penjualan
    </h1>
</div>

@php
    $user = auth()->user();
    $isSuperAdmin = $user->role === 'Super Admin';
@endphp

<!-- ================= HEADER TRANSAKSI ================= -->
<div class="card card-shadow-hijau mb-4">
    <div class="card-body">

        <div class="form-row">

            <!-- KODE -->
            <div class="form-group col-md-3">
                <label>Kode Transaksi</label>
                <input type="text"
                    id="kode_transaksi"
                    class="form-control bg-light"
                    value="{{ $kodeTransaksi }}"
                    readonly>
            </div>

            <!-- TANGGAL -->
            <div class="form-group col-md-3">
                <label>Tanggal</label>
                <input type="text"
                       id="tgl_transaksi"
                       class="form-control bg-light"
                       value="{{ now()->format('Y-m-d') }}"
                       readonly>
            </div>

            <!-- CABANG -->
            <div class="form-group col-md-3">
                <label>Cabang</label>

                @if($isSuperAdmin)
                    <select class="form-control" name="id_cabang" id="id_cabang" required>
                        <option value="">-- Pilih Cabang --</option>
                        @foreach($cabang as $c)
                            <option value="{{ $c->id_cabang }}">
                                {{ $c->nama_cabang }}
                            </option>
                        @endforeach
                    </select>
                @else
                    <input type="text"
                           class="form-control bg-light"
                           value="{{ $user->cabang->nama_cabang ?? '-' }}"
                           readonly>

                    <!-- AUTO LOGIN CABANG -->
                    <input type="hidden"
                           name="id_cabang"
                           id="id_cabang"
                           value="{{ $user->id_cabang }}">
                @endif
            </div>

            <!-- CATATAN -->
            <div class="form-group col-md-3">
                <label>Catatan</label>
                <input type="text"
                       class="form-control"
                       id="catatan_transaksi"
                       placeholder="Catatan...">
            </div>

        </div>

    </div>
</div>

<!-- ================= BODY ================= -->
<div class="row">

 <!-- PRODUK -->
<div class="col-md-4">
    <div class="card card-shadow-hijau mb-4">
        <div class="card-header card-header-hijau">
            <strong>Tambah Produk</strong>
        </div>

        <div class="card-body">

            <div class="form-group">
                <label class="font-weight-bold">
                    <i class="fas fa-barcode mr-1"></i> Scan Barcode
                </label>
                <div class="input-group">
                    <input type="text" class="form-control" id="scan_barcode"
                        placeholder="Ketik manual lalu Enter" autocomplete="off">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-outline-success" id="btnBukaKamera">
                            <i class="fas fa-camera"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- MODAL KAMERA SCAN -->
            <div class="modal fade" id="modalScanKamera" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header card-header-hijau">
                            <h5 class="modal-title">
                                <i class="fas fa-camera mr-2"></i> Arahkan Kamera ke Barcode
                            </h5>
                            <button type="button" class="close text-white" data-dismiss="modal" id="btnTutupKamera">
                                <span>&times;</span>
                            </button>
                        </div>
                        <div class="modal-body text-center">
                            <div id="reader" style="width: 100%;"></div>
                            <small class="text-muted d-block mt-2">
                                Pastikan pencahayaan cukup dan barcode terlihat jelas
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <form id="formTambahProduk" onsubmit="return false;">

                <div class="form-group">
                    <label>Produk</label>
                    <select class="form-control select2" id="kode_produk" required>
                        <option></option>
                        @foreach($produk as $p)
                            <option value="{{ $p->kode_produk }}"
                                    data-nama="{{ $p->nama_produk }}"
                                    data-harga="{{ $p->harga_jual }}"
                                    data-stok="{{ $p->stok }}"
                                    data-stokminimum="{{ $p->stok_minimum }}"
                                    data-barcode="{{ $p->barcode ?? '' }}">
                                {{ $p->kode_produk }} - {{ $p->nama_produk }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number"
                           class="form-control"
                           id="jumlah"
                           placeholder="Qty"
                           required>
                    <small id="infoStok" class="text-muted"></small>
                </div>

                <button type="button" class="btn btn-hijau btn-block" id="btnTambah">
                    <i class="fas fa-plus mr-1"></i> Tambah
                </button>

            </form>

        </div>
    </div>
</div>

    <!-- TABLE -->
    <div class="col-md-8">
        <div class="card card-shadow-hijau mb-4">

            <div class="card-header card-header-hijau">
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

                <!-- TOTAL -->
                <div class="mt-3 p-3 text-right box-total-bayar">
                    Total: <span id="totalBayar">Rp 0</span>
                </div>

                <!-- ================= METODE ================= -->
            <div class="row mt-3">

                <div class="col-md-6">
                    <div class="card card-shadow-hijau">
                        <div class="card-header card-header-hijau py-2">
                            Metode Pembayaran
                        </div>

                        <div class="card-body">

                            <select class="form-control mb-3" id="metode_pembayaran">
                                <option value="">-- Pilih Metode --</option>
                                <option value="cash">Cash</option>
                                <option value="transfer">Transfer</option>
                            </select>

                            <!-- CASH -->
                            <div id="formCash" style="display:none;">

                                <input type="number" id="uangDiterima"
                                    class="form-control mb-3 text-right font-weight-bold"
                                    style="font-size: 1.3rem;"
                                    placeholder="Rp 0">

                                <div class="row no-gutters mb-3" style="gap: 6px 0;">
                                    <div class="col pr-1">
                                        <button type="button" class="btn btn-block btn-pecahan" data-nominal="5000">5rb</button>
                                    </div>
                                    <div class="col pr-1">
                                        <button type="button" class="btn btn-block btn-pecahan" data-nominal="10000">10rb</button>
                                    </div>
                                    <div class="col pr-1">
                                        <button type="button" class="btn btn-block btn-pecahan" data-nominal="20000">20rb</button>
                                    </div>
                                    <div class="col pr-1">
                                        <button type="button" class="btn btn-block btn-pecahan" data-nominal="50000">50rb</button>
                                    </div>
                                    <div class="col">
                                        <button type="button" class="btn btn-block btn-pecahan" data-nominal="100000">100rb</button>
                                    </div>
                                </div>

                                <button type="button" class="btn btn-block text-white" id="btnUangPas">
                                    Uang Pas
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-block btn-sm mt-2 mb-3" id="btnClearUang">
                                    <i class="fas fa-eraser"></i> Reset Nominal
                                </button>

                                <div class="box-kembalian">
                                    <div class="d-flex justify-content-between">
                                        <span>Total</span>
                                        <span id="totalDisplayCash">Rp 0</span>
                                    </div>

                                    <div class="d-flex justify-content-between mt-2 font-weight-bold" style="color: var(--hijau-1);">
                                        <span>Kembalian</span>
                                        <span id="kembalianDisplay">Rp 0</span>
                                    </div>
                                </div>
                            </div>

                            <!-- TRANSFER -->
                            <div id="formTransfer" style="display:none;">
                                <div class="alert alert-info">Pembayaran via transfer</div>
                            </div>

                        </div>
                    </div>
                </div>

                    <!-- RINGKASAN -->
                    <div class="col-md-6">
                        <div class="card card-shadow-hijau">
                            <div class="card-header card-header-hijau">
                                Ringkasan
                            </div>

                            <div class="card-body text-right">
                                <h2 class="font-weight-bold" id="totalRingkasan">
                                    Rp 0
                                </h2>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- BUTTON -->
                <div class="mt-3 text-right">
                    <button class="btn btn-hijau" id="btnSimpan">
                        <i class="fas fa-hand-holding-usd mr-1"></i> Simpan
                    </button>
                    <button class="btn btn-outline-secondary" id="btnReset">
                        <i class="fas fa-redo mr-1"></i> Reset
                    </button>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection

@section('scripts')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

{{--
    Library kamera scan barcode.
    CATATAN: kalau library ini SUDAH di-include secara global di layouts.pos
    (cek dulu file layout-nya), HAPUS baris <script> di bawah ini supaya
    tidak double-load (bisa menyebabkan konflik/duplikasi class Html5Qrcode).
--}}
@if(!isset($html5QrcodeLoadedGlobally))
<script src="https://unpkg.com/html5-qrcode"></script>
@endif

<script>
$(document).ready(function () {

    $('#kode_produk').select2({
        placeholder: "Cari produk...",
        allowClear: true,
        width: '100%'
    });

    // ================= SCAN BARCODE (manual ketik) =================
    function prosesBarcode(kode) {
        kode = kode.trim();
        if (!kode) return;

        let match = $('#kode_produk option').filter(function () {
            return $(this).data('barcode') == kode;
        });

        if (match.length > 0) {
            $('#kode_produk').val(match.val()).trigger('change');
            $('#jumlah').val(1).focus();
        } else {
            alert('Produk dengan barcode "' + kode + '" tidak ditemukan!');
        }

        $('#scan_barcode').val('');
    }

    $('#scan_barcode').on('keypress', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            prosesBarcode($(this).val());
        }
    });

    // ================= SCAN BARCODE (kamera) =================
    let html5QrCode;

    $('#btnBukaKamera').on('click', function () {
        $('#modalScanKamera').modal('show');
    });

    $('#modalScanKamera').on('shown.bs.modal', function () {
        html5QrCode = new Html5Qrcode("reader");

        html5QrCode.start(
            { facingMode: "environment" },
            { fps: 10, qrbox: { width: 250, height: 150 } },
            (decodedText) => {
                $('#scan_barcode').val(decodedText);
                prosesBarcode(decodedText);
                html5QrCode.stop().then(() => {
                    $('#modalScanKamera').modal('hide');
                });
            },
            (errorMessage) => {}
        ).catch((err) => {
            alert('Gagal membuka kamera: ' + err);
        });
    });

    $('#modalScanKamera').on('hidden.bs.modal', function () {
        if (html5QrCode) {
            html5QrCode.stop().catch(() => {});
        }
    });

    // ================= INFO STOK =================
    $('#kode_produk').on('change', function () {

        let selected = $(this).find(':selected');

        if (!selected.val()) {
            $('#infoStok').html('');
            $("#jumlah").attr("max", 1);
            return;
        }

        let stok = parseInt(selected.data('stok')) || 0;
        let stokMinimum = parseInt(selected.data('stokminimum')) || 0;

        $("#jumlah").attr("max", stok || 1);

        let info = '';

        if (stok <= 0) {
            info = `<span class="text-danger font-weight-bold">Stok habis</span>`;
        } else if (stok <= stokMinimum) {
            info = `<span style="color:#6c757d; font-weight:600;">⚠ Stok menipis - sisa stok ${stok}</span>`;
        } else {
            info = `<span style="color:#6c757d;">Stok tersedia: ${stok}</span>`;
        }

        $('#infoStok').html(info);
    });

    // NOMINAL PECAHAN
    $('.btn-pecahan').on('click', function () {
        let nominal = parseInt($(this).data('nominal'));
        let current = parseInt($('#uangDiterima').val()) || 0;
        $('#uangDiterima').val(current + nominal).trigger('input');
    });

    $('#btnUangPas').on('click', function () {
        let totalText = $('#totalBayar').text().replace(/[^0-9]/g, '');
        let total = parseInt(totalText) || 0;
        $('#uangDiterima').val(total).trigger('input');
    });

    $('#btnClearUang').on('click', function () {
        $('#uangDiterima').val(0).trigger('input');
    });

});
</script>

<script>
    const BASE_URL = "{{ url('/') }}";
    const ROLE_PREFIX = "{{ auth()->user()->role === 'Super Admin' ? 'superadmin' : 'admin' }}";
</script>

<!-- JS Penjualan -->
<script src="{{ asset('js/superadmin/penjualan.js') }}"></script>
@endsection