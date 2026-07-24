<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as EventAdminController;
use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Rute Otentikasi Google SSO
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google.callback');

// Rute penamaan 'login' untuk mengatasi error redirect middleware auth
Route::get('/login', function () {
    return redirect()->route('google.login');
})->name('login');

// Rute Logout
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Rute User Area & Pemesanan Tiket Dinamis Berdasarkan ID
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/event/{id}', [EventController::class, 'show'])->name('events.show');
Route::get('/checkout/{id}', [EventController::class, 'checkout'])->name('checkout');
Route::post('/checkout/{id}', [EventController::class, 'store'])->name('checkout.store');
Route::get('/my-ticket', [EventController::class, 'ticket'])->name('ticket');
// Rute untuk memproses submit ulasan
Route::post('/review', [EventController::class, 'storeReview'])->name('review.store');

// Rute Admin Area (Dilindungi dengan Middleware Auth dan Pengecekan Role Organizer/Superadmin)
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {
    
    Route::get('/', function() {
        if (!auth()->user()->isOrganizer()) {
            return redirect()->route('home')->with('error', 'Akses ditolak. Anda bukan panitia/organizer.');
        }
        return app(DashboardController::class)->index();
    })->name('dashboard');

    Route::resource('events', EventAdminController::class);
    
    Route::get('/transactions', function() {
        if (!auth()->user()->isOrganizer()) {
            return redirect()->route('home')->with('error', 'Akses ditolak.');
        }
        // Diperbarui dari indexTransaction() menjadi transactions()
        return app(DashboardController::class)->transactions();
    })->name('transactions.index');

    // Rute Verifikasi Tiket Check-in Panitia
    Route::post('/tickets/verify', [DashboardController::class, 'verifyTicket'])->name('tickets.verify');
});