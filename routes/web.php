<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::controller(ProfileController::class)->group(function (): void {
    Route::get('/', 'home')->name('profile.home');
    Route::get('/tentang', 'about')->name('profile.about');
    Route::get('/katalog', 'catalog')->name('profile.catalog');
    Route::get('/cerita/{slug}', 'story')->name('profile.story');
    Route::get('/kontak', 'contact')->name('profile.contact');
});
