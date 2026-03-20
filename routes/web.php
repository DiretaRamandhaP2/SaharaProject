<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Dashbord\MainController;
use App\Http\Controllers\NutritionModule\NutritionModuleController;
use App\Http\Controllers\Public\ConsultationController;
use App\Http\Controllers\Sanitation\SanitationReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// Authentication Routes
Route::get('/login', [AuthController::class, 'ShowLogin'])->name('login');
Route::post('/login', [AuthController::class, 'Login'])->name('login.post');
Route::post('/register', [AuthController::class, 'Register'])->name('register.post');


Route::middleware('auth')->group(function () {
    Route::middleware(['auth','role:public'])->group(function () {
        // Public routes
        Route::prefix('public')->group(function () {
            Route::get('/dashboard', [MainController::class, 'publicDashboard'])->name('public.dashboard');

            Route::get('/consultation', [ConsultationController::class, 'consultation'])->name('public.consultation');

            Route::get('/nutrition', [NutritionModuleController::class, 'nutrition'])->name('public.nutrition');

            Route::get('/sanitation-report', [SanitationReportController::class, 'sanitationReport'])->name('public.sanitation.report');
        });
    });

    Route::middleware(['auth', 'role:admin_faskes,nakes'])->group(function () {
        Route::prefix('admin-faskes')->group(function () {
            Route::get('/dashboard', [MainController::class, 'adminFaskesDashboard'])
                ->name('admin-faskes.dashboard');
        });
    });




    Route::post('/logout', [AuthController::class, 'Logout'])->name('logout');
});
