<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmailCaptureController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PlainCheckController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\RuleController;
use App\Http\Controllers\SettingsController;
use App\Models\SeedPage;
use Illuminate\Support\Facades\Route;

// Tunnel / proxy health probe: cheap, no auth, no database. Used by the
// Cloudflare tunnel monitor to tell a live app from a dead one.
Route::get('/health', fn () => response()->json(['ok' => true]))->name('health');

// Public landing page: what PlainPage is, the sample plain page, pricing.
Route::get('/', function () {
    return view('welcome', [
        'sample' => SeedPage::first(),
        'plans' => \App\Models\BillingPlan::where('active', true)->orderBy('price_cents')->get(),
    ]);
})->name('home');

Route::get('/pricing', [PricingController::class, 'index'])->name('pricing');

// Free public Plain check: no sign-in, no account. The front door.
Route::get('/plain-check', [PlainCheckController::class, 'index'])->name('plain-check');
Route::post('/plain-check', [PlainCheckController::class, 'check'])->name('plain-check.run');
Route::post('/plain-check/rewrite', [PlainCheckController::class, 'rewrite'])->name('plain-check.rewrite');
Route::get('/plain-check/share', [PlainCheckController::class, 'share'])->name('plain-check.share');

// Free email capture: the plain template and the free before/after mockup.
Route::post('/email-capture', [EmailCaptureController::class, 'store'])->name('email-capture.store');

// Anyone can read the rules; signed-in users manage them.
Route::get('/rules', [RuleController::class, 'index'])->name('rules');

// Published plain pages are public.
Route::get('/p/{slug}', [PublicPageController::class, 'show'])->name('page.public');
Route::post('/p/{slug}/contact', [PublicPageController::class, 'contact'])->name('page.contact');
Route::post('/p/{slug}/message', [PublicPageController::class, 'message'])->name('page.message');
Route::get('/p/{slug}/share-card.png', [PublicPageController::class, 'shareCard'])->name('page.share-card');

// Super-admin magic link (owner only; 404 unless PLAINPAGE_ADMIN_* env is set).
Route::get('/admin/login/{token}', [AdminLoginController::class, 'login'])->name('admin.login');
Route::get('/admin', [AdminController::class, 'index'])->name('admin')->middleware('auth');

// WorkOS AuthKit sign-in flow (shared Albert Pass application).
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::get('/auth/start', [AuthController::class, 'login'])->name('auth.start')->middleware('guest');
Route::get('/authenticate', [AuthController::class, 'callback'])->name('auth.callback')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Signed-in area. All routes here require a WorkOS-authenticated session.
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/settings', [SettingsController::class, 'show'])->name('settings');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

    Route::get('/billing', [BillingController::class, 'index'])->name('billing');
    Route::post('/billing/subscribe', [BillingController::class, 'subscribe'])->name('billing.subscribe');
    Route::post('/billing/portal', [BillingController::class, 'portal'])->name('billing.portal');
    Route::post('/billing/cancel', [BillingController::class, 'cancel'])->name('billing.cancel');

    Route::get('/checkout/success', [BillingController::class, 'checkoutSuccess'])->name('checkout.success');
    Route::get('/checkout/cancel', [BillingController::class, 'checkoutCancel'])->name('checkout.cancel');

    // Plain pages: create, edit, save, preview, publish, delete.
    Route::post('/pages', [PageController::class, 'create'])->name('pages.create');
    Route::get('/pages/{page}', [PageController::class, 'edit'])->name('pages.edit');
    Route::post('/pages/{page}/save', [PageController::class, 'save'])->name('pages.save');
    Route::get('/pages/{page}/preview', [PageController::class, 'preview'])->name('pages.preview');
    Route::post('/pages/{page}/publish', [PageController::class, 'publish'])->name('pages.publish');
    Route::post('/pages/{page}/rewrite', [PageController::class, 'rewrite'])->name('pages.rewrite');
    Route::post('/pages/{page}/rewrite/apply', [PageController::class, 'applyRewrite'])->name('pages.rewrite.apply');
    Route::post('/pages/{page}/tweak', [PageController::class, 'requestTweak'])->name('pages.tweak');
    Route::post('/pages/{page}/delete', [PageController::class, 'destroy'])->name('pages.delete');

    // Rule engine: copy review, word replacement, and the rule list.
    Route::post('/pages/{page}/copy-review', [PageController::class, 'copyReview'])->name('pages.copy-review');
    Route::post('/pages/{page}/replace', [PageController::class, 'replace'])->name('pages.replace');
    Route::get('/pages/{page}/export', [PageController::class, 'export'])->name('pages.export');
    Route::post('/rules', [RuleController::class, 'store'])->name('rules.store');
    Route::delete('/rules/{rule}', [RuleController::class, 'destroy'])->name('rules.delete');

    // Build brief: a service description becomes a plain page draft.
    Route::get('/brief', [PageController::class, 'brief'])->name('brief');
    Route::post('/brief/generate', [PageController::class, 'generateBrief'])->name('brief.generate');
});
