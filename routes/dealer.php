<?php

use App\Http\Controllers\Dealer\DashboardController;
use App\Http\Controllers\Dealer\InquiryController;
use App\Http\Controllers\Dealer\ProfileController;
use App\Http\Controllers\Dealer\VehicleController;
use App\Http\Controllers\Dealer\VehicleImageController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:dealer'])
    ->prefix('dealer')
    ->name('dealer.')
    ->group(function () {
        Route::get('pending', [DashboardController::class, 'pending'])->name('pending');

        Route::middleware('dealer.approved')->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

            Route::resource('vehicles', VehicleController::class);
            Route::patch('vehicles/{vehicle}/status', [VehicleController::class, 'updateStatus'])->name('vehicles.status');

            Route::post('vehicles/{vehicle}/images', [VehicleImageController::class, 'store'])->name('vehicles.images.store');
            Route::delete('images/{image}', [VehicleImageController::class, 'destroy'])->name('images.destroy');
            Route::patch('images/{image}/primary', [VehicleImageController::class, 'makePrimary'])->name('images.primary');

            Route::get('inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
            Route::get('inquiries/{inquiry}', [InquiryController::class, 'show'])->name('inquiries.show');
            Route::patch('inquiries/{inquiry}', [InquiryController::class, 'update'])->name('inquiries.update');
            Route::post('inquiries/{inquiry}/reply', [InquiryController::class, 'reply'])->name('inquiries.reply');
            Route::post('inquiries/{inquiry}/finalize', [InquiryController::class, 'finalize'])->name('inquiries.finalize');

            Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
        });
    });
