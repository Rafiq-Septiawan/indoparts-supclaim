<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['activePlacement.division', 'activePlacement.group'])
            ->orderBy('name')
            ->paginate(15);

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
        if ($user->id === Auth::id()) {
            $data['role'] = $user->role;
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    public function toggle(User $user)
    {
        // Pengaman: admin tidak boleh menonaktifkan akunnya sendiri
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Kamu tidak bisa menonaktifkan akunmu sendiri.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User {$user->employee_id} berhasil {$status}.");
    }

    public function resetPassword(User $user)
    {
        // Pengaman: akun sendiri diganti lewat halaman Profile
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Password akunmu sendiri diganti lewat halaman Profile.');
        }

        $user->update([
            'password'             => '123',
            'must_change_password' => true,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Password {$user->employee_id} direset ke 123. User wajib menggantinya saat login berikutnya.");
    }

}