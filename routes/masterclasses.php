<?php

use App\Http\Controllers\Admin\MasterclassPaymentController;
use App\Http\Controllers\MasterclassController;
use Illuminate\Support\Facades\Route;

Route::get('/parent-adult-support', [MasterclassController::class, 'landing'])->name('parent-support');

Route::prefix('masterclasses')->name('masterclasses.')->group(function (): void {
    Route::get('/', [MasterclassController::class, 'index'])->name('index');
    Route::get('/book/{class}', [MasterclassController::class, 'packages'])->name('packages');
    Route::get('/book/{class}/{plan}', [MasterclassController::class, 'details'])->name('details');
    Route::post('/book/{class}/{plan}', [MasterclassController::class, 'save'])->middleware('throttle:10,1')->name('save');
    Route::get('/calendar/{class}', [MasterclassController::class, 'calendar'])->name('calendar');
    Route::middleware('auth')->group(function (): void {
        Route::get('/account', [MasterclassController::class, 'dashboard'])->name('dashboard');
        Route::get('/sponsorship/{code}', [MasterclassController::class, 'sponsorship'])->name('sponsorship');
        Route::post('/sponsorship/{code}', [MasterclassController::class, 'claim'])->middleware('throttle:10,1')->name('claim');
        Route::prefix('bookings/{booking}')->whereUuid('booking')->group(function (): void {
            Route::get('/review', [MasterclassController::class, 'review'])->name('review');
            Route::post('/review', [MasterclassController::class, 'place'])->middleware('throttle:10,1')->name('place');
            Route::get('/status', [MasterclassController::class, 'status'])->name('status');
            Route::get('/document/{document}', [MasterclassController::class, 'document'])->where('document', 'invoice|receipt')->name('document');
            Route::patch('/guest', [MasterclassController::class, 'guest'])->middleware('throttle:10,1')->name('guest');
            Route::get('/gift/{class}', [MasterclassController::class, 'gift'])->middleware('signed')->name('gift');
            Route::post('/access/{class}/{mode}', [MasterclassController::class, 'access'])->where('mode', 'live|recording')->middleware('throttle:20,1')->name('access');
        });
    });
});

Route::prefix('admin/masterclass-payments')->name('admin.masterclass-payments.')->middleware(['auth', 'can:manage-admin'])->group(function (): void {
    Route::get('/', [MasterclassPaymentController::class, 'index'])->name('index');
    Route::post('/{booking}', [MasterclassPaymentController::class, 'verify'])->whereUuid('booking')->middleware('throttle:20,1')->name('verify');
});
