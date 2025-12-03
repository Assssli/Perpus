<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Component;

// Route::get('/', function () {
//     return view('welcome');
// });
// route login
Route::get('/login', [AuthController::class, 'showlogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
// Route::get('/', function () {
//     return view('home');
// })->middleware('auth')->name('home');
// route user dengan role admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/user', [UserController::class, 'index'])->name('user');
    Route::get('/TambahUser', [UserController::class, 'tambah'])->name('TambahUser');
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
    Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.delete');
    Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('edit.user');
    Route::put('/user/{id}', [UserController::class, 'update'])->name('update.user');
});
Route::middleware('auth')->group(function () {
    // route buku
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/buku', [BukuController::class, 'index'])->name('buku');
    Route::get('/TambahBuku', [BukuController::class, 'tambah'])->name('TambahBuku');
    Route::post('/buku/store', [BukuController::class, 'store'])->name('buku.store');
    Route::delete('/buku/{id}', [BukuController::class, 'destroy'])->name('buku.delete');
    Route::get('/buku/edit/{id}', [BukuController::class, 'edit'])->name('edit.buku');
    Route::put('/buku/{id}', [BukuController::class, 'update'])->name('update.buku');
    // route anggota
    Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota');
    Route::post('/anggota/store', [AnggotaController::class, 'store'])->name('anggota.store');
    Route::get('/TambahAnggota', [AnggotaController::class, 'tambah'])->name('TambahAnggota');
    Route::delete('/anggota/{id}', [AnggotaController::class, 'destroy'])->name('anggota.delete');
    Route::get('/anggota/edit/{id}', [AnggotaController::class, 'edit'])->name('edit.anggota');
    Route::put('/anggota/{id}', [AnggotaController::class, 'update'])->name('update.anggota');
    // route peminjaman
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman');
    Route::get('/TambahPeminjaman', [PeminjamanController::class, 'tambah'])->name('TambahPeminjaman');
    // Route::get('/peminjaman/tambah', [PeminjamanController::class, 'create'])->name('peminjaman.tambah');
    Route::post('/peminjaman/store', [PeminjamanController::class, 'store'])->name('peminjaman.store');

    Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian');
    Route::get('/TambahPengembalian', [PengembalianController::class, 'tambah'])->name('TambahPengembalian');
    Route::post('/pengembalian/kembalikan', [PengembalianController::class, 'kembalikan'])->name('pengembalian.kembalikan');
});
