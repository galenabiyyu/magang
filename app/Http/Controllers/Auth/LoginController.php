<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login'); // 1 halaman: email + password
    }

    public function login(Request $request)
    {
        // Validasi input
        $data = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required'],
        ]);

        // Normalisasi input
        $email    = strtolower(trim($data['email']));
        $password = $data['password'];

        // === 1) SUPERADMIN: kredensial dari config/.env ===
        $saEmail = strtolower((string) config('superadmin.email'));
        $saHash  = (string) config('superadmin.password_hash');   // jika ada, diprioritaskan
        $saPlain = (string) config('superadmin.password_plain');  // fallback dev bila hash kosong

        if ($saEmail !== '' && $email === $saEmail) {
            $valid = false;
            if (!empty($saHash)) {
                $valid = Hash::check($password, $saHash);
            } else {
                $valid = hash_equals($saPlain, $password);
            }

            if ($valid) {
                // Pastikan ada user superadmin di DB (untuk keperluan middleware/role)
                $user = User::updateOrCreate(
                    ['email' => $saEmail],
                    [
                        'name'     => 'Super Admin',
                        // Password DB tak dipakai untuk login superadmin (login via config),
                        // simpan random agar aman.
                        'password' => Hash::make(Str::random(32)),
                        'role'     => 'superadmin',
                    ]
                );

                Auth::login($user, $request->boolean('remember'));
                $request->session()->regenerate();

                // PASTI ke halaman superadmin
                return redirect()->route('superadmin.dashboard');
            }

            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        // === 2) ADMIN (& user lain dari DB) ===
        $credentials = ['email' => $email, 'password' => $password];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Arahkan berdasarkan role user di DB
            return auth()->user()->role === 'superadmin'
                ? redirect()->route('superadmin.dashboard')
                : redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('welcome');
    }
}
