<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Client;
use App\Http\Controllers\EO;
use App\Http\Controllers\EventTorController;
use App\Http\Controllers\MessageAttachmentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');
Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])->name('auth.google.redirect')->middleware('guest');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/events/{event}/tor', [EventTorController::class, 'download'])->name('events.tor.download');
    Route::get('/messages/{message}/attachment', [MessageAttachmentController::class, 'show'])
        ->name('messages.attachment');
});

Route::prefix('client')->name('client.')->middleware(['auth', 'role:Client'])->group(function () {
    Route::get('/dashboard', [Client\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/events', fn (Request $request) => redirect()->route('client.dashboard', $request->query()))->name('events.index');
    Route::get('/events/create', [Client\EventController::class, 'create'])->name('events.create');
    Route::post('/events', [Client\EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}', [Client\EventController::class, 'show'])->name('events.show');
    Route::post('/events/{event}/chat', [Client\EventController::class, 'chat'])->name('events.chat')->middleware('throttle:10,1');
    Route::post('/events/{event}/review', [Client\ReviewController::class, 'store'])->name('events.review.store');

    Route::get('/messages', [Client\MessageController::class, 'index'])->name('messages.index');
    Route::get('/events/{event}/messages', [Client\MessageController::class, 'fetch'])->name('messages.fetch');
    Route::post('/events/{event}/messages', [Client\MessageController::class, 'store'])->name('messages.store');
    Route::delete('/events/{event}/messages/{message}', [Client\MessageController::class, 'destroy'])->name('messages.destroy');

    Route::get('/notifications', [Client\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}/read', [Client\NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [Client\NotificationController::class, 'markAllRead'])->name('notifications.read-all');
});

Route::prefix('eo')->name('eo.')->middleware(['auth', 'role:EO'])->group(function () {
    Route::get('/dashboard', [EO\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/manage-events', fn (Request $request) => redirect()->route('eo.dashboard', $request->query()))->name('manage-events');
    Route::get('/events/{event}', [EO\EventController::class, 'show'])->name('events.show');
    Route::post('/events/{event}/approve', [EO\EventController::class, 'approve'])->name('events.approve');
    Route::post('/events/{event}/reject', [EO\EventController::class, 'reject'])->name('events.reject');
    Route::post('/events/{event}/unreject', [EO\EventController::class, 'unreject'])->name('events.unreject');
    Route::patch('/events/{event}/status', [EO\EventController::class, 'updateStatus'])->name('events.update-status');
    Route::post('/events/{event}/progress', [EO\EventController::class, 'storeProgress'])->name('events.progress.store');
    Route::post('/events/{event}/progress-template', [EO\EventController::class, 'applyProgressTemplate'])->name('events.progress.template');
    Route::patch('/events/{event}/progress-reorder', [EO\EventController::class, 'reorderProgress'])->name('events.progress.reorder');
    Route::patch('/progress/{progress}', [EO\EventController::class, 'updateProgress'])->name('progress.update');
    Route::delete('/progress/{progress}', [EO\EventController::class, 'destroyProgress'])->name('progress.destroy');

    Route::get('/data-peserta', [EO\PesertaController::class, 'index'])->name('data-peserta');
    Route::get('/events/{event}/upload-csv', [EO\PesertaController::class, 'showUpload'])->name('events.upload-csv');
    Route::post('/events/{event}/upload-csv', [EO\PesertaController::class, 'uploadCsv'])->name('events.upload-csv.store');
    Route::get('/events/{event}/peserta-template', [EO\PesertaController::class, 'downloadTemplate'])->name('events.peserta-template');
    Route::get('/events/{event}/peserta', [EO\PesertaController::class, 'showPeserta'])->name('events.peserta');

    Route::get('/messages', [EO\MessageController::class, 'index'])->name('messages.index');
    Route::get('/events/{event}/messages', [EO\MessageController::class, 'fetch'])->name('messages.fetch');
    Route::post('/events/{event}/messages', [EO\MessageController::class, 'store'])->name('messages.store');
    Route::delete('/events/{event}/messages/{message}', [EO\MessageController::class, 'destroy'])->name('messages.destroy');

    Route::get('/notifications', [EO\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}/read', [EO\NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [EO\NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    Route::get('/users', [EO\UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/toggle-status', [EO\UserController::class, 'toggleStatus'])->name('users.toggle-status');
});
