<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DivisionController extends Controller
{
    public function index()
    {
        $divisions = Division::orderBy('name')->get();

        return view('admin.divisions.index', compact('divisions'));
    }

    public function create()
    {
        return view('admin.divisions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:divisions,name'],
        ]);

        Division::create([
            'name'                 => $data['name'],
            'has_container_number' => $request->boolean('has_container_number'),
            'is_active'            => true,
        ]);

        return redirect()
            ->route('admin.divisions.index')
            ->with('success', 'Divisi berhasil ditambahkan.');
    }

    public function edit(Division $division)
    {
        return view('admin.divisions.edit', compact('division'));
    }

    public function update(Request $request, Division $division)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100',
                Rule::unique('divisions', 'name')->ignore($division->id)],
        ]);

        $division->update([
            'name'                 => $data['name'],
            'has_container_number' => $request->boolean('has_container_number'),
        ]);

        return redirect()
            ->route('admin.divisions.index')
            ->with('success', 'Divisi berhasil diperbarui.');
    }

    public function toggle(Division $division)
    {
        $division->update(['is_active' => ! $division->is_active]);

        $status = $division->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.divisions.index')
            ->with('success', "Divisi {$division->name} berhasil {$status}.");
    }
}