<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Placement;
use App\Models\User;
use App\Services\PlacementService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlacementController extends Controller
{
    public function index(User $user, PlacementService $service)
    {
        abort_if($user->role === 'admin' || $user->isControlAccount(), 404);

        $placements = $user->placements()
            ->with(['division'])
            ->orderByDesc('start_date')
            ->get();

        $divisions = $service->availableDivisions();

        return view('admin.placements.index', compact('user', 'placements', 'divisions'));
    }

    public function store(Request $request, User $user, PlacementService $service)
    {
        $data = $request->validate([
            'division_id' => ['required', 'exists:divisions,id'],
            'position'    => ['required', Rule::in(array_keys(Placement::POSITIONS))],
            'start_date'  => ['required', 'date'],
        ]);

        $service->assign(
            $user,
            (int) $data['division_id'],
            $data['position'],
            Carbon::parse($data['start_date'])
        );

        return redirect()
            ->route('admin.users.placements.index', $user)
            ->with('success', 'Penempatan berhasil disimpan.');
    }
}