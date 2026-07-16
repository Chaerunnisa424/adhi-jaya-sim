<?php

namespace App\Exports;

use Illuminate\Support\Collection;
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

class LaporanLabaRugiExport implements
    FromCollection,
    WithHeadings,
    WithStyles,
    ShouldAutoSize,
    WithCustomStartCell
{
    protected $data;
    protected $periode;
    protected $idCabang;
    protected $namaCabang;

    public function __construct(
        $data,
        $periode = null,
        $idCabang = null
    )
    {
        $this->data = $data;
        $this->periode = $periode;
        $this->idCabang = $idCabang;

        // AMBIL NAMA CABANG
        if ($idCabang) {

            $cabang = DB::table('cabang')
                ->where('id_cabang', $idCabang)
                ->first();

            $this->namaCabang = $cabang
                ? $cabang->nama_cabang
                : 'Semua Cabang';

        } else {

            $this->namaCabang = 'Semua Cabang';
        }
    }

    // MULAI DARI A5
    public function startCell(): string
    {
        return 'A5';
    }

    public function collection()
    {
        return collect($this->data)->map(function ($item) {

            return [

                $item['bulan'],

                'Rp ' . number_format(
                    $item['penjualan'],
                    0,
                    ',',
                    '.'
                ),

                'Rp ' . number_format(
                    $item['pembelian'],
                    0,
                    ',',
                    '.'
                ),

                'Rp ' . number_format(
                    $item['laba_kotor'],
                    0,
                    ',',
                    '.'
                ),

                'Rp ' . number_format(
                    $item['pengeluaran'],
                    0,
                    ',',
                    '.'
                ),

                'Rp ' . number_format(
                    $item['laba_bersih'],
                    0,
                    ',',
                    '.'
                ),
            ];
        });
    }

    public function headings(): array
    {
        return [

            'Bulan',

            'Total Penjualan',

            'Total Pembelian',

            'Laba Kotor',

            'Pengeluaran',

            'Laba Bersih'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();

        // FORMAT PERIODE
        $periodeText = 'Semua Periode';

        if ($this->periode) {

            $periodeText = date(
                'F Y',
                strtotime($this->periode)
            );
        }

        // TITLE
        $sheet->setCellValue(
            'A1',
            'LAPORAN LABA RUGI'
        );

        $sheet->mergeCells('A1:F1');

        $sheet->getStyle('A1')->applyFromArray([

            'font' => [

                'bold' => true,
                'size' => 16,

            ],

            'alignment' => [

                'horizontal' =>
                    Alignment::HORIZONTAL_CENTER

            ]

        ]);

        // INFO CABANG
        $sheet->setCellValue(
            'A2',
            'Cabang : ' . $this->namaCabang
        );

        // INFO PERIODE
        $sheet->setCellValue(
            'A3',
            'Periode : ' . $periodeText
        );

        $sheet->getStyle('A2:A3')->applyFromArray([

            'font' => [

                'bold' => true
            ]
        ]);

        // HEADER
        $sheet->getStyle('A5:F5')->applyFromArray([

            'font' => [

                'bold' => true,
                'color' => [
                    'rgb' => 'FFFFFF'
                ]

            ],

            'fill' => [

                'fillType' =>
                    Fill::FILL_SOLID,

                'startColor' => [
                    'rgb' => '4F81BD'
                ]

            ],

            'alignment' => [

                'horizontal' =>
                    Alignment::HORIZONTAL_CENTER,

                'vertical' =>
                    Alignment::VERTICAL_CENTER

            ]

        ]);

        // BORDER
        $sheet->getStyle('A5:F' . $lastRow)
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(
                Border::BORDER_THIN
            );

        // ALIGNMENT
        $sheet->getStyle('A6:A' . $lastRow)
            ->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_CENTER
            );

        $sheet->getStyle('B6:F' . $lastRow)
            ->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_RIGHT
            );

        // BOLD LABA BERSIH
        for ($i = 6; $i <= $lastRow; $i++) {

            $sheet->getStyle('F' . $i)
                ->getFont()
                ->setBold(true);
        }

        return [];
    }
}