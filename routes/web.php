<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubscriptionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/customers', function () {
    return view('customers.index');
});

Route::get('/services', function () {
    return view('services.index');
});

// Jalur untuk halaman Subscriptions
Route::get('/subscriptions', function () {
    return view('subscriptions.index');
});

// Jalur Backend untuk menyimpan dan mengupdate data (DITAMBAHKAN)
Route::post('/subscriptions', [SubscriptionController::class, 'store'])->name('subscriptions.store');
Route::put('/subscriptions/{id}', [SubscriptionController::class, 'update'])->name('subscriptions.update');