<?php

use App\Http\Controllers\ActionController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Leads
    Route::resource('leads', LeadController::class);

    // Deals nested under Leads (A Deal cannot exist without a Lead)
    Route::resource('leads.deals', DealController::class);

    // Actions nested under Leads > Deals (An Action cannot exist without a Deal)
    Route::resource('leads.deals.actions', ActionController::class);
});

require __DIR__.'/auth.php';
