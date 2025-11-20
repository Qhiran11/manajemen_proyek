<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Controller Utama
use App\Http\Controllers\ProfileController;

// Controller Admin
use App\Http\Controllers\Admin\PoliController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\JadwalDokterController;
use App\Http\Controllers\Admin\UserController;

// Controller Dokter
use App\Http\Controllers\Dokter\AntrianController;

// Controller Pasien
use App\Http\Controllers\Pasien\PendaftaranController;
use App\Http\Controllers\Pasien\RiwayatController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Awal
Route::get('/', function () {
    return view('welcome');
});

// Dashboard "Router"
// Setelah login, Breeze akan mengarahkan ke 'dashboard'.
// Rute ini akan mencegatnya dan mengarahkan ke dashboard yang sesuai (Admin, Dokter, Pasien).
Route::get('/dashboard', function () {
    $role = Auth::user()->role;

    if ($role == 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($role == 'dokter') {
        return redirect()->route('dokter.dashboard');
    } elseif ($role == 'pasien') {
        return redirect()->route('pasien.dashboard');
    }
    
    // Fallback jika role tidak terdefinisi
    return view('dashboard'); 

})->middleware(['auth', 'verified'])->name('dashboard');


// Rute Profil (Bawaan Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// === GROUP RUTE ADMIN ===
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard'); // Nanti kita buat view ini
    })->name('dashboard');

    // Rute CRUD (Resource)
    Route::resource('poli', PoliController::class);
    Route::resource('dokter', DokterController::class);
    Route::resource('jadwal', JadwalDokterController::class);
    Route::resource('user', UserController::class);
});


// === GROUP RUTE DOKTER ===
Route::middleware(['auth', 'verified', 'role:dokter'])->prefix('dokter')->name('dokter.')->group(function () {

    Route::get('/dashboard', [AntrianController::class, 'index'])->name('dashboard');

    // Rute untuk mengelola antrian
    Route::controller(AntrianController::class)->prefix('antrian')->name('antrian.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{antrian}', 'show')->name('show');
        Route::post('/panggil/{antrian}', 'panggil')->name('panggil');
        Route::post('/selesai/{antrian}', 'selesai')->name('selesai');
        Route::post('/lewati/{antrian}', 'lewati')->name('lewati');
    });
});


// === GROUP RUTE PASIEN ===
Route::middleware(['auth', 'verified', 'role:pasien'])->prefix('pasien')->name('pasien.')->group(function () {

    Route::get('/dashboard', [PendaftaranController::class, 'create'])->name('dashboard');
    // Rute untuk submit form pendaftaran
    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');


    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/{pendaftaran}', [RiwayatController::class, 'show'])->name('riwayat.show');
    
    // Rute AJAX untuk form pendaftaran
    Route::post('/ajax/dokter-by-poli', [PendaftaranController::class, 'getDokterByPoli'])->name('ajax.dokterByPoli');
    Route::post('/ajax/jadwal-by-dokter', [PendaftaranController::class, 'getJadwalByDokter'])->name('ajax.jadwalByDokter');
});


// Memanggil file route autentikasi (bawaan Breeze)
require __DIR__.'/auth.php';