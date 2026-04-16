<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

// تسجيل الدخول للأدمن
Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.store');
    });

    Route::middleware('admin')->group(function () {
        // لوحة التحكم
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // طلبات الطلاب
        Route::get('/requests/students', [AdminController::class, 'studentRequests'])->name('requests.students');

        // طلبات الموظفين
        Route::get('/requests/employees', [AdminController::class, 'employeeRequests'])->name('requests.employees');

        // طلبات الدكاترة
        Route::get('/requests/doctors', [AdminController::class, 'doctorRequests'])->name('requests.doctors');

        // عرض تفاصيل طلب
        Route::get('/requests/{id}', [AdminController::class, 'showRequest'])->name('requests.show');

        // قبول طلب
        Route::post('/requests/{id}/accept', [AdminController::class, 'acceptRequest'])->name('requests.accept');

        // رفض طلب
        Route::post('/requests/{id}/reject', [AdminController::class, 'rejectRequest'])->name('requests.reject');

        // توزيع تلقائي
        Route::post('/requests/auto-assign', [AdminController::class, 'autoAssignAll'])->name('requests.auto_assign');

        // تسجيل الخروج
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});
