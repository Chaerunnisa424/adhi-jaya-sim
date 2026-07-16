<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>
        Analisis Keuntungan Produk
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
            padding: 6px;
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
        Analisis Keuntungan Produk
    </h2>

    {{-- INFO FILTER --}}
    <div class="info">

        <p>
            <strong>Cabang :</strong>
            {{ $namaCabang }}
        </p>

        <p>
            <strong>Kategori :</strong>
            {{ $namaKategori }}
        </p>

        <p>
            <strong>Produk :</strong>
            {{ $namaProduk }}
        </p>

        <p>
            <strong>Periode :</strong>

            @if($tanggalMulai && $tanggalSelesai)

                {{ date('d/m/Y', strtotime($tanggalMulai)) }} - {{ date('d/m/Y', strtotime($tanggalSelesai)) }}

            @elseif($tanggalMulai)

                Mulai {{ date('d/m/Y', strtotime($tanggalMulai)) }}

            @elseif($tanggalSelesai)

                Sampai {{ date('d/m/Y', strtotime($tanggalSelesai)) }}

            @else

                Semua Periode

            @endif

        </p>

    </div>

    <table>

        <thead>

            <tr>

                <th>No</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Total Terjual</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Keuntungan/Item</th>
                <th>Keuntungan Total</th>
                <th>Margin</th>
                <th>Stok</th>

            </tr>

        </thead>

        <tbody>

            @forelse($analisis as $item)

            <tr>

                <td class="text-center">
                    {{ $loop->iteration }}
                </td>

                <td>
                    {{ $item->nama_produk }}
                </td>

                <td>
                    {{ $item->nama_kategori }}
                </td>

                <td class="text-center">
                    {{ number_format($item->total_terjual) }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($item->harga_beli,0,',','.') }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($item->harga_jual,0,',','.') }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($item->keuntungan_per_item,0,',','.') }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($item->keuntungan_total,0,',','.') }}
                </td>

                <td class="text-center">
                    {{ number_format($item->margin,1) }}%
                </td>

                <td class="text-center">
                    {{ $item->stok }}
                </td>

            </tr>

            @empty

            <tr>

                <td colspan="10" class="text-center">
                    Data tidak tersedia
                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</body>
</html>