<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\User\SaranController;
use App\Http\Controllers\Staff\DaftarSaranController as StaffDaftarSaranController;
use App\Http\Controllers\Admin\DaftarSaranController as AdminDaftarSaranController;
use App\Http\Controllers\User\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/saran-guest', [HomeController::class, 'storeGuest'])->name('guest.saran.store');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.perform');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {
        Route::get('/dashboard', function (){
            return view('pages.dashboard');
        })->name('dashboard');
        Route::resource('daftarSaran', AdminDaftarSaranController::class);
    });

Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->as('mahasiswa.')
    ->group(function () {
        Route::get('/dashboard', function() {
            return view('pages.dashboard');
        })->name('dashboard');
        Route::resource('saran', SaranController::class);
    });

Route::middleware(['auth', 'staff_type:fasilitas'])
    ->prefix('fasilitas')
    ->as('fasilitas.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('pages.dashboard');
        })->name('dashboard');
        Route::resource('daftarSaran', StaffDaftarSaranController::class);
    });

Route::middleware(['auth', 'staff_type:akademik'])
    ->prefix('akademik')
    ->as('akademik.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('pages.dashboard');
        })->name('dashboard');
        Route::resource('daftarSaran', StaffDaftarSaranController::class);
    });

Route::middleware(['auth', 'staff_type:tu'])
    ->prefix('tu')
    ->as('tu.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('pages.dashboard');
        })->name('dashboard');
        Route::resource('daftarSaran', StaffDaftarSaranController::class);
    });

Route::middleware(['auth', 'staff_type:kemahasiswaan'])
    ->prefix('kemahasiswaan')
    ->as('kemahasiswaan.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('pages.dashboard');
        })->name('dashboard');
        Route::resource('daftarSaran', StaffDaftarSaranController::class);
    });

Route::middleware(['auth', 'staff_type:keuangan'])
    ->prefix('keuangan')
    ->as('keuangan.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('pages.dashboard');
        })->name('dashboard');  
        Route::resource('daftarSaran', StaffDaftarSaranController::class);
    });