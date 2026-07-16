<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;

use Maatwebsite\Excel\Events\AfterSheet;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class LaporanPengeluaranExport implements
    FromCollection,
    WithHeadings,
    ShouldAutoSize,
    WithStyles,
    WithEvents
{
    protected $periode;
    protected $idCabang;
    protected $namaCabang;
    protected $data;

    public function __construct($periode = null, $idCabang = null)
    {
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

        // QUERY DATA
        $query = DB::table('pengeluaran')
            ->leftJoin(
                'cabang',
                'pengeluaran.id_cabang',
                '=',
                'cabang.id_cabang'
            )
            ->select(
                'pengeluaran.*',
                'cabang.nama_cabang'
            );

        // FILTER PERIODE
        if ($this->periode) {

            $periode = explode('-', $this->periode);

            $tahun = $periode[0];
            $bulan = $periode[1];

            $query->whereYear(
                'tgl_pengeluaran',
                $tahun
            )->whereMonth(
                'tgl_pengeluaran',
                $bulan
            );
        }

        // FILTER CABANG
        if ($this->idCabang) {

            $query->where(
                'pengeluaran.id_cabang',
                $this->idCabang
            );
        }

        $this->data = $query
            ->orderByDesc('tgl_pengeluaran')
            ->get();
    }

    public function collection()
    {
        return collect($this->data)->map(function ($item, $index) {

            return [

                'No' => $index + 1,

                'Tanggal' => date(
                    'd/m/Y',
                    strtotime($item->tgl_pengeluaran)
                ),

                'Kategori' => $item->kategori,

                'Keterangan' => $item->keterangan,

                'Nominal' => $item->nominal,

                'Cabang' => $item->nama_cabang ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        $periodeText = 'Semua Periode';

        if ($this->periode) {

            $periodeText = date(
                'F Y',
                strtotime($this->periode)
            );
        }

        return [

            ['LAPORAN PENGELUARAN'],
            ['Cabang : ' . $this->namaCabang],
            ['Periode : ' . $periodeText],
            [''],

            [
                'No',
                'Tanggal',
                'Kategori',
                'Keterangan',
                'Nominal',
                'Cabang'
            ]
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [

            // JUDUL
            1 => [

                'font' => [
                    'bold' => true,
                    'size' => 16
                ],

                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER
                ]
            ],

            // HEADER TABEL
            5 => [

                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF']
                ],

                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'rgb' => '4F81BD'
                    ]
                ],

                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER
                ]
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [

            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet;

                $totalRow = count($this->data) + 5;

                // MERGE JUDUL
                $sheet->mergeCells('A1:F1');

                // BORDER
                $sheet->getStyle("A5:F{$totalRow}")
                    ->applyFromArray([

                        'borders' => [

                            'allBorders' => [

                                'borderStyle' => Border::BORDER_THIN
                            ]
                        ]
                    ]);

                // ALIGNMENT
                $sheet->getStyle("A5:F{$totalRow}")
                    ->getAlignment()
                    ->setVertical(
                        Alignment::VERTICAL_CENTER
                    );

                // CENTER
                $sheet->getStyle("A5:B{$totalRow}")
                    ->getAlignment()
                    ->setHorizontal(
                        Alignment::HORIZONTAL_CENTER
                    );

                // NOMINAL RIGHT
                $sheet->getStyle("E6:E{$totalRow}")
                    ->getAlignment()
                    ->setHorizontal(
                        Alignment::HORIZONTAL_RIGHT
                    );

                // FORMAT RUPIAH
                $sheet->getStyle("E6:E{$totalRow}")
                    ->getNumberFormat()
                    ->setFormatCode('#,##0');
            }
        ];
    }
}