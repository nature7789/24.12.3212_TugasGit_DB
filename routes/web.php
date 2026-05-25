<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\CategoryController; 
use App\Http\Controllers\Admin\PartnerController; // <-- Ini tambahan untuk Partner

Route::get('/profil', function () { return view('profil'); });
Route::get('/katalog', function () { return view('katalog'); });
Route::get('/bantuan', function () { return view('bantuan'); });

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/event', [EventController::class, 'event'])->name('event');
Route::get('/checkout', [EventController::class, 'checkout'])->name('checkout');
Route::get('/ticket', [TicketController::class, 'ticket'])->name('ticket');

Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('events', AdminEventController::class);
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    
    // Ini diubah jadi resource biar fungsi Tambah, Edit, Hapus kategori jalan
    Route::resource('categories', CategoryController::class); 
    
    // Ini tambahan rute baru untuk mengelola Partner
    Route::resource('partners', PartnerController::class); 
});