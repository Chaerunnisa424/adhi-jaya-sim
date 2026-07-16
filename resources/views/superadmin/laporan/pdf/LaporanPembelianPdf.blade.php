<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <title>Laporan Pembelian PDF</title>

    <style>

        body{
            font-family: sans-serif;
            font-size: 12px;
        }

        h2{
            text-align: center;
            margin-bottom: 5px;
        }

        .info{
            text-align: center;
            margin-bottom: 20px;
            font-size: 13px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td{
            border: 1px solid black;
        }

        th, td{
            padding: 8px;
            text-align: left;
        }

        th{
            background: #f2f2f2;
        }

    </style>
</head>

<body>

    {{-- JUDUL --}}
    <h2>
        Laporan Pembelian
    </h2>

    {{-- INFO CABANG --}}
    <div class="info">

        @if(!empty($namaCabang))

            Cabang :
            <strong>{{ $namaCabang }}</strong>

        @else

            Cabang :
            <strong>Semua Cabang</strong>

        @endif

        <br>

        {{-- INFO PERIODE --}}
        Periode :
        <strong>
            @if(!empty($tanggalAwal) && !empty($tanggalAkhir))

                {{ date('d/m/Y', strtotime($tanggalAwal)) }}
                s/d
                {{ date('d/m/Y', strtotime($tanggalAkhir)) }}

            @elseif(!empty($tanggalAwal))

                Sejak {{ date('d/m/Y', strtotime($tanggalAwal)) }}

            @elseif(!empty($tanggalAkhir))

                Sampai {{ date('d/m/Y', strtotime($tanggalAkhir)) }}

            @else

                Semua Periode

            @endif
        </strong>

    </div>

    <table>

        <thead>

            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kode</th>
                <th>Supplier</th>
                <th>Cabang</th>
                <th>Total</th>
            </tr>

        </thead>

        <tbody>

            @forelse($data as $item)

            <tr>

                <td>
                    {{ $loop->iteration }}
                </td>

                <td>
                    {{ date('d/m/Y', strtotime($item->tgl_pembelian)) }}
                </td>

                <td>
                    {{ $item->kode_transaksi }}
                </td>

                <td>
                    {{ $item->nama_supplier }}
                </td>

                <td>
                    {{ $item->nama_cabang ?? '-' }}
                </td>

                <td>
                    Rp {{ number_format($item->total_bayar, 0, ',', '.') }}
                </td>

            </tr>

            @empty

            <tr>

                <td colspan="6" style="text-align:center;">
                    Data pembelian tidak tersedia
                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

    {{-- TOTAL KESELURUHAN (opsional, biar laporan lebih informatif) --}}
    @if($data->count() > 0)
    <table style="margin-top: 10px; width: 100%; border: none;">
        <tr>
            <td style="border: none; text-align: right; font-weight: bold;">
                Total Keseluruhan :
                Rp {{ number_format($data->sum('total_bayar'), 0, ',', '.') }}
            </td>
        </tr>
    </table>
    @endif

</body>
</html>