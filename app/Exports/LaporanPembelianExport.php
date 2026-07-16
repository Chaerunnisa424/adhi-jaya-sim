<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanPembelianExport implements
    FromCollection,
    WithHeadings,
    ShouldAutoSize,
    WithStyles
{
    protected $periode;
    protected $idCabang;
    protected $namaCabang;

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
    }

    public function collection()
    {
        $query = DB::table('pembelian')
            ->join(
                'supplier',
                'pembelian.id_supplier',
                '=',
                'supplier.id_supplier'
            )
            ->leftJoin(
                'cabang',
                'pembelian.id_cabang',
                '=',
                'cabang.id_cabang'
            )
            ->select(
                'pembelian.tgl_pembelian',
                'pembelian.kode_transaksi',
                'supplier.nama_supplier',
                'cabang.nama_cabang',
                'pembelian.total_bayar'
            );

        // FILTER PERIODE
        if ($this->periode) {

            $periode = explode('-', $this->periode);

            $tahun = $periode[0];
            $bulan = $periode[1];

            $query->whereYear('tgl_pembelian', $tahun)
                  ->whereMonth('tgl_pembelian', $bulan);
        }

        // FILTER CABANG
        if ($this->idCabang) {

            $query->where(
                'pembelian.id_cabang',
                $this->idCabang
            );
        }

        return $query
            ->orderByDesc('tgl_pembelian')
            ->get();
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

            // INFO LAPORAN
            ['LAPORAN PEMBELIAN'],
            ['Cabang : ' . $this->namaCabang],
            ['Periode : ' . $periodeText],
            [''],

            // HEADER TABEL
            [
                'Tanggal',
                'Kode Transaksi',
                'Supplier',
                'Cabang',
                'Total Bayar'
            ]
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // JUDUL
        $sheet->mergeCells('A1:E1');

        $sheet->getStyle('A1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16
            ],

            'alignment' => [
                'horizontal' => 'center'
            ]
        ]);

        // INFO
        $sheet->getStyle('A2:A3')->applyFromArray([
            'font' => [
                'bold' => true
            ]
        ]);

        // HEADER TABEL
        $sheet->getStyle('A5:E5')->applyFromArray([

            'font' => [
                'bold' => true,
                'color' => [
                    'rgb' => 'FFFFFF'
                ]
            ],

            'fill' => [
                'fillType' => 'solid',
                'startColor' => [
                    'rgb' => '198754'
                ]
            ]
        ]);

        // BORDER
        $sheet->getStyle(
            'A5:E' . $sheet->getHighestRow()
        )->applyFromArray([

            'borders' => [
                'allBorders' => [
                    'borderStyle' => 'thin'
                ]
            ]
        ]);

        return [];
    }
}