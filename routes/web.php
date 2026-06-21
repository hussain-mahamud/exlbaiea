<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\EventController;
use App\Http\Controllers\Public\SeminarController;
use App\Http\Controllers\Public\NoticeController;
use App\Http\Controllers\Public\GalleryController;
use App\Http\Controllers\Public\RuleController;
use App\Http\Controllers\Public\ScheduleController;
use App\Http\Controllers\Member\DashboardController as MemberDashboard;
use App\Http\Controllers\Member\ProfileController as MemberProfile;
use App\Http\Controllers\Member\PaymentController as MemberPayment;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\MemberController as AdminMember;
use App\Http\Controllers\Admin\EventController as AdminEvent;
use App\Http\Controllers\Admin\SeminarController as AdminSeminar;
use App\Http\Controllers\Admin\NoticeController as AdminNotice;
use App\Http\Controllers\Admin\GalleryController as AdminGallery;
use App\Http\Controllers\Admin\RuleController as AdminRule;
use App\Http\Controllers\Admin\ScheduleController as AdminSchedule;
use App\Http\Controllers\Admin\BannerController as AdminBanner;
use App\Http\Controllers\Admin\MenuController as AdminMenu;
use App\Http\Controllers\Admin\PageController as AdminPage;
use App\Http\Controllers\Admin\MessageController as AdminMessage;
use App\Http\Controllers\Admin\FinanceController as AdminFinance;
use App\Http\Controllers\Admin\SettingsController as AdminSettings;

// =============================================
// PUBLIC ROUTES
// =============================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('public.about');
Route::get('/contact', [HomeController::class, 'contact'])->name('public.contact');
Route::post('/contact', [HomeController::class, 'storeContact'])->name('public.contact.store');

Route::get('/events', [EventController::class, 'index'])->name('public.events');
Route::get('/events/{event}', [EventController::class, 'show'])->name('public.events.show');

Route::get('/seminars', [SeminarController::class, 'index'])->name('public.seminars');
Route::get('/seminars/{seminar}', [SeminarController::class, 'show'])->name('public.seminars.show');

Route::get('/notices', [NoticeController::class, 'index'])->name('public.notices');
Route::get('/notices/{notice}', [NoticeController::class, 'show'])->name('public.notices.show');

Route::get('/gallery', [GalleryController::class, 'index'])->name('public.gallery');
Route::get('/gallery/{album}', [GalleryController::class, 'show'])->name('public.gallery.show');

Route::get('/rules', [RuleController::class, 'index'])->name('public.rules');
Route::get('/schedule', [ScheduleController::class, 'index'])->name('public.schedule');

// =============================================
// AUTH ROUTES
// =============================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// =============================================
// MEMBER ROUTES
// =============================================
Route::middleware(['auth', 'active'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [MemberDashboard::class, 'index'])->name('dashboard');

    Route::get('/profile', [MemberProfile::class, 'show'])->name('profile');
    Route::get('/profile/edit', [MemberProfile::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [MemberProfile::class, 'update'])->name('profile.update');
    Route::get('/profile/change-password', [MemberProfile::class, 'changePasswordForm'])->name('profile.password');
    Route::put('/profile/change-password', [MemberProfile::class, 'changePassword'])->name('profile.password.update');

    Route::get('/payments', [MemberPayment::class, 'index'])->name('payments');
    Route::get('/payments/create', [MemberPayment::class, 'create'])->name('payments.create');
    Route::post('/payments', [MemberPayment::class, 'store'])->name('payments.store');
});

// =============================================
// ADMIN ROUTES
// =============================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::get('/profile', [AdminDashboard::class, 'profile'])->name('profile');
    Route::put('/profile', [AdminDashboard::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AdminDashboard::class, 'updatePassword'])->name('profile.password.update');

    // Members
    Route::get('/members', [AdminMember::class, 'index'])->name('members.index');
    Route::get('/members/approvals', [AdminMember::class, 'approvals'])->name('members.approvals');
    Route::get('/members/approval-history', [AdminMember::class, 'approvalHistory'])->name('members.approval-history');
    Route::get('/members/{user}', [AdminMember::class, 'show'])->name('members.show');
    Route::put('/members/{user}/status', [AdminMember::class, 'updateStatus'])->name('members.status');
    Route::post('/members/{user}/approve', [AdminMember::class, 'approve'])->name('members.approve');
    Route::post('/members/{user}/reject', [AdminMember::class, 'reject'])->name('members.reject');
    Route::put('/members/{user}/role', [AdminMember::class, 'updateRole'])->name('members.role');

    // Content
    Route::resource('pages', AdminPage::class);
    Route::resource('menus', AdminMenu::class);
    Route::resource('banners', AdminBanner::class);
    Route::get('/messages', [AdminMessage::class, 'index'])->name('messages.index');
    Route::get('/messages/{message}', [AdminMessage::class, 'show'])->name('messages.show');
    Route::delete('/messages/{message}', [AdminMessage::class, 'destroy'])->name('messages.destroy');
    Route::resource('events', AdminEvent::class);
    Route::resource('seminars', AdminSeminar::class);
    Route::resource('notices', AdminNotice::class);
    Route::resource('gallery', AdminGallery::class);
    Route::post('/gallery/{album}/images', [AdminGallery::class, 'uploadImages'])->name('gallery.images.upload');
    Route::delete('/gallery/images/{image}', [AdminGallery::class, 'deleteImage'])->name('gallery.images.destroy');
    Route::resource('rules', AdminRule::class);
    Route::resource('schedules', AdminSchedule::class);

    // Finance
    Route::get('/finance/income', [AdminFinance::class, 'income'])->name('finance.income');
    Route::post('/finance/income', [AdminFinance::class, 'storeIncome'])->name('finance.income.store');
    Route::put('/finance/income/{record}', [AdminFinance::class, 'updateIncome'])->name('finance.income.update');
    Route::delete('/finance/income/{record}', [AdminFinance::class, 'destroyIncome'])->name('finance.income.destroy');
    Route::get('/finance/expense', [AdminFinance::class, 'expense'])->name('finance.expense');
    Route::post('/finance/expense', [AdminFinance::class, 'storeExpense'])->name('finance.expense.store');
    Route::put('/finance/expense/{record}', [AdminFinance::class, 'updateExpense'])->name('finance.expense.update');
    Route::delete('/finance/expense/{record}', [AdminFinance::class, 'destroyExpense'])->name('finance.expense.destroy');
    Route::get('/finance/reports', [AdminFinance::class, 'reports'])->name('finance.reports');
    Route::get('/finance/reports/pdf', [AdminFinance::class, 'reportPdf'])->name('finance.reports.pdf');

    // Settings
    Route::get('/settings/general', [AdminSettings::class, 'general'])->name('settings.general');
    Route::post('/settings/general', [AdminSettings::class, 'updateGeneral'])->name('settings.general.update');
    Route::get('/settings/approval', [AdminSettings::class, 'approval'])->name('settings.approval');
    Route::post('/settings/approval', [AdminSettings::class, 'updateApproval'])->name('settings.approval.update');
});
