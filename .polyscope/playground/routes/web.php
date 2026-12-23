<?php

use BeyondCode\Mailbox\Playground\PlaygroundController;
use Illuminate\Support\Facades\Route;

// No "web" middleware: its session cookie and CSRF check would break the form inside the preview's iframe.
Route::prefix('mailbox')->group(function () {
    Route::get('/', [PlaygroundController::class, 'index'])->name('playground.index');
    Route::post('/emails', [PlaygroundController::class, 'store'])->name('playground.store');
    Route::get('/emails/{id}', [PlaygroundController::class, 'show'])->name('playground.show');
});
