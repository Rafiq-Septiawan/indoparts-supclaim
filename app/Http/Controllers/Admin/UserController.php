<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'string', 'max:50', 'unique:users,employee_id'],
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'role'        => ['required', 'in:admin,user'],
        ]);

        User::create([
            'employee_id'          => $data['employee_id'],
            'name'                 => $data['name'],
            'email'                => $data['email'] ?? null,
            'role'                 => $data['role'],
            'password'             => '123',
            'is_active'            => true,
            'must_change_password' => true,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan. Password awal: 123');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'string', 'max:50',
                Rule::unique('users', 'employee_id')->ignore($user->id)],
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['nullable', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user->id)],
            'role'        => ['required', 'in:admin,user'],
        ]);

        // Admin tidak boleh mengubah role akunnya sendiri
        if ($user->id === auth()->id()) {
            $data['role'] = $user->role;
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }
}