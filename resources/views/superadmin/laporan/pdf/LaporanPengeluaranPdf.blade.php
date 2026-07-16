<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>
        Laporan Pengeluaran PDF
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
            border: 1px solid black;
        }

        th,
        td{
            padding: 8px;
        }

        th{
            background: #f2f2f2;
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
        Laporan Pengeluaran
    </h2>

    {{-- INFO FILTER --}}
    <div class="info">

    @if($namaCabang)
        Cabang : <strong>{{ $namaCabang }}</strong>
    @else
        Cabang : <strong>Semua Cabang</strong>
    @endif

    <br>

    @if($tanggalAwal && $tanggalAkhir)
        Periode :
        <strong>
            {{ date('d/m/Y', strtotime($tanggalAwal)) }} - {{ date('d/m/Y', strtotime($tanggalAkhir)) }}
        </strong>
    @elseif($tanggalAwal)
        Periode : <strong>Mulai {{ date('d/m/Y', strtotime($tanggalAwal)) }}</strong>
    @elseif($tanggalAkhir)
        Periode : <strong>Sampai {{ date('d/m/Y', strtotime($tanggalAkhir)) }}</strong>
    @else
        Periode : <strong>Semua Periode</strong>
    @endif

</div>

    <table>

        <thead>

            <tr>

                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="20%">Kategori</th>
                <th width="30%">Keterangan</th>
                <th width="15%">Nominal</th>
                <th width="15%">Cabang</th>

            </tr>

        </thead>

        <tbody>

            @forelse($data as $item)

            <tr>

                <td class="text-center">
                    {{ $loop->iteration }}
                </td>

                <td>
                    {{ date('d/m/Y', strtotime($item->tgl_pengeluaran)) }}
                </td>

                <td>
                    {{ $item->kategori }}
                </td>

                <td>
                    {{ $item->keterangan }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($item->nominal,0,',','.') }}
                </td>

                <td>
                    {{ $item->nama_cabang ?? '-' }}
                </td>

            </tr>

            @empty

            <tr>

                <td colspan="6" class="text-center">
                    Data pengeluaran tidak tersedia
                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</body>

</html>