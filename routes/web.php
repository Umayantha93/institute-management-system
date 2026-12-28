<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Institute\AttendanceController;
use App\Http\Controllers\Institute\ClassController;
use App\Http\Controllers\Institute\OverviewController;
use App\Http\Controllers\Institute\PaymentController;
use App\Http\Controllers\Institute\ReportController;
use App\Http\Controllers\Institute\ScheduleController;
use App\Http\Controllers\Institute\StudentController;
use App\Http\Controllers\Platform\BillingController;
use App\Http\Controllers\Teacher\ScheduleController as TeacherScheduleController;
use App\Http\Middleware\EnsureWorkspace;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::middleware(EnsureWorkspace::class.':institute')->group(function () {
        Route::get('overview', OverviewController::class)->name('overview');
        Route::get('students', [StudentController::class, 'index'])->name('students.index');
        Route::get('students/create', [StudentController::class, 'create'])->name('students.create');
        Route::post('students', [StudentController::class, 'store'])->name('students.store');
        Route::get('students/{student}', [StudentController::class, 'show'])->name('students.show');
        Route::get('classes', [ClassController::class, 'index'])->name('classes.index');
        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('attendance/scan', [AttendanceController::class, 'scan'])->name('attendance.scan');
        Route::post('attendance/close', [AttendanceController::class, 'close'])->name('attendance.close');
        Route::get('schedule', ScheduleController::class)->name('schedule');
        Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::get('payouts', [ReportController::class, 'payouts'])->name('payouts');
        Route::get('reports', [ReportController::class, 'earnings'])->name('reports');
        Route::get('team', [ReportController::class, 'team'])->name('team');
        Route::get('settings/institute', [ReportController::class, 'settings'])->name('institute.settings');
    });

    Route::middleware(EnsureWorkspace::class.':teacher')->group(function () {
        Route::get('teacher/schedule', [TeacherScheduleController::class, 'schedule'])->name('teacher.schedule');
        Route::get('teacher/classes', [TeacherScheduleController::class, 'classes'])->name('teacher.classes');
        Route::get('teacher/earnings', [TeacherScheduleController::class, 'earnings'])->name('teacher.earnings');
    });

    Route::middleware(EnsureWorkspace::class.':platform')->group(function () {
        Route::get('platform/institutes', [BillingController::class, 'institutes'])->name('platform.institutes');
        Route::get('platform/billing', [BillingController::class, 'index'])->name('platform.billing');
        Route::post('platform/billing/generate', [BillingController::class, 'generateInvoices'])->name('platform.billing.generate');
    });
});

require __DIR__.'/settings.php';
