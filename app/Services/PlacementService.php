<?php

namespace App\Services;

use App\Models\Division;
use App\Models\Group;
use App\Models\Placement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PlacementService
{
    /**
     * Divisi yang boleh dipilih: aktif dan punya kelompok aktif.
     */
    public function availableDivisions()
    {
        return Division::where('is_active', true)
            ->whereHas('groups', fn ($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->get();
    }

    /**
     * Menempatkan atau memindahkan user. Kalau melanggar aturan, melempar
     * ValidationException: Laravel otomatis mengembalikan pengguna ke form
     * dengan pesan error dan isian lama.
     */
    public function assign(User $user, int $divisionId, string $position, Carbon $startDate): Placement
    {
        if ($user->role === 'admin') {
            throw ValidationException::withMessages([
                'division_id' => 'Akun admin tidak punya penempatan.',
            ]);
        }

        $startDate = $startDate->copy()->startOfDay();

        // Kelompok ditentukan dari divisi (satu divisi = satu kelompok)
        $group = Group::where('division_id', $divisionId)
            ->where('is_active', true)
            ->first();

        if (! $group) {
            throw ValidationException::withMessages([
                'division_id' => 'Divisi ini belum punya kelompok aktif.',
            ]);
        }

        // Aturan: satu kelompok hanya satu kapok aktif
        if ($position === 'kapok') {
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
                throw ValidationException::withMessages([
                    'position' => "Kelompok {$group->name} masih punya kapok aktif: {$kapokLama->user->name}. Ubah jabatan kapok lama lebih dulu.",
                ]);
            }
        }

        // Penempatan yang sedang berjalan (belum punya tanggal berakhir)
        $berjalan = $user->placements()->whereNull('end_date')->latest('start_date')->first();

        if ($berjalan && $berjalan->start_date->gte($startDate)) {
            throw ValidationException::withMessages([
                'start_date' => 'Tanggal efektif harus setelah tanggal mulai penempatan sekarang ('
                    . $berjalan->start_date->format('d/m/Y') . ').',
            ]);
        }

        // Dua langkah harus berhasil bersamaan, atau batal semua
        return DB::transaction(function () use ($user, $divisionId, $group, $position, $startDate, $berjalan) {
            if ($berjalan) {
                $berjalan->update(['end_date' => $startDate->copy()->subDay()]);
            }

            return $user->placements()->create([
                'division_id' => $divisionId,
                'group_id'    => $group->id,
                'position'    => $position,
                'start_date'  => $startDate,
            ]);
        });
    }
}