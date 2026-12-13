<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\OutletTypeController;
use App\Http\Controllers\Admin\AppController;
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

// Verifikasi email: wajib sebelum bisa masuk, jadi semua langkahnya bisa tanpa login.
Route::get('email/verifikasi', [EmailVerificationController::class, 'notice'])->name('verification.notice');
Route::get('email/verifikasi/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->whereNumber('id')->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
Route::post('email/verifikasi/kirim-ulang', [EmailVerificationController::class, 'send'])
    ->middleware('throttle:6,1')->name('verification.send');

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('dashboard/outlet/tambah', [OutletController::class, 'create'])->name('outlets.create');
    Route::post('dashboard/outlet', [OutletController::class, 'store'])->name('outlets.store');
    Route::delete('dashboard/outlet/{outlet}', [OutletController::class, 'destroy'])->whereNumber('outlet')->name('outlets.destroy');
    Route::patch('dashboard/outlet/{outlet}/status', [OutletController::class, 'status'])->whereNumber('outlet')->name('outlets.status');
    Route::get('dashboard/outlet/{outlet}/buka', [OutletController::class, 'open'])
        ->whereNumber('outlet')->middleware('verified')->name('outlets.open');
});

// Panel super admin: pengguna, jenis outlet yang aktif, dan pintu ke panel admin tiap aplikasi.
Route::middleware(['auth', 'super-admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');

    Route::get('pengguna', [UserController::class, 'index'])->name('users.index');
    Route::get('pengguna/{user}', [UserController::class, 'edit'])->whereNumber('user')->name('users.edit');
    Route::put('pengguna/{user}', [UserController::class, 'update'])->whereNumber('user')->name('users.update');
    Route::put('pengguna/{user}/kata-sandi', [UserController::class, 'password'])->whereNumber('user')->name('users.password');
    Route::post('pengguna/{user}/kata-sandi/kirim-link', [UserController::class, 'sendPasswordReset'])
        ->whereNumber('user')->middleware('throttle:6,1')->name('users.password-link');
    Route::patch('pengguna/{user}/verifikasi', [UserController::class, 'verifyEmail'])->whereNumber('user')->name('users.verify');
    Route::post('pengguna/{user}/verifikasi/kirim-ulang', [UserController::class, 'sendVerification'])
        ->whereNumber('user')->middleware('throttle:6,1')->name('users.verification-send');

    // Role & hak akses diatur di panel admin aplikasinya (fnb.pabalu.id, ...), dibuka lewat SSO.
    Route::get('aplikasi', [AppController::class, 'index'])->name('apps.index');
    Route::get('aplikasi/{app}/hak-akses', [AppController::class, 'open'])->where('app', '[a-z0-9-]+')->name('apps.open');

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
