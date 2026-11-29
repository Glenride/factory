<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\LeagueController;
use App\Http\Controllers\SettingsController;
use App\Models\Claim;
use App\Models\Rule;
use Illuminate\Support\Facades\Route;

/*
 * Public: the landing page (leaderboard preview, how it works, pricing CTA)
 * and the leaderboard. Visitors never need an account to read the ledger.
 */
Route::get('/', function () {
    return view('welcome', [
        'rules' => Rule::ordered(),
        'topClaims' => Claim::publicPreview(5),
    ]);
})->name('home');

Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');
Route::get('/leaderboard/export', [LeaderboardController::class, 'export'])->name('leaderboard.export');

/*
 * WorkOS AuthKit sign-in (shared Albert Pass application; this app registers
 * only its own redirect URL under it).
 */
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::get('/auth/start', [AuthController::class, 'login'])->name('auth.start')->middleware('guest');
Route::get('/authenticate', [AuthController::class, 'callback'])->name('auth.callback')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
 * Signed-in area: claims, league settings, billing, account settings.
 */
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/claims/create', [ClaimController::class, 'create'])->name('claims.create');
    Route::post('/claims', [ClaimController::class, 'store'])->name('claims.store');
    Route::get('/claims/{claim}/edit', [ClaimController::class, 'edit'])->name('claims.edit');
    Route::put('/claims/{claim}', [ClaimController::class, 'update'])->name('claims.update');
    Route::delete('/claims/{claim}', [ClaimController::class, 'destroy'])->name('claims.delete');
    Route::post('/claims/{claim}/resolve', [ClaimController::class, 'resolve'])->name('claims.resolve');

    // Leagues are addressed by slug, the identifier the PRD pages use.
    Route::get('/leagues/{league:slug}', [LeagueController::class, 'show'])->name('leagues.show');
    Route::put('/leagues/{league:slug}', [LeagueController::class, 'update'])->name('leagues.update');
    Route::post('/leagues/{league:slug}/invite', [LeagueController::class, 'invite'])->name('leagues.invite');
    Route::post('/leagues/{league:slug}/remove', [LeagueController::class, 'remove'])->name('leagues.remove');
    Route::put('/leagues/{league:slug}/rules', [LeagueController::class, 'updateRules'])->name('leagues.rules');
    Route::get('/leagues/{league:slug}/report', [LeagueController::class, 'report'])->name('leagues.report');
    Route::get('/leagues/{league:slug}/report/{report}', [LeagueController::class, 'reportCsv'])->name('leagues.report.csv');

    Route::get('/settings', [SettingsController::class, 'show'])->name('settings');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

    Route::get('/billing', [BillingController::class, 'index'])->name('billing');
    Route::post('/billing/subscribe', [BillingController::class, 'subscribe'])->name('billing.subscribe');
    Route::post('/billing/portal', [BillingController::class, 'portal'])->name('billing.portal');
    Route::post('/billing/cancel', [BillingController::class, 'cancel'])->name('billing.cancel');

    Route::get('/checkout/success', [BillingController::class, 'checkoutSuccess'])->name('checkout.success');
    Route::get('/checkout/cancel', [BillingController::class, 'checkoutCancel'])->name('checkout.cancel');
});

/*
 * A claim detail page is public when its league is public; the controller
 * enforces league membership for private leagues. It is registered last so
 * /claims/create is not matched as a claim id.
 */
Route::get('/claims/{claim}', [ClaimController::class, 'show'])->name('claims.show');
