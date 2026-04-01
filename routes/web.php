<?php

use App\Http\Controllers\Admin\PeminjamanApprovalController;
use App\Http\Controllers\Web\FasilitasController;
use App\Http\Controllers\Web\GedungController;
use App\Http\Controllers\Web\HariLiburController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Frontend Laravel Interface
|--------------------------------------------------------------------------
|
| Routes untuk web interface admin dashboard menggunakan Blade templates
|
*/

// Dashboard
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');
Route::get('/peminjaman', [App\Http\Controllers\Web\PeminjamanController::class, 'index'])->name('peminjaman.index');
Route::get('/peminjaman/create', [App\Http\Controllers\Web\PeminjamanController::class, 'create'])->name('peminjaman.create');
Route::post('/peminjaman', [App\Http\Controllers\Web\PeminjamanController::class, 'store'])->name('peminjaman.store');
Route::get('/peminjaman/{id}', [App\Http\Controllers\Web\PeminjamanController::class, 'show'])->name('peminjaman.show');
Route::get('/peminjaman/{id}/edit', [App\Http\Controllers\Web\PeminjamanController::class, 'edit'])->name('peminjaman.edit');
Route::put('/peminjaman/{id}', [App\Http\Controllers\Web\PeminjamanController::class, 'update'])->name('peminjaman.update');
Route::delete('/peminjaman/{id}', [App\Http\Controllers\Web\PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');

// Admin Approval Routes
Route::post('/peminjaman/{id}/approve', [PeminjamanApprovalController::class, 'approve'])->name('peminjaman.approve');
Route::post('/peminjaman/{id}/reject', [PeminjamanApprovalController::class, 'reject'])->name('peminjaman.reject');

// Gedung Management
Route::get('/gedung', [App\Http\Controllers\Web\GedungController::class, 'index'])->name('gedung.index');
Route::get('/gedung/create', [App\Http\Controllers\Web\GedungController::class, 'create'])->name('gedung.create');
Route::post('/gedung', [App\Http\Controllers\Web\GedungController::class, 'store'])->name('gedung.store');
Route::get('/gedung/{id}', [App\Http\Controllers\Web\GedungController::class, 'show'])->name('gedung.show');
Route::get('/gedung/{id}/edit', [App\Http\Controllers\Web\GedungController::class, 'edit'])->name('gedung.edit');
Route::put('/gedung/{id}', [App\Http\Controllers\Web\GedungController::class, 'update'])->name('gedung.update');
Route::delete('/gedung/{id}', [App\Http\Controllers\Web\GedungController::class, 'destroy'])->name('gedung.destroy');

// Fasilitas Management
Route::get('/fasilitas', [App\Http\Controllers\Web\FasilitasController::class, 'index'])->name('fasilitas.index');
Route::get('/fasilitas/create', [App\Http\Controllers\Web\FasilitasController::class, 'create'])->name('fasilitas.create');
Route::post('/fasilitas', [App\Http\Controllers\Web\FasilitasController::class, 'store'])->name('fasilitas.store');
Route::get('/fasilitas/{id}', [App\Http\Controllers\Web\FasilitasController::class, 'show'])->name('fasilitas.show');
Route::get('/fasilitas/{id}/edit', [App\Http\Controllers\Web\FasilitasController::class, 'edit'])->name('fasilitas.edit');
Route::put('/fasilitas/{id}', [App\Http\Controllers\Web\FasilitasController::class, 'update'])->name('fasilitas.update');
Route::delete('/fasilitas/{id}', [App\Http\Controllers\Web\FasilitasController::class, 'destroy'])->name('fasilitas.destroy');

// Hari Libur Management
Route::get('/hari-libur', [App\Http\Controllers\Web\HariLiburController::class, 'index'])->name('hari-libur.index');
Route::get('/hari-libur/create', [App\Http\Controllers\Web\HariLiburController::class, 'create'])->name('hari-libur.create');
Route::post('/hari-libur', [App\Http\Controllers\Web\HariLiburController::class, 'store'])->name('hari-libur.store');
Route::get('/hari-libur/{id}', [App\Http\Controllers\Web\HariLiburController::class, 'show'])->name('hari-libur.show');
Route::get('/hari-libur/{id}/edit', [App\Http\Controllers\Web\HariLiburController::class, 'edit'])->name('hari-libur.edit');
Route::put('/hari-libur/{id}', [App\Http\Controllers\Web\HariLiburController::class, 'update'])->name('hari-libur.update');
Route::delete('/hari-libur/{id}', [App\Http\Controllers\Web\HariLiburController::class, 'destroy'])->name('hari-libur.destroy');

// Auth routes
Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register.post');

Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
