<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MockClickSignController;

Route::get('/test', function () {
    return response()->json(['ok' => true]);
});

Route::prefix('clicksign')->group(function () {
    Route::post('/documents', [MockClickSignController::class, 'createDocument']);
    Route::post('/signers', [MockClickSignController::class, 'createSigner']);
    Route::post('/lists', [MockClickSignController::class, 'linkSignerToDocument']);
    Route::post('/notifications', [MockClickSignController::class, 'notify']);
    Route::post('/notifications/whatsapp', [MockClickSignController::class, 'notifyWhatsapp']);
});