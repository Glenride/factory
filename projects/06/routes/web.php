<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\MetricController;
use App\Http\Controllers\PatchController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\TriageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public pages
|--------------------------------------------------------------------------
|
| Landing and sign-in are open. Everything else needs a WorkOS session;
| bootstrap/app.php sends guests to /login.
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::get('/auth/start', [AuthController::class, 'login'])->name('auth.start')->middleware('guest');
Route::get('/authenticate', [AuthController::class, 'callback'])->name('auth.callback')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| The app
|--------------------------------------------------------------------------
|
| Every route is scoped to one workspace: ?workspace=<id> selects it, and
| Workspace::resolve() 404s when the id belongs to another user. Plan limits
| are read from config('day2.plans') and enforced in the controllers against
| the entitlement rows in day2_entitlements.
|
| Stripe's webhook endpoint (POST /stripe/webhook) is registered by Cashier;
| AppServiceProvider listens to the WebhookReceived event it dispatches.
|
*/

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // Capture, edit, delete.
    Route::get('/issues', [IssueController::class, 'index'])->name('issues.index');
    Route::get('/issues/create', [IssueController::class, 'create'])->name('issues.create');
    Route::post('/issues', [IssueController::class, 'store'])->name('issues.store');
    Route::get('/issues/{issue}', [IssueController::class, 'show'])->name('issues.show');
    Route::get('/issues/{issue}/edit', [IssueController::class, 'edit'])->name('issues.edit');
    Route::put('/issues/{issue}', [IssueController::class, 'update'])->name('issues.update');
    Route::delete('/issues/{issue}', [IssueController::class, 'destroy'])->name('issues.destroy');

    // Triage queue: rank, assign, resolve, ship a patch.
    Route::get('/triage', [TriageController::class, 'index'])->name('triage.index');
    Route::post('/triage/{issue}/assign', [TriageController::class, 'assign'])->name('triage.assign');
    Route::post('/triage/{issue}/resolve', [TriageController::class, 'resolve'])->name('triage.resolve');

    // Patch log.
    Route::get('/patch-notes', [PatchController::class, 'index'])->name('patches.index');
    Route::post('/patch-notes', [PatchController::class, 'store'])->name('patches.store');

    // Status and its history.
    Route::get('/status', [StatusController::class, 'index'])->name('status.index');
    Route::post('/status', [StatusController::class, 'store'])->name('status.store');

    // Metrics: manual rows and CSV paste.
    Route::get('/metrics', [MetricController::class, 'index'])->name('metrics.index');
    Route::post('/metrics', [MetricController::class, 'store'])->name('metrics.store');
    Route::post('/metrics/import', [MetricController::class, 'import'])->name('metrics.import');
    Route::delete('/metrics/{metric}', [MetricController::class, 'destroy'])->name('metrics.destroy');

    // Paid ops review queue.
    Route::get('/review', [ReviewController::class, 'index'])->name('review.index');
    Route::post('/review', [ReviewController::class, 'store'])->name('review.store');

    // Account, workspaces, export.
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/workspaces', [SettingsController::class, 'createWorkspace'])->name('settings.workspace.create');
    Route::put('/settings/workspaces/{workspace}', [SettingsController::class, 'renameWorkspace'])->name('settings.workspace.rename');
    Route::delete('/settings/workspaces/{workspace}', [SettingsController::class, 'deleteWorkspace'])->name('settings.workspace.delete');
    Route::get('/export/csv', [SettingsController::class, 'exportIssues'])->name('settings.export.issues');
    Route::get('/export/csv/fix-list', [SettingsController::class, 'exportFixList'])->name('settings.export.fix-list');

    // Stripe: one-time checkout, refund request, plan status.
    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing/subscribe', [BillingController::class, 'subscribe'])->name('billing.subscribe');
    Route::post('/billing/refund', [BillingController::class, 'refund'])->name('billing.refund');
    Route::get('/checkout/success', [BillingController::class, 'checkoutSuccess'])->name('checkout.success');
    Route::get('/checkout/cancel', [BillingController::class, 'checkoutCancel'])->name('checkout.cancel');
});
