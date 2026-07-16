<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class AnalisisKeuntunganExport implements
    FromCollection,
    WithHeadings,
    WithStyles,
    ShouldAutoSize,
    WithCustomStartCell
{
    protected $data;
    protected $tanggalMulai;
    protected $tanggalSelesai;
    protected $namaCabang;
    protected $namaKategori;
    protected $namaProduk;

    public function __construct(
        $data,
        $tanggalMulai = null,
        $tanggalSelesai = null,
        $idCabang = null,
        $idKategori = null,
        $idProduk = null
    ) {
        $this->data = $data;
        $this->tanggalMulai = $tanggalMulai;
        $this->tanggalSelesai = $tanggalSelesai;

        // NAMA CABANG
        if ($idCabang) {
            $cabang = DB::table('cabang')->where('id_cabang', $idCabang)->first();
            $this->namaCabang = $cabang ? $cabang->nama_cabang : 'Semua Cabang';
        } else {
            $this->namaCabang = 'Semua Cabang';
        }

        // NAMA KATEGORI
        if ($idKategori) {
            $kategori = DB::table('kategori_produk')->where('id_kategori', $idKategori)->first();
            $this->namaKategori = $kategori ? $kategori->nama_kategori : 'Semua Kategori';
        } else {
            $this->namaKategori = 'Semua Kategori';
        }

        // NAMA PRODUK
        if ($idProduk) {
            $produk = DB::table('produk')->where('id_produk', $idProduk)->first();
            $this->namaProduk = $produk ? $produk->nama_produk : 'Semua Produk';
        } else {
            $this->namaProduk = 'Semua Produk';
        }
    }

    // MULAI DARI A5
    public function startCell(): string
    {
        return 'A5';
    }

    public function collection()
    {
        return collect($this->data)->values()->map(function ($item, $key) {

            return [

                $key + 1,

                $item->nama_produk,

                $item->nama_kategori,

                number_format($item->total_terjual, 0, ',', '.'),

                'Rp ' . number_format($item->harga_beli, 0, ',', '.'),

                'Rp ' . number_format($item->harga_jual, 0, ',', '.'),

                'Rp ' . number_format($item->keuntungan_per_item, 0, ',', '.'),

                'Rp ' . number_format($item->keuntungan_total, 0, ',', '.'),

                number_format($item->margin, 1) . '%',

                $item->stok,
            ];
        });
    }

    public function headings(): array
    {
        return [

            'No',
            'Nama Produk',
            'Kategori',
            'Total Terjual',
            'Harga Beli',
            'Harga Jual',
            'Keuntungan/Item',
            'Keuntungan Total',
            'Margin',
            'Stok Saat Ini',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();
        $lastCol = 'J';

        // FORMAT PERIODE
        $periodeText = 'Semua Periode';

        if ($this->tanggalMulai && $this->tanggalSelesai) {

            $periodeText = date('d/m/Y', strtotime($this->tanggalMulai))
                . ' - '
                . date('d/m/Y', strtotime($this->tanggalSelesai));

        } elseif ($this->tanggalMulai) {

            $periodeText = 'Mulai ' . date('d/m/Y', strtotime($this->tanggalMulai));

        } elseif ($this->tanggalSelesai) {

            $periodeText = 'Sampai ' . date('d/m/Y', strtotime($this->tanggalSelesai));
        }

        // TITLE
        $sheet->setCellValue('A1', 'ANALISIS KEUNTUNGAN PRODUK');
        $sheet->mergeCells('A1:' . $lastCol . '1');

        $sheet->getStyle('A1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER
            ]
        ]);

        // INFO CABANG / KATEGORI / PRODUK
        $sheet->setCellValue(
            'A2',
            'Cabang : ' . $this->namaCabang
                . '   |   Kategori : ' . $this->namaKategori
                . '   |   Produk : ' . $this->namaProduk
        );

        // INFO PERIODE
        $sheet->setCellValue('A3', 'Periode : ' . $periodeText);

        $sheet->getStyle('A2:A3')->applyFromArray([
            'font' => [
                'bold' => true
            ]
        ]);

        // HEADER
        $sheet->getStyle('A5:' . $lastCol . '5')->applyFromArray([

            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],

            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F81BD']
            ],

            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);

        // BORDER
        $sheet->getStyle('A5:' . $lastCol . $lastRow)
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        // ALIGNMENT
        $sheet->getStyle('A6:A' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('D6:D' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E6:H' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle('I6:J' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // BOLD KEUNTUNGAN TOTAL
        for ($i = 6; $i <= $lastRow; $i++) {

            $sheet->getStyle('H' . $i)
                ->getFont()
                ->setBold(true);
        }

        return [];
    }
}