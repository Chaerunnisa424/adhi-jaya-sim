@extends('layouts.superadmin')

@section('title', 'Adhi Jaya Tani - Tambah Data Produk')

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

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 text-left">
            <i class="fas fa-box-open mr-2"></i> Tambah Data Produk
        </h1>
    </div>

    <!-- Card Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary text-left">
                <i class="fas fa-clipboard-list mr-2"></i> Form Input Produk
            </h6>
        </div>

        <div class="card-body">

            <!-- Error -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('superadmin.produk.store') }}" method="POST">
                @csrf

                <!-- Nama Produk & Kategori -->
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>
                            <i class="fas fa-tag mr-1 text-primary"></i>
                            Nama Produk
                        </label>

                        <input type="text"
                               name="nama_produk"
                               class="form-control"
                               value="{{ old('nama_produk') }}"
                               placeholder="Masukkan nama produk"
                               required>

                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i>
                            Kode produk dibuat otomatis sesuai kategori
                        </small>
                    </div>

                    {{-- Kode Produk (nonaktif sementara - kode dibuat otomatis di controller)
                    <div class="col-md-6 mb-3">
                        <label>
                            <i class="fas fa-barcode mr-1 text-primary"></i>
                            Kode Produk
                        </label>

                        <input type="text"
                               name="kode_produk"
                               class="form-control"
                               value="{{ old('kode_produk') }}"
                               placeholder="Masukkan kode produk"
                               required>
                    </div>
                    --}}

                    <div class="col-md-6 mb-3">
                        <label>
                            <i class="fas fa-list-alt mr-1 text-primary"></i>
                            Kategori
                        </label>

                        <select name="id_kategori"
                                class="form-control"
                                required>

                            <option value="">
                                Pilih Kategori
                            </option>

                            @foreach ($kategori as $k)
                                <option value="{{ $k->id_kategori }}"
                                    {{ old('id_kategori') == $k->id_kategori ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>

                <!-- Barcode & Supplier -->
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>
                            <i class="fas fa-barcode mr-1 text-primary"></i>
                            Barcode
                        </label>

                        <div class="input-group">
                            <input type="text"
                                   name="barcode"
                                   id="barcode"
                                   class="form-control"
                                   value="{{ old('barcode') }}"
                                   placeholder="Scan atau isi manual (opsional)">

                            <div class="input-group-append">
                                <button type="button"
                                        class="btn btn-outline-secondary"
                                        id="btnScanBarcode">
                                    <i class="fas fa-camera"></i>
                                </button>
                            </div>
                        </div>
                        <small class="text-muted">Kosongkan jika produk tidak punya barcode</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>
                            <i class="fas fa-truck mr-1 text-primary"></i>
                            Supplier
                        </label>

                        <select name="id_supplier"
                                class="form-control"
                                required>

                            <option value="">
                                Pilih Supplier
                            </option>

                            @foreach ($supplier as $s)
                                <option value="{{ $s->id_supplier }}"
                                    {{ old('id_supplier') == $s->id_supplier ? 'selected' : '' }}>
                                    {{ $s->nama_supplier }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>

                <!-- Satuan -->
                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label>
                            <i class="fas fa-balance-scale mr-1 text-primary"></i>
                            Satuan
                        </label>

                        <div class="input-group">

                            <select name="id_satuan"
                                    class="form-control"
                                    required>

                                <option value="">
                                    Pilih Satuan
                                </option>

                                @foreach($satuan as $s)
                                    <option value="{{ $s->id_satuan }}">
                                        {{ $s->nama_satuan }}
                                    </option>
                                @endforeach

                            </select>

                            <div class="input-group-append">
                                <button type="button"
                                        class="btn btn-outline-secondary"
                                        data-toggle="modal"
                                        data-target="#modalTambahSatuan">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>

                        </div>

                    </div>

                </div>

                <!-- Harga -->
                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label>
                            <i class="fas fa-money-bill-wave mr-1 text-primary"></i>
                            Harga Beli (Rp)
                        </label>

                        <input type="number"
                               name="harga_beli"
                               class="form-control"
                               value="{{ old('harga_beli') }}"
                               placeholder="Masukkan harga beli"
                               required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>
                            <i class="fas fa-tags mr-1 text-primary"></i>
                            Harga Jual (Rp)
                        </label>

                        <input type="number"
                               name="harga_jual"
                               class="form-control"
                               value="{{ old('harga_jual') }}"
                               placeholder="Masukkan harga jual"
                               required>

                    </div>

                </div>

                <hr>

                <div class="mt-4">

                    <a href="{{ url()->previous() }}"
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali
                    </a>

                    <button type="submit"
                            class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i>
                        Simpan
                    </button>

                    <button type="reset"
                            class="btn btn-warning text-white">
                        <i class="fas fa-redo mr-1"></i>
                        Reset
                    </button>

                </div>

            </form>

        </div>

    </div>


    <!-- MODAL TAMBAH SATUAN -->
    <div class="modal fade"
         id="modalTambahSatuan"
         tabindex="-1"
         aria-hidden="true">

        <div class="modal-dialog">

            <div class="modal-content">

                <div class="modal-header bg-primary text-white">

                    <h5 class="modal-title">
                        Tambah Satuan
                    </h5>

                    <button type="button"
                            class="close text-white"
                            data-dismiss="modal">
                        <span>&times;</span>
                    </button>

                </div>

                <form id="formSatuan">

                    @csrf

                    <div class="modal-body">

                        <label>Nama Satuan</label>

                        <input type="text"
                               id="nama_satuan"
                               name="nama_satuan"
                               class="form-control"
                               placeholder="Contoh: Dus"
                               required>

                    </div>

                    <div class="modal-footer">

                        <button type="button"
                                class="btn btn-secondary"
                                data-dismiss="modal">
                            Batal
                        </button>

                        <button type="button"
                                id="btnSimpanSatuan"
                                class="btn btn-primary">
                            Simpan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <!-- MODAL SCAN BARCODE -->
    <div class="modal fade" id="modalScanBarcode" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Scan Barcode Produk</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="readerBarcode" style="width: 100%;"></div>
                    <p class="text-muted text-center mt-2 mb-0">
                        Arahkan kamera ke barcode kemasan produk
                    </p>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')

    <!-- Page level plugins -->
    <script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('js/demo/chart-area-demo.js') }}"></script>
    <script src="{{ asset('js/demo/chart-pie-demo.js') }}"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Scan Barcode (html5-qrcode) -->
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        let html5QrCode;

        document.getElementById('btnScanBarcode').addEventListener('click', function () {
            $('#modalScanBarcode').modal('show');
        });

        $('#modalScanBarcode').on('shown.bs.modal', function () {
            html5QrCode = new Html5Qrcode("readerBarcode");
            html5QrCode.start(
                { facingMode: "environment" },
                { fps: 10, qrbox: { width: 250, height: 120 } },
                function (decodedText) {
                    document.getElementById('barcode').value = decodedText;
                    html5QrCode.stop().then(() => {
                        $('#modalScanBarcode').modal('hide');
                    });
                },
                function () { /* scan gagal per-frame, biarkan lanjut coba */ }
            ).catch(function (err) {
                alert('Tidak bisa mengakses kamera: ' + err);
            });
        });

        $('#modalScanBarcode').on('hidden.bs.modal', function () {
            if (html5QrCode) {
                html5QrCode.stop().catch(() => {});
            }
        });
    });
    </script>

    <script>
    function hapusProduk() {
      Swal.fire({
        title: 'Yakin ingin menghapus produk ini?',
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
          Swal.fire({
            title: 'Terhapus!',
            text: 'Produk telah dihapus.',
            icon: 'success',
            confirmButtonText: 'OK',
            customClass: {
              confirmButton: 'btn btn-primary swal-btn'
            },
            buttonsStyling: false
          });
        }
      });
    }
    </script>

    <script>
    $('#btnSimpanSatuan').click(function () {

        $.ajax({
            url: "{{ route('superadmin.produk.satuan.store') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                nama_satuan: $('#nama_satuan').val()
            },

            success: function(res) {

                $('select[name="id_satuan"]').append(
                    `<option value="${res.id}" selected>${res.nama}</option>`
                );

                $('#modalTambahSatuan').modal('hide');
                $('#nama_satuan').val('');

            },

            error: function(xhr) {

                alert(xhr.responseJSON.message || 'Gagal menambah satuan');

            }
        });

    });
    </script>

@endpush