<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Staff\DashboardController as StaffDashboard;
use App\Http\Controllers\Beneficiary\DashboardController as BeneficiaryDashboard;

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboard::class, 'index'])
        ->name('admin.dashboard');
});

Route::middleware(['auth', 'role:staff'])->group(function () {
    Route::get('/staff/dashboard', [StaffDashboard::class, 'index'])
        ->name('staff.dashboard');
});

Route::middleware(['auth', 'role:beneficiary'])->group(function () {
    Route::get('/beneficiary/dashboard', [BeneficiaryDashboard::class, 'index'])
        ->name('beneficiary.dashboard');
});


Route::middleware(['auth', 'role:beneficiary'])->group(function () {
    Route::get('/beneficiary/profile', [ProfileController::class, 'edit'])
        ->name('beneficiary.profile');

    Route::post('/beneficiary/profile', [ProfileController::class, 'update'])
        ->name('beneficiary.profile.update');
});


Route::middleware(['auth', 'role:beneficiary'])->group(function () {
    Route::get('/beneficiary/dashboard', function () {
        return view('beneficiary.dashboard');
    })->name('beneficiary.dashboard');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});


use App\Http\Controllers\Beneficiary\ApplicationController;

Route::middleware(['auth', 'role:beneficiary'])->group(function () {
    Route::get('/beneficiary/applications', [ApplicationController::class, 'index'])
        ->name('beneficiary.applications');

    Route::get('/beneficiary/apply', [ApplicationController::class, 'create'])
        ->name('beneficiary.application.create');

    Route::post('/beneficiary/apply', [ApplicationController::class, 'store'])
        ->name('beneficiary.application.store');
});

use App\Http\Controllers\Staff\ApplicationController as StaffApplication;

Route::middleware(['auth', 'role:staff'])->group(function () {
    Route::get('/staff/applications', [StaffApplication::class, 'index'])
        ->name('staff.applications');

    Route::get('/staff/applications/{id}', [StaffApplication::class, 'show'])
        ->name('staff.application.show');

    Route::post('/staff/applications/{id}', [StaffApplication::class, 'update'])
        ->name('staff.application.update');
});


use App\Http\Controllers\Admin\UserController as AdminUser;

Route::middleware(['auth','role:admin'])->prefix('admin')->group(function(){
    Route::get('/users', [AdminUser::class, 'index'])->name('admin.users.index');
    Route::get('/users/create', [AdminUser::class, 'create'])->name('admin.users.create');
    Route::post('/users', [AdminUser::class, 'store'])->name('admin.users.store');
    Route::get('/users/{id}/edit', [AdminUser::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{id}', [AdminUser::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{id}', [AdminUser::class, 'destroy'])->name('admin.users.destroy');
});



require __DIR__.'/auth.php';
