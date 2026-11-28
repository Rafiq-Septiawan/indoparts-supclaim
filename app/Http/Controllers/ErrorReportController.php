<?php

namespace App\Http\Controllers;

use App\Models\ErrorReport;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Exports\ErrorReportsExport;
use Maatwebsite\Excel\Facades\Excel;

class ErrorReportController extends Controller
{
    private function getActivePlacement()
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $placement = $user->activePlacement()
            ->with(['division', 'group'])
            ->first();

        if (
            !$placement ||
            !$placement->division_id ||
            !$placement->group_id
        ) {
            abort(
                403,
                'Anda belum memiliki penempatan aktif yang lengkap. Hubungi Admin.'
            );
        }

        return $placement;
    }

    public function index()
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $query = ErrorReport::with(['user', 'division', 'group', 'supplier'])
            ->withCount('photos')
            ->orderByDesc('report_date')
            ->orderByDesc('id');

        $editAll = false;
        $editGroupId = null;
        $canExport = false;

        if ($user->role === 'admin') {
            $title = 'Semua Laporan';
            $editAll = true;
            $canExport = true;
            $showReporter = true;
        } else {
            $placement = $user->activePlacement()->first();

            if ($placement && $placement->position === 'kapok') {
                $query->where(function ($q) use ($placement, $user) {
                    $q->where('group_id', $placement->group_id)
                    ->orWhere('user_id', $user->id);
                });

                $title = 'Laporan Kelompok';
                $showReporter = true;
                $editGroupId = (int) $placement->group_id;
                $canExport = true;
            } else {
                $query->where('user_id', $user->id);

                $title = 'Laporan Saya';
                $showReporter = false;
            }
        }

        $rentang = [
            'minggu' => [
                now()->startOfWeek()->toDateString(),
                now()->endOfWeek()->toDateString(),
            ],
            'bulan' => [
                now()->startOfMonth()->toDateString(),
                now()->endOfMonth()->toDateString(),
            ],
            'tahun' => [
                now()->startOfYear()->toDateString(),
                now()->endOfYear()->toDateString(),
            ],
        ];

        $reports = $query->paginate(15);

        return view('error-reports.index', compact(
            'reports',
            'title',
            'showReporter',
            'editAll',
            'editGroupId',
            'canExport',
            'rentang'
        ));
    }

        public function export(Request $request)
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            abort(403, 'Akses tidak diizinkan.');
        }

        // Admin: semua laporan. Kapok: hanya kelompoknya. Lainnya: ditolak.
        $groupId = null;

        if ($user->role !== 'admin') {
            $placement = $user->activePlacement()->first();

            if (!$placement || $placement->position !== 'kapok') {
                abort(403, 'Anda tidak berhak mengunduh rekap.');
            }

            $groupId = (int) $placement->group_id;
        }

        $validated = $request->validate([
            'dari' => ['required', 'date'],
            'sampai' => ['required', 'date', 'after_or_equal:dari'],
        ]);

        $namaFile = 'rekap-laporan-'
            . $validated['dari'] . '-sd-' . $validated['sampai']
            . '.xlsx';

        return Excel::download(
            new ErrorReportsExport($validated['dari'], $validated['sampai'], $groupId),
            $namaFile
        );
    }

    public function create()
    {
        $placement = $this->getActivePlacement();

        $suppliers = Supplier::where('is_active', true)
            ->orderBy('name')
            ->get();

        $groups = Group::with('division')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('error-reports.create', compact(
            'placement',
            'suppliers',
            'groups'
        ));
    }

    public function store(Request $request)
    {
        $placement = $this->getActivePlacement();

        $validated = $request->validate([
            'group_id' => [
            'required',
                Rule::exists('groups', 'id')
                    ->where('is_active', true),
            ],
            'supplier_id' => [
                'required',
                Rule::exists('suppliers', 'id')
                    ->where('is_active', true),
            ],

            'report_date' => [
                'required',
                'date',
            ],

            'container_number' => [
                'nullable',
                'string',
                'max:255',
            ],

            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'unit' => [
                'required',
                Rule::in(['koli', 'pcs']),
            ],

            'notes' => [
                'nullable',
                'string',
            ],

            'photos' => [
                'nullable',
                'array',
                'max:5',
            ],

            'photos.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $group = Group::with('division')->findOrFail($validated['group_id']);

        $containerNumber = $group->division->has_container_number
            ? ($validated['container_number'] ?? null)
            : null;
            
        $savedPaths = [];

        try {
            DB::transaction(function () use (
                $validated,
                $request,
                $placement,
                $containerNumber,
                &$savedPaths
            ) {
                $report = ErrorReport::create([
                    'user_id' => Auth::id(),
                    'division_id' => $placement->division_id,
                    'group_id' => $validated['group_id'],
                    'supplier_id' => $validated['supplier_id'],
                    'report_date' => $validated['report_date'],
                    'container_number' => $containerNumber,
                    'quantity' => $validated['quantity'],
                    'unit' => $validated['unit'],
                    'notes' => $validated['notes'] ?? null,
                ]);

                if ($request->hasFile('photos')) {
                    foreach ($request->file('photos') as $photo) {
                        $path = $photo->store(
                            'report-photos',
                            'public'
                        );

                        $savedPaths[] = $path;

                        $report->photos()->create([
                            'path' => $path,
                        ]);
                    }
                }
            });

        } catch (\Throwable $e) {
            foreach ($savedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('error-reports.create')
            ->with('success', 'Laporan kesalahan barang berhasil disimpan.');
    }

    private function authorizeEdit(ErrorReport $report): void
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if ($user->role === 'admin') {
            return;
        }

        $placement = $user->activePlacement()->first();

        if (
            $placement
            && $placement->position === 'kapok'
            && (int) $placement->group_id === (int) $report->group_id
        ) {
            return;
        }

        abort(403, 'Anda tidak berhak mengedit laporan ini.');
    }

    public function edit(ErrorReport $report)
    {
        $this->authorizeEdit($report);

        $report->load(['user', 'division', 'group.division', 'supplier']);

        $suppliers = Supplier::where(function ($q) use ($report) {
                $q->where('is_active', true)
                  ->orWhere('id', $report->supplier_id);
            })
            ->orderBy('name')
            ->get();

        return view('error-reports.edit', compact('report', 'suppliers'));
    }

    public function update(Request $request, ErrorReport $report)
    {
        $this->authorizeEdit($report);

        $report->load('group.division');

        $validated = $request->validate([
            'supplier_id' => [
                'required',
                Rule::exists('suppliers', 'id')->where(function ($q) use ($report) {
                    $q->where(function ($qq) use ($report) {
                        $qq->where('is_active', true)
                           ->orWhere('id', $report->supplier_id);
                    });
                }),
            ],
            'report_date' => ['required', 'date'],
            'container_number' => ['nullable', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit' => ['required', Rule::in(['koli', 'pcs'])],
            'notes' => ['nullable', 'string'],
        ]);

        $containerNumber = $report->group->division->has_container_number
            ? ($validated['container_number'] ?? null)
            : null;

        $report->update([
            'supplier_id' => $validated['supplier_id'],
            'report_date' => $validated['report_date'],
            'container_number' => $containerNumber,
            'quantity' => $validated['quantity'],
            'unit' => $validated['unit'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('error-reports.index')
            ->with('success', 'Laporan berhasil diperbarui.');
    }
}
