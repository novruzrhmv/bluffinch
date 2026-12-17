<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::view('/', 'home')->name('home');
Route::livewire('/start', 'pages::start')->name('start');
Route::livewire('/join', 'pages::join')->name('join');
Route::livewire('/r/{code}', 'pages::room')->name('room');

Route::post('/locale', function (Request $request) {
    $validated = $request->validate([
        'locale' => ['required', Rule::in(array_keys(config('app.locales')))],
    ]);

    $request->session()->put('locale', $validated['locale']);

    return back();
})->name('locale.update');
