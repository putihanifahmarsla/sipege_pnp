<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\Admin\PeminjamanApprovalController;
use App\Http\Controllers\Api\GedungController;
use App\Http\Controllers\Api\FasilitasController;
use App\Http\Controllers\Api\HariLiburController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/user', function (Request $request) {
    return response()->json(['message' => 'API route active.']);
});

// Peminjaman endpoints (tanpa CSRF)
Route::get('/peminjaman', [App\Http\Controllers\Api\PeminjamanController::class, 'index']);
Route::get('/peminjaman/{id}', [App\Http\Controllers\Api\PeminjamanController::class, 'show']);
Route::post('/peminjaman', [App\Http\Controllers\Api\PeminjamanController::class, 'store']);
Route::put('/peminjaman/{id}', [App\Http\Controllers\Api\PeminjamanController::class, 'update']);
Route::delete('/peminjaman/{id}', [App\Http\Controllers\Api\PeminjamanController::class, 'destroy']);

// Admin approval routes (api middleware)
Route::post('/peminjaman/{id}/approve', [PeminjamanApprovalController::class, 'approve']);
Route::post('/peminjaman/{id}/reject', [PeminjamanApprovalController::class, 'reject']);

// Gedung endpoints
Route::get('/gedung', [App\Http\Controllers\Api\GedungController::class, 'index']);
Route::get('/gedung/{id}', [App\Http\Controllers\Api\GedungController::class, 'show']);
Route::post('/gedung', [App\Http\Controllers\Api\GedungController::class, 'store']);
Route::put('/gedung/{id}', [App\Http\Controllers\Api\GedungController::class, 'update']);
Route::delete('/gedung/{id}', [App\Http\Controllers\Api\GedungController::class, 'destroy']);

// Fasilitas endpoints
Route::get('/fasilitas', [App\Http\Controllers\Api\FasilitasController::class, 'index']);
Route::get('/fasilitas/{id}', [App\Http\Controllers\Api\FasilitasController::class, 'show']);
Route::post('/fasilitas', [App\Http\Controllers\Api\FasilitasController::class, 'store']);
Route::put('/fasilitas/{id}', [App\Http\Controllers\Api\FasilitasController::class, 'update']);
Route::delete('/fasilitas/{id}', [App\Http\Controllers\Api\FasilitasController::class, 'destroy']);

// Hari Libur endpoints
Route::get('/hari-libur', [App\Http\Controllers\Api\HariLiburController::class, 'index']);
Route::get('/hari-libur/{id}', [App\Http\Controllers\Api\HariLiburController::class, 'show']);
Route::post('/hari-libur', [App\Http\Controllers\Api\HariLiburController::class, 'store']);
Route::put('/hari-libur/{id}', [App\Http\Controllers\Api\HariLiburController::class, 'update']);
Route::delete('/hari-libur/{id}', [App\Http\Controllers\Api\HariLiburController::class, 'destroy']);
