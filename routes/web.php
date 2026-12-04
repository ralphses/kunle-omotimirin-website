<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use App\Http\Controllers\TeamController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');


Route::get('/cases', function () {
    return view('cases');
})->name('cases');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/teams', [TeamController::class, 'index'])->name('team');
Route::get('/team', [TeamController::class, 'index'])->name('team.alias');
Route::get('/teams/{id}', [TeamController::class, 'show'])->name('team.show');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// URL::forceScheme('https');
