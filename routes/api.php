<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MockClickSignApiController;
use App\Http\Controllers\MockClickSignWebhookController;

Route::get('/test', function () {
    return response()->json(['ok' => true]);
});

Route::prefix('clicksign')->group(function () {
    Route::post('/documents', [MockClickSignApiController::class, 'createDocument']);
    Route::post('/signers', [MockClickSignApiController::class, 'createSigner']);
    Route::post('/lists', [MockClickSignApiController::class, 'linkSignerToDocument']);
    Route::post('/notifications', [MockClickSignApiController::class, 'notify']);
    Route::post('/notifications/whatsapp', [MockClickSignApiController::class, 'notifyWhatsapp']);


    Route::post('/webhook/sign', [MockClickSignWebhookController::class, 'generateSignWebhookPayload']);
});


