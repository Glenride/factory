<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\BruiseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SprintController;
use App\Models\Rule;
use Illuminate\Support\Facades\Route;

/*
 * Public: the landing page with the bruise intake, the rule table, and one
 * bruise run without an account.
 */
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/rules', function () {
    return view('rules', ['rules' => Rule::ordered()]);
})->name('rules');

Route::post('/bruise', [BruiseController::class, 'match'])->name('bruise.match');

/*
 * WorkOS (shared Albert Pass application) sign-in flow.
 */
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::get('/auth/start', [AuthController::class, 'login'])->name('auth.start')->middleware('guest');
Route::get('/authenticate', [AuthController::class, 'callback'])->name('auth.callback')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
 * Signed-in area: bruise history, sprint worksheet, review booking, billing,
 * settings.
 */
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/bruise/{bruise}', [BruiseController::class, 'show'])->name('bruise.show');

    Route::get('/sprint', [SprintController::class, 'index'])->name('sprint.index');
    Route::post('/sprint', [SprintController::class, 'store'])->name('sprint.store');
    Route::get('/sprint/{sprint}', [SprintController::class, 'show'])->name('sprint.show');
    Route::patch('/sprint/{sprint}', [SprintController::class, 'update'])->name('sprint.update');
    Route::post('/sprint/{sprint}/submit', [SprintController::class, 'submit'])->name('sprint.submit');
    Route::get('/sprint/{sprint}/pdf', [SprintController::class, 'pdf'])->name('sprint.pdf');

    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/book', [ReviewController::class, 'book'])->name('reviews.book');

    Route::get('/billing', [BillingController::class, 'index'])->name('billing');
    Route::post('/billing/checkout', [BillingController::class, 'checkout'])->name('billing.checkout');
    Route::get('/checkout/success', [BillingController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/cancel', [BillingController::class, 'cancel'])->name('checkout.cancel');

    Route::get('/settings', [SettingsController::class, 'show'])->name('settings');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::get('/settings/export', [SettingsController::class, 'export'])->name('settings.export');
    Route::delete('/settings/delete', [SettingsController::class, 'destroy'])->name('settings.delete');
});
