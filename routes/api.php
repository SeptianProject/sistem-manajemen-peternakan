<?php

use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\LogoutController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\v1\ClientController;
use App\Http\Controllers\Api\v1\JabatanController;
use App\Http\Controllers\Api\v1\JenisProduksiController;
use App\Http\Controllers\Api\v1\JenisTernakController;
use App\Http\Controllers\Api\v1\KandangController;
use App\Http\Controllers\Api\v1\KesehatanController;
use App\Http\Controllers\Api\v1\PetugasController;
use App\Http\Controllers\Api\v1\ProduksiController;
use App\Http\Controllers\Api\v1\TernakController;
use App\Http\Controllers\Api\v1\TindakanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('auth')->group(function () {
    Route::post('/login', LoginController::class);
    Route::post('/register', RegisterController::class);
    Route::post('/logout', LogoutController::class);
});

Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::apiResource('clients', ClientController::class);
    Route::apiResource('jenis-ternak', JenisTernakController::class)
        ->parameters(['jenis-ternak' => 'jenisTernak']);
    Route::apiResource('produksi', ProduksiController::class);
    Route::apiResource('jenis-produksi', JenisProduksiController::class)
        ->parameters(['jenis-produksi' => 'jenisProduksi']);
    Route::apiResource('kandang', KandangController::class);
    Route::apiResource('ternak', TernakController::class);
    Route::apiResource('jabatan', JabatanController::class);
    Route::apiResource('petugas', PetugasController::class)
        ->parameters(['petugas' => 'petugas']);
    Route::apiResource('tindakan', TindakanController::class);
    Route::apiResource('kesehatan', KesehatanController::class);
});
