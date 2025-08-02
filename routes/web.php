<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to dashboard if authenticated, else to login
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Auth Routes (Guest Only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Logout Route (Authenticated Only)
Route::middleware('auth')->post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Barang Routes
    Route::resource('barang', BarangController::class);
    
    // Transaksi Routes
    Route::resource('transaksi', TransaksiController::class)->except(['edit', 'update', 'destroy']);
    Route::get('/transaksi-masuk', [TransaksiController::class, 'masuk'])->name('transaksi.masuk');
    Route::get('/transaksi-keluar', [TransaksiController::class, 'keluar'])->name('transaksi.keluar');
    
    // Laporan Routes
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/stok', [LaporanController::class, 'stok'])->name('laporan.stok');
    Route::get('/laporan/transaksi', [LaporanController::class, 'transaksi'])->name('laporan.transaksi');
    Route::get('/laporan/export-stok', [LaporanController::class, 'exportStok'])->name('laporan.export-stok');
    
    // Admin Only Routes
    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class);
    });
});
// Tambahkan route ini SEMENTARA di web.php untuk testing
// HAPUS setelah testing selesai

Route::get('/test-db', function () {
    $users = \App\Models\User::all();
    return response()->json([
        'total_users' => $users->count(),
        'users' => $users->toArray()
    ]);
});