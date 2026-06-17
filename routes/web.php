<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Mentor\MentorDashboardController;
use App\Http\Controllers\Orangtua\OrangtuaDashboardController;
use App\Http\Controllers\ProfileController;

// siswa
use App\Http\Controllers\Siswa\SiswaDashboardController;
use App\Http\Controllers\Siswa\SiswaKursusController;
use App\Http\Controllers\Siswa\SiswaKalenderController;
use App\Http\Controllers\Siswa\SiswaMentorController;
use App\Http\Controllers\Siswa\SiswaLeaderboardController;
use App\Http\Controllers\Siswa\SiswaCatatanController;
use App\Http\Controllers\Siswa\SiswaProfilController;
use App\Http\Controllers\Siswa\SiswaTryoutController;


use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// check role
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'siswa') {
        return redirect()->route('siswa.dashboard');
    } elseif ($user->role === 'mentor') {
        return redirect()->route('mentor.dashboard');
    } elseif ($user->role === 'orangtua') {
        return redirect()->route('orangtua.dashboard');
    }

    abort(403, 'Anda tidak memiliki role yang sah');
})->middleware(['auth', 'verified'])->name('dashboard');

// siswa
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');

    // kursus
    Route::get('/kursus', [SiswaKursusController::class, 'index'])->name('kursus');
    Route::get('/kursus/{id}', [SiswaKursusController::class, 'show'])->name('kursus.show');
    Route::post('/tryout/{id}/submit', [SiswaKursusController::class, 'submitTryout'])->name('tryout.submit');

    // kalender
    Route::get('/kalender', [SiswaKalenderController::class, 'index'])->name('kalender');

    // tanya mentor
    Route::get('/mentor', [SiswaMentorController::class, 'index'])->name('mentor');
    Route::post('/mentor/{id}/pilih', [SiswaMentorController::class, 'pilih'])->name('mentor.pilih');

    // leaderboard & nilai
    Route::get('/leaderboard', [SiswaLeaderboardController::class, 'index'])->name('leaderboard');

    // tryout
   // tryout
    Route::get('/tryout', [SiswaTryoutController::class, 'index'])->name('tryout');
    Route::get('/tryout/{id}', [SiswaTryoutController::class, 'show'])->name('tryout.show');
    Route::post('/tryout/{id}/submit', [SiswaTryoutController::class, 'submit'])->name('tryout.submit');

    // catatan
    Route::get('/catatan', [SiswaCatatanController::class, 'index'])->name('catatan');
    Route::post('/catatan', [SiswaCatatanController::class, 'store'])->name('catatan.store');
    Route::put('/catatan/{id}', [SiswaCatatanController::class, 'update'])->name('catatan.update');
    Route::delete('/catatan/{id}', [SiswaCatatanController::class, 'destroy'])->name('catatan.destroy');

    // profile
    Route::get('profil', [SiswaProfilController::class, 'edit'])->name('profil');
    Route::put('profil', [SiswaProfilController::class, 'update'])->name('profil.update');
});


use Livewire\Volt\Volt;

// mentor
Route::middleware(['auth', 'role:mentor'])->prefix('mentor')->name('mentor.')->group(function () {
    Route::get('/dashboard', [MentorDashboardController::class, 'index'])->name('dashboard');
    Route::livewire('/kelas', \App\Livewire\Mentor\DaftarKelas::class)->name('kelas');
    Route::livewire('/materi', \App\Livewire\Mentor\DaftarMateri::class)->name('materi');
    Route::livewire('/tryout', \App\Livewire\Mentor\DaftarTryout::class)->name('tryout');
    Route::livewire('/pembayaran', \App\Livewire\Mentor\DaftarPembayaran::class)->name('pembayaran');
});

// orang tua
Route::middleware(['auth', 'role:orangtua'])->prefix('orangtua')->name('orangtua.')->group(function () {
    Route::get('/dashboard', [OrangtuaDashboardController::class, 'index'])->name('dashboard');
    Route::livewire('/tagihan', \App\Livewire\Orangtua\TagihanPembayaran::class)->name('tagihan');
    Route::livewire('/pembayaran', \App\Livewire\Orangtua\FormPembayaran::class)->name('pembayaran');
});

// profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// register
require __DIR__.'/auth.php';

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

});
