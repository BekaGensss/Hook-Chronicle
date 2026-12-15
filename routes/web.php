<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\WebhookInspectorController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ProjectController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('dashboard/api')->middleware('throttle:120,1')->name('api.')->group(function () {
        Route::get('/engine-health', [WebhookInspectorController::class, 'engineHealth'])->name('engine-health');
        Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
        Route::patch('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

        Route::get('/projects/{project}/events', [WebhookInspectorController::class, 'events'])->name('projects.events');
        Route::post('/projects/{project}/test-event', [WebhookInspectorController::class, 'sendTestEvent'])->name('projects.test');
        Route::post('/projects/{project}/live-fire', [WebhookInspectorController::class, 'liveFire'])->name('projects.live-fire');

        Route::get('/events/{event}', [WebhookInspectorController::class, 'showEvent'])->name('events.show');
        Route::delete('/events/{event}', [WebhookInspectorController::class, 'destroyEvent'])->name('events.destroy');
        Route::delete('/projects/{project}/events', [WebhookInspectorController::class, 'destroyAllEvents'])->name('projects.events.destroy-all');
        Route::post('/projects/{project}/replay-failed', [WebhookInspectorController::class, 'replayFailed'])->middleware('throttle:15,1')->name('projects.replay-failed');
        Route::post('/events/{event}/replay', [WebhookInspectorController::class, 'replay'])->middleware('throttle:30,1')->name('events.replay');
        Route::post('/events/{event}/stress-replay', [WebhookInspectorController::class, 'stressReplay'])->middleware('throttle:15,1')->name('events.stress');
        Route::post('/events/{event}/analyze-ai', [WebhookInspectorController::class, 'analyzeErrorWithAi'])->middleware('throttle:15,1')->name('events.analyze-ai');
        Route::post('/ai-settings', [WebhookInspectorController::class, 'saveAiSettings'])->name('ai-settings.save');
        Route::delete('/ai-settings/{provider}', [WebhookInspectorController::class, 'deleteAiKey'])->name('ai-settings.delete');
        Route::post('/diff', [WebhookInspectorController::class, 'diff'])->name('diff');
    });
});

// Built-in local receiver for out-of-the-box demo testing
Route::post('/api/mock-webhook-receiver', function (Request $request) {
    $data = json_decode($request->getContent(), true);
    if (! is_array($data)) {
        return response()->json(['status' => 400, 'error' => 'Invalid JSON payload'], 400);
    }

    if (isset($data['gross_amount']) && is_string($data['gross_amount'])) {
        return response()->json([
            'status' => 500,
            'error' => 'TypeError: gross_amount must be integer, string given',
        ], 500);
    }

    return response()->json([
        'status' => 200,
        'settled' => true,
        'order_id' => $data['order_id'] ?? null,
        'processed_at' => now()->toIso8601String(),
    ]);
})->withoutMiddleware([VerifyCsrfToken::class]);

// Internal endpoints called by Python FastAPI Engine
Route::prefix('api/internal')->withoutMiddleware([VerifyCsrfToken::class])->group(function () {
    Route::get('/projects/{slug}', [WebhookInspectorController::class, 'engineProjectConfig']);
    Route::post('/ingest/{slug}', [WebhookInspectorController::class, 'ingestFromEngine']);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [AdminAuthController::class, 'dashboard'])->name('dashboard');
        Route::post('/users', [AdminAuthController::class, 'storeUser'])->name('users.store');
        Route::patch('/users/{user}/approve', [AdminAuthController::class, 'approveUser'])->name('users.approve');
        Route::delete('/users/{user}/reject', [AdminAuthController::class, 'rejectUser'])->name('users.reject');
        Route::patch('/permissions', [AdminAuthController::class, 'updatePermissions'])->name('permissions.update');
        Route::patch('/users/{user}/toggle-role', [AdminAuthController::class, 'toggleUserRole'])->name('users.toggle-role');
        Route::delete('/users/{user}', [AdminAuthController::class, 'destroyUser'])->name('users.destroy');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});
