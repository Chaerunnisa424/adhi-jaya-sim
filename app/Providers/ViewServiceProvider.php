<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;

class ViewServiceProvider extends ServiceProvider
{
    public function boot()
    {
        View::composer('*', function ($view) {

            // cek login
            if (!auth()->check()) {
                return;
            }

            $user = auth()->user();

            /*
            |--------------------------------------------------------------------------
            | QUERY DASAR
            |--------------------------------------------------------------------------
            */
            $query = DB::table('notifikasi');

            /*
            |--------------------------------------------------------------------------
            | ADMIN = hanya notif cabangnya
            |--------------------------------------------------------------------------
            */
            if ($user->role === 'Admin') {

                $query->where(
                    'id_cabang',
                    $user->id_cabang
                );
            }

            /*
            |--------------------------------------------------------------------------
            | SUPERADMIN = semua notif
            |--------------------------------------------------------------------------
            */

            // ambil 5 notif terbaru
            $notifikasi = (clone $query)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            // hitung unread
            $unreadCount = (clone $query)
                ->where('status', 'unread')
                ->count();

            // share ke semua view
            $view->with([
                'notifikasi' => $notifikasi,
                'unreadCount' => $unreadCount
            ]);
        });
    }

    public function register()
    {
        //
    }
}