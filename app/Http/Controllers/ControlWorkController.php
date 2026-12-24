<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\User;
use App\Models\WorkLog;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ControlWorkController extends Controller
{
    private function controlUser(): User
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->isControlAccount()) {
            abort(403, 'Akses khusus akun pusat divisi.');
        }

        return $user;
    }

    /**
     * @return Collection<int, Division>
     */
    private function managedDivisions(User $controlUser): Collection
    {
        $names = array_map('mb_strtoupper', $controlUser->controlledDivisionNames());

        return Division::where('is_active', true)
            ->orderBy('name')
            ->get()
            ->filter(fn (Division $d) => in_array(mb_strtoupper(trim($d->name)), $names, true))
            ->values();
    }

    private function resolveDivisionIds(User $controlUser, ?int $divisionId): array
    {
        $divisions = $this->managedDivisions($controlUser);
        $allowedIds = $divisions->pluck('id')->all();

        if ($divisionId !== null && in_array($divisionId, $allowedIds, true)) {
            return [$divisionId];
        }

        return $allowedIds;
    }

    /**
     * @return Collection<int, User>
     */
    private function managedUsers(User $controlUser, ?int $divisionId = null): Collection
    {
        $divisionIds = $this->resolveDivisionIds($controlUser, $divisionId);

        if (empty($divisionIds)) {
            return collect();
        }

        return User::query()
            ->with(['activePlacement.division'])
            ->where('role', 'user')
            ->where('is_active', true)
            ->whereHas('activePlacement', fn ($q) => $q->whereIn('division_id', $divisionIds))
            ->orderByRaw('LENGTH(employee_id)')
            ->orderBy('employee_id')
            ->get()
            ->sortBy(fn (User $u) => ($u->activePlacement?->division?->name ?? '') . '|' . $u->employee_id)
            ->values();
    }

    private function authorizeTargetWorkLog(User $controlUser, WorkLog $workLog): void
    {
        $allowedIds = $this->managedDivisions($controlUser)->pluck('id')->all();
        $targetUser = User::with('activePlacement')->find($workLog->user_id);

        $inAllowedDivision = $targetUser
            && $targetUser->role === 'user'
            && $targetUser->activePlacement
            && in_array((int) $targetUser->activePlacement->division_id, $allowedIds, true);

        if (! $inAllowedDivision) {
            abort(403, 'Anda tidak berhak mengelola pekerjaan user ini.');
        }
    }

    private function validateWorkInput(Request $request, User $controlUser): array
    {
        $request->merge([
            'spk_code' => mb_strtoupper(trim((string) $request->input('spk_code'))),
            'item_name' => trim((string) $request->input('item_name')),
        ]);

        $workFilterRules = $controlUser->isProduksiControl()
            ? ['required', Rule::in(WorkLog::WORK_FILTERS)]
            : ['nullable', 'string', 'max:50'];

        return $request->validate([
            'type' => ['required', Rule::in(['picking', 'set'])],
            'spk_code' => ['required', 'string', 'max:50'],
            'item_name' => ['required', 'string', 'max:150'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'work_filter' => $workFilterRules,
            'division_id' => ['nullable', 'integer'],
        ], [
            'spk_code.required' => 'Kode SPK wajib diisi.',
            'item_name.required' => 'Nama item wajib diisi.',
            'quantity.required' => 'Quantity wajib diisi.',
            'quantity.integer' => 'Quantity harus berupa angka bulat.',
            'quantity.min' => 'Quantity minimal 1.',
        ]);
    }

    private function createWorkLogForUser(User $targetUser, array $data): bool
    {
        $placement = $targetUser->activePlacement;

        if (! $placement) {
            return false;
        }

        $alreadyActive = WorkLog::where('user_id', $targetUser->id)
            ->where('type', $data['type'])
            ->where('spk_code', $data['spk_code'])
            ->whereIn('status', ['running', 'on_hold'])
            ->exists();

        if ($alreadyActive) {
            return false;
        }

        $now = now();
        $workFilter = $data['work_filter'] ?? ($placement->division?->name ?? null);

        $log = WorkLog::create([
            'user_id' => $targetUser->id,
            'division_id' => $placement->division_id,
            'type' => $data['type'],
            'spk_code' => $data['spk_code'],
            'item_name' => $data['item_name'],
            'quantity' => (int) $data['quantity'],
            'work_filter' => $workFilter,
            'status' => 'running',
            'started_at' => $now,
        ]);

        $log->segments()->create(['started_at' => $now]);

        return true;
    }

    public function index(Request $request)
    {
        $controlUser = $this->controlUser();
        $divisions = $this->managedDivisions($controlUser);
        $selectedDivisionId = $request->filled('division_id') ? $request->integer('division_id') : null;

        if ($selectedDivisionId !== null && ! $divisions->contains('id', $selectedDivisionId)) {
            $selectedDivisionId = null;
        }

        $users = $this->managedUsers($controlUser, $selectedDivisionId);
        $userIds = $users->pluck('id')->all();

        $activeLogsByUser = WorkLog::with('segments')
            ->whereIn('user_id', $userIds)
            ->whereIn('status', ['running', 'on_hold'])
            ->orderByDesc('started_at')
            ->get()
            ->groupBy('user_id');

        $isProduksi = $controlUser->isProduksiControl();

        return view('control.index', compact(
            'users',
            'divisions',
            'selectedDivisionId',
            'activeLogsByUser',
            'isProduksi'
        ));
    }

    public function startAll(Request $request)
    {
        $controlUser = $this->controlUser();
        $data = $this->validateWorkInput($request, $controlUser);
        $divisionId = isset($data['division_id']) ? (int) $data['division_id'] : null;

        $users = $this->managedUsers($controlUser, $divisionId);

        if ($users->isEmpty()) {
            return back()->with('error', 'Tidak ada user aktif pada divisi yang dipilih.');
        }

        $started = DB::transaction(function () use ($users, $data) {
            $count = 0;

            foreach ($users as $targetUser) {
                if ($this->createWorkLogForUser($targetUser, $data)) {
                    $count++;
                }
            }

            return $count;
        });

        return back()->with(
            $started > 0 ? 'success' : 'error',
            $started > 0
                ? "Pekerjaan dimulai untuk {$started} user."
                : 'Semua user sudah memiliki pekerjaan aktif untuk SPK tersebut.'
        );
    }

    public function holdAll(Request $request)
    {
        $controlUser = $this->controlUser();
        $divisionId = $request->filled('division_id') ? $request->integer('division_id') : null;
        $userIds = $this->managedUsers($controlUser, $divisionId)->pluck('id')->all();

        $count = DB::transaction(function () use ($userIds) {
            $logs = WorkLog::whereIn('user_id', $userIds)
                ->where('status', 'running')
                ->lockForUpdate()
                ->get();

            $now = now();

            foreach ($logs as $log) {
                $log->segments()->whereNull('ended_at')->update(['ended_at' => $now]);
                $log->update(['status' => 'on_hold']);
            }

            return $logs->count();
        });

        return back()->with(
            $count > 0 ? 'success' : 'error',
            $count > 0
                ? "{$count} pekerjaan berhasil di-hold."
                : 'Tidak ada pekerjaan yang sedang berjalan.'
        );
    }

    public function resumeAll(Request $request)
    {
        $controlUser = $this->controlUser();
        $divisionId = $request->filled('division_id') ? $request->integer('division_id') : null;
        $userIds = $this->managedUsers($controlUser, $divisionId)->pluck('id')->all();

        $count = DB::transaction(function () use ($userIds) {
            $logs = WorkLog::whereIn('user_id', $userIds)
                ->where('status', 'on_hold')
                ->lockForUpdate()
                ->get();

            $now = now();

            foreach ($logs as $log) {
                $log->segments()->create(['started_at' => $now]);
                $log->update(['status' => 'running']);
            }

            return $logs->count();
        });

        return back()->with(
            $count > 0 ? 'success' : 'error',
            $count > 0
                ? "{$count} pekerjaan dilanjutkan."
                : 'Tidak ada pekerjaan yang sedang di-hold.'
        );
    }

    public function confirmAll(Request $request)
    {
        $controlUser = $this->controlUser();
        $divisionId = $request->filled('division_id') ? $request->integer('division_id') : null;
        $userIds = $this->managedUsers($controlUser, $divisionId)->pluck('id')->all();

        $count = DB::transaction(function () use ($userIds) {
            $logs = WorkLog::whereIn('user_id', $userIds)
                ->whereIn('status', ['running', 'on_hold'])
                ->lockForUpdate()
                ->get();

            $now = now();

            foreach ($logs as $log) {
                $log->segments()->whereNull('ended_at')->update(['ended_at' => $now]);
                $last = $log->segments()->orderByDesc('id')->first();

                $log->update([
                    'status' => 'done',
                    'finished_at' => $last?->ended_at ?? $now,
                ]);
            }

            return $logs->count();
        });

        return back()->with(
            $count > 0 ? 'success' : 'error',
            $count > 0
                ? "{$count} pekerjaan dikonfirmasi selesai."
                : 'Tidak ada pekerjaan aktif untuk dikonfirmasi.'
        );
    }

    public function deleteAll(Request $request)
    {
        $controlUser = $this->controlUser();
        $divisionId = $request->filled('division_id') ? $request->integer('division_id') : null;
        $userIds = $this->managedUsers($controlUser, $divisionId)->pluck('id')->all();

        $count = DB::transaction(function () use ($userIds) {
            $logs = WorkLog::whereIn('user_id', $userIds)
                ->whereIn('status', ['running', 'on_hold'])
                ->lockForUpdate()
                ->get();

            if ($logs->isEmpty()) {
                return 0;
            }

            $logIds = $logs->pluck('id')->all();

            WorkLog::whereIn('joined_from_id', $logIds)
                ->whereNotIn('id', $logIds)
                ->update(['joined_from_id' => null]);

            WorkLog::whereIn('id', $logIds)
                ->whereNotNull('joined_from_id')
                ->delete();

            WorkLog::whereIn('id', $logIds)->delete();

            return $logs->count();
        });

        return back()->with(
            $count > 0 ? 'success' : 'error',
            $count > 0
                ? "{$count} pekerjaan aktif berhasil dihapus."
                : 'Tidak ada pekerjaan aktif untuk dihapus.'
        );
    }

    public function startUser(Request $request, User $targetUser)
    {
        $controlUser = $this->controlUser();
        $managedIds = $this->managedUsers($controlUser)->pluck('id')->all();

        if (! in_array($targetUser->id, $managedIds, true)) {
            abort(403, 'Anda tidak berhak memulai pekerjaan untuk user ini.');
        }

        $data = $this->validateWorkInput($request, $controlUser);
        $targetUser->load('activePlacement.division');

        $ok = DB::transaction(fn () => $this->createWorkLogForUser($targetUser, $data));

        return back()->with(
            $ok ? 'success' : 'error',
            $ok
                ? "Pekerjaan dimulai untuk {$targetUser->name}."
                : "{$targetUser->name} sudah memiliki pekerjaan aktif untuk SPK tersebut."
        );
    }

    public function holdWorkLog(WorkLog $workLog)
    {
        $controlUser = $this->controlUser();
        $this->authorizeTargetWorkLog($controlUser, $workLog);

        $ok = DB::transaction(function () use ($workLog) {
            $log = WorkLog::lockForUpdate()->findOrFail($workLog->id);

            if ($log->status !== 'running') {
                return false;
            }

            $log->segments()->whereNull('ended_at')->update(['ended_at' => now()]);
            $log->update(['status' => 'on_hold']);

            return true;
        });

        return back()->with($ok ? 'success' : 'error', $ok ? 'Pekerjaan di-hold.' : 'Pekerjaan tidak sedang berjalan.');
    }

    public function resumeWorkLog(WorkLog $workLog)
    {
        $controlUser = $this->controlUser();
        $this->authorizeTargetWorkLog($controlUser, $workLog);

        $ok = DB::transaction(function () use ($workLog) {
            $log = WorkLog::lockForUpdate()->findOrFail($workLog->id);

            if ($log->status !== 'on_hold') {
                return false;
            }

            $log->segments()->create(['started_at' => now()]);
            $log->update(['status' => 'running']);

            return true;
        });

        return back()->with($ok ? 'success' : 'error', $ok ? 'Pekerjaan dilanjutkan.' : 'Pekerjaan tidak sedang di-hold.');
    }

    public function confirmWorkLog(WorkLog $workLog)
    {
        $controlUser = $this->controlUser();
        $this->authorizeTargetWorkLog($controlUser, $workLog);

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

        return back()->with($ok ? 'success' : 'error', $ok ? 'Pekerjaan dikonfirmasi selesai.' : 'Pekerjaan sudah selesai.');
    }

    public function deleteWorkLog(WorkLog $workLog)
    {
        $controlUser = $this->controlUser();
        $this->authorizeTargetWorkLog($controlUser, $workLog);

        $ok = DB::transaction(function () use ($workLog) {
            $log = WorkLog::lockForUpdate()->findOrFail($workLog->id);

            if ($log->status === 'done') {
                return false;
            }

            WorkLog::where('joined_from_id', $log->id)->update(['joined_from_id' => null]);
            $log->delete();

            return true;
        });

        return back()->with($ok ? 'success' : 'error', $ok ? 'Pekerjaan dihapus.' : 'Pekerjaan yang sudah selesai tidak dapat dihapus.');
    }
}
