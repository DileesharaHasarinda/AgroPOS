<?php

use App\Http\Controllers\Api\SyncController;
use Illuminate\Support\Facades\Route;

Route::prefix('sync')->name('api.sync.')->group(function () {
    Route::get('/ping', [SyncController::class, 'ping'])->name('ping');
    Route::post('/upload', [SyncController::class, 'upload'])->name('upload');
});
