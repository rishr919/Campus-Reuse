<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GreetController;
use App\Http\Controllers\MyProductController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index']);
Route::get('/hello/{name}', [GreetController::class, 'greet']);
Route::view('/hello', 'greet');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/barang', [ProductController::class, 'index'])->name('products.index');
Route::get('/cari', [SearchController::class, 'index'])->name('products.search');
Route::get('/mahasiswa/{user}', [ProfileController::class, 'show'])->name('users.show');

Route::middleware('auth')->group(function () {
    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/permintaan', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/barang/{product}/permintaan', [TransactionController::class, 'store'])->name('transactions.store');
    Route::patch('/permintaan/{transaction}/batal', [TransactionController::class, 'cancel'])->name('transactions.cancel');
    Route::patch('/permintaan/{transaction}/terima', [TransactionController::class, 'accept'])->name('transactions.accept');
    Route::patch('/permintaan/{transaction}/tolak', [TransactionController::class, 'reject'])->name('transactions.reject');
    Route::patch('/permintaan/{transaction}/reservasi', [TransactionController::class, 'reserve'])->name('transactions.reserve');
    Route::patch('/permintaan/{transaction}/serah-terima', [TransactionController::class, 'waitingForHandover'])->name('transactions.handover');
    Route::patch('/permintaan/{transaction}/selesai', [TransactionController::class, 'complete'])->name('transactions.complete');
});

Route::middleware('auth')->prefix('barang-saya')->name('products.')->group(function () {
    Route::get('/', [MyProductController::class, 'index'])->name('mine');
    Route::get('/buat', [MyProductController::class, 'create'])->name('create');
    Route::post('/', [MyProductController::class, 'store'])->name('store');
    Route::get('/{product}/edit', [MyProductController::class, 'edit'])->name('edit');
    Route::put('/{product}', [MyProductController::class, 'update'])->name('update');
    Route::patch('/{product}/status', [MyProductController::class, 'updateStatus'])->name('status');
    Route::delete('/{product}', [MyProductController::class, 'destroy'])->name('destroy');
});
