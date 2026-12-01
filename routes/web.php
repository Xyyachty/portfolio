<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
use App\Http\Controllers\ContactController;

Route::get('/', fn() => view('pages.home'))->name('home');
Route::get('/about', fn() => view('pages.about'))->name('about');
Route::get('/projects', fn() => view('pages.projects'))->name('projects');
Route::get('/certificates', fn() => view('pages.certificates'))->name('certificates');
Route::get('/contact', fn() => view('pages.contact'))->name('contact');
Route::post('/game/launch', [GameController::class, 'launch'])->name('game.launch');
Route::post('/contact', [ContactController::class, 'send'])
    ->middleware('throttle:contact')
    ->name('contact.send');
