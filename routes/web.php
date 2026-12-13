<?php

use App\Http\Controllers\JobListingController;
use App\Http\Controllers\WorkerSkillController;
use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::resource('jobs', JobListingController::class)->only(['create', 'store', 'edit', 'update']);
});
Route::resource('jobs', JobListingController::class)->only(['index', 'show']);
Route::patch('/jobs/{job}/status', [JobListingController::class, 'updateStatus'])->middleware('auth')->name('jobs.status');
Route::delete('/jobs/{job}/archive', [JobListingController::class, 'archive'])->middleware('auth')->name('jobs.archive');
Route::post('/jobs/{job}/apply', [\App\Http\Controllers\ApplicationController::class, 'store'])->middleware('auth')->name('jobs.apply');
Route::get('/applications', [\App\Http\Controllers\ApplicationController::class, 'index'])->middleware('auth')->name('applications.index');
Route::get('/worker/skills', [WorkerSkillController::class, 'index'])->name('worker.skills.index');
Route::post('/worker/skills', [WorkerSkillController::class, 'store'])->name('worker.skills.store');
Route::get('/worker/skills/{skill}/edit', [WorkerSkillController::class, 'edit'])->name('worker.skills.edit');
Route::patch('/worker/skills/{skill}', [WorkerSkillController::class, 'update'])->name('worker.skills.update');
Route::delete('/worker/skills/{skill}', [WorkerSkillController::class, 'destroy'])->name('worker.skills.destroy');
Route::get('/workers/skills', [WorkerSkillController::class, 'directory'])->name('workers.skills.index');
Route::get('/workers/{worker}', [WorkerSkillController::class, 'show'])->name('workers.show');

Route::patch('/applications/{application}/withdraw', [\App\Http\Controllers\ApplicationController::class, 'withdraw'])->middleware('auth')->name('applications.withdraw');

Route::get('/jobs/{job}/applicants', [\App\Http\Controllers\ApplicationController::class, 'applicants'])->middleware('auth')->name('jobs.applicants');
Route::get('/jobs/{job}/applicants/{application}/worker-profile', [\App\Http\Controllers\ApplicationController::class, 'workerProfile'])->name('jobs.applicants.worker-profile');

Route::patch('/applications/{application}/decision', [\App\Http\Controllers\ApplicationController::class, 'decide'])->middleware('auth')->name('applications.decide');

Route::middleware('guest')->group(function () {
    Route::get('/login', [\App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [\App\Http\Controllers\AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [\App\Http\Controllers\GoogleAuthController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [\App\Http\Controllers\GoogleAuthController::class, 'callback'])->name('auth.google.callback');
});

Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [\App\Http\Controllers\PasswordResetController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\PasswordResetController::class, 'sendCode'])->middleware('throttle:10,1')->name('password.email');
    Route::get('/reset-password', [\App\Http\Controllers\PasswordResetController::class, 'showReset'])->name('password.code');
    Route::post('/reset-password', [\App\Http\Controllers\PasswordResetController::class, 'reset'])->middleware('throttle:20,1')->name('password.update');
});
