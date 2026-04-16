<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ProfilebreezController;

use App\Http\Controllers\OtpController;

// مسارات OTP
Route::middleware('auth')->group(function () {
    Route::get('/verify-otp', [OtpController::class, 'showVerifyForm'])
        ->name('otp.verify');
    Route::post('/verify-otp', [OtpController::class, 'verify'])
        ->name('otp.verify');
    Route::post('/resend-otp', [OtpController::class, 'resend'])
        ->name('otp.resend');
});


Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfilebreezController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfilebreezController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfilebreezController::class, 'destroy'])->name('profile.destroy');

});


// المسارات المحمية (تحتاج تسجيل دخول)
Route::middleware(['auth', 'verified'])->group(function () {

    // استكمال البيانات الشخصية
    Route::get('/profile/complete', [ProfileController::class, 'showCompleteProfile'])
        ->name('profile.complete');
    Route::post('/profile/complete', [ProfileController::class, 'completeProfile'])
        ->name('profile.complete.store');

    // بيانات الطالب (للطلاب فقط)
    Route::get('/student/complete', [StudentController::class, 'showCompleteStudentInfo'])
        ->name('student.complete');
    Route::post('/student/complete', [StudentController::class, 'completeStudentInfo'])
        ->name('student.complete.store');

    // طلبات الحجز
    Route::get('/booking/create', [BookingController::class, 'create'])
        ->name('booking.create');
    Route::post('/booking/store', [BookingController::class, 'store'])
        ->name('booking.store');

    // رفع الوثائق
    Route::get('/documents/upload', [DocumentController::class, 'showUploadForm'])
        ->name('documents.upload');
    Route::post('/documents/upload', [DocumentController::class, 'uploadDocuments'])
        ->name('documents.upload.store');
    Route::delete('/documents/{id}', [DocumentController::class, 'deleteDocument'])
        ->name('documents.delete');

    // لوحة التحكم الرئيسية
    Route::get('/dashboard', [ProfileController::class, 'dashboard'])
        ->middleware(['check.profile.complete'])
        ->name('dashboard');
});

require __DIR__.'/auth.php';
