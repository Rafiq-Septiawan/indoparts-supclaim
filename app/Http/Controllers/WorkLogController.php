<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WorkLog;
use Illuminate\Support\Facades\Auth;

class WorkLogController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $query = WorkLog::with(['user', 'group'])
            ->orderByDesc('started_at')
            ->orderByDesc('id');

        if ($user->role === 'admin') {
            $title = 'Semua Pekerjaan';
        } else {
            $placement = $user->activePlacement()->first();

            // Kode SPK yang pernah saya kerjakan (dipakai sebagai subquery)
            $myCodes = WorkLog::where('user_id', $user->id)->select('spk_code');

            $isKapok = $placement && $placement->position === 'kapok';

            $query->where(function ($q) use ($myCodes, $placement, $isKapok) {
                // Pekerjaan saya + pekerjaan user lain dengan kode SPK yang sama
                $q->whereIn('spk_code', $myCodes);

                // Kapok: ditambah semua pekerjaan kelompoknya
                if ($isKapok) {
                    $q->orWhere('group_id', $placement->group_id);
                }
            });

            $title = $isKapok ? 'Pekerjaan Kelompok' : 'Pekerjaan Saya';
        }

        $workLogs = $query->paginate(15);

        return view('work-logs.index', compact('workLogs', 'title'));
    }
}