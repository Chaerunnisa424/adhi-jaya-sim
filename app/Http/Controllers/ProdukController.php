<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    private function prefix()
    {
        return request()->segment(1);
    }

    /**
     * =========================
     * LIST DATA PRODUK
     * =========================
     */
    public function index()
    {
        $produk = DB::table('produk')
            ->leftJoin('kategori_produk', 'produk.id_kategori', '=', 'kategori_produk.id_kategori')
            ->leftJoin('supplier', 'produk.id_supplier', '=', 'supplier.id_supplier')
            ->leftJoin('satuan_produk', 'produk.id_satuan', '=', 'satuan_produk.id_satuan')
            ->select(
                'produk.*',
                'kategori_produk.nama_kategori',
                'supplier.nama_supplier',
                'satuan_produk.nama_satuan'
            )
            ->orderByDesc('produk.id_produk')
            ->get();

        return view($this->prefix().'.produk.index', compact('produk'));
    }

    /**
     * =========================
     * FORM TAMBAH PRODUK
     * =========================
     */
    public function create()
    {
        $kategori = DB::table('kategori_produk')->orderBy('nama_kategori')->get();
        $supplier = DB::table('supplier')->get();
        $satuan = DB::table('satuan_produk')->orderBy('nama_satuan')->get();

        return view(
            $this->prefix().'.produk.create',
            compact('kategori', 'supplier', 'satuan')
        );
    }

    /**
     * =========================
     * GENERATE KODE PRODUK OTOMATIS
     * Format: {PREFIX_KATEGORI}-{NOMOR URUT 4 DIGIT}
     * Contoh: FNG-0001, PPK-0002
     * =========================
     */
    private function generateKodeProduk($idKategori)
    {
        $kategori = DB::table('kategori_produk')->where('id_kategori', $idKategori)->first();

        $prefix = $kategori->kode_prefix ?? strtoupper(substr($kategori->nama_kategori, 0, 3));

        $nomor = DB::table('produk')->where('id_kategori', $idKategori)->count() + 1;

        do {
            $kode = $prefix . '-' . str_pad($nomor, 4, '0', STR_PAD_LEFT);
            $sudahAda = DB::table('produk')->where('kode_produk', $kode)->exists();
            $nomor++;
        } while ($sudahAda);

        return $kode;
    }

    /**
     * =========================
     * HALAMAN GENERATE BARCODE VISUAL (untuk demo/cetak)
     * Catatan: filter juga string kosong ('') selain NULL,
     * supaya JsBarcode di view tidak menerima value kosong
     * yang bisa membuat proses render barcode lain ikut gagal.
     * =========================
     */
    public function barcodeDemo()
    {
        $produk = DB::table('produk')
            ->whereNotNull('barcode')
            ->where('barcode', '!=', '')
            ->orderBy('nama_produk')
            ->get();

        return view($this->prefix().'.produk.barcode', compact('produk'));
    }

    /**
     * =========================
     * SIMPAN DATA PRODUK
     * =========================
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => 'required',
            'barcode'     => 'nullable|string|unique:produk,barcode',
            'id_supplier' => 'required',
            'id_kategori' => 'required',
            'id_satuan'   => 'required',
            'harga_beli'  => 'required|numeric',
            'harga_jual'  => 'required|numeric',
        ]);

        $data['kode_produk'] = $this->generateKodeProduk($data['id_kategori']);

        Produk::create($data);

        return redirect()
            ->route('superadmin.produk.index')
            ->with('success', "Produk berhasil ditambahkan dengan kode {$data['kode_produk']}");
    }

    public function storeSatuan(Request $request)
    {
        $request->validate([
            'nama_satuan' => 'required|unique:satuan_produk,nama_satuan'
        ]);

        $id = DB::table('satuan_produk')->insertGetId([
            'nama_satuan' => $request->nama_satuan,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return response()->json([
            'id'   => $id,
            'nama' => $request->nama_satuan
        ]);
    }

    /**
     * =========================
     * FORM EDIT PRODUK
     * =========================
     */
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);

        $kategori = DB::table('kategori_produk')->orderBy('nama_kategori')->get();
        $supplier = DB::table('supplier')->get();
        $satuan = DB::table('satuan_produk')->orderBy('nama_satuan')->get();

        return view(
            $this->prefix().'.produk.edit',
            compact('produk', 'kategori', 'supplier', 'satuan')
        );
    }

    /**
     * =========================
     * UPDATE PRODUK
     * Kode produk TIDAK diubah, tetap kode awal saat create.
     * Barcode BISA diubah/dilengkapi kalau sebelumnya kosong.
     * =========================
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nama_produk' => 'required',
            'barcode'     => 'nullable|string|unique:produk,barcode,'.$id.',id_produk',
            'id_supplier' => 'required|numeric',
            'id_kategori' => 'required|numeric',
            'id_satuan'   => 'required|numeric',
            'harga_beli'  => 'required|numeric',
            'harga_jual'  => 'required|numeric',
        ]);

        Produk::findOrFail($id)->update($data);

        return redirect('/'.$this->prefix().'/produk')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * =========================
     * HAPUS PRODUK
     * =========================
     */
    public function destroy($id)
    {
        Produk::destroy($id);

        return redirect('/'.$this->prefix().'/produk')
            ->with('success', 'Produk berhasil dihapus!');
    }
}