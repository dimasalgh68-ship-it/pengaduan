<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Verify;
use App\Livewire\Auth\Register;
use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Passwords\Email;
use App\Livewire\Auth\Passwords\Reset;
use App\Http\Controllers\UserController;
use App\Livewire\Auth\Passwords\Confirm;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\AdminLaporanController;
use App\Http\Controllers\warga\LaporanController;
use App\Http\Controllers\Auth\EmailVerificationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::view('/', 'warga.homepage')->name('warga.home');
Route::view('/input', 'form-element-input')->name('input');

Route::middleware('guest')->group(function () {
    Route::get('login', Login::class)
        ->name('login');

    Route::get('register', Register::class)
        ->name('register');
});

Route::get('password/reset', Email::class)
    ->name('password.request');

Route::get('password/reset/{token}', Reset::class)
    ->name('password.reset');

Route::middleware('auth')->group(function () {
    Route::get('email/verify', Verify::class)
        ->middleware('throttle:6,1')
        ->name('verification.notice');

    Route::get('password/confirm', Confirm::class)
        ->name('password.confirm');

    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('homepage');
    })->name('dashboard'); 
    
    Route::view('/warga/laporan/create', 'warga.laporan.create')->name('warga.laporan.create');
    Route::get('/warga/laporan/', [LaporanController::class, 'index'])->name('warga.laporan.index');

    // Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Route::get('/admin/laporan/diproses', [AdminLaporanController::class, 'diproses'])->name('admin.laporan.diproses');
    // Route::get('/admin/laporan/selesai', [AdminLaporanController::class, 'selesai'])->name('admin.laporan.selesai');
    // Route::get('/admin/laporan/{laporan}/status', [AdminLaporanController::class, 'updateStatus'])->name('admin.laporan.update-status');

    
});


// Rout untuk admin
Route::get('admin/dashboard', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard')->middleware('admin');

// Route untuk User
Route::get('homepage', [UserController::class, 'homepage'])
    ->name('homepage');

Route::middleware('auth')->group(function () {
    Route::get('email/verify/{id}/{hash}', EmailVerificationController::class)
        ->middleware('signed')
        ->name('verification.verify');

   Route::post('/logout', [LogoutController::class, 'logout'])
        ->name('logout');
});




