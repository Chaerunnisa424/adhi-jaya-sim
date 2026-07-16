<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>
        Laporan Laba Rugi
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
            margin-bottom: 20px;
        }

        .info p{
            margin: 2px 0;
            font-size: 13px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td{
            border: 1px solid black;
        }

        th,
        td{
            padding: 8px;
        }

        th{
            background: #f2f2f2;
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

    <h2>
        Laporan Laba Rugi
    </h2>

    {{-- INFO CABANG --}}
    <div class="info">

    <p>
        <strong>Cabang :</strong>
        {{ $namaCabang }}
    </p>

    <p>
        <strong>Periode :</strong>

        @if($tanggalAwal && $tanggalAkhir)

            {{ date('d/m/Y', strtotime($tanggalAwal)) }} - {{ date('d/m/Y', strtotime($tanggalAkhir)) }}

        @elseif($tanggalAwal)

            Mulai {{ date('d/m/Y', strtotime($tanggalAwal)) }}

        @elseif($tanggalAkhir)

            Sampai {{ date('d/m/Y', strtotime($tanggalAkhir)) }}

        @else

            Semua Periode

        @endif

    </p>

</div>

    <table>

        <thead>

            <tr>

                <th>No</th>
                <th>Bulan</th>
                <th>Penjualan</th>
                <th>Pembelian</th>
                <th>Laba Kotor</th>
                <th>Pengeluaran</th>
                <th>Laba Bersih</th>

            </tr>

        </thead>

        <tbody>

            @forelse($laporan as $item)

            <tr>

                <td class="text-center">
                    {{ $loop->iteration }}
                </td>

                <td>
                    {{ $item['bulan'] }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($item['penjualan'],0,',','.') }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($item['pembelian'],0,',','.') }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($item['laba_kotor'],0,',','.') }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($item['pengeluaran'],0,',','.') }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($item['laba_bersih'],0,',','.') }}
                </td>

            </tr>

            @empty

            <tr>

                <td colspan="7" class="text-center">

                    Data tidak tersedia

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</body>
</html>