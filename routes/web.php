<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeAssessmentController;
use App\Http\Controllers\Admin\ManagerAssessmentController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\PublicAssessmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicAssessmentController::class, 'index'])->name('home');

Route::get('/assessment/karyawan', [PublicAssessmentController::class, 'employeeForm'])->name('assessment.employee');

Route::post('/assessment/karyawan', [PublicAssessmentController::class, 'storeEmployee'])->name('assessment.employee.store');

Route::get('/assessment/manajer', [PublicAssessmentController::class, 'managerForm'])->name('assessment.manager');

Route::post('/assessment/manajer', [PublicAssessmentController::class, 'storeManager'])->name('assessment.manager.store');

Route::get('/assessment/selesai', [PublicAssessmentController::class, 'success'])->name('assessment.success');

Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');

Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.process');

Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/employee-assessments', [EmployeeAssessmentController::class, 'index'])->name('employee.index');

        Route::get('/employee-assessments/{id}', [EmployeeAssessmentController::class, 'show'])->name('employee.show');

        Route::get('/employee-assessments/{id}/edit', [EmployeeAssessmentController::class, 'edit'])->name('employee.edit');

        Route::put('/employee-assessments/{id}', [EmployeeAssessmentController::class, 'update'])->name('employee.update');

        Route::delete('/employee-assessments/{id}', [EmployeeAssessmentController::class, 'destroy'])->name('employee.destroy');

        Route::get('/employee-assessments/{id}/download', [EmployeeAssessmentController::class, 'downloadById'])->name('employee.download');

        Route::get('/employee-assessments-download-all', [EmployeeAssessmentController::class, 'downloadAll'])->name('employee.downloadAll');

        Route::get('/manager-assessments', [ManagerAssessmentController::class, 'index'])->name('manager.index');

        Route::get('/manager-assessments/{id}', [ManagerAssessmentController::class, 'show'])->name('manager.show');

        Route::get('/manager-assessments/{id}/edit', [ManagerAssessmentController::class, 'edit'])->name('manager.edit');

        Route::put('/manager-assessments/{id}', [ManagerAssessmentController::class, 'update'])->name('manager.update');

        Route::delete('/manager-assessments/{id}', [ManagerAssessmentController::class, 'destroy'])->name('manager.destroy');

        Route::get('/manager-assessments/{id}/download', [ManagerAssessmentController::class, 'downloadById'])->name('manager.download');

        Route::get('/manager-assessments-download-all', [ManagerAssessmentController::class, 'downloadAll'])->name('manager.downloadAll');
    });
