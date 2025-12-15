<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('students', [App\Http\Controllers\StudentController::class, 'index'])->name('students');
Route::get('stdbyID/{id}', [App\Http\Controllers\StudentController::class, 'byID'])->name('sdtbyID');

require __DIR__.'/settings.php';
