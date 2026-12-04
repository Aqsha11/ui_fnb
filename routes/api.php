<?php

use App\Http\Controllers\Sso\SsoUserController;
use Illuminate\Support\Facades\Route;

// Profil akun Pabalu untuk aplikasi yang login lewat SSO (Bearer token Passport).
Route::get('user', SsoUserController::class)->middleware('auth:api')->name('api.user');
