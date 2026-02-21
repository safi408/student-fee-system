<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

use App\Http\Controllers\StudentController;

Route::prefix('students')->group(function () {
    Route::get('/', [StudentController::class, 'index'])->name('students.index');
    Route::get('/create', [StudentController::class, 'create'])->name('students.create');
    Route::post('/store', [StudentController::class, 'store'])->name('students.store');

    Route::get('/pay-cash/{id}', [StudentController::class, 'payCash'])->name('students.cash');

    // Stripe checkout routes
    Route::get('/checkout/{id}', [StudentController::class, 'checkout'])->name('students.checkout');
    Route::get('/success/{id}', [StudentController::class, 'success'])->name('students.success');
    Route::get('/cancel/{id}', [StudentController::class, 'cancel'])->name('students.cancel');
});