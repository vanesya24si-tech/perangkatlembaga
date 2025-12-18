<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\LembagaDesaController;
use App\Http\Controllers\PerangkatDesaController;
use App\Http\Controllers\AnggotaLembagaController;
use App\Http\Controllers\JabatanLembagaController;

/*
|--------------------------------------------------------------------------
| ROUTES PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/resume', [PageController::class, 'resume'])->name('resume');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');

Route::get('/contact', [PengaduanController::class, 'index'])->name('contact');
Route::post('/contact', [PengaduanController::class, 'store'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| AUTH (GUEST)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| AUTH (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('warga', WargaController::class);
    Route::resource('perangkat', PerangkatDesaController::class);
    Route::resource('lembaga', LembagaDesaController::class);
    Route::resource('jabatan-lembaga', JabatanLembagaController::class);
    Route::resource('anggota-lembaga', AnggotaLembagaController::class);
});

Route::get('/profile', function () {
    return view('profile');
})->name('profile');
