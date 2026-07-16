<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Throwable;

/**
 * Seeder data dummy: Pembelian (mingguan), Penjualan (harian), Retur Pembelian.
 * Periode: 1 Januari 2026 -> hari ini (tanggal server saat seeder dijalankan).
 *
 * PENTING:
 * - Cabang "Cabang 3" (id_cabang = 4) sengaja TIDAK diikutkan (sesuai instruksi).
 * - Stok ditambah/dikurangi manual di sini (meniru logic PembelianController &
 *   PenjualanController), karena di DB tidak ada trigger.
 * - Stok cabang aktif (id_cabang 1 & 3) di-RESET dulu ke kondisi "tipis" supaya
 *   cerita restock awal Januari nyambung. Kalau kamu TIDAK mau stok existing
 *   di-reset, lihat catatan di method resetStokAwal().
 * - Data pengeluaran belum termasuk (schema tabel pengeluaran belum ada).
 *
 * Cara pakai:
 *   1. Copy file ini ke database/seeders/DummyTransaksiJanJulSeeder.php
 *   2. php artisan db:seed --class=DummyTransaksiJanJulSeeder
 *
 * SARAN: backup / dump database dulu sebelum menjalankan, karena seeder ini
 * insert ratusan-ribuan baris dan mengubah stok_cabang.
 */
class DummyTransaksiJanJulSeeder extends Seeder
{
    /** Cabang aktif yang dipakai untuk transaksi */
    private array $cabangAktif = [1, 3];

    /** id_user default yang input transaksi, per cabang (Admin masing2 cabang) */
    private array $userPerCabang = [
        1 => 2, // Admin1 -> cabang 1 (Adhi Jaya Tani)
        3 => 3, // Admin2 -> cabang 3 (Adhi Rekso)
    ];

    private Carbon $tglMulai;
    private Carbon $tglSelesai;

    /** Counter buat kode_transaksi biar selalu unik */
    private int $counterPembelian = 1;
    private int $counterPenjualan = 1;
    private int $counterRetur = 1;

    /** Cache: id_produk yang punya baris stok_cabang per cabang */
    private array $produkPerCabang = [];

    /** Simpan pembelian yang sudah dibuat, buat sumber data retur */
    private array $daftarPembelian = [];

    private array $alasanRetur = [
        'Barang rusak saat pengiriman',
        'Kemasan penyok / bocor',
        'Salah kirim jumlah produk',
        'Produk tidak sesuai pesanan',
        'Segel rusak saat diterima',
        'Expired date terlalu dekat',
    ];

    /**
     * Kategori produk yang diprioritaskan sesuai musim.
     * Jan-Mar = musim hujan -> fungisida (id_kategori 7) lebih laris & lebih sering direstock.
     * Apr-Jul = musim kemarau -> insektisida (id_kategori 6) lebih laris & lebih sering direstock.
     * Bulan di luar itu (kalau range diperpanjang nanti) -> null, tidak ada prioritas kategori.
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
        $this->tglSelesai = Carbon::now()->startOfDay();

        $produk      = DB::table('produk')->get()->keyBy('id_produk');
        $supplierIds = DB::table('supplier')->pluck('id_supplier')->toArray();

        foreach ($this->cabangAktif as $cabang) {
            $this->produkPerCabang[$cabang] = DB::table('stok_cabang')
                ->where('id_cabang', $cabang)
                ->pluck('id_produk')
                ->toArray();
        }

        DB::beginTransaction();

        try {
            $this->resetStokAwal();

            $cursor = $this->tglMulai->copy();

            while ($cursor->lte($this->tglSelesai)) {

                // Setiap hari Senin (atau hari pertama loop) -> generate pembelian minggu ini
                if ($cursor->isMonday() || $cursor->eq($this->tglMulai)) {
                    $this->generatePembelianMingguan($cursor->copy(), $produk, $supplierIds);
                }

                // Tiap hari -> generate penjualan (pakai stok real-time hasil pembelian di atas)
                $this->generatePenjualanHarian($cursor->copy(), $produk);

                $cursor->addDay();
            }

            $this->generateRetur($produk);

            DB::commit();

            $this->command?->info('Selesai: '
                . count($this->daftarPembelian) . ' pembelian, '
                . ($this->counterPenjualan - 1) . ' penjualan, '
                . ($this->counterRetur - 1) . ' retur berhasil dibuat.');

        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Reset stok_cabang (cabang aktif saja) ke angka tipis, simulasi kondisi awal Januari.
     * KALAU KAMU TIDAK MAU stok saat ini di-reset (misal sudah dipakai demo lain),
     * komentari isi method ini supaya stok_cabang existing tidak diubah — tapi
     * risikonya cerita "restock produk tipis di awal Januari" jadi kurang pas.
     */
    private function resetStokAwal(): void
    {
        $rows = DB::table('stok_cabang')
            ->whereIn('id_cabang', $this->cabangAktif)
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
     * Setiap cabang aktif DIJAMIN dapat restock tiap minggu (bukan cuma Januari),
     * supaya stok tidak habis & penjualan tetap stabil/naik di bulan-bulan berikutnya.
     * Produk dengan stok paling tipis selalu diprioritaskan.
     */
    private function generatePembelianMingguan(Carbon $awalMinggu, $produk, array $supplierIds): void
    {
        $kategoriPrioritas = $this->kategoriMusim($awalMinggu->month);

        // Setiap minggu: tiap cabang dapat 2-3 transaksi restock
        $rencana = [];
        foreach ($this->cabangAktif as $cabang) {
            $jumlahTrxCabang = random_int(2, 3);
            for ($i = 0; $i < $jumlahTrxCabang; $i++) {
                $rencana[] = $cabang;
            }
        }

        foreach ($rencana as $cabang) {

            $supplier = $supplierIds[array_rand($supplierIds)];

            $kandidat = $produk->filter(function ($p) use ($supplier, $cabang) {
                return $p->id_supplier == $supplier
                    && in_array($p->id_produk, $this->produkPerCabang[$cabang] ?? []);
            });

            if ($kandidat->isEmpty()) {
                continue; // supplier ini tidak punya produk yang dijual di cabang tsb
            }

            // Prioritaskan: (1) kategori sesuai musim, (2) stok paling tipis
            $stokSaatIni = DB::table('stok_cabang')
                ->where('id_cabang', $cabang)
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

            $kode  = sprintf('PB-%s-%04d', $tglTransaksi->format('ymd'), $this->counterPembelian++);
            $total = 0;
            $detailRows = [];
            $detailUntukRetur = [];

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

                $detailUntukRetur[] = ['id_produk' => $p->id_produk, 'jumlah' => $qtyBase, 'harga' => $harga];
            }

            if (empty($detailRows)) {
                continue;
            }

            $idPembelian = DB::table('pembelian')->insertGetId([
                'kode_transaksi' => $kode,
                'tgl_pembelian'  => $tglTransaksi->toDateString(),
                'id_supplier'    => $supplier,
                'id_user'        => $this->userPerCabang[$cabang],
                'catatan'        => null,
                'total_bayar'    => $total,
                'id_cabang'      => $cabang,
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
                    ->where('id_cabang', $cabang)
                    ->first();

                if ($stok) {
                    DB::table('stok_cabang')
                        ->where('id_stok', $stok->id_stok)
                        ->update(['stok' => $stok->stok + $d['jumlah']]);
                } else {
                    DB::table('stok_cabang')->insert([
                        'id_produk'    => $d['id_produk'],
                        'id_cabang'    => $cabang,
                        'stok'         => $d['jumlah'],
                        'stok_minimum' => 5,
                    ]);
                    $this->produkPerCabang[$cabang][] = $d['id_produk'];
                }
            }

            $this->daftarPembelian[] = [
                'id_pembelian' => $idPembelian,
                'id_cabang'    => $cabang,
                'id_user'      => $this->userPerCabang[$cabang],
                'tgl'          => $tglTransaksi->copy(),
                'detail'       => $detailUntukRetur,
            ];
        }
    }

    /**
     * Generate 2-6 transaksi penjualan per cabang untuk tanggal $tanggal.
     * Selalu cek stok_cabang real-time sebelum insert -> tidak pernah minus.
     * Produk kategori sesuai musim (fungisida saat hujan / insektisida saat kemarau)
     * diberi bobot lebih besar supaya lebih sering terjual, sesuai pola realistis.
     */
    private function generatePenjualanHarian(Carbon $tanggal, $produk): void
    {
        $kategoriPrioritas = $this->kategoriMusim($tanggal->month);

        foreach ($this->cabangAktif as $cabang) {

            $jumlahTrx = random_int(2, 6);

            for ($i = 0; $i < $jumlahTrx; $i++) {

                // Ambil stok yang masih tersedia (>0) untuk cabang ini, real-time
                $stokTersedia = DB::table('stok_cabang')
                    ->where('id_cabang', $cabang)
                    ->where('stok', '>', 0)
                    ->get()
                    ->keyBy('id_produk');

                if ($stokTersedia->isEmpty()) {
                    continue; // belum ada stok sama sekali, skip transaksi ini
                }

                $jumlahItem = min($stokTersedia->count(), random_int(1, 4));

                // Bangun pool berbobot: produk kategori sesuai musim muncul 3x lebih sering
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

                $kode = sprintf('PJ-%s-%05d', $tanggal->format('ymd'), $this->counterPenjualan++);

                $idPenjualan = DB::table('penjualan')->insertGetId([
                    'kode_transaksi'    => $kode,
                    'tgl_penjualan'     => $tanggal->toDateString(),
                    'id_user'           => $this->userPerCabang[$cabang],
                    'id_cabang'         => $cabang,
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

                    // replikasi decrement stok seperti PenjualanController::store()
                    DB::table('stok_cabang')
                        ->where('id_stok', $d['id_stok'])
                        ->decrement('stok', $d['jumlah']);
                }
            }
        }
    }

    /**
     * Ambil ~3% dari pembelian yang sudah dibuat, generate retur pembelian
     * (sengaja jarang / tidak setiap pembelian ada retur).
     * Status hanya: menunggu, diganti, ditolak (tanpa refund).
     * Stok TIDAK diutak-atik di sini (belum tahu logic retur di controller kamu -
     * cek dulu apakah retur diterima/diganti harus nambah/kurangi stok_cabang,
     * lalu sesuaikan bagian ini kalau perlu).
     */
    private function generateRetur($produk): void
    {
        $statusOptions = ['menunggu', 'diganti', 'ditolak'];

        $jumlahRetur = (int) round(count($this->daftarPembelian) * 0.03);
        if ($jumlahRetur < 1) {
            return;
        }

        $terpilih = collect($this->daftarPembelian)->random(min($jumlahRetur, count($this->daftarPembelian)));
        if (!$terpilih instanceof \Illuminate\Support\Collection) {
            $terpilih = collect([$terpilih]);
        }

        foreach ($terpilih as $pb) {
            $tglRetur = $pb['tgl']->copy()->addDays(random_int(2, 7));
            if ($tglRetur->gt($this->tglSelesai)) {
                $tglRetur = $this->tglSelesai->copy();
            }

            $jumlahItemRetur = min(count($pb['detail']), random_int(1, 2));
            $itemRetur = collect($pb['detail'])->random(min($jumlahItemRetur, count($pb['detail'])));
            if (!$itemRetur instanceof \Illuminate\Support\Collection) {
                $itemRetur = collect([$itemRetur]);
            }

            $totalRetur = 0;
            $detailRetur = [];

            foreach ($itemRetur as $item) {
                $qtyRetur = random_int(1, max(1, (int) floor($item['jumlah'] * 0.3)));
                $subtotal = $qtyRetur * $item['harga'];
                $totalRetur += $subtotal;

                $detailRetur[] = [
                    'id_produk' => $item['id_produk'],
                    'jumlah'    => $qtyRetur,
                    'harga'     => $item['harga'],
                    'subtotal'  => $subtotal,
                ];
            }

            if (empty($detailRetur)) {
                continue;
            }

            $idRetur = DB::table('retur_pembelian')->insertGetId([
                'id_pembelian'  => $pb['id_pembelian'],
                'tanggal_retur' => $tglRetur->toDateString(),
                'total_retur'   => $totalRetur,
                'keterangan'    => $this->alasanRetur[array_rand($this->alasanRetur)],
                'id_cabang'     => $pb['id_cabang'],
                'id_user'       => $pb['id_user'],
                'created_at'    => $tglRetur->copy()->setTime(random_int(9, 15), random_int(0, 59)),
                'updated_at'    => now(),
                'status'        => $statusOptions[array_rand($statusOptions)],
            ]);

            foreach ($detailRetur as $d) {
                DB::table('detail_retur_pembelian')->insert([
                    'id_retur'  => $idRetur,
                    'id_produk' => $d['id_produk'],
                    'jumlah'    => $d['jumlah'],
                    'harga'     => $d['harga'],
                    'subtotal'  => $d['subtotal'],
                ]);
            }

            $this->counterRetur++;
        }
    }
}