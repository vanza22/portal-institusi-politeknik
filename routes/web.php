<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicHomeController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\InternshipController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\FacilityController;

// ==========================================
// HALAMAN PUBLIK
// ==========================================

Route::get('/', [PublicHomeController::class, 'index'])
    ->name('home');

// ==========================================
// AUTENTIKASI
// ==========================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ==========================================
// HALAMAN ADMIN DAN EDITOR
// ==========================================

Route::middleware(['auth', 'role:Admin,Editor'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Modul yang boleh dikelola Admin dan Editor
        Route::resource('partners', PartnerController::class);
        Route::resource('internships', InternshipController::class);
        Route::resource('news', NewsController::class);
        Route::resource('announcements', AnnouncementController::class);

        // ======================================
        // KHUSUS ADMIN
        // ======================================

        Route::middleware('role:Admin')->group(function () {

            // Program Studi
            Route::resource('study-programs', StudyProgramController::class);

            // Fasilitas Kampus
            Route::resource('facilities', FacilityController::class);

            // Manajemen Pengguna
            Route::get('/users', function () {
                $users = User::latest()->paginate(10);

                return view('admin.users.index', compact('users'));
            })->name('users.index');
        });
    });