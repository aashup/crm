<?php

use App\Http\Controllers\API\v1\AuthController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Maintenance helpers: unauthenticated and destructive (/migrate-fresh wipes the
// database), so they are only registered when APP_ENV=local. On a server, run
// `php artisan migrate` / `composer dump-autoload` from the shell instead.
if (app()->environment('local')) {
    Route::get('/migrate-fresh', function () {
        Artisan::call('migrate:fresh --seed');
        return 'Migration run successfully!';
    });

    Route::get('/migrate', function () {
        Artisan::call('migrate');
        return 'Migration run successfully!';
    });

    Route::get('/dump-autoload', function () {
        exec('composer dump-autoload');
        return 'Composer dump-autoload executed successfully!';
    });
}

Route::get('check-reset-password-link/{token}', [AuthController::class, 'checkResetPasswordLink']);
Route::get('email-verification/{id}', [AuthController::class, 'emailVerification']);