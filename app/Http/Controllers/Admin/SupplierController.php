<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::orderBy('type')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('admin.suppliers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:impor,lokal'],
            'name' => ['required', 'string', 'max:150',
                Rule::unique('suppliers', 'name')->where('type', $request->type)],
        ]);

        Supplier::create([
            'name'      => $data['name'],
            'type'      => $data['type'],
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'type' => ['required', 'in:impor,lokal'],
            'name' => ['required', 'string', 'max:150',
                Rule::unique('suppliers', 'name')
                    ->where('type', $request->type)
                    ->ignore($supplier->id)],
        ]);

        $supplier->update([
            'type' => $data['type'],
            'name' => $data['name'],
        ]);

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', 'Supplier berhasil diperbarui.');
    }

    public function toggle(Supplier $supplier)
    {
        $supplier->update(['is_active' => ! $supplier->is_active]);

        $status = $supplier->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', "Supplier {$supplier->name} berhasil {$status}.");
    }
    
}