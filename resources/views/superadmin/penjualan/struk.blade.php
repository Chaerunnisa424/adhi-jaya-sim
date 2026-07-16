<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi</title>

    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>
<body>

<div class="receipt">

    {{-- HEADER --}}
    <div class="receipt-header">

        <div class="branch-name">
            {{ strtoupper($penjualan->cabang->nama_cabang ?? 'CABANG') }}
        </div>

        <div class="cashier">
            Kasir : {{ $penjualan->user->nama_lengkap ?? '-' }}
        </div>

    </div>

    <div class="divider"></div>

    {{-- INFO TRANSAKSI --}}
    <table class="info-table">

        <tr>
            <td>No. Transaksi</td>
            <td class="right">
                {{ $penjualan->kode_transaksi }}
            </td>
        </tr>

        <tr>
            <td>Tanggal</td>
            <td class="right">
                {{ $penjualan->tgl_penjualan->format('d-m-Y') }}
            </td>
        </tr>

        <tr>
            <td>Metode</td>
            <td class="right">
                {{ strtoupper($penjualan->metode_pembayaran) }}
            </td>
        </tr>

    </table>

    <div class="divider"></div>

    {{-- DETAIL PRODUK --}}
    <table class="product-table">

        @foreach($penjualan->detailProduk as $item)

        <tr>
            <td colspan="2" class="product-name">
                {{ $item->produk->nama_produk }}
            </td>
        </tr>

        <tr>
            <td>
                {{ $item->jumlah }} x
                {{ number_format($item->harga_jual, 0, ',', '.') }}
            </td>

            <td class="right">
                {{ number_format($item->subtotal, 0, ',', '.') }}
            </td>
        </tr>

        @endforeach

    </table>

    <div class="divider"></div>

    {{-- TOTAL --}}
    <table class="total-table">

        <tr class="grand-total">
            <td>TOTAL</td>
            <td class="right">
                Rp {{ number_format($penjualan->total_bayar, 0, ',', '.') }}
            </td>
        </tr>

    </table>

    <div class="divider"></div>

    {{-- FOOTER --}}
    <div class="receipt-footer">

        <div></div>

        <div class="small">
            Terima Kasih Atas Kunjungan Anda
        </div>



    </div>

</div>

<script>
window.onload = function () {

    window.print();

    window.onafterprint = function () {

        window.location.href =
            "{{ route('superadmin.penjualan.create') }}";

    };

};
</script>

</body>
</html>