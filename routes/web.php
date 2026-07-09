<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\CertificateController as AdminCertificateController;
use App\Http\Controllers\Admin\CertificateLayoutController;
use App\Http\Controllers\Admin\FacilitatorController;
use App\Http\Controllers\Admin\BloodDonationController;
use App\Http\Controllers\Member\DashboardController as MemberDashboard;
use App\Http\Controllers\Member\EventController as MemberEventController;
use App\Http\Controllers\Member\CertificateController;
use App\Http\Controllers\Member\BookletController;
use Illuminate\Support\Facades\Route;


// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/', fn() => redirect()->route('login'));
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

    // OAuth
    Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])->name('social.redirect');
    Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])->name('social.callback');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Complete profile (for OAuth users)
Route::middleware('auth')->group(function () {
    Route::get('/complete-profile', [\App\Http\Controllers\Auth\CompleteProfileController::class, 'show'])->name('profile.complete');
    Route::post('/complete-profile', [\App\Http\Controllers\Auth\CompleteProfileController::class, 'save'])->name('profile.complete.save');
});

// Serve storage files directly through Laravel (avoids Apache symlink 403)
Route::get('/files/{path}', function ($path) {
    $fullPath = storage_path('app/public/' . $path);
    abort_unless(file_exists($fullPath), 404);
    return response()->file($fullPath);
})->where('path', '.*')->name('storage.file')->middleware('auth');

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::resource('events', AdminEventController::class);
    Route::post('events/{event}/restore', [AdminEventController::class, 'restore'])
        ->name('events.restore');
    Route::post('events/{event}/upload-template', [AdminEventController::class, 'uploadTemplate'])
        ->name('events.upload-template');

    Route::get('events/{event}/attendance', [AttendanceController::class, 'index'])
        ->name('attendance.index');
    Route::post('events/{event}/attendance', [AttendanceController::class, 'markAttended'])
        ->name('attendance.mark');

    Route::get('certificates/{certificate}/download', [AdminCertificateController::class, 'download'])
        ->name('certificates.download');

    Route::get('events/{event}/layout', [CertificateLayoutController::class, 'edit'])
        ->name('certificate-layout.edit');
    Route::post('events/{event}/layout', [CertificateLayoutController::class, 'save'])
        ->name('certificate-layout.save');
    Route::post('events/{event}/layout/logo', [CertificateLayoutController::class, 'uploadLogo'])
        ->name('certificate-layout.upload-logo');
    Route::delete('events/{event}/layout/logo/{index}', [CertificateLayoutController::class, 'deleteLogo'])
        ->name('certificate-layout.delete-logo');
    Route::post('events/{event}/layout/logo-positions', [CertificateLayoutController::class, 'saveLogoPositions'])
        ->name('certificate-layout.save-logo-positions');
    Route::get('events/{event}/layout/preview', [CertificateLayoutController::class, 'preview'])
        ->name('certificate-layout.preview');

    Route::resource('facilitators', FacilitatorController::class)->only(['index','store','update','destroy']);
    Route::get('facilitators/{facilitator}/esign', [FacilitatorController::class, 'getEsign'])
        ->name('facilitators.esign');

    // Blood Donations
    Route::get('blood-donations', [BloodDonationController::class, 'index'])->name('blood-donations.index');
    Route::post('blood-donations', [BloodDonationController::class, 'store'])->name('blood-donations.store');
    Route::delete('blood-donations/{bloodDonation}', [BloodDonationController::class, 'destroy'])->name('blood-donations.destroy');
    Route::get('blood-donations/medical-records', [BloodDonationController::class, 'medicalRecords'])->name('blood-donations.medical-records');
    Route::post('blood-donations/medical-records/{medicalRecord}/verify', [BloodDonationController::class, 'verifyMedical'])->name('blood-donations.verify-medical');
});

// Member routes
Route::prefix('member')->name('member.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [MemberDashboard::class, 'index'])->name('dashboard');

    Route::get('/events', [MemberEventController::class, 'index'])->name('events.index');
    Route::get('/events/{event}', [MemberEventController::class, 'show'])->name('events.show');
    Route::post('/events/{event}/register', [MemberEventController::class, 'register'])->name('events.register');

    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/{certificate}/download', [CertificateController::class, 'download'])
        ->name('certificates.download');

    // Blood Donor Booklet
    Route::get('/booklet', [BookletController::class, 'index'])->name('booklet.index');
    Route::post('/booklet/upload-medical', [BookletController::class, 'uploadMedical'])->name('booklet.upload-medical');
    Route::get('/booklet/download', [BookletController::class, 'downloadPdf'])->name('booklet.download');
    Route::delete('/booklet/reset-medical', [BookletController::class, 'resetMedical'])->name('booklet.reset-medical');

    // Profile
    Route::get('/profile', [\App\Http\Controllers\Member\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\Member\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [\App\Http\Controllers\Member\ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::post('/notifications/read-all', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.read-all');
});
