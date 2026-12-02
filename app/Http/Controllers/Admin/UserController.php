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
            ->orderByRaw("role = 'admin' DESC")
            ->orderByRaw('LENGTH(employee_id)')
            ->orderBy('employee_id')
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
            'password'    => ['required', 'string', 'min:3', 'max:100'],
            'role'        => ['required', 'in:admin,user'],
        ]);

        User::create([
            'employee_id'          => $data['employee_id'],
            'name'                 => $data['name'],
            'role'                 => $data['role'],
            'password'             => $data['password'],
            'is_active'            => true,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan.');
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
            'password'    => ['nullable', 'string', 'min:3', 'max:100'],
        ]);

        // Password kosong = tidak diganti
        $passwordDiganti = $request->filled('password');
        if (! $passwordDiganti) {
            unset($data['password']);
        }

        $user->update($data);

        $pesan = 'Data user berhasil diperbarui.';
        if ($passwordDiganti) {
            $pesan .= ' Password baru sudah berlaku, sampaikan kepada karyawan yang bersangkutan.';
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', $pesan);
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

    public function resetPasswordForm(User $user)
    {
        return view('admin.users.reset-password', compact('user'));
    }

    public function resetPassword(Request $request, User $user)
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:3', 'max:100'],
        ]);

        $user->update([
            'password' => $data['password'],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Password {$user->employee_id} berhasil diganti. Sampaikan password baru ini kepada karyawan yang bersangkutan.");
    }

}