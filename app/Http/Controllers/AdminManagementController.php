<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    public function index()
    {
        $admins = User::where('role', 'admin')->latest()->get();
        return view('superadmin.admin-index', compact('admins'));
    }

    public function create()
    {
        return view('superadmin.create-admin');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required','string','max:100'],
            'email'    => ['required','email','unique:users,email'],
            'password' => ['required','min:6'],
        ]);

        User::create([
            'name'     => $data['name'],
            'email'    => strtolower(trim($data['email'])),
            'password' => Hash::make($data['password']),
            'role'     => 'admin',
        ]);

        return redirect()->route('superadmin.admin.index')
            ->with('success','Admin berhasil dibuat.');
    }

    public function edit(User $admin)
    {
        return view('superadmin.edit-admin', compact('admin'));
    }

    public function update(Request $request, User $admin)
    {
        $data = $request->validate([
            'name'     => ['required','string','max:100'],
            'email'    => ['required','email','unique:users,email,'.$admin->id],
            'password' => ['nullable','min:6'], // opsional, kalau diisi akan diupdate
        ]);

        $admin->name = $data['name'];
        $admin->email = strtolower(trim($data['email']));
        if (!empty($data['password'])) {
            $admin->password = Hash::make($data['password']);
        }
        $admin->save();

        return redirect()->route('superadmin.admin.index')
            ->with('success','Admin berhasil diperbarui.');
    }

    public function destroy(User $admin)
    {
        $admin->delete();
        return redirect()->route('superadmin.admin.index')
            ->with('success','Admin berhasil dihapus.');
    }
}
