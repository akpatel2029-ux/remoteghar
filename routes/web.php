<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TrainerController;
use Illuminate\Support\Facades\Route;

// Public Website Pages
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/services', [PublicController::class, 'services'])->name('services.index');
Route::get('/services/{slug}', [PublicController::class, 'serviceDetail'])->name('services.detail');
Route::get('/methodology', [PublicController::class, 'methodology'])->name('methodology');
Route::get('/projects', [PublicController::class, 'projects'])->name('projects.index');
Route::post('/projects/{project}/apply', [PublicController::class, 'applyProject'])->name('projects.apply');
Route::get('/certification', [PublicController::class, 'certification'])->name('certification');
Route::post('/certification/apply', [PublicController::class, 'applyCertification'])->name('certification.apply');
Route::get('/certification/{certification}/download', [PublicController::class, 'downloadCertificate'])->name('certification.download');
Route::get('/team', [PublicController::class, 'team'])->name('team');
Route::get('/vendor', [PublicController::class, 'vendor'])->name('vendor');
Route::get('/vendor-status', [PublicController::class, 'vendorStatus'])->name('vendor.status');
Route::get('/live-chat', [PublicController::class, 'liveChat'])->name('live-chat');
Route::post('/live-chat', [PublicController::class, 'storeLiveChat'])->name('live-chat.store');
Route::get('/api/live-chat/messages', [PublicController::class, 'liveChatMessages'])->name('live-chat.messages');
Route::get('/blog', [PublicController::class, 'blog'])->name('blog.index');
Route::get('/blog/{slug}', [PublicController::class, 'blogShow'])->name('blog.show');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::get('/privacy-policy', [PublicController::class, 'privacy'])->name('privacy');
Route::get('/terms-and-conditions', [PublicController::class, 'terms'])->name('terms');

// Public Interactive & Form Endpoints
Route::post('/gap-audit', [PublicController::class, 'storeGapAudit'])->name('gap-audit.store');
Route::post('/query-submit', [PublicController::class, 'storeQuery'])->name('query.store');
Route::post('/vendor-apply', [PublicController::class, 'storeVendor'])->name('vendor.store');
Route::post('/subscribe-updates', [PublicController::class, 'storeSubscribe'])->name('subscribe.store');
Route::get('/api/search', [PublicController::class, 'search'])->name('api.search');
Route::get('/media/{filename}', [PublicController::class, 'media'])->name('media.show');

// Trainer & User Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Trainer Dashboard & Portal Actions
Route::prefix('trainer')->name('trainer.')->group(function () {
    Route::get('/dashboard', [TrainerController::class, 'dashboard'])->name('dashboard');
    Route::post('/profile', [TrainerController::class, 'updateProfile'])->name('profile.update');
    Route::post('/projects/{project}/claim', [TrainerController::class, 'claimProjectTask'])->name('projects.claim');
    Route::post('/assignments/{assignment}/submit', [TrainerController::class, 'submitTask'])->name('assignments.submit');
    Route::post('/payouts/request', [TrainerController::class, 'requestPayout'])->name('payouts.request');
    Route::post('/certification/submit', [TrainerController::class, 'submitCertification'])->name('certification.submit');
    Route::post('/notifications/read', [TrainerController::class, 'markNotificationsRead'])->name('notifications.read');
});

// Admin Panel Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/login', [AdminController::class, 'login'])->name('login');
    Route::match(['get', 'post'], '/logout', [AdminController::class, 'logout'])->name('logout');

    // Projects
    Route::post('/projects', [AdminController::class, 'storeProject'])->name('projects.store');
    Route::put('/projects/{project}', [AdminController::class, 'updateProject'])->name('projects.update');
    Route::delete('/projects/{project}', [AdminController::class, 'deleteProject'])->name('projects.delete');

    // Team Members
    Route::post('/team', [AdminController::class, 'storeTeamMember'])->name('team.store');
    Route::delete('/team/{teamMember}', [AdminController::class, 'deleteTeamMember'])->name('team.delete');

    // Task Assignments & Verification
    Route::post('/assignments', [AdminController::class, 'assignTask'])->name('assignments.store');
    Route::put('/assignments/{assignment}/review', [AdminController::class, 'reviewAssignment'])->name('assignments.review');

    // Payouts
    Route::put('/payouts/{payout}', [AdminController::class, 'updatePayout'])->name('payouts.update');

    // Trainers
    Route::post('/trainers/{user}/verify', [AdminController::class, 'toggleTrainerVerify'])->name('trainers.verify');

    // Notifications
    Route::post('/notifications', [AdminController::class, 'sendNotification'])->name('notifications.store');

    // Inquiries / Queries
    Route::put('/queries/{query}', [AdminController::class, 'answerQuery'])->name('queries.answer');
    Route::delete('/queries/{query}', [AdminController::class, 'deleteQuery'])->name('queries.delete');

    // Vendors
    Route::put('/vendors/{vendor}', [AdminController::class, 'updateVendor'])->name('vendors.update');
    Route::delete('/vendors/{vendor}', [AdminController::class, 'deleteVendor'])->name('vendors.delete');

    // Subscribers & Google Sheets Sync
    Route::get('/subscribers/export', [AdminController::class, 'exportSubscribers'])->name('subscribers.export');
    Route::post('/sync-sheets', [AdminController::class, 'syncSheets'])->name('sheets.sync');
    Route::post('/restore-sheets', [AdminController::class, 'restoreSheets'])->name('sheets.restore');

    // Certifications
    Route::put('/certifications/{certification}/approve', [AdminController::class, 'approveCertification'])->name('certifications.approve');
    Route::put('/certifications/{certification}/reject', [AdminController::class, 'rejectCertification'])->name('certifications.reject');

    // Site Settings
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
});
