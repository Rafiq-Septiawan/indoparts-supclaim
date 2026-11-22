<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\User;
use App\Models\WorkLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WorkLogController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $canStartPicking = false;
        $query = WorkLog::with(['user', 'group', 'segments'])
            ->orderByDesc('started_at')
            ->orderByDesc('id');

        if ($user->role === 'admin') {
            $title = 'Semua Pekerjaan';
        } else {
            $placement = $user->activePlacement()->first();

            $myCodes = WorkLog::where('user_id', $user->id)->select('spk_code');

            $isKapok = $placement && $placement->position === 'kapok';
                $canStartPicking = $placement
                && $placement->division
                && $placement->division->can_do_picking;
            $query->where(function ($q) use ($myCodes, $placement, $isKapok) {
                $q->whereIn('spk_code', $myCodes);

                if ($isKapok) {
                    $q->orWhere('group_id', $placement->group_id);
                }
            });

            $title = $isKapok ? 'Pekerjaan Kelompok' : 'Pekerjaan Saya';
        }

        $workLogs = $query->paginate(15);

        return view('work-logs.index', compact('workLogs', 'title', 'canStartPicking'));
    }

    public function createPicking()
    {
        $placement = $this->pickingPlacement();

        return view('work-logs.create-picking', compact('placement'));
    }

    public function storePicking(Request $request)
    {
        $placement = $this->pickingPlacement();

        $request->merge([
            'spk_code' => mb_strtoupper(trim((string) $request->input('spk_code'))),
            'item_name' => trim((string) $request->input('item_name')),
        ]);

        $data = $request->validate([
            'spk_code' => ['required', 'string', 'max:50'],
            'item_name' => ['required', 'string', 'max:150'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
        ], [
            'spk_code.required' => 'Kode SPK wajib diisi.',
            'item_name.required' => 'Nama item wajib diisi.',
            'quantity.required' => 'Quantity wajib diisi.',
            'quantity.integer' => 'Quantity harus berupa angka bulat.',
            'quantity.min' => 'Quantity minimal 1.',
        ]);

        DB::transaction(function () use ($data, $placement) {
            $now = now();

            $workLog = WorkLog::create([
                'user_id' => Auth::id(),
                'division_id' => $placement->division_id, 
                'group_id' => $placement->group_id,       
                'type' => 'picking',
                'spk_code' => $data['spk_code'],
                'item_name' => $data['item_name'],
                'quantity' => $data['quantity'],
                'status' => 'running',
                'started_at' => $now,
            ]);

            $workLog->segments()->create(['started_at' => $now]);
        });

        return redirect()
            ->route('work-logs.index')
            ->with('success', 'Pekerjaan picking dimulai.');
    }

        public function hold(WorkLog $workLog)
    {
        $this->authorizeOwner($workLog);

        $ok = DB::transaction(function () use ($workLog) {
            $log = WorkLog::lockForUpdate()->findOrFail($workLog->id);

            if ($log->status !== 'running') {
                return false;
            }
            $log->segments()->whereNull('ended_at')->update(['ended_at' => now()]);
            $log->update(['status' => 'on_hold']);

            return true;
        });

        return $this->backWithResult($ok, 'Pekerjaan ditahan.', 'Pekerjaan ini tidak sedang berjalan.');
    }

    public function resume(WorkLog $workLog)
    {
        $this->authorizeOwner($workLog);

        $ok = DB::transaction(function () use ($workLog) {
            $log = WorkLog::lockForUpdate()->findOrFail($workLog->id);

            if ($log->status !== 'on_hold') {
                return false;
            }

            $log->segments()->create(['started_at' => now()]);
            $log->update(['status' => 'running']);

            return true;
        });

        return $this->backWithResult($ok, 'Pekerjaan dilanjutkan.', 'Pekerjaan ini tidak sedang ditahan.');
    }

    public function confirm(WorkLog $workLog)
    {
        $this->authorizeOwner($workLog);

        $ok = DB::transaction(function () use ($workLog) {
            $log = WorkLog::lockForUpdate()->findOrFail($workLog->id);

            if ($log->status === 'done') {
                return false;
            }

            $now = now();
            $log->segments()->whereNull('ended_at')->update(['ended_at' => $now]);
            $last = $log->segments()->orderByDesc('id')->first();

            $log->update([
                'status' => 'done',
                'finished_at' => $last?->ended_at ?? $now,
            ]);

            return true;
        });

        return $this->backWithResult($ok, 'Pekerjaan dikonfirmasi selesai.', 'Pekerjaan ini sudah selesai.');
    }

    private function authorizeOwner(WorkLog $workLog): void
    {
        abort_unless(
            Auth::id() === $workLog->user_id,
            403,
            'Hanya pemilik pekerjaan yang dapat mengubahnya.'
        );
    }

    private function backWithResult(bool $ok, string $success, string $failure)
    {
        return $ok
            ? back()->with('success', $success)
            : back()->with('error', $failure);
    }

    private function pickingPlacement()
    {
        $user = Auth::user();

        if (!$user instanceof User || $user->role === 'admin') {
            abort(403, 'Admin tidak dapat memulai pekerjaan.');
        }

        $placement = $user->activePlacement()->first();

        if (!$placement) {
            abort(403, 'Anda belum memiliki penempatan aktif.');
        }

        $division = Division::find($placement->division_id);

        if (!$division || !$division->can_do_picking) {
            abort(403, 'Divisi Anda tidak melakukan picking.');
        }

        return $placement;
    }
}