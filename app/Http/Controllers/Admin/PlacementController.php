<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class PlacementController extends Controller
{
    public function index(User $user)
    {
        $placements = $user->placements()
            ->with(['division', 'group'])
            ->orderByDesc('start_date')
            ->get();

        return view('admin.placements.index', compact('user', 'placements'));
    }
}