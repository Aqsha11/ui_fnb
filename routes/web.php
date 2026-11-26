<?php

use App\Http\Controllers\PublicPageController;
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

Route::get('/{section}', [PublicPageController::class, 'section'])
    ->whereIn('section', ['produk', 'fitur', 'solusi', 'harga', 'resources'])
    ->name('public.section');

Route::get('/{section}/{slug}', [PublicPageController::class, 'detail'])
    ->whereIn('section', ['produk', 'fitur', 'solusi', 'harga', 'resources'])
    ->name('public.detail');
