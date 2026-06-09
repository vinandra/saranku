<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\User\SaranController;
use App\Http\Controllers\Admin\DaftarSaranController;
use App\Http\Controllers\Staff\KelolaSaranController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\OverviewController;
use App\Http\Controllers\Admin\KelolaPegawaiController;
use App\Http\Controllers\Admin\KelolaMahasiswaController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/saran-guest', [HomeController::class, 'storeGuest'])->name('guest.saran.store');
Route::post('/saran-guest/login', [HomeController::class, 'storeWithLogin'])->name('guest.saran.login');

Route::get('/about', function () {return view('pages.about');})->name('about');
Route::get('/features', function () {return view('pages.features');})->name('features');
Route::get('/guide', function () {return view('pages.guide');})->name('guide');
Route::get('/service', function () {return view('pages.service');})->name('service');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login/suggest-names', [AuthController::class, 'suggestNames'])->name('login.suggest-names');
Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.perform');
Route::get('/register-staff', [AuthController::class, 'showRegisterStaff'])->name('register.staff');
Route::post('/register-staff', [AuthController::class, 'registerStaff'])->name('register.staff.perform');
Route::get('/register-wali', [AuthController::class, 'showRegisterWali'])->name('register.wali');
Route::get('/register-tamu', [AuthController::class, 'showRegisterTamu'])->name('register.tamu');
Route::post('/register-tamu', [AuthController::class, 'registerTamu'])->name('register.tamu.perform');

Route::middleware(['auth', 'role:Role::ROLE_ADMIN'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {
        Route::get('/dashboard', [OverviewController::class, 'admin'])->name('dashboard');
        Route::resource('daftarSaran', DaftarSaranController::class);
        Route::get('manajemenPegawai', [KelolaPegawaiController::class, 'index'])->name('manajemenPegawai.index');
        Route::put('manajemenPegawai/{pegawai}', [KelolaPegawaiController::class, 'update'])->name('manajemenPegawai.update');
        Route::get('manajemenMahasiswa', [KelolaMahasiswaController::class, 'index'])->name('manajemenMahasiswa.index');
    });

Route::middleware(['auth', 'role:Role::ROLE_STAFF'])
    ->prefix('staff')
    ->as('staff.')
    ->group(function () {
        Route::get('/dashboard', [OverviewController::class, 'staff'])->name('dashboard');
        Route::get('kelolaSaran', [KelolaSaranController::class, 'index'])->name('kelolaSaran.index');
        Route::get('kelolaSaran/{saran}/edit', [KelolaSaranController::class, 'edit'])->name('kelolaSaran.edit');
        Route::put('kelolaSaran/{saran}/departemen', [KelolaSaranController::class, 'updateDepartemen'])->name('kelolaSaran.updateDepartemen');
        Route::get('kelolaSaran/{saran}', [KelolaSaranController::class, 'show'])->name('kelolaSaran.show');
        Route::put('kelolaSaran/{saran}', [KelolaSaranController::class, 'update'])->name('kelolaSaran.update');
    });

Route::middleware(['auth', 'role:Role::ROLE_USER'])
    ->prefix('user')
    ->as('user.')
    ->group(function () {
        Route::get('/dashboard', [OverviewController::class, 'user'])->name('dashboard');
        Route::resource('saran', SaranController::class);
    });


