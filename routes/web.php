<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\QuoteDailyController;

Route::get('/', function () {
    return Inertia::render('auth/Login');
})->name('home');

Route::get('/register', function () {
    return redirect()->route('home');
});

Route::get('dashboard', function () {
    $user = auth()->user();
    return Inertia::render('Dashboard', [
        'user' => $user
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified', 'admin.access'])->group(function () {
    Route::resource('company', CompanyController::class);
    Route::resource('employee', EmployeeController::class);
    Route::resource('quote-daily', QuoteDailyController::class);
});

require __DIR__.'/settings.php';
