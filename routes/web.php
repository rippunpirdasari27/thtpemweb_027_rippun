<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Models\Ticket; // Wajib ada agar route dashboard bisa mengambil data laporan
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Route Dashboard: Mengambil semua laporan milik user yang sedang login
Route::get('/dashboard', function () {
    // Mengambil data dari tabel tickets berdasarkan user_id yang sedang login
    $tickets = Ticket::where('user_id', auth()->id())->latest()->get();
    
    // Mengirimkan variabel $tickets ke file resources/views/dashboard.blade.php
    return view('dashboard', ['tickets' => $tickets]);
})->middleware(['auth', 'verified'])->name('dashboard');

// Route untuk Profile User
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route untuk fitur Laporan Pengaduan
Route::middleware(['auth'])->group(function () {
    Route::get('/laporan/buat', [TicketController::class, 'create'])->name('laporan.create');
    Route::post('/laporan/simpan', [TicketController::class, 'store'])->name('laporan.store');
});

require __DIR__.'/auth.php';