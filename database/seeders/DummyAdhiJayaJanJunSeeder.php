<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Throwable;

/**
 * Seeder data dummy: Pembelian (mingguan), Penjualan (harian), Pengeluaran (mingguan),
 * KHUSUS untuk Cabang Adhi Jaya (id_cabang = 1) saja.
 * Periode: 1 Januari 2026 -> 31 Juli 2026 (fixed, tidak mengikuti tanggal server).
 *
 * SUDAH DIKONFIRMASI KE DATABASE ASLI (adhi_jaya4):
 * - Cabang Adhi Jaya = id_cabang 1, admin cabangnya = id_user 2 (admin_adhijaya).
 * - Tabel pengeluaran kolomnya: id_pengeluaran, tgl_pengeluaran, kategori,
 *   keterangan, nominal, id_cabang, id_user (TANPA kolom timestamp).
 *
 * CATATAN LAIN:
 * 1. Stok ditambah/dikurangi manual (replikasi logic PembelianController &
 *    PenjualanController), karena di DB tidak ada trigger.
 * 2. Stok cabang Adhi Jaya di-RESET dulu ke kondisi "tipis" di awal Januari
 *    supaya cerita restock nyambung. Kalau tidak mau stok existing di-reset,
 *    komentari isi method resetStokAwal().
 *
 * Cara pakai:
 *   1. Copy file ini ke database/seeders/DummyAdhiJayaJanJunSeeder.php
 *   2. php artisan db:seed --class=DummyAdhiJayaJanJunSeeder
 *
 * SARAN: backup / dump database dulu sebelum menjalankan.
 */
class DummyAdhiJayaJanJunSeeder extends Seeder
{
    /** Cabang yang diisi datanya (hanya Adhi Jaya) */
    private int $idCabangAdhiJaya = 1;

    /** id_user default yang input transaksi untuk cabang Adhi Jaya */
    private int $idUserAdhiJaya = 2;

    private Carbon $tglMulai;
    private Carbon $tglSelesai;

    /** Counter kode_transaksi per tanggal (key: 'ymd'), reset tiap hari sesuai pola data asli */
    private array $counterPembelianHarian = [];
    private array $counterPenjualanHarian = [];
    private int $totalPembelian = 0;
    private int $totalPenjualan = 0;
    private int $counterPengeluaran = 1;

    /** Cache: id_produk yang punya baris stok_cabang untuk Adhi Jaya */
    private array $produkAdhiJaya = [];

    private array $kategoriPengeluaran = [
        'Listrik',
        'Air',
        'Gaji Karyawan',
        'Sewa Tempat',
        'Perawatan Kendaraan',
        'ATK / Perlengkapan Toko',
        'Internet',
        'Lain-lain',
    ];

    /**
     * Kategori produk yang diprioritaskan sesuai musim.
     * Jan-Mar = musim hujan -> fungisida (id_kategori 7) lebih laris & lebih sering direstock.
     * Apr-Jul = mulai kemarau -> insektisida (id_kategori 6) lebih laris & lebih sering direstock.
     */
    private function kategoriMusim(int $bulan): ?int
    {
        if (in_array($bulan, [1, 2, 3])) {
            return 7; // fungisida
        }
        if (in_array($bulan, [4, 5, 6, 7])) {
            return 6; // insektisida
        }
        return null;
    }

    public function run(): void
    {
        $this->tglMulai   = Carbon::create(2026, 1, 1);
        $this->tglSelesai = Carbon::create(2026, 7, 31);

        $produk      = DB::table('produk')->get()->keyBy('id_produk');
        $supplierIds = DB::table('supplier')->pluck('id_supplier')->toArray();

        $this->produkAdhiJaya = DB::table('stok_cabang')
            ->where('id_cabang', $this->idCabangAdhiJaya)
            ->pluck('id_produk')
            ->toArray();

        DB::beginTransaction();

        try {
            $this->resetStokAwal();

            $cursor = $this->tglMulai->copy();

            while ($cursor->lte($this->tglSelesai)) {

                // Setiap hari Senin (atau hari pertama loop) -> restock mingguan
                if ($cursor->isMonday() || $cursor->eq($this->tglMulai)) {
                    $this->generatePembelianMingguan($cursor->copy(), $produk, $supplierIds);
                    $this->generatePengeluaranMingguan($cursor->copy());
                }

                // Tiap hari -> penjualan (pakai stok real-time hasil pembelian di atas)
                $this->generatePenjualanHarian($cursor->copy(), $produk);

                $cursor->addDay();
            }

            DB::commit();

            $this->command?->info('Selesai (Cabang Adhi Jaya, Jan-Jul 2026): '
                . $this->totalPembelian . ' pembelian, '
                . $this->totalPenjualan . ' penjualan, '
                . ($this->counterPengeluaran - 1) . ' pengeluaran berhasil dibuat.');

        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Generate kode_transaksi PB-yymmdd-NNNN, counter NNNN reset tiap tanggal
     * (persis pola yang sudah dipakai di data asli, misal PB-260728-0003).
     */
private function nextKodePembelian(Carbon $tanggal): string
    {
        $key = $tanggal->format('ymd');

        if (!isset($this->counterPembelianHarian[$key])) {
            $prefix = 'PB-' . $key . '-';
            $last = DB::table('pembelian')
                ->where('kode_transaksi', 'like', $prefix . '%')
                ->orderByDesc('kode_transaksi')
                ->value('kode_transaksi');

            $this->counterPembelianHarian[$key] = $last ? (int) substr($last, -4) : 0;
        }

        $this->counterPembelianHarian[$key]++;
        $this->totalPembelian++;
        return sprintf('PB-%s-%04d', $key, $this->counterPembelianHarian[$key]);
    }

    /**
     * Generate kode_transaksi PJ-yymmdd-NNNN, counter NNNN reset tiap tanggal
     * (persis pola yang sudah dipakai di data asli, misal PJ-260728-0004).
     */
private function nextKodePenjualan(Carbon $tanggal): string
    {
        $key = $tanggal->format('ymd');

        if (!isset($this->counterPenjualanHarian[$key])) {
            $prefix = 'PJ-' . $key . '-';
            $last = DB::table('penjualan')
                ->where('kode_transaksi', 'like', $prefix . '%')
                ->orderByDesc('kode_transaksi')
                ->value('kode_transaksi');

            $this->counterPenjualanHarian[$key] = $last ? (int) substr($last, -4) : 0;
        }

        $this->counterPenjualanHarian[$key]++;
        $this->totalPenjualan++;
        return sprintf('PJ-%s-%04d', $key, $this->counterPenjualanHarian[$key]);
    }

    /**
     * Reset stok_cabang Adhi Jaya ke angka tipis, simulasi kondisi awal Januari.
     */
    private function resetStokAwal(): void
    {
        $rows = DB::table('stok_cabang')
            ->where('id_cabang', $this->idCabangAdhiJaya)
            ->get();

        foreach ($rows as $row) {
            $batasAtas = max((int) $row->stok_minimum, 3);
            $stokAwal  = random_int(0, $batasAtas);

            DB::table('stok_cabang')
                ->where('id_stok', $row->id_stok)
                ->update(['stok' => $stokAwal]);
        }
    }

    /**
     * Generate transaksi pembelian untuk minggu yang dimulai dari $awalMinggu.
     * Cabang Adhi Jaya dapat 2-3 transaksi restock tiap minggu.
     * Produk dengan stok paling tipis & sesuai musim diprioritaskan.
     */
    private function generatePembelianMingguan(Carbon $awalMinggu, $produk, array $supplierIds): void
    {
        $kategoriPrioritas = $this->kategoriMusim($awalMinggu->month);
        $jumlahTrx = random_int(2, 3);

        for ($i = 0; $i < $jumlahTrx; $i++) {

            $supplier = $supplierIds[array_rand($supplierIds)];

            $kandidat = $produk->filter(function ($p) use ($supplier) {
                return $p->id_supplier == $supplier
                    && in_array($p->id_produk, $this->produkAdhiJaya);
            });

            if ($kandidat->isEmpty()) {
                continue; // supplier ini tidak punya produk yang dijual di Adhi Jaya
            }

            $stokSaatIni = DB::table('stok_cabang')
                ->where('id_cabang', $this->idCabangAdhiJaya)
                ->whereIn('id_produk', $kandidat->pluck('id_produk'))
                ->orderBy('stok', 'asc')
                ->pluck('stok', 'id_produk');

            $kandidat = $kandidat->sortBy(function ($p) use ($stokSaatIni, $kategoriPrioritas) {
                $bukanMusim = ($kategoriPrioritas !== null && $p->id_kategori == $kategoriPrioritas) ? 0 : 1;
                return [$bukanMusim, $stokSaatIni[$p->id_produk] ?? 999];
            });

            $jumlahItem = min($kandidat->count(), random_int(4, 6));
            $itemTerpilih = $kandidat->take($jumlahItem);

            $tglTransaksi = $awalMinggu->copy()->addDays(random_int(0, 4)); // Sen-Jum
            if ($tglTransaksi->gt($this->tglSelesai)) {
                $tglTransaksi = $this->tglSelesai->copy();
            }

            $kode  = $this->nextKodePembelian($tglTransaksi);
            $total = 0;
            $detailRows = [];

            foreach ($itemTerpilih as $p) {
                $qtyBase = random_int(14, 22);
                $harga   = (float) $p->harga_beli;
                $subtotal = $qtyBase * $harga;
                $total += $subtotal;

                $detailRows[] = [
                    'id_produk'  => $p->id_produk,
                    'jumlah'     => $qtyBase,
                    'harga_beli' => $harga,
                    'subtotal'   => $subtotal,
                ];
            }

            if (empty($detailRows)) {
                continue;
            }

            $idPembelian = DB::table('pembelian')->insertGetId([
                'kode_transaksi' => $kode,
                'tgl_pembelian'  => $tglTransaksi->toDateString(),
                'id_supplier'    => $supplier,
                'id_user'        => $this->idUserAdhiJaya,
                'catatan'        => null,
                'total_bayar'    => $total,
                'id_cabang'      => $this->idCabangAdhiJaya,
                'created_at'     => $tglTransaksi->copy()->setTime(random_int(8, 16), random_int(0, 59)),
                'updated_at'     => now(),
            ]);

            foreach ($detailRows as $d) {
                DB::table('detail_pembelian')->insert([
                    'id_pembelian' => $idPembelian,
                    'id_produk'    => $d['id_produk'],
                    'jumlah'       => $d['jumlah'],
                    'harga_beli'   => $d['harga_beli'],
                    'subtotal'     => $d['subtotal'],
                ]);

                // replikasi logic stok di PembelianController::store()
                $stok = DB::table('stok_cabang')
                    ->where('id_produk', $d['id_produk'])
                    ->where('id_cabang', $this->idCabangAdhiJaya)
                    ->first();

                if ($stok) {
                    DB::table('stok_cabang')
                        ->where('id_stok', $stok->id_stok)
                        ->update(['stok' => $stok->stok + $d['jumlah']]);
                } else {
                    DB::table('stok_cabang')->insert([
                        'id_produk'    => $d['id_produk'],
                        'id_cabang'    => $this->idCabangAdhiJaya,
                        'stok'         => $d['jumlah'],
                        'stok_minimum' => 5,
                    ]);
                    $this->produkAdhiJaya[] = $d['id_produk'];
                }
            }
        }
    }

    /**
     * Generate 2-6 transaksi penjualan Adhi Jaya untuk tanggal $tanggal.
     * Selalu cek stok_cabang real-time sebelum insert -> tidak pernah minus.
     */
    private function generatePenjualanHarian(Carbon $tanggal, $produk): void
    {
        $kategoriPrioritas = $this->kategoriMusim($tanggal->month);
        $jumlahTrx = random_int(2, 6);

        for ($i = 0; $i < $jumlahTrx; $i++) {

            $stokTersedia = DB::table('stok_cabang')
                ->where('id_cabang', $this->idCabangAdhiJaya)
                ->where('stok', '>', 0)
                ->get()
                ->keyBy('id_produk');

            if ($stokTersedia->isEmpty()) {
                continue;
            }

            $jumlahItem = min($stokTersedia->count(), random_int(1, 4));

            // Bobot: produk kategori sesuai musim muncul 3x lebih sering
            $pool = [];
            foreach ($stokTersedia as $idProduk => $row) {
                $p = $produk[$idProduk] ?? null;
                $bobot = ($p && $kategoriPrioritas !== null && $p->id_kategori == $kategoriPrioritas) ? 3 : 1;
                for ($w = 0; $w < $bobot; $w++) {
                    $pool[] = $idProduk;
                }
            }

            $idTerpilih = [];
            $percobaan = 0;
            while (count($idTerpilih) < $jumlahItem && $percobaan < 30) {
                $pick = $pool[array_rand($pool)];
                if (!in_array($pick, $idTerpilih)) {
                    $idTerpilih[] = $pick;
                }
                $percobaan++;
            }

            $itemTerpilih = $stokTersedia->only($idTerpilih);

            $total = 0;
            $detailRows = [];

            foreach ($itemTerpilih as $stokRow) {
                $p = $produk[$stokRow->id_produk] ?? null;
                if (!$p) continue;

                $qty = random_int(1, min(5, (int) $stokRow->stok));
                if ($qty <= 0) continue;

                $harga = (float) $p->harga_jual;
                $subtotal = $qty * $harga;
                $total += $subtotal;

                $detailRows[] = [
                    'id_produk' => $p->id_produk,
                    'jumlah'    => $qty,
                    'harga'     => $harga,
                    'subtotal'  => $subtotal,
                    'id_stok'   => $stokRow->id_stok,
                ];
            }

            if (empty($detailRows)) {
                continue;
            }

            $kode = $this->nextKodePenjualan($tanggal);

            $idPenjualan = DB::table('penjualan')->insertGetId([
                'kode_transaksi'    => $kode,
                'tgl_penjualan'     => $tanggal->toDateString(),
                'id_user'           => $this->idUserAdhiJaya,
                'id_cabang'         => $this->idCabangAdhiJaya,
                'metode_pembayaran' => random_int(0, 4) === 0 ? 'transfer' : 'cash', // ~20% transfer
                'total_bayar'       => $total,
                'created_at'        => $tanggal->copy()->setTime(random_int(8, 20), random_int(0, 59)),
                'updated_at'        => now(),
            ]);

            foreach ($detailRows as $d) {
                DB::table('detail_penjualan')->insert([
                    'id_penjualan' => $idPenjualan,
                    'id_produk'    => $d['id_produk'],
                    'jumlah'       => $d['jumlah'],
                    'harga_jual'   => $d['harga'],
                    'subtotal'     => $d['subtotal'],
                ]);

                DB::table('stok_cabang')
                    ->where('id_stok', $d['id_stok'])
                    ->decrement('stok', $d['jumlah']);
            }
        }
    }

    /**
     * Generate 1-2 pengeluaran operasional Adhi Jaya tiap minggu.
     * Struktur tabel `pengeluaran` (sudah dikonfirmasi dari database asli):
     *   id_pengeluaran, tgl_pengeluaran, kategori, keterangan, nominal,
     *   id_cabang, id_user (tidak ada kolom timestamp sama sekali).
     */
    private function generatePengeluaranMingguan(Carbon $awalMinggu): void
    {
        $jumlahTrx = random_int(1, 2);

        for ($i = 0; $i < $jumlahTrx; $i++) {

            $tglTransaksi = $awalMinggu->copy()->addDays(random_int(0, 4));
            if ($tglTransaksi->gt($this->tglSelesai)) {
                $tglTransaksi = $this->tglSelesai->copy();
            }

            $kategori = $this->kategoriPengeluaran[array_rand($this->kategoriPengeluaran)];
            $nominal  = random_int(50, 1500) * 1000; // Rp 50.000 - Rp 1.500.000

            DB::table('pengeluaran')->insert([
                'tgl_pengeluaran' => $tglTransaksi->toDateString(),
                'kategori'        => $kategori,
                'keterangan'      => $kategori . ' - Cabang Adhi Jaya',
                'nominal'         => $nominal,
                'id_cabang'       => $this->idCabangAdhiJaya,
                'id_user'         => $this->idUserAdhiJaya,
            ]);

            $this->counterPengeluaran++;
        }
    }
}