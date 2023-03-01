<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdditionalController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\PerformanceReportController;
use App\Http\Controllers\ResetPasswordController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['middleware' => ['web', 'guest']], function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.login');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::get('/forgot-password', [ResetPasswordController::class, 'index'])->name('password.request');
    Route::post('/forgot-password', [ResetPasswordController::class, 'send'])->name('password.email');
    Route::get('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'submit'])->name('password.update');
});

Route::group(['middleware' => ['web', 'auth']], function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('lang/{locale}', [LocalizationController::class, 'index']);

    Route::get('/profile/account', [ProfileController::class, 'account'])->name('profile.account');
    Route::get('/profile/security', [ProfileController::class, 'security'])->name('profile.security');
    Route::post('/profile/change-password', [ProfileController::class, 'change_password'])->name('profile.change-password');
    Route::post('/profile/change-avatar', [ProfileController::class, 'change_avatar'])->name('profile.change-avatar');
    Route::put('/profile/change-profile', [ProfileController::class, 'changeName']);

    Route::get('/contact-us', [ContactUsController::class, 'index'])->name('contact');
    Route::post('/contact-us', [ContactUsController::class, 'send'])->name('send.email');

    Route::get('/performance-reports/archive', [PerformanceReportController::class, 'archive'])->name('performance-reports.archive');
    Route::get('/performance-reports/{id}/pdf', [PerformanceReportController::class, 'pdf'])->name('performance-reports.pdf');
    Route::resource('performance-reports', PerformanceReportController::class);
    Route::delete('/activites/{id}/attachment', [ActivityController::class, 'destroy_attachment'])->name('activities.destroy_attachment');
    Route::resource('activities', ActivityController::class);
    Route::delete('additional-reports/{additional_report}', [AdditionalReportController::class, 'destroy'])->name('additional-reports.destroy');
    Route::delete('additionals/{additional}', [AdditionalController::class, 'destroy'])->name('additionals.destroy');
});
