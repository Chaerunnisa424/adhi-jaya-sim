@extends('layouts.superadmin')

@section('title', 'Adhi Jaya Tani - Generate Barcode Produk')

@push('styles')
    <style>
        @media print {
            .no-print { display: none !important; }
            .barcode-item { break-inside: avoid; }
        }
    </style>
@endpush

@section('content')

    <!-- Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4 no-print">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-barcode mr-2"></i> Generate Barcode Produk
        </h1>

        <div>
            <a href="{{ route('superadmin.produk.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
            <button onclick="window.print()" class="btn btn-primary btn-sm">
                <i class="fas fa-print mr-1"></i> Cetak
            </button>
        </div>
    </div>

    <div class="card shadow mb-4 no-print">
        <div class="card-body">
            <div class="form-group mb-0">
                <label>Cari Produk</label>
                <input type="text" id="searchProduk" class="form-control" placeholder="Ketik nama atau kode produk...">
            </div>
        </div>
    </div>

    <div class="row" id="barcodeContainer">

        @forelse ($produk as $item)
            <div class="col-md-3 col-sm-4 col-6 mb-4 barcode-item"
                 data-search="{{ strtolower($item->nama_produk.' '.$item->kode_produk) }}">
                <div class="card shadow-sm text-center p-2">
                    <div class="card-body p-2">
                        <p class="mb-1 font-weight-bold" style="font-size: 12px;">
                            {{ $item->nama_produk }}
                        </p>
                        <svg class="barcode-svg"
                             data-barcode="{{ $item->barcode }}"></svg>
                        <p class="mb-0 text-muted barcode-error" style="font-size: 11px; display:none;">
                            Barcode tidak valid
                        </p>
                        <p class="mb-0 text-muted" style="font-size: 11px;">
                            {{ $item->kode_produk }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center text-muted py-5">Belum ada produk dengan barcode.</p>
            </div>
        @endforelse

    </div>

@endsection

@push('scripts')
    <!-- JsBarcode -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/JsBarcode/3.11.5/JsBarcode.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        // Generate semua barcode, dengan try/catch supaya satu barcode
        // yang gagal tidak menghentikan proses render barcode lainnya.
        document.querySelectorAll('.barcode-svg').forEach(function (el) {
            var value = (el.dataset.barcode || '').trim();

            if (!value) {
                el.style.display = 'none';
                var errEl = el.parentElement.querySelector('.barcode-error');
                if (errEl) errEl.style.display = 'block';
                return;
            }

            try {
                JsBarcode(el, value, {
                    format: "CODE128",
                    width: 1.5,
                    height: 50,
                    fontSize: 12,
                    margin: 5
                });
            } catch (err) {
                console.warn('Gagal generate barcode untuk:', value, err);
                el.style.display = 'none';
                var errEl2 = el.parentElement.querySelector('.barcode-error');
                if (errEl2) errEl2.style.display = 'block';
            }
        });

        // Fitur cari/filter
        document.getElementById('searchProduk').addEventListener('input', function () {
            const keyword = this.value.toLowerCase();
            document.querySelectorAll('.barcode-item').forEach(function (item) {
                item.style.display = item.dataset.search.includes(keyword) ? '' : 'none';
            });
        });
    });
    </script>
@endpush