<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminManagementController;
use App\Http\Controllers\MentorManagementController;
use App\Http\Controllers\ParticipantController;
use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\SuperadminOnly;
use App\Models\Mentor;
use App\Models\Participant;

/* ---------- Welcome ---------- */
Route::get('/', fn () => view('welcome'))->name('welcome');

/* ---------- Halaman Tim Magang ---------- */
Route::get('/tim-magang', function() {
    return view('tim-magang');
})->name('tim-magang');

/* ---------- Halaman Daftar Peserta ---------- */
Route::get('/peserta', function() {
    return view('daftar-peserta');
})->name('daftar-peserta');

/* ---------- Login ---------- */
Route::get('/login', [LoginController::class, 'show'])->name('login'); // tampilkan form login
Route::post('/login', [LoginController::class, 'login'])->name('login.post'); // proses login

/* ---------- Logout ---------- */
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/* ---------- Area Terlindungi (auth) ---------- */
Route::middleware('auth')->group(function () {

    /* ---------- ADMIN ---------- */
    Route::middleware(AdminOnly::class)->group(function () {

        // Dashboard admin menampilkan list mentor & statistik peserta + filter bidang
        Route::get('/admin/dashboard', function (\Illuminate\Http\Request $request) {
            $query = Mentor::withCount('participants')->latest();
            if ($request->has('bidang') && in_array($request->bidang, Mentor::BIDANG)) {
                $query->where('bidang', $request->bidang);
            }
            $mentors = $query->get();

            $totalParticipants = Participant::count();
            $totalMahasiswa = Participant::where('type', 'Mahasiswa')->count();
            $totalSiswa = Participant::where('type', 'Siswa')->count();

            return view('admin.dashboard', compact('mentors', 'totalParticipants', 'totalMahasiswa', 'totalSiswa'));
        })->name('admin.dashboard');

        // CRUD Mentor (Admin)
        Route::prefix('admin/mentor')->group(function () {
            Route::get('/create', [MentorManagementController::class, 'create'])->name('admin.mentor.create');
            Route::post('/store', [MentorManagementController::class, 'store'])->name('admin.mentor.store');
            Route::get('/{mentor}/edit', [MentorManagementController::class, 'edit'])->name('admin.mentor.edit');
            Route::put('/{mentor}', [MentorManagementController::class, 'update'])->name('admin.mentor.update');
            Route::delete('/{mentor}', [MentorManagementController::class, 'destroy'])->name('admin.mentor.destroy');
        });
    });

    /* ---------- SUPERADMIN ---------- */
    Route::middleware(SuperadminOnly::class)->group(function () {

        // Dashboard superadmin menampilkan list mentor & statistik peserta + filter bidang
        Route::get('/superadmin/dashboard', function (\Illuminate\Http\Request $request) {
            $query = Mentor::withCount('participants')->latest();
            if ($request->has('bidang') && in_array($request->bidang, Mentor::BIDANG)) {
                $query->where('bidang', $request->bidang);
            }
            $mentors = $query->get();

            $totalParticipants = Participant::count();
            $totalMahasiswa = Participant::where('type', 'Mahasiswa')->count();
            $totalSiswa = Participant::where('type', 'Siswa')->count();

            return view('superadmin.dashboard', compact('mentors', 'totalParticipants', 'totalMahasiswa', 'totalSiswa'));
        })->name('superadmin.dashboard');

        // CRUD Mentor (Superadmin)
        Route::prefix('superadmin/mentor')->group(function () {
            Route::get('/create', [MentorManagementController::class, 'create'])->name('superadmin.mentor.create');
            Route::post('/store', [MentorManagementController::class, 'store'])->name('superadmin.mentor.store');
            Route::get('/{mentor}/edit', [MentorManagementController::class, 'edit'])->name('superadmin.mentor.edit');
            Route::put('/{mentor}', [MentorManagementController::class, 'update'])->name('superadmin.mentor.update');
            Route::delete('/{mentor}', [MentorManagementController::class, 'destroy'])->name('superadmin.mentor.destroy');
        });

        // CRUD Admin (Superadmin)
        Route::prefix('superadmin/admin')->group(function () {
            Route::get('/', [AdminManagementController::class, 'index'])->name('superadmin.admin.index');
            Route::get('/create', [AdminManagementController::class, 'create'])->name('superadmin.admin.create');
            Route::post('/store', [AdminManagementController::class, 'store'])->name('superadmin.admin.store');
            Route::get('/{admin}/edit', [AdminManagementController::class, 'edit'])->name('superadmin.admin.edit');
            Route::put('/{admin}', [AdminManagementController::class, 'update'])->name('superadmin.admin.update');
            Route::delete('/{admin}', [AdminManagementController::class, 'destroy'])->name('superadmin.admin.destroy');
        });
    });

    /* ---------- ROUTE PESERTA PER MENTOR (Admin & Superadmin) ---------- */
    Route::prefix('mentor/{mentor}/participants')->group(function () {
        Route::get('/', [ParticipantController::class, 'index'])->name('mentor.participants');
        Route::get('/create', [ParticipantController::class, 'create'])->name('mentor.participants.create');
        Route::post('/store', [ParticipantController::class, 'store'])->name('mentor.participants.store');
        Route::get('/{participant}/edit', [ParticipantController::class, 'edit'])->name('mentor.participants.edit');
        Route::put('/{participant}', [ParticipantController::class, 'update'])->name('mentor.participants.update');
        Route::delete('/{participant}', [ParticipantController::class, 'destroy'])->name('mentor.participants.destroy');
    });
});

/* ---------- Debug DB (opsional) ---------- */
Route::get('/db-check', function () {
    DB::connection()->getPdo();
    return 'DB terkoneksi: ' . DB::getDatabaseName();
});
