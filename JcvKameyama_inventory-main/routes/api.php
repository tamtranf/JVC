<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use \App\Http\Middleware\ShireAuth;
use App\Http\Controllers\Api\Shire\ShohinController;
use App\Http\Controllers\Api\UneiHoujinController;



Route::middleware(['web'])->group(function () {
  Route::get('/tanto-list', [App\Http\Controllers\Api\TantoController::class, 'index']);
  Route::post('/company-name-list', [UneiHoujinController::class, 'loadCompanies']);
  Route::post('/store-name-list', [UneiHoujinController::class, 'loadStores']);

  Route::prefix('shire')->group(function () {
    // Public routes that do not require a valid session
    Route::get('/check-auth', [App\Http\Controllers\Api\Shire\AuthController::class, 'checkAuth']);
    Route::post('/login', [App\Http\Controllers\Api\Shire\AuthController::class, 'login']);

    Route::post('/logout', [App\Http\Controllers\Api\Shire\AuthController::class, 'logout']);

    Route::middleware(ShireAuth::class)->group(function () {
      Route::post('/get-shohin-by-code', [App\Http\Controllers\Api\Shire\ShohinController::class, 'getShohinByCode']);
      Route::get('/suppliers-list', [App\Http\Controllers\Api\Shire\ShohinController::class, 'getSuppliersList']);
      Route::post('/check-serial-numbers', [App\Http\Controllers\Api\Shire\ShohinController::class, 'checkSerialNumbers']);
      Route::post('/save-shire', [ShohinController::class, 'saveShire']);
      Route::post('/history-list', [App\Http\Controllers\Api\Shire\HistoryListController::class, 'index']);
    });
  });

  Route::post('/picture/ocr', [App\Http\Controllers\Api\PictureController::class, 'processOcr']);
});
