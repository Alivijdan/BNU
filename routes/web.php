<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;

Route::view('/', 'auth.login')->name('login');
Route::view('/login', 'auth.login')->name('login');
Route::view('/logout', 'auth.login')->name('logout');
Route::post('/login', [LoginController::class,'index'])->name('login.dashboard');

// Admin Routes
Route::view('admin/dashboard','admin.dashboard')->name('admin.dashboard');
Route::view('admin/faculty','admin.faculty')->name('admin.faculty');
Route::view('admin/report','admin.report')->name('admin.report');
Route::view('admin/settings','admin.settings')->name('admin.settings');

// Manager Routes
Route::view('manager/dashboard','manager.dashboard')->name('manager.dashboard');
Route::view('manager/reports','manager.reports')->name('manager.reports');
Route::view('manager/profile','manager.profile')->name('manager.profile');
Route::view('manager/settings','manager.settings')->name('manager.settings');

// faculty Routes
Route::view('faculty/dashboard','faculty.dashboard')->name('faculty.dashboard');
Route::view('faculty/profile','faculty.profile')->name('faculty.profile');
Route::view('faculty/activities','faculty.activities')->name('faculty.activities');
Route::view('faculty/future_goals','faculty.future_goals')->name('faculty.future_goals');
Route::view('faculty/appraisal','faculty.appraisal')->name('faculty.appraisal');
Route::view('faculty/incentive_frameworks','faculty.incentive_frameworks')->name('faculty.incentive_frameworks');
Route::view('faculty/incentive_applications','faculty.incentive_applications')->name('faculty.incentive_applications');

// Department Routes
Route::view('department/dashboard','department.dashboard')->name('department.dashboard');
Route::view('department/report','department.report')->name('department.report');
Route::view('department/incentive','department.incentive')->name('department.incentive');
Route::view('department/profile','department.profile')->name('department.profile');
Route::view('department/future_goals','department.future_goals')->name('department.future_goals');
Route::view('department/appraisal','department.appraisal')->name('department.appraisal');
Route::view('department/incentive_frameworks','department.incentive_frameworks')->name('department.incentive_frameworks');
Route::view('department/incentive_applications','department.incentive_applications')->name('department.incentive_applications');

// Dean Routes
Route::view('dean/dashboard','dean.dashboard')->name('dean.dashboard');
Route::view('dean/report','dean.report')->name('dean.report');
Route::view('dean/incentive','dean.incentive')->name('dean.incentive');
Route::view('dean/profile','dean.profile')->name('dean.profile');
Route::view('dean/future_goals','dean.future_goals')->name('dean.future_goals');
Route::view('dean/appraisal','dean.appraisal')->name('dean.appraisal');
Route::view('dean/incentive_frameworks','dean.incentive_frameworks')->name('dean.incentive_frameworks');
Route::view('dean/incentive_applications','dean.incentive_applications')->name('dean.incentive_applications');

// Quality Routes
Route::view('quality/dashboard','quality.dashboard')->name('quality.dashboard');
Route::view('quality/review','quality.dashboard')->name('quality.review');
Route::view('quality/report','quality.report')->name('quality.report');
Route::view('quality/profile','quality.profile')->name('quality.profile');
Route::view('quality/settings','quality.settings')->name('quality.settings');

// Finance Routes
Route::view('finance/dashboard','finance.dashboard')->name('finance.dashboard');
Route::view('finance/payment','finance.dashboard')->name('finance.payment');
Route::view('finance/report','finance.dashboard')->name('finance.report');
Route::view('finance/profile','finance.profile')->name('finance.profile');
Route::view('finance/settings','finance.settings')->name('finance.settings');


