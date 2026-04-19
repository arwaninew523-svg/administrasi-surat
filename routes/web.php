<?php

use App\Http\Controllers\Administrasi\SuratKeluarController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Administrasi\UserController;
use App\Http\Controllers\DashboardController;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


    

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile/edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile/update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile/destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {

   Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pdf/{id}/print', [SuratKeluarController::class, 'print']);

    Route::post('/administrasi/surat-keluar/{id}/kirim-wa', [SuratKeluarController::class, 'kirimWA'])->name('surat.kirimWA');

    Route::post('/administrasi/surat-keluar/{id}/kirim-email', [SuratKeluarController::class, 'kirimEmail'])->name('surat.kirimEmail');

    Route::get('/verifikasisurat/{id}', [SuratKeluarController::class, 'showVerifikasi']);

    Route::post('/verifikasisurat/{id}', [SuratKeluarController::class, 'verifikasiProses']);
    
    Route::prefix('administrasi')->name('administrasi.')->group(function () {
        
        Route::get('surat-keluar/{id}/print', [SuratKeluarController::class, 'print'])
            ->name('surat-keluar.print');

        Route::patch('surat-keluar/{surat}/approve', [SuratKeluarController::class, 'approve'])
            ->name('surat-keluar.approve');

        Route::resource('surat-keluar', SuratKeluarController::class);
    });

    Route::get('surat-keluar/index', function () {
        return Inertia::render('Index');
    })->name('surat-keluar.index-preview');

});

// untuk super admin
Route::middleware(['auth', 'role:admin'])->prefix('administrasi')->name('administrasi.')->group(function () {
    Route::resource('users', UserController::class);
    // Route::get('users' )
    // ❌ BARIS INI DIHAPUS (BIANG MASALAH)
    // Route::put('/users/{user}', [UserController::class, 'update'])->name('administrasi.users.update');
});

require __DIR__.'/auth.php';