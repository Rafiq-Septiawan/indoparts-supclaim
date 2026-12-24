<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Placement;
use App\Models\User;
use App\Models\WorkLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class WorkLogController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $canStartPicking = false;
        $canStartSet = false;
        $isAdmin = $user->role === 'admin';
        $placement = $isAdmin ? null : $user->activePlacement()->with('division')->first();

        if (!$isAdmin && $placement?->division?->isReceiving()) {
            abort(403, 'Divisi Receiving hanya mengakses laporan kesalahan.');
        }

        $isKapok = !$isAdmin && $placement && in_array($placement->position, Placement::LEAD_POSITIONS, true);
        $showFilters = $isAdmin || $isKapok;
        $divisions = collect();
        $years = [];
        $filters = [
            'division_id' => null,
            'bulan' => null,
            'tahun' => null,
        ];
        $search = trim((string) $request->input('q', ''));

        $query = WorkLog::with(['user', 'division', 'segments', 'joiners.user', 'joiners.division', 'joiners.segments'])
            ->orderByDesc('started_at')
            ->orderByDesc('id');

        if ($search !== '') {
            $escaped = addcslashes(mb_strtoupper($search), '%_\\');
            $query->where('spk_code', 'like', '%' . $escaped . '%');
        }

        if ($showFilters) {
            $title = $isAdmin ? 'Semua Pekerjaan' : 'Pekerjaan Divisi';

            if ($isKapok) {
                $canStartPicking = (bool) $placement?->division?->can_do_picking;
                $canStartSet = true;
            }

            $query->roots()->where('status', 'done');

            $divisions = Division::whereIn('name', WorkLog::WORK_FILTERS)
                ->orderBy('name')
                ->get();

            $earliest = WorkLog::roots()->where('status', 'done')->min('started_at');
            $currentYear = now()->year;
            $minYear = $earliest ? Carbon::parse($earliest)->year : $currentYear;
            $startYear = min($minYear, $currentYear - 2);
            $years = range($currentYear, $startYear);

            $divisionId = $request->filled('division_id') ? $request->integer('division_id') : null;
            $bulan = $request->filled('bulan') ? $request->integer('bulan') : null;
            $tahun = $request->filled('tahun') ? $request->integer('tahun') : null;

            if ($bulan !== null && ($bulan < 1 || $bulan > 12)) {
                $bulan = null;
            }
            if ($tahun !== null && ($tahun < 2000 || $tahun > 2100)) {
                $tahun = null;
            }

            if ($divisionId) {
                $query->where('division_id', $divisionId);
            }

            if ($bulan && $tahun) {
                $start = Carbon::create($tahun, $bulan, 1)->startOfMonth();
                $end = $start->copy()->endOfMonth();
                $query->whereBetween('started_at', [$start, $end]);
            } elseif ($tahun) {
                $start = Carbon::create($tahun, 1, 1)->startOfYear();
                $end = $start->copy()->endOfYear();
                $query->whereBetween('started_at', [$start, $end]);
            } elseif ($bulan) {
                $query->whereMonth('started_at', $bulan);
            }

            $filters = [
                'division_id' => $divisionId,
                'bulan' => $bulan,
                'tahun' => $tahun,
            ];
        } else {
            $canStartPicking = $placement
                && $placement->division
                && $placement->division->can_do_picking;

            $canStartSet = (bool) $placement;

            $title = 'Pekerjaan';

            $query->roots();
        }

        $workLogs = $query->paginate(15)->withQueryString();

        return view('work-logs.index', compact(
            'workLogs',
            'title',
            'canStartPicking',
            'canStartSet',
            'isAdmin',
            'showFilters',
            'divisions',
            'years',
            'filters',
            'search'
        ));
    }

    public function mine(Request $request)
    {
        $user = Auth::user();

        if (!$user instanceof User || $user->role === 'admin') {
            abort(403, 'Akses tidak diizinkan.');
        }

        $placement = $user->activePlacement()->with('division')->first();

        if ($placement?->division?->isReceiving()) {
            abort(403, 'Divisi Receiving hanya mengakses laporan kesalahan.');
        }

        $search = trim((string) $request->input('q', ''));

        $query = WorkLog::with(['user', 'division', 'segments'])
            ->where('user_id', $user->id)
            ->where('status', 'done')
            ->orderByDesc('finished_at')
            ->orderByDesc('id');

        if ($search !== '') {
            $escaped = addcslashes(mb_strtoupper($search), '%_\\');
            $query->where('spk_code', 'like', '%' . $escaped . '%');
        }

        $workLogs = $query->paginate(15)->withQueryString();

        return view('work-logs.mine', compact('workLogs', 'search'));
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
            'spk_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('work_logs', 'spk_code')->where('type', 'picking'),
            ],
            'item_name' => ['required', 'string', 'max:150'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'work_filter' => ['required', Rule::in(WorkLog::WORK_FILTERS)],
        ], [
            'spk_code.required' => 'Kode SPK wajib diisi.',
            'spk_code.unique' => 'Kode SPK ini sudah digunakan pada pekerjaan picking.',
            'item_name.required' => 'Nama item wajib diisi.',
            'quantity.required' => 'Quantity wajib diisi.',
            'quantity.integer' => 'Quantity harus berupa angka bulat.',
            'quantity.min' => 'Quantity minimal 1.',
            'work_filter.required' => 'Filter pekerjaan wajib dipilih.',
            'work_filter.in' => 'Filter pekerjaan harus Produksi 1 atau Produksi 2.',
        ]);

        $this->startWork($placement, $data, 'picking');

        return redirect()
            ->route('work-logs.index')
            ->with('success', 'Pekerjaan picking dimulai.');
    }

    public function createSet()
    {
        $placement = $this->setPlacement();
        $codes = $this->eligibleSetCodes();

        return view('work-logs.create-set', compact('placement', 'codes'));
    }

    public function storeSet(Request $request)
    {
        $placement = $this->setPlacement();

        $request->merge([
            'spk_code' => mb_strtoupper(trim((string) $request->input('spk_code'))),
        ]);

        $eligible = $this->eligibleSetCodes();

        $data = $request->validate([
            'spk_code' => ['required', 'string', Rule::in($eligible->pluck('spk_code')->all())],
        ], [
            'spk_code.required' => 'Kode SPK wajib dipilih.',
            'spk_code.in' => 'Kode SPK tidak tersedia. Set hanya bisa dimulai setelah semua Picking dengan kode ini selesai dan belum ada Set untuk kode ini.',
        ]);

        $source = $eligible->firstWhere('spk_code', $data['spk_code']);

        $ok = DB::transaction(function () use ($placement, $source) {
            WorkLog::where('type', 'picking')
                ->where('spk_code', $source->spk_code)
                ->lockForUpdate()
                ->get();

            $masihAdaPickingBerjalan = WorkLog::where('type', 'picking')
                ->where('spk_code', $source->spk_code)
                ->whereIn('status', ['running', 'on_hold'])
                ->exists();

            $sudahAdaSet = WorkLog::where('type', 'set')
                ->where('spk_code', $source->spk_code)
                ->exists();

            if ($masihAdaPickingBerjalan || $sudahAdaSet) {
                return false;
            }

            $this->startWork($placement, [
                'spk_code' => $source->spk_code,
                'item_name' => $source->item_name,
                'quantity' => (int) $source->quantity,
                'work_filter' => $source->work_filter,
            ], 'set');

            return true;
        });

        if (!$ok) {
            return redirect()
                ->route('work-logs.set.create')
                ->with('error', 'Kode ini sudah tidak tersedia untuk Set. Silakan pilih kode lain.');
        }

        return redirect()
            ->route('work-logs.index')
            ->with('success', 'Pekerjaan set dimulai.');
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

            if ($log->type === 'set') {
                $rootId = $log->rootId();

                $groupLogs = WorkLog::where(function ($q) use ($rootId) {
                    $q->where('id', $rootId)
                      ->orWhere('joined_from_id', $rootId);
                })->lockForUpdate()->get();

                $anyUpdated = false;

                foreach ($groupLogs as $memberLog) {
                    if ($memberLog->status === 'done') {
                        continue;
                    }

                    $memberLog->segments()->whereNull('ended_at')->update(['ended_at' => $now]);

                    $last = $memberLog->segments()->orderByDesc('id')->first();

                    $memberLog->update([
                        'status' => 'done',
                        'finished_at' => $last?->ended_at ?? $now,
                    ]);

                    $anyUpdated = true;
                }

                return $anyUpdated;
            }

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

    public function join(WorkLog $workLog)
    {
        $placement = $this->setPlacement();

        $hasil = DB::transaction(function () use ($workLog, $placement) {
            $root = WorkLog::lockForUpdate()->find($workLog->rootId());

            if (! $root || $root->type !== 'set') {
                return 'bukan_set';
            }

            if ($root->status === 'done') {
                return 'selesai';
            }

            $sudahIkut = WorkLog::where('user_id', Auth::id())
                ->where(function ($q) use ($root) {
                    $q->where('id', $root->id)
                      ->orWhere('joined_from_id', $root->id);
                })
                ->exists();

            if ($sudahIkut) {
                return 'sudah';
            }

            $now = now();

            $log = WorkLog::create([
                'user_id'        => Auth::id(),
                'division_id'    => $placement->division_id,
                'type'           => 'set',
                'spk_code'       => $root->spk_code,
                'item_name'      => $root->item_name,
                'quantity'       => $root->quantity,
                'work_filter'    => $root->work_filter,
                'joined_from_id' => $root->id,
                'status'         => 'running',
                'started_at'     => $now,
            ]);

            $log->segments()->create(['started_at' => $now]);

            return 'ok';
        });

        return match ($hasil) {
            'ok'        => back()->with('success', 'Anda ikut mengerjakan set ini.'),
            'sudah'     => back()->with('error', 'Anda sudah ikut set ini.'),
            'bukan_set' => back()->with('error', 'Hanya pekerjaan set yang dapat diikuti bersama.'),
            default     => back()->with('error', 'Set ini sudah selesai dikonfirmasi.'),
        };
    }

    public function leave(WorkLog $workLog)
    {
        $this->authorizeOwner($workLog);

        $ok = DB::transaction(function () use ($workLog) {
            $log = WorkLog::lockForUpdate()->findOrFail($workLog->id);

            if ($log->type !== 'set' || $log->status === 'done') {
                return false;
            }

            if ($log->joined_from_id === null) {
                $joiners = WorkLog::where('joined_from_id', $log->id)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                if ($joiners->isNotEmpty()) {
                    $newRoot = $joiners->first();
                    $newRoot->update(['joined_from_id' => null]);

                    if ($joiners->count() > 1) {
                        WorkLog::where('joined_from_id', $log->id)
                            ->where('id', '!=', $newRoot->id)
                            ->update(['joined_from_id' => $newRoot->id]);
                    }
                }
            }

            $log->delete();

            return true;
        });

        return $this->backWithResult($ok, 'Anda keluar dari pekerjaan set ini.', 'Tidak dapat keluar dari pekerjaan ini.');
    }

    private function authorizeOwner(WorkLog $workLog): void
    {
        $user = Auth::user();

        if ($user instanceof User && $user->isReceiving()) {
            abort(403, 'Divisi Receiving tidak mengikuti proses picking maupun set.');
        }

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

        if (!$division || $division->isReceiving() || !$division->can_do_picking) {
            abort(403, 'Divisi Anda tidak melakukan picking.');
        }

        return $placement;
    }

    /**
     * Penjaga akses Start Set: bukan admin, punya penempatan aktif,
     * dan bukan divisi Receiving.
     */
    private function setPlacement()
    {
        $user = Auth::user();

        if (!$user instanceof User || $user->role === 'admin') {
            abort(403, 'Admin tidak dapat memulai pekerjaan.');
        }

        $placement = $user->activePlacement()->with('division')->first();

        if (!$placement) {
            abort(403, 'Anda belum memiliki penempatan aktif.');
        }

        if ($placement->division?->isReceiving()) {
            abort(403, 'Divisi Receiving tidak mengikuti proses picking maupun set.');
        }

        return $placement;
    }

    /**
     * Kode SPK yang boleh dipilih untuk Set:
     * - punya Picking selesai,
     * - TIDAK ada Picking dengan kode itu yang masih berjalan atau ditahan,
     * - BELUM ada Set dengan kode itu (status apa pun).
     * Mengembalikan baris berisi spk_code, item_name, dan quantity (dari Picking).
     */
    private function eligibleSetCodes()
    {
        $pickingBelumSelesai = WorkLog::where('type', 'picking')
            ->whereIn('status', ['running', 'on_hold'])
            ->select('spk_code');

        $sudahAdaSet = WorkLog::where('type', 'set')
            ->select('spk_code');

        return WorkLog::where('type', 'picking')
            ->where('status', 'done')
            ->whereNotIn('spk_code', $pickingBelumSelesai)
            ->whereNotIn('spk_code', $sudahAdaSet)
            ->selectRaw('spk_code, MIN(item_name) as item_name, MIN(quantity) as quantity, MAX(work_filter) as work_filter')
            ->groupBy('spk_code')
            ->orderBy('spk_code')
            ->get();
    }

    /**
     * Membuat pekerjaan baru beserta segmen pertamanya. Dipakai Picking dan Set.
     * Transaksi: keduanya tersimpan bersama-sama atau tidak sama sekali.
     */
    private function startWork($placement, array $data, string $type): void
    {
        DB::transaction(function () use ($placement, $data, $type) {
            $now = now();

            $workLog = WorkLog::create([
                'user_id' => Auth::id(),
                'division_id' => $placement->division_id, // dari server
                'type' => $type,
                'spk_code' => $data['spk_code'],
                'item_name' => $data['item_name'],
                'quantity' => $data['quantity'],
                'work_filter' => $data['work_filter'] ?? null,
                'status' => 'running',
                'started_at' => $now,
            ]);

            $workLog->segments()->create(['started_at' => $now]);
        });
    }
}