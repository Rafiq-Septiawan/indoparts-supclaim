<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GroupController extends Controller
{
    public function index()
    {
        $groups = Group::with('division')
            ->orderBy('division_id')
            ->orderBy('name')
            ->get();

        return view('admin.groups.index', compact('groups'));
    }

    public function create()
    {
        $divisions = Division::where('is_active', true)->orderBy('name')->get();

        return view('admin.groups.create', compact('divisions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'division_id' => ['required', Rule::exists('divisions', 'id')->where('is_active', true)],
            'name'        => ['required', 'string', 'max:100',
                Rule::unique('groups', 'name')->where('division_id', $request->division_id)],
        ]);

        Group::create([
            'division_id' => $data['division_id'],
            'name'        => $data['name'],
            'is_active'   => true,
        ]);

        return redirect()
            ->route('admin.groups.index')
            ->with('success', 'Kelompok berhasil ditambahkan.');
    }

    public function edit(Group $group)
    {
        $group->load('division');

        return view('admin.groups.edit', compact('group'));
    }

    public function update(Request $request, Group $group)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100',
                Rule::unique('groups', 'name')
                    ->where('division_id', $group->division_id)
                    ->ignore($group->id)],
        ]);

        $group->update(['name' => $data['name']]);

        return redirect()
            ->route('admin.groups.index')
            ->with('success', 'Kelompok berhasil diperbarui.');
    }

    public function toggle(Group $group)
    {
        $group->update(['is_active' => ! $group->is_active]);

        $status = $group->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.groups.index')
            ->with('success', "Kelompok {$group->name} berhasil {$status}.");
    }
}