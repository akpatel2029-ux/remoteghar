<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HrController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\PaymentDetailController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

// Public Website Pages
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/services', [PublicController::class, 'services'])->name('services.index');
Route::get('/services/{slug}', [PublicController::class, 'serviceDetail'])->name('services.detail');
Route::get('/methodology', [PublicController::class, 'methodology'])->name('methodology');
Route::get('/how-it-works', [PublicController::class, 'methodology'])->name('how-it-works');
Route::get('/faq', [PublicController::class, 'faq'])->name('faq');
Route::get('/projects', [PublicController::class, 'projects'])->name('projects.index');
Route::get('/careers', [PublicController::class, 'careers'])->name('careers');
Route::get('/projects/{project}', [PublicController::class, 'projectShow'])->name('projects.show');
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
Route::get('/privacy', [PublicController::class, 'privacy'])->name('privacy.alias');
Route::get('/terms-and-conditions', [PublicController::class, 'terms'])->name('terms');
Route::get('/terms', [PublicController::class, 'terms'])->name('terms.alias');

// Public Interactive & Form Endpoints
Route::post('/gap-audit', [PublicController::class, 'storeGapAudit'])->name('gap-audit.store');
Route::post('/query-submit', [PublicController::class, 'storeQuery'])->name('query.store');
Route::post('/feedback', [PublicController::class, 'storeFeedback'])->name('feedback.store');
Route::post('/vendor-apply', [PublicController::class, 'storeVendor'])->name('vendor.store');
Route::post('/subscribe-updates', [PublicController::class, 'storeSubscribe'])->name('subscribe.store');
Route::get('/api/search', [PublicController::class, 'search'])->name('api.search');
Route::post('/api/chatbot', [PublicController::class, 'chatbot'])->name('api.chatbot');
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
    Route::post('/password', [TrainerController::class, 'changePassword'])->name('password.update');
    Route::post('/projects/{project}/claim', [TrainerController::class, 'claimProjectTask'])->name('projects.claim');
    Route::post('/assignments/{assignment}/submit', [TrainerController::class, 'submitTask'])->name('assignments.submit');
    Route::post('/payouts/request', [TrainerController::class, 'requestPayout'])->name('payouts.request');
    Route::post('/certification/submit', [TrainerController::class, 'submitCertification'])->name('certification.submit');
    Route::post('/notifications/read', [TrainerController::class, 'markNotificationsRead'])->name('notifications.read');
    Route::post('/transcription-tasks/next', [TrainerController::class, 'claimNextTranscriptionTask'])->name('transcription-tasks.next');
    Route::post('/transcription-tasks/{transcriptionTask}/claim', [TrainerController::class, 'claimTranscriptionTask'])->name('transcription-tasks.claim');
    Route::post('/transcription-tasks/{transcriptionTask}/submit', [TrainerController::class, 'submitTranscriptionTask'])->name('transcription-tasks.submit');
});

Route::get('/transcription-tasks/{transcriptionTask}/audio', [TrainerController::class, 'streamTranscriptionAudio'])->name('transcription-tasks.audio');
Route::get('/transcription-share/{token}', [TrainerController::class, 'openSharedTranscriptionTask'])->name('transcription-tasks.share');
Route::get('/transcription-audio/{transcriptionJob}/{token}', [AdminController::class, 'servePublicTranscriptionAudio'])->name('transcriptions.public-audio');

// Public Calling Team Leads & Calling Sheet (/lead — No Login Required)
Route::get('/lead', [LeadController::class, 'publicBoard'])->name('lead.index');
Route::get('/leads', [LeadController::class, 'publicBoard'])->name('leads.index');
Route::get('/lids', fn () => redirect()->route('lead.index'))->name('lids.index');
Route::post('/lead', [LeadController::class, 'storePublicLead'])->name('lead.store');
Route::post('/lead/bulk-import', [LeadController::class, 'bulkImport'])->name('lead.bulk-import');
Route::get('/lead/export', [LeadController::class, 'exportCallingSheet'])->name('lead.export');
Route::post('/lead/{lead}/track', [LeadController::class, 'trackCall'])->name('lead.track');
Route::post('/lids/{lead}/track', [LeadController::class, 'trackCall'])->name('lids.track');

// Payment Department — Collect Payment Details (Shareable Public Link)
Route::get('/collect-payment-details', [PaymentDetailController::class, 'publicForm'])->name('payment-details.form');
Route::get('/payment-details', [PaymentDetailController::class, 'publicForm'])->name('payment-details.alias');
Route::post('/collect-payment-details', [PaymentDetailController::class, 'store'])->name('payment-details.store');
Route::put('/payment-details/{paymentDetail}/status', [PaymentDetailController::class, 'updateStatus'])->name('payment-details.status');
Route::get('/payment-details/export', [PaymentDetailController::class, 'exportCsv'])->name('payment-details.export');

// Vendor Panel (/vendor/login & /vendor/panel)
Route::get('/vendor/login', [VendorController::class, 'showLogin'])->name('vendor.login');
Route::post('/vendor/login', [VendorController::class, 'login'])->name('vendor.login.post');
Route::match(['get', 'post'], '/vendor/logout', [VendorController::class, 'logout'])->name('vendor.logout');
Route::get('/vendor/panel', [VendorController::class, 'panel'])->name('vendor.panel');
Route::post('/vendor/profile', [VendorController::class, 'updateProfile'])->name('vendor.profile.update');
Route::post('/vendor/password', [VendorController::class, 'changePassword'])->name('vendor.password.update');
Route::post('/vendor/team-members', [VendorController::class, 'storeTeamMember'])->name('vendor.team.store');
Route::put('/vendor/team-members/{teamMember}', [VendorController::class, 'updateTeamMember'])->name('vendor.team.update');
Route::delete('/vendor/team-members/{teamMember}', [VendorController::class, 'deleteTeamMember'])->name('vendor.team.delete');
Route::post('/vendor/work-entries', [VendorController::class, 'storeWorkEntry'])->name('vendor.work.store');
Route::put('/vendor/work-entries/{workEntry}', [VendorController::class, 'updateWorkEntry'])->name('vendor.work.update');
Route::delete('/vendor/work-entries/{workEntry}', [VendorController::class, 'deleteWorkEntry'])->name('vendor.work.delete');

// HR Department Panel (/hr)
Route::prefix('hr')->name('hr.')->group(function () {
    Route::get('/', [HrController::class, 'index'])->name('index');
    Route::post('/login', [HrController::class, 'login'])->name('login');
    Route::match(['get', 'post'], '/logout', [HrController::class, 'logout'])->name('logout');
    Route::post('/hiring-mail', [HrController::class, 'sendHiringMail'])->name('hiring-mail');
    Route::post('/profile', [HrController::class, 'updateProfile'])->name('profile.update');
    Route::post('/password', [HrController::class, 'changePassword'])->name('password.update');
    Route::post('/users/{user}/verify', [HrController::class, 'toggleUserVerify'])->name('users.verify');
    Route::put('/payouts/{payout}', [HrController::class, 'updatePayout'])->name('payouts.update');
    Route::post('/notifications', [HrController::class, 'sendNotification'])->name('notifications.store');
    Route::post('/leads', [HrController::class, 'storeLead'])->name('leads.store');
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

    // Inquiries / Queries (Live Chatting View)
    Route::get('/queries/feed', [AdminController::class, 'queriesFeed'])->name('queries.feed');
    Route::put('/queries/{query}', [AdminController::class, 'answerQuery'])->name('queries.answer');
    Route::delete('/queries/{query}', [AdminController::class, 'deleteQuery'])->name('queries.delete');

    // Vendors
    Route::put('/vendors/{vendor}', [AdminController::class, 'updateVendor'])->name('vendors.update');
    Route::delete('/vendors/{vendor}', [AdminController::class, 'deleteVendor'])->name('vendors.delete');
    Route::put('/vendor-work/{workEntry}', [AdminController::class, 'updateVendorWork'])->name('vendor-work.update');

    // Subscribers, Excel Data Export & Google Sheets Sync
    Route::get('/subscribers/export', [AdminController::class, 'exportSubscribers'])->name('subscribers.export');
    Route::get('/export-data', [AdminController::class, 'exportData'])->name('export-data');
    Route::post('/sync-sheets', [AdminController::class, 'syncSheets'])->name('sheets.sync');
    Route::post('/restore-sheets', [AdminController::class, 'restoreSheets'])->name('sheets.restore');

    // Certifications
    Route::put('/certifications/{certification}/approve', [AdminController::class, 'approveCertification'])->name('certifications.approve');
    Route::put('/certifications/{certification}/reject', [AdminController::class, 'rejectCertification'])->name('certifications.reject');

    // Site Settings, Profile & Account
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    Route::post('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
    Route::post('/password', [AdminController::class, 'changePassword'])->name('password.update');
    Route::post('/mail-settings', [AdminController::class, 'updateMailSettings'])->name('mail-settings.update');

    // Leads Management
    Route::post('/leads', [AdminController::class, 'storeLead'])->name('leads.store');
    Route::put('/leads/{lead}', [AdminController::class, 'updateLead'])->name('leads.update');
    Route::delete('/leads/{lead}', [AdminController::class, 'deleteLead'])->name('leads.delete');

    // HR Credentials & Bulk Mail
    Route::post('/hr-credentials', [AdminController::class, 'updateHrCredentials'])->name('hr-credentials.update');
    Route::post('/bulk-mail', [AdminController::class, 'sendBulkMail'])->name('bulk-mail');

    // Transcription [Annote]
    Route::get('/transcriptions/feed', [AdminController::class, 'transcriptionsFeed'])->name('transcriptions.feed');
    Route::post('/transcriptions/upload', [AdminController::class, 'uploadTranscription'])->name('transcriptions.upload');
    Route::post('/transcriptions/settings', [AdminController::class, 'updateTranscriptionSettings'])->name('transcriptions.settings');
    Route::post('/transcriptions/send-client-mail', [AdminController::class, 'sendTranscriptionClientMail'])->name('transcriptions.send-client-mail');
    Route::post('/transcriptions/process-pending', [AdminController::class, 'processPendingTranscriptions'])->name('transcriptions.process-pending');
    Route::post('/transcriptions/{transcriptionJob}/reupload', [AdminController::class, 'reuploadTranscriptionAudio'])->name('transcriptions.reupload');
    Route::post('/transcriptions/{transcriptionJob}/retry', [AdminController::class, 'retryTranscription'])->name('transcriptions.retry');
    Route::get('/transcriptions/{transcriptionJob}/download', [AdminController::class, 'downloadTranscriptionJson'])->name('transcriptions.download');
    Route::post('/transcriptions/{transcriptionJob}/allot', [AdminController::class, 'allotTranscription'])->name('transcriptions.allot');
    Route::put('/transcription-tasks/{transcriptionTask}/review', [AdminController::class, 'reviewTranscriptionTask'])->name('transcription-tasks.review');
    Route::delete('/transcriptions/{transcriptionJob}', [AdminController::class, 'deleteTranscription'])->name('transcriptions.delete');
});
