<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\OutletTypeController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\OutletController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\Sso\SsoLogoutController;
use Illuminate\Support\Facades\Route;

Route::get('img/lgo.png', function () {
    $path = base_path('img/lgo.png');

    abort_unless(is_file($path), 404);

    return response()->file($path, [
        'Content-Type' => 'image/png',
        'Cache-Control' => 'public, max-age=3600',
    ]);
})->name('public.logo');

Route::view('/', 'public.home')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->name('login.store');

    Route::get('lupa-kata-sandi', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('lupa-kata-sandi', [PasswordResetController::class, 'store'])->middleware('throttle:6,1')->name('password.email');
    Route::get('atur-ulang-kata-sandi/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('atur-ulang-kata-sandi', [PasswordResetController::class, 'update'])->middleware('throttle:6,1')->name('password.update');

    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store'])->middleware('throttle:10,1')->name('register.store');

    Route::get('auth/google/redirect', [GoogleController::class, 'redirect'])->name('auth.google.redirect');
    Route::get('auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('email/verifikasi', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('email/verifikasi/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('email/verifikasi/kirim-ulang', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')->name('verification.send');

    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('dashboard/outlet/tambah', [OutletController::class, 'create'])->name('outlets.create');
    Route::post('dashboard/outlet', [OutletController::class, 'store'])->name('outlets.store');
    Route::delete('dashboard/outlet/{outlet}', [OutletController::class, 'destroy'])->whereNumber('outlet')->name('outlets.destroy');
    Route::get('dashboard/outlet/{outlet}/buka', [OutletController::class, 'open'])
        ->whereNumber('outlet')->middleware('verified')->name('outlets.open');
});

// Panel super admin: pengguna, role & hak akses per jenis outlet, jenis outlet yang aktif.
Route::middleware(['auth', 'super-admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');

    Route::get('pengguna', [UserController::class, 'index'])->name('users.index');
    Route::get('pengguna/{user}', [UserController::class, 'edit'])->whereNumber('user')->name('users.edit');
    Route::put('pengguna/{user}', [UserController::class, 'update'])->whereNumber('user')->name('users.update');

    Route::get('role', [RoleController::class, 'index'])->name('roles.index');
    Route::get('role/tambah', [RoleController::class, 'create'])->name('roles.create');
    Route::post('role', [RoleController::class, 'store'])->name('roles.store');
    Route::get('role/{role}', [RoleController::class, 'edit'])->whereNumber('role')->name('roles.edit');
    Route::put('role/{role}', [RoleController::class, 'update'])->whereNumber('role')->name('roles.update');
    Route::delete('role/{role}', [RoleController::class, 'destroy'])->whereNumber('role')->name('roles.destroy');

    Route::get('jenis-outlet', [OutletTypeController::class, 'index'])->name('outlet-types.index');
    Route::patch('jenis-outlet/{type}', [OutletTypeController::class, 'update'])->where('type', '[a-z0-9-]+')->name('outlet-types.update');
});

// Logout SSO untuk aplikasi Pabalu lain (PABALU_SSO_LOGOUT_URL di aplikasi klien).
Route::get('sso/logout', SsoLogoutController::class)->name('sso.logout');

Route::get('/{section}', [PublicPageController::class, 'section'])
    ->whereIn('section', ['produk', 'fitur', 'solusi', 'harga', 'resources'])
    ->name('public.section');

Route::get('/{section}/{slug}', [PublicPageController::class, 'detail'])
    ->whereIn('section', ['produk', 'fitur', 'solusi', 'harga', 'resources'])
    ->name('public.detail');
