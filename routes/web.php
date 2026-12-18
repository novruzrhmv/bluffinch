<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::view('/', 'home')->name('home');
Route::view('/privacy', 'privacy')->name('privacy');
Route::view('/terms', 'terms')->name('terms');
Route::livewire('/start', 'pages::start')->name('start');
Route::livewire('/join', 'pages::join')->name('join');
Route::livewire('/play', 'pages::play')->name('play');
Route::livewire('/r/{code}', 'pages::room')->name('room');
Route::livewire('/reports', 'pages::reports')->middleware(['throttle:30,1', 'auth.basic'])->name('reports');

Route::post('/locale', function (Request $request) {
    $validated = $request->validate([
        'locale' => ['required', Rule::in(array_keys(config('app.locales')))],
    ]);

    $request->session()->put('locale', $validated['locale']);

    return back();
})->name('locale.update');
