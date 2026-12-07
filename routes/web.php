<?php

use Illuminate\Support\Facades\Route;
use App\Models\Lapangan;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController; // (BARU) Tambahkan AuthController

// ==========================================
// RUTE PUBLIK (Bisa diakses tanpa login)
// ==========================================

// Halaman Utama
Route::get('/', function (\Illuminate\Http\Request $request) {
    $cabangs = \App\Models\Cabang::orderBy('nama_cabang')->get();

    $query = Lapangan::with('cabang');
    if ($request->filled('cabang_id')) {
        $query->where('cabang_id', $request->cabang_id);
    }

    $lapangans = $query->get();
    return view('welcome', compact('lapangans', 'cabangs'));
});

// Halaman Formulir Booking
Route::get('/booking/create', [BookingController::class, 'create']);
Route::post('/booking', [BookingController::class, 'store']);

// Halaman Pembayaran QRIS & Struk
Route::get('/booking/payment/{id}', [BookingController::class, 'payment']);
Route::post('/booking/payment/{id}/confirm', [BookingController::class, 'confirmPayment']);
Route::get('/booking/receipt/{id}', [BookingController::class, 'receipt']);

// Fitur Login Admin
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login-proses', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ==========================================
// RUTE KHUSUS ADMIN (Wajib Login)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Admin
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
    
    // Fitur Transaksi & Pelunasan
    Route::get('/admin/lunasi/{id}', [AdminController::class, 'lunasi']);
    Route::post('/admin/proses-lunas/{id}', [AdminController::class, 'prosesLunas']);
    Route::get('/admin/struk-lunas/{id}', [AdminController::class, 'strukLunas']);
    
    // Fitur Laporan
    Route::get('/admin/laporan/download', [AdminController::class, 'downloadLaporan']);

    // Manajemen Cabang
    Route::get('/admin/cabang', [AdminController::class, 'kelolaCabang'])->name('admin.cabang');
    Route::post('/admin/cabang', [AdminController::class, 'storeCabang'])->name('admin.cabang.store');
    Route::put('/admin/cabang/{id}', [AdminController::class, 'updateCabang'])->name('admin.cabang.update');
    Route::delete('/admin/cabang/{id}', [AdminController::class, 'destroyCabang'])->name('admin.cabang.destroy');

    // Manajemen Lapangan
    Route::get('/admin/lapangan', [AdminController::class, 'kelolaLapangan'])->name('admin.lapangan');
    Route::get('/admin/lapangan/create', [AdminController::class, 'createLapangan'])->name('admin.lapangan.create');
    Route::post('/admin/lapangan', [AdminController::class, 'storeLapangan'])->name('admin.lapangan.store');
    Route::get('/admin/lapangan/{id}/edit', [AdminController::class, 'editLapangan'])->name('admin.lapangan.edit');
    Route::post('/admin/lapangan/{id}/update', [AdminController::class, 'updateLapangan'])->name('admin.lapangan.update');
    Route::delete('/admin/lapangan/{id}', [AdminController::class, 'destroyLapangan'])->name('admin.lapangan.destroy');

});