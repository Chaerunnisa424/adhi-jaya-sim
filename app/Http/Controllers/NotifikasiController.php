<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    /*
    |------------------------------------------------------------------
    | INDEX NOTIFIKASI
    |------------------------------------------------------------------
    */
    public function index()
    {
        $user = Auth::user();

        /*
        |==============================================================
        | ADMIN (ringan, tanpa join)
        |==============================================================
        */
        if ($user->role === 'Admin') {

            $dataNotifikasi = DB::table('notifikasi')
                ->where('notifikasi.id_cabang', $user->id_cabang)
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return view('admin.notifikasi.index', compact('dataNotifikasi'));
        }

        /*
        |==============================================================
        | SUPERADMIN (full detail join)
        |==============================================================
        */
        $dataNotifikasi = DB::table('notifikasi')
            ->leftJoin('cabang', 'cabang.id_cabang', '=', 'notifikasi.id_cabang')
            ->leftJoin('stok_cabang', 'stok_cabang.id_stok', '=', 'notifikasi.id_stok')
            ->leftJoin('produk', 'produk.id_produk', '=', 'stok_cabang.id_produk')
            ->select(
                'notifikasi.*',
                'cabang.nama_cabang',
                'produk.nama_produk',
                'stok_cabang.stok',
                'stok_cabang.stok_minimum'
            )
            ->orderBy('notifikasi.created_at', 'desc')
            ->paginate(10);

        return view('superadmin.notifikasi.index', compact('dataNotifikasi'));
    }

    /*
    |------------------------------------------------------------------
    | MARK AS READ + SMART REDIRECT
    |------------------------------------------------------------------
    */
    public function read($id)
    {
        $notif = DB::table('notifikasi')
            ->where('id_notifikasi', $id)
            ->first();

        if (!$notif) {
            return back();
        }

        // update status
        DB::table('notifikasi')
            ->where('id_notifikasi', $id)
            ->update([
                'status' => 'read'
            ]);

        $user = Auth::user();

        /*
        |--------------------------------------------------------------
        | AMBIL STOK CABANG (SAFE)
        |--------------------------------------------------------------
        */
        $stok = DB::table('stok_cabang')
            ->where('id_stok', $notif->id_stok)
            ->first();

        /*
        |==============================================================
        | ADMIN REDIRECT
        |==============================================================
        */
        if ($user->role === 'Admin') {

            if ($stok) {
                return redirect()->route('admin.stok');
            }

            return redirect()->route('notifikasi.index');
        }

        /*
        |==============================================================
        | SUPERADMIN REDIRECT
        |==============================================================
        */
        if (strtolower($user->role) === 'superadmin') {

            if ($stok) {

                return redirect()->to(
                    route('superadmin.cabang.stok', $stok->id_cabang)
                    . '?highlight_produk=' . $stok->id_produk
                );
            }

            return redirect()->route('superadmin.cabang.index');
        }

        return back();
    }

    /*
    |------------------------------------------------------------------
    | COUNT NOTIFIKASI (BELL BADGE)
    |------------------------------------------------------------------
    */
    public function count()
    {
        if (!Auth::check()) {
            return response()->json(['count' => 0]);
        }

        $user = Auth::user();

        $query = DB::table('notifikasi')
            ->where('status', 'unread');

        if ($user->role === 'Admin') {
            $query->where('id_cabang', $user->id_cabang);
        }

        return response()->json([
            'count' => $query->count()
        ]);
    }
}