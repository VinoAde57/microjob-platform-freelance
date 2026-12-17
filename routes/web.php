<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobListingController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\WorkerSkillController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrisPaymentController;

Route::pattern('job', '[0-9]+');

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('jobs', JobListingController::class)
    ->only(['index', 'show']);

Route::get('/workers/skills', [WorkerSkillController::class, 'directory'])
    ->name('workers.skills.index');

Route::get('/workers/{worker}', [WorkerSkillController::class, 'show'])
    ->name('workers.show');

/*
|--------------------------------------------------------------------------
| AUTENTIKASI GUEST
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])
        ->name('auth.google');

    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
        ->name('auth.google.callback');

    // Reset kata sandi dengan kode
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgot'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetController::class, 'sendCode'])
        ->middleware('throttle:10,1')
        ->name('password.email');

    Route::get('/reset-password', [PasswordResetController::class, 'showReset'])
        ->name('password.code');

    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->middleware('throttle:20,1')
        ->name('password.update');
});

/*
|--------------------------------------------------------------------------
| FITUR KHUSUS USER LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Profil pengguna
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])
        ->name('profile.avatar.destroy');

    // Manajemen lowongan
    Route::resource('jobs', JobListingController::class)
        ->only(['create', 'store', 'edit', 'update']);

    Route::patch('/jobs/{job}/status', [JobListingController::class, 'updateStatus'])
        ->name('jobs.status');

    Route::delete('/jobs/{job}/archive', [JobListingController::class, 'archive'])
        ->name('jobs.archive');

    // Lamaran pekerjaan
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])
        ->name('jobs.apply');

    Route::get('/applications', [ApplicationController::class, 'index'])
        ->name('applications.index');

    Route::patch('/applications/{application}/withdraw', [ApplicationController::class, 'withdraw'])
        ->name('applications.withdraw');

    Route::get('/jobs/{job}/applicants', [ApplicationController::class, 'applicants'])
        ->name('jobs.applicants');

    Route::get('/jobs/{job}/applicants/{application}/worker-profile', [ApplicationController::class, 'workerProfile'])
        ->name('jobs.applicants.worker-profile');

    Route::patch('/applications/{application}/decision', [ApplicationController::class, 'decide'])
        ->name('applications.decide');

    // Keahlian worker
    Route::get('/worker/skills', [WorkerSkillController::class, 'index'])
        ->name('worker.skills.index');

    Route::post('/worker/skills', [WorkerSkillController::class, 'store'])
        ->name('worker.skills.store');

    Route::get('/worker/skills/{skill}/edit', [WorkerSkillController::class, 'edit'])
        ->name('worker.skills.edit');

    Route::patch('/worker/skills/{skill}', [WorkerSkillController::class, 'update'])
        ->name('worker.skills.update');

    Route::delete('/worker/skills/{skill}', [WorkerSkillController::class, 'destroy'])
        ->name('worker.skills.destroy');

    // Kontrak dan pekerjaan aktif
    Route::get('/contracts', [ContractController::class, 'index'])
        ->name('contracts.index');

    Route::get('/contracts/{contract}', [ContractController::class, 'show'])
        ->name('contracts.show');

    Route::patch('/contracts/{contract}/complete', [ContractController::class, 'complete'])
        ->name('contracts.complete');

    Route::get('/active-jobs', [ContractController::class, 'index'])
        ->name('active-jobs');

    // Pengiriman dan review hasil pekerjaan
    Route::post('/contracts/{contract}/deliverables', [ContractController::class, 'submitDeliverable'])
        ->name('contracts.deliverables.store');

    Route::patch('/contracts/{contract}/review', [ContractController::class, 'reviewDeliverable'])
        ->name('contracts.deliverables.review');

    Route::put('/contracts/{contract}/deliverables/resubmit', [ContractController::class, 'resubmitDeliverable'])
        ->name('contracts.deliverables.resubmit');
    
    // Pembayaran QRIS
    Route::middleware('auth')->group(function () {
    Route::post('/contracts/{contract}/qris', [QrisPaymentController::class, 'create'])->name('contracts.qris.create');
    Route::get('/contracts/{contract}/qris', [QrisPaymentController::class, 'show'])->name('contracts.qris.show');
    Route::post('/contracts/{contract}/qris/check', [QrisPaymentController::class, 'checkStatus'])->name('contracts.qris.check');
    });

     Route::post('/payments/midtrans/webhook', [QrisPaymentController::class, 'handleWebhook'])->name('payments.midtrans.webhook');
});