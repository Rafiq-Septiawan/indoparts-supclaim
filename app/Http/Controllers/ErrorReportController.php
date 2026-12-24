<?php

namespace App\Http\Controllers;

use App\Models\ErrorReport;
use App\Models\Placement;
use App\Models\ReportPhoto;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Exports\RekapWorkbook;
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
            ->with(['division'])
            ->first();

        if (
            !$placement ||
            !$placement->division_id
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

        $query = ErrorReport::with(['user', 'division', 'supplier', 'photos'])
            ->withCount('photos')
            ->orderByDesc('report_date')
            ->orderByDesc('id');

        $editAll = false;
        $editDivisionId = null;
        $canExport = false;

        if ($user->role === 'admin') {
            $title = 'Semua Laporan';
            $editAll = true;
            $canExport = true;
            $showReporter = true;
        } else {
            $placement = $user->activePlacement()->first();

            if ($placement && in_array($placement->position, Placement::LEAD_POSITIONS, true)) {
                $query->where(function ($q) use ($placement, $user) {
                    $q->where('division_id', $placement->division_id)
                    ->orWhere('user_id', $user->id);
                });

                $title = 'Laporan Divisi';
                $showReporter = true;
                $editDivisionId = (int) $placement->division_id;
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
            'editDivisionId',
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

        // Admin: semua laporan. Ketua Divisi/Kapok: hanya divisinya. Lainnya: ditolak.
        $divisionId = null;

        if ($user->role !== 'admin') {
            $placement = $user->activePlacement()->first();

            if (!$placement || ! in_array($placement->position, Placement::LEAD_POSITIONS, true)) {
                abort(403, 'Anda tidak berhak mengunduh rekap.');
            }

            $divisionId = (int) $placement->division_id;
        }

        $validated = $request->validate([
            'dari' => ['required', 'date'],
            'sampai' => ['required', 'date', 'after_or_equal:dari'],
        ]);

        $namaFile = 'rekap-laporan-'
            . $validated['dari'] . '-sd-' . $validated['sampai']
            . '.xlsx';

        return Excel::download(
            new RekapWorkbook($validated['dari'], $validated['sampai'], $divisionId),
            $namaFile
        );
    }

    public function create()
    {
        $placement = $this->getActivePlacement();

        $suppliers = Supplier::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('error-reports.create', compact(
            'placement',
            'suppliers'
        ));
    }

    public function store(Request $request)
    {
        $placement = $this->getActivePlacement();

        $customName = trim((string) $request->input('custom_supplier_name'));
        $request->merge([
            'supplier_id' => $request->filled('supplier_id') ? $request->input('supplier_id') : null,
            'custom_supplier_name' => $customName !== '' ? $customName : null,
            'supplier_type' => $request->filled('supplier_type') ? $request->input('supplier_type') : null,
        ]);

        $validated = $request->validate([
            'supplier_id' => [
                'nullable',
                'required_without:custom_supplier_name',
                Rule::exists('suppliers', 'id')
                    ->where('is_active', true),
            ],

            'custom_supplier_name' => [
                'nullable',
                'required_without:supplier_id',
                'string',
                'max:150',
            ],

            'supplier_type' => [
                'nullable',
                'required_with:custom_supplier_name',
                Rule::in(['impor', 'lokal']),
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

            'item_name' => [
                'required',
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
        ], [
            'supplier_id.required_without' => 'Pilih supplier atau ketik nama supplier secara manual.',
            'custom_supplier_name.required_without' => 'Pilih supplier atau ketik nama supplier secara manual.',
            'supplier_type.required_with' => 'Jenis supplier wajib dipilih untuk supplier manual.',
        ]);

        $containerNumber = $validated['container_number'] ?? null;
        $useCustomSupplier = ! empty($validated['custom_supplier_name']);

        $savedPaths = [];

        try {
            DB::transaction(function () use (
                $validated,
                $request,
                $placement,
                $containerNumber,
                $useCustomSupplier,
                &$savedPaths
            ) {
                $report = ErrorReport::create([
                    'user_id' => Auth::id(),
                    'division_id' => $placement->division_id,
                    'supplier_id' => $useCustomSupplier ? null : $validated['supplier_id'],
                    'custom_supplier_name' => $useCustomSupplier ? $validated['custom_supplier_name'] : null,
                    'custom_supplier_type' => $useCustomSupplier ? $validated['supplier_type'] : null,
                    'report_date' => $validated['report_date'],
                    'container_number' => $containerNumber,
                    'item_name' => $validated['item_name'],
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
            && in_array($placement->position, Placement::LEAD_POSITIONS, true)
            && (int) $placement->division_id === (int) $report->division_id
        ) {
            return;
        }

        abort(403, 'Anda tidak berhak mengedit laporan ini.');
    }

    public function edit(ErrorReport $report)
    {
        $this->authorizeEdit($report);

        $report->load(['user', 'division', 'supplier']);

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

        $report->load('division');

        $customName = trim((string) $request->input('custom_supplier_name'));
        $request->merge([
            'supplier_id' => $request->filled('supplier_id') ? $request->input('supplier_id') : null,
            'custom_supplier_name' => $customName !== '' ? $customName : null,
            'supplier_type' => $request->filled('supplier_type') ? $request->input('supplier_type') : null,
        ]);

        $validated = $request->validate([
            'supplier_id' => [
                'nullable',
                'required_without:custom_supplier_name',
                Rule::exists('suppliers', 'id')->where(function ($q) use ($report) {
                    $q->where(function ($qq) use ($report) {
                        $qq->where('is_active', true)
                           ->orWhere('id', $report->supplier_id);
                    });
                }),
            ],
            'custom_supplier_name' => ['nullable', 'required_without:supplier_id', 'string', 'max:150'],
            'supplier_type' => ['nullable', 'required_with:custom_supplier_name', Rule::in(['impor', 'lokal'])],
            'report_date' => ['required', 'date'],
            'container_number' => ['nullable', 'string', 'max:255'],
            'item_name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit' => ['required', Rule::in(['koli', 'pcs'])],
            'notes' => ['nullable', 'string'],
        ], [
            'supplier_id.required_without' => 'Pilih supplier atau ketik nama supplier secara manual.',
            'custom_supplier_name.required_without' => 'Pilih supplier atau ketik nama supplier secara manual.',
            'supplier_type.required_with' => 'Jenis supplier wajib dipilih untuk supplier manual.',
        ]);

        $containerNumber = $validated['container_number'] ?? null;
        $useCustomSupplier = ! empty($validated['custom_supplier_name']);

        $report->update([
            'supplier_id' => $useCustomSupplier ? null : $validated['supplier_id'],
            'custom_supplier_name' => $useCustomSupplier ? $validated['custom_supplier_name'] : null,
            'custom_supplier_type' => $useCustomSupplier ? $validated['supplier_type'] : null,
            'report_date' => $validated['report_date'],
            'container_number' => $containerNumber,
            'item_name' => $validated['item_name'],
            'quantity' => $validated['quantity'],
            'unit' => $validated['unit'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('error-reports.index')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    public function showPhoto(Request $request, ReportPhoto $photo)
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $photo->loadMissing('errorReport');
        $report = $photo->errorReport;

        if (! $report) {
            abort(404, 'Laporan tidak ditemukan.');
        }

        if (! $this->canViewReport($user, $report)) {
            abort(403, 'Anda tidak berhak mengakses lampiran ini.');
        }

        if (! $photo->fileExists()) {
            abort(404, 'File foto tidak ditemukan.');
        }

        $disk = Storage::disk('public');

        if ($request->boolean('thumb') && function_exists('imagecreatefromstring')) {
            $thumbnail = $this->makeThumbnail($disk->get($photo->path), 240);

            if ($thumbnail !== null) {
                return response($thumbnail, 200, [
                    'Content-Type' => 'image/jpeg',
                    'Cache-Control' => 'private, max-age=86400',
                ]);
            }
        }

        return $disk->response($photo->path, null, [
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }

    private function canViewReport(User $user, ErrorReport $report): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ((int) $report->user_id === (int) $user->id) {
            return true;
        }

        $placement = $user->activePlacement()->first();

        return $placement
            && in_array($placement->position, Placement::LEAD_POSITIONS, true)
            && (int) $placement->division_id === (int) $report->division_id;
    }

    private function makeThumbnail(string $bytes, int $maxDim): ?string
    {
        $src = @imagecreatefromstring($bytes);

        if (! $src) {
            return null;
        }

        $width = imagesx($src);
        $height = imagesy($src);

        if ($width <= 0 || $height <= 0) {
            imagedestroy($src);
            return null;
        }

        $scale = min($maxDim / $width, $maxDim / $height, 1);
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $dst = imagecreatetruecolor($newWidth, $newHeight);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        ob_start();
        imagejpeg($dst, null, 78);
        $output = ob_get_clean();

        imagedestroy($src);
        imagedestroy($dst);

        return $output !== false ? $output : null;
    }
}
