<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobListingController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\WorkerSkillController;
use App\Http\Controllers\ContractController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK (GUEST DAN USER LOGIN)
|--------------------------------------------------------------------------
*/

// Dashboard utama
Route::get('/', [HomeController::class, 'index'])->name('home');



// Direktori keahlian worker dapat dilihat publik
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

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    // Login Google
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])
        ->name('auth.google');

    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
        ->name('auth.google.callback');

    Route::get('/active-jobs', [ContractController::class, 'index'])->name('contracts.index');
    
    Route::get('/contracts/{contract}', [ContractController::class, 'show'])->name('contracts.show');

    Route::post('/contracts/{contract}/deliverables', [ContractController::class, 'submitDeliverable'])
        ->name('contracts.deliverables.store');

    Route::patch('/contracts/{contract}/review', [ContractController::class, 'reviewDeliverable'])
        ->name('contracts.deliverables.review');
});


/*
|--------------------------------------------------------------------------
| FITUR KHUSUS USER LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | MANAJEMEN LOWONGAN
    |--------------------------------------------------------------------------
    */

    Route::resource('jobs', JobListingController::class)
        ->only(['create', 'store', 'edit', 'update']);

    Route::patch('/jobs/{job}/status', [JobListingController::class, 'updateStatus'])
        ->name('jobs.status');

    Route::delete('/jobs/{job}/archive', [JobListingController::class, 'archive'])
        ->name('jobs.archive');


    /*
    |--------------------------------------------------------------------------
    | LAMARAN PEKERJAAN
    |--------------------------------------------------------------------------
    */

    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])
        ->name('jobs.apply');

    Route::get('/applications', [ApplicationController::class, 'index'])
        ->name('applications.index');

    Route::patch('/applications/{application}/withdraw', [ApplicationController::class, 'withdraw'])
        ->name('applications.withdraw');


    /*
    |--------------------------------------------------------------------------
    | DAFTAR PELAMAR DAN KEPUTUSAN OWNER
    |--------------------------------------------------------------------------
    */

    Route::get('/jobs/{job}/applicants', [ApplicationController::class, 'applicants'])
        ->name('jobs.applicants');

    Route::get('/jobs/{job}/applicants/{application}/worker-profile', [ApplicationController::class, 'workerProfile'])
        ->name('jobs.applicants.worker-profile');

    Route::patch('/applications/{application}/decision', [ApplicationController::class, 'decide'])
        ->name('applications.decide');


    /*
    |--------------------------------------------------------------------------
    | KEAHLIAN WORKER
    |--------------------------------------------------------------------------
    */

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


    /*
    |--------------------------------------------------------------------------
    | KONTRAK DAN PEKERJAAN AKTIF
    |--------------------------------------------------------------------------
    */

    Route::get('/contracts', [\App\Http\Controllers\ContractController::class, 'index'])
        ->name('contracts.index');

    Route::get('/applications/{application}/contract/create', [\App\Http\Controllers\ContractController::class, 'create'])
        ->name('contracts.create');

    Route::post('/applications/{application}/contract', [\App\Http\Controllers\ContractController::class, 'store'])
        ->name('contracts.store');

    Route::get('/contracts/{contract}', [\App\Http\Controllers\ContractController::class, 'show'])
        ->name('contracts.show');

    Route::patch('/contracts/{contract}/complete', [\App\Http\Controllers\ContractController::class, 'complete'])
        ->name('contracts.complete');

        // Daftar dan detail pekerjaan dapat dilihat tanpa login.
    Route::resource('jobs', JobListingController::class)
        ->only(['index', 'show']);

    Route::put('/contracts/{contract}/deliverables/resubmit', [ContractController::class, 'resubmitDeliverable'])
        ->name('contracts.deliverables.resubmit');
}); 