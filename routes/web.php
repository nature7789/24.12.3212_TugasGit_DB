<?php

use Illuminate\Support\Facades\Route;

// Controllers Public
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\ReviewController as PublicReviewController;
use App\Http\Controllers\CheckinController;

// Controllers Auth & Socialite
use App\Http\Controllers\Auth\SocialiteController;

// Controllers Admin
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\OrganizerController;
use App\Http\Controllers\Admin\JabatanController;
use App\Http\Controllers\Admin\PengurusController;

// Controllers Organizer (Tenant)
use App\Http\Controllers\Organizer\DashboardController as OrganizerDashboardController;
use App\Http\Controllers\Organizer\EventController as OrganizerEventController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. Route Publik (Umum)
// ==========================================
Route::get('/profil', function () { return view('profil'); });
Route::get('/katalog', function () { return view('katalog'); });
Route::get('/bantuan', function () { return view('bantuan'); });
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

// ==========================================
// 2. Route Checkout & Pembayaran (Midtrans)
// ==========================================
Route::get('/checkout/{event}', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout/{event}', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/payment/{order_id}', [CheckoutController::class, 'payment'])->name('checkout.payment');
Route::get('/success/{order_id}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::post('/midtrans/callback', [MidtransWebhookController::class, 'handle']);

// ==========================================
// 3. Route Tiket
// ==========================================
Route::get('/my-ticket/{transaction}', [TicketController::class, 'show'])->name('ticket.show');

// ==========================================
// 4. Route Login (Redirect ke Admin Login)
// ==========================================
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

// ==========================================
// 5. Route Google SSO
// ==========================================
Route::get('/auth/google', [SocialiteController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [SocialiteController::class, 'callback']);

// ==========================================
// 6. Route Publik: Rating & Review
// ==========================================
Route::post('/event/{event}/review', [PublicReviewController::class, 'store'])->name('reviews.store');

// ==========================================
// 7. Route Check-in QR Scanner
// ==========================================
Route::get('/checkin', [CheckinController::class, 'index'])->name('checkin.scanner')->middleware('auth');
Route::post('/checkin/validate', [CheckinController::class, 'validateTicket'])->name('checkin.validate')->middleware('auth');

// ==========================================
// 8. Route Superadmin / Admin
// ==========================================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

        Route::resource('events', AdminEventController::class);
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::resource('categories', CategoryController::class);
        Route::resource('partners', PartnerController::class);
        Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::resource('organizers', OrganizerController::class);

        Route::resource('jabatan', JabatanController::class);
        Route::resource('pengurus', PengurusController::class)->parameters([
            'pengurus' => 'pengurus'
        ]);
    });
});

// ==========================================
// 9. Route Organizer / Tenant
// ==========================================
Route::prefix('organizer')->name('organizer.')->middleware(['auth', 'organizer'])->group(function () {
    Route::get('/', [OrganizerDashboardController::class, 'index'])->name('dashboard');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('events', OrganizerEventController::class);
});