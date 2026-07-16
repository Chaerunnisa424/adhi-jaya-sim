<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('activity_logs')
            ->join('users', 'activity_logs.user_id', '=', 'users.id_user')
            ->select(
                'activity_logs.*',
                'users.nama_lengkap',
                'users.username'
            )
            ->orderBy('activity_logs.created_at', 'desc');

        // =========================
        // FILTER MODULE
        // =========================
        if ($request->module) {
            $query->where('activity_logs.module', $request->module);
        }

        // =========================
        // FILTER USER
        // =========================
        if ($request->user_id) {
            $query->where('activity_logs.user_id', $request->user_id);
        }

        // =========================
        // FILTER DATE
        // =========================
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('activity_logs.created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $logs = $query->paginate(15);

        $users = DB::table('users')->get();

        return view('superadmin.log.index', compact('logs', 'users'));
    }
}