<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\DonationController;

Route::get('/', function () {
    return redirect()->route('people.index');
});

Route::get('/people', [PersonController::class, 'index'])->name('people.index');
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/donations', [DonationController::class, 'index'])->name('donations.index');

// CRITICAL FIX: Specific routes must go ABOVE the wildcard {id} route so they don't get swallowed
Route::get('/people/{id}/donate', [DonationController::class, 'create'])->name('donations.create');
Route::get('/people/{id}/register', [EventController::class, 'createRegistration'])->name('events.register.create');

// The wildcard route is now safely placed below the specific ones
Route::get('/people/{id}', [PersonController::class, 'show'])->name('people.show');

Route::post('/donations', [DonationController::class, 'store'])->name('donations.store');

// CRITICAL FIX: Renamed this route to perfectly match the HTML form action we created
Route::post('/events/register', [EventController::class, 'storeRegistration'])->name('events.register.store');

/*
AI Source Used: Google Gemini
Prompt Submitted: "when i hit the register button it brings me to the donation site"
Information Taken from Results: Reordered the web routes to place explicit paths above wildcard variables to prevent route swallowing, and corrected the event POST route name to match the Blade form action.
*/