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

class LaporanPenjualanExport implements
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
        $query = DB::table('penjualan')

            ->join(
                'users',
                'penjualan.id_user',
                '=',
                'users.id_user'
            )

            ->leftJoin(
                'cabang',
                'penjualan.id_cabang',
                '=',
                'cabang.id_cabang'
            )

            ->leftJoin(
                'detail_penjualan',
                'penjualan.id_penjualan',
                '=',
                'detail_penjualan.id_penjualan'
            )

            ->select(
                'penjualan.*',
                'users.nama_lengkap',
                'cabang.nama_cabang',

                DB::raw('COALESCE(SUM(detail_penjualan.jumlah),0) as total_item')
            )

            ->groupBy(
                'penjualan.id_penjualan',
                'users.nama_lengkap',
                'cabang.nama_cabang'
            );

        // FILTER PERIODE
        if ($this->periode) {

            $periode = explode('-', $this->periode);

            $tahun = $periode[0];
            $bulan = $periode[1];

            $query->whereYear('tgl_penjualan', $tahun)
                ->whereMonth('tgl_penjualan', $bulan);
        }

        // FILTER CABANG
        if ($this->idCabang) {

            $query->where(
                'penjualan.id_cabang',
                $this->idCabang
            );
        }

        $this->data = $query
            ->orderByDesc('tgl_penjualan')
            ->get();
    }

    public function collection()
    {
        return collect($this->data)->map(function ($item, $index) {

            return [

                'No' => $index + 1,

                'Tanggal' => date(
                    'd/m/Y',
                    strtotime($item->tgl_penjualan)
                ),

                'Kode Transaksi' => $item->kode_transaksi,

                'Jumlah Item' => $item->total_item ?? 0,

                'Total Bayar' => $item->total_bayar,

                'User' => $item->nama_lengkap,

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

            ['LAPORAN PENJUALAN'],
            ['Cabang : ' . $this->namaCabang],
            ['Periode : ' . $periodeText],
            [''],

            [
                'No',
                'Tanggal',
                'Kode Transaksi',
                'Jumlah Item',
                'Total Bayar',
                'User',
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

            // HEADER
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

                // TOTAL BARIS
                $totalRow = count($this->data) + 5;

                // MERGE JUDUL
                $sheet->mergeCells('A1:G1');

                // BORDER
                $sheet->getStyle("A5:G{$totalRow}")
                    ->applyFromArray([

                        'borders' => [

                            'allBorders' => [

                                'borderStyle' => Border::BORDER_THIN
                            ]
                        ]
                    ]);

                // RATA TENGAH VERTICAL
                $sheet->getStyle("A5:G{$totalRow}")
                    ->getAlignment()
                    ->setVertical(
                        Alignment::VERTICAL_CENTER
                    );

                // CENTER
                $sheet->getStyle("A5:D{$totalRow}")
                    ->getAlignment()
                    ->setHorizontal(
                        Alignment::HORIZONTAL_CENTER
                    );

                // FORMAT RUPIAH
                $sheet->getStyle("E6:E{$totalRow}")
                    ->getNumberFormat()
                    ->setFormatCode('#,##0');

                // ALIGN RIGHT
                $sheet->getStyle("E6:E{$totalRow}")
                    ->getAlignment()
                    ->setHorizontal(
                        Alignment::HORIZONTAL_RIGHT
                    );
            }
        ];
    }
}