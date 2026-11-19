<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Group;
use App\Models\Placement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlacementController extends Controller
{
    public function index(User $user)
    {
        $placements = $user->placements()
            ->with(['division', 'group'])
            ->orderByDesc('start_date')
            ->get();

        // Hanya divisi aktif yang punya kelompok aktif
        $divisions = Division::where('is_active', true)
            ->whereHas('groups', fn ($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->get();

        return view('admin.placements.index', compact('user', 'placements', 'divisions'));
    }

    public function store(Request $request, User $user)
    {
        $data = $request->validate([
            'division_id' => ['required', 'exists:divisions,id'],
            'position'    => ['required', 'in:user,kapok'],
            'start_date'  => ['required', 'date'],
        ]);

        $startDate = Carbon::parse($data['start_date'])->startOfDay();

        // Kelompok ditentukan dari divisi (satu divisi = satu kelompok)
        $group = Group::where('division_id', $data['division_id'])
            ->where('is_active', true)
            ->first();

        if (! $group) {
            return back()->withInput()->with('error', 'Divisi ini belum punya kelompok aktif.');
        }

        // Aturan: satu kelompok hanya satu kapok aktif
        if ($data['position'] === 'kapok') {
            $kapokLama = Placement::with('user')
                ->where('group_id', $group->id)
                ->where('position', 'kapok')
                ->where('user_id', '!=', $user->id)
                ->where(function ($q) use ($startDate) {
                    $q->whereNull('end_date')
                      ->orWhereDate('end_date', '>=', $startDate);
                })
                ->first();

            if ($kapokLama) {
                return back()->withInput()->with('error',
                    "Kelompok {$group->name} masih punya kapok aktif: {$kapokLama->user->name}. Ubah jabatan kapok lama lebih dulu.");
            }
        }

        // Penempatan yang sedang berjalan (belum punya tanggal berakhir)
        $berjalan = $user->placements()->whereNull('end_date')->latest('start_date')->first();

        if ($berjalan && $berjalan->start_date->gte($startDate)) {
            return back()->withInput()->with('error',
                'Tanggal efektif harus setelah tanggal mulai penempatan sekarang ('
                . $berjalan->start_date->format('d/m/Y') . ').');
        }

        // Dua langkah harus berhasil bersamaan, atau batal semua
        DB::transaction(function () use ($user, $data, $group, $startDate, $berjalan) {
            if ($berjalan) {
                $berjalan->update(['end_date' => $startDate->copy()->subDay()]);
            }

            $user->placements()->create([
                'division_id' => $data['division_id'],
                'group_id'    => $group->id,
                'position'    => $data['position'],
                'start_date'  => $startDate,
            ]);
        });

        return redirect()
            ->route('admin.users.placements.index', $user)
            ->with('success', 'Penempatan berhasil disimpan.');
    }
}