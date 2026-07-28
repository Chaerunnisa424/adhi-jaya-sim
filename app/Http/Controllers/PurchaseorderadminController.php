<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseorderadminController extends Controller
{
    /**
     * Daftar PO yang masuk ke cabang admin yang login (read-only + terima barang).
     */
    public function index(Request $request)
    {
        $idCabangAdmin = Auth::user()->id_cabang;

        $query = DB::table('purchase_order as po')
            ->join('supplier', 'supplier.id_supplier', '=', 'po.id_supplier')
            ->select('po.*', 'supplier.nama_supplier')
            ->selectSub(function ($sub) {
                $sub->from('pembelian')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('pembelian.id_po', 'po.id_po');
            }, 'jumlah_pembelian')
            ->where('po.id_cabang', $idCabangAdmin);

        if ($request->filled('cari')) {
            $query->where('po.kode_po', 'like', '%' . $request->cari . '%');
        }

        if ($request->filled('supplier')) {
            $query->where('po.id_supplier', $request->supplier);
        }

        if ($request->filled('status')) {
            $query->where('po.status', $request->status);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('po.tgl_po', $request->tanggal);
        }

        $limit = $request->input('limit', 10);
        $poList = $query->orderByDesc('po.created_at')->paginate($limit);

        $suppliers = DB::table('supplier')->whereNull('deleted_at')->orderBy('nama_supplier')->get();

        return view('admin.purchase-order.index', compact('poList', 'suppliers'));
    }

    /**
     * Detail 1 PO (read-only, buat admin cek fisik barang sebelum catat pembelian).
     */
    public function show($id)
    {
        $idCabangAdmin = Auth::user()->id_cabang;

        $po = DB::table('purchase_order as po')
            ->join('supplier', 'supplier.id_supplier', '=', 'po.id_supplier')
            ->select('po.*', 'supplier.nama_supplier')
            ->where('po.id_po', $id)
            ->where('po.id_cabang', $idCabangAdmin) // proteksi: admin cabang lain tidak bisa buka via URL manual
            ->first();

        if (!$po) {
            abort(404, 'Purchase Order tidak ditemukan untuk cabang ini');
        }

        $detail = DB::table('detail_purchase_order as dpo')
            ->join('produk', 'produk.id_produk', '=', 'dpo.id_produk')
            ->select('dpo.*', 'produk.nama_produk', 'produk.kode_produk')
            ->where('dpo.id_po', $id)
            ->get();

        $sudahDicatat = DB::table('pembelian')->where('id_po', $id)->exists();

        return view('admin.purchase-order.show', compact('po', 'detail', 'sudahDicatat'));
    }
}