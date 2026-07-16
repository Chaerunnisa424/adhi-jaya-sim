<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>
        Laporan Penjualan PDF
    </title>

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

        table,
        th,
        td{
            border: 1px solid #000;
        }

        th,
        td{
            padding: 8px;
        }

        th{
            background-color: #f2f2f2;
            text-align: center;
        }

        .text-center{
            text-align: center;
        }

        .text-right{
            text-align: right;
        }

    </style>

</head>

<body>

    {{-- JUDUL --}}
    <h2>
        Laporan Penjualan
    </h2>

    {{-- INFO FILTER --}}
    <div class="info">

        @if($namaCabang)

            Cabang :
            <strong>{{ $namaCabang }}</strong>

        @else

            Cabang :
            <strong>Semua Cabang</strong>

        @endif

        <br>

        Periode :
        <strong>
            @if(!empty($tanggalAwal) && !empty($tanggalAkhir))
                {{ date('d/m/Y', strtotime($tanggalAwal)) }} s/d {{ date('d/m/Y', strtotime($tanggalAkhir)) }}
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

                <th width="5%">
                    No
                </th>

                <th width="15%">
                    Tanggal
                </th>

                <th width="20%">
                    Kode Transaksi
                </th>

                <th width="10%">
                    Jumlah Item
                </th>

                <th width="20%">
                    Total Bayar
                </th>

                <th width="15%">
                    User
                </th>

                <th width="15%">
                    Cabang
                </th>

            </tr>

        </thead>

        <tbody>

            @forelse($data as $item)

            <tr>

                <td class="text-center">
                    {{ $loop->iteration }}
                </td>

                <td>
                    {{ date('d/m/Y', strtotime($item->tgl_penjualan)) }}
                </td>

                <td>
                    {{ $item->kode_transaksi }}
                </td>

                <td class="text-center">

                    {{ number_format((float) ($item->total_item ?? 0), 0, ',', '.') }}

                </td>

                <td class="text-right">
                    Rp {{ number_format((float) $item->total_bayar, 0, ',', '.') }}
                </td>

                <td>
                    {{ $item->nama_lengkap }}
                </td>

                <td>
                    {{ $item->nama_cabang ?? '-' }}
                </td>

            </tr>

            @empty

            <tr>

                <td colspan="7" class="text-center">
                    Data penjualan tidak tersedia
                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</body>

</html>