<?php

use App\Http\Controllers\Api\TranslationController;
use App\Http\Controllers\Api\ExportController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/token', [TranslationController::class, 'getToken']);

Route::middleware('auth.token')->group(function () {
    Route::apiResource('translations', TranslationController::class);
    Route::get('translations/search/{search}', [TranslationController::class, 'search']);
    Route::get('export/{locale}', [ExportController::class, 'export']);
    Route::get('export/{locale}/{group}', [ExportController::class, 'exportByGroup']);
});