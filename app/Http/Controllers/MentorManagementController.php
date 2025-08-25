<?php

namespace App\Http\Controllers;

use App\Models\Mentor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MentorManagementController extends Controller
{
    // Form tambah mentor
    public function create()
    {
        $bidang = Mentor::BIDANG;
        return view('mentor.create', compact('bidang'));
    }

    // Simpan mentor
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'   => ['required','string','max:120'],
            'email'  => ['required','email','unique:mentors,email'],
            'photo'  => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'bidang' => ['required','in:' . implode(',', Mentor::BIDANG)],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            // simpan ke storage/app/public/mentors
            $photoPath = $request->file('photo')->store('mentors', 'public');
        }

        Mentor::create([
            'name'       => $data['name'],
            'email'      => strtolower(trim($data['email'])),
            'photo_path' => $photoPath,
            'bidang'     => $data['bidang'],
        ]);

        // Kembali ke dashboard sesuai role
        $role = auth()->user()->role ?? 'admin';
        $route = $role === 'superadmin' ? 'superadmin.dashboard' : 'admin.dashboard';

        return redirect()->route($route)->with('success', 'Mentor berhasil ditambahkan.');
    }

    public function edit(Mentor $mentor)
{
    $bidang = Mentor::BIDANG;
    return view('mentor.edit', compact('mentor', 'bidang'));
}

public function update(Request $request, Mentor $mentor)
{
    $data = $request->validate([
        'name'   => ['required','string','max:120'],
        'email'  => ['required','email','unique:mentors,email,'.$mentor->id],
        'photo'  => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        'bidang' => ['required','in:' . implode(',', Mentor::BIDANG)],
    ]);

    // jika ada foto baru → hapus lama, upload baru
    if ($request->hasFile('photo')) {
        if ($mentor->photo_path) {
            \Storage::disk('public')->delete($mentor->photo_path);
        }
        $data['photo_path'] = $request->file('photo')->store('mentors', 'public');
    }

    $mentor->update([
        'name'       => $data['name'],
        'email'      => strtolower(trim($data['email'])),
        'photo_path' => $data['photo_path'] ?? $mentor->photo_path,
        'bidang'     => $data['bidang'],
    ]);

    $role = auth()->user()->role ?? 'admin';
    $route = $role === 'superadmin' ? 'superadmin.dashboard' : 'admin.dashboard';

    return redirect()->route($route)->with('success','Mentor berhasil diperbarui.');
}

public function destroy(Mentor $mentor)
{
    if ($mentor->photo_path) {
        \Storage::disk('public')->delete($mentor->photo_path);
    }
    $mentor->delete();

    $role = auth()->user()->role ?? 'admin';
    $route = $role === 'superadmin' ? 'superadmin.dashboard' : 'admin.dashboard';

    return redirect()->route($route)->with('success','Mentor berhasil dihapus.');
}

}
