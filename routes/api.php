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

Route::get('/user', fn(Request $request) => $request->user())
    ->middleware('auth:sanctum');

Route::prefix('auth')->group(function () {
    Route::post('/login', LoginController::class)->middleware('throttle:5,1');
    Route::post('/register', RegisterController::class)->middleware('throttle:10,1');
    Route::post('/logout', LogoutController::class)->middleware('auth:sanctum');
});

Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('clients', ClientController::class);

        Route::apiResource('jenis-ternak', JenisTernakController::class)
            ->only(['store', 'update', 'destroy'])
            ->parameters(['jenis-ternak' => 'jenisTernak']);

        Route::apiResource('jenis-produksi', JenisProduksiController::class)
            ->only(['store', 'update', 'destroy'])
            ->parameters(['jenis-produksi' => 'jenisProduksi']);

        Route::apiResource('jabatan', JabatanController::class)
            ->only(['store', 'update', 'destroy']);
    });

    Route::middleware('role:admin,pemilik,petugas')->group(function () {
        Route::apiResource('jenis-ternak', JenisTernakController::class)
            ->only(['index', 'show'])
            ->parameters(['jenis-ternak' => 'jenisTernak']);

        Route::apiResource('jenis-produksi', JenisProduksiController::class)
            ->only(['index', 'show'])
            ->parameters(['jenis-produksi' => 'jenisProduksi']);

        Route::apiResource('jabatan', JabatanController::class)
            ->only(['index', 'show']);
    });

    Route::middleware('role:pemilik,petugas')->group(function () {
        Route::apiResource('kandang', KandangController::class)->only(['index', 'show']);
    });

    Route::middleware('role:pemilik')->group(function () {
        Route::apiResource('kandang', KandangController::class)
            ->only(['store', 'update', 'destroy']);
    });

    Route::middleware('role:pemilik,petugas')->group(function () {
        Route::apiResource('produksi', ProduksiController::class);
        Route::apiResource('ternak', TernakController::class);
        Route::apiResource('petugas', PetugasController::class)
            ->parameters(['petugas' => 'petugas']);
        Route::apiResource('tindakan', TindakanController::class);
        Route::apiResource('kesehatan', KesehatanController::class);
    });
});
