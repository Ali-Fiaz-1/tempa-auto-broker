<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DealerController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\MakeController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\VehicleImageController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('vehicles', VehicleController::class);
        Route::patch('vehicles/{vehicle}/status', [VehicleController::class, 'updateStatus'])->name('vehicles.status');
        Route::post('vehicles/{vehicle}/images', [VehicleImageController::class, 'store'])->name('vehicles.images.store');
        Route::delete('images/{image}', [VehicleImageController::class, 'destroy'])->name('images.destroy');
        Route::patch('images/{image}/primary', [VehicleImageController::class, 'makePrimary'])->name('images.primary');

        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('testimonials', TestimonialController::class)->except('show');

        Route::resource('makes', MakeController::class)->except('show');
        Route::put('makes/{make}/models', [MakeController::class, 'syncModels'])->name('makes.models');

        Route::get('dealers', [DealerController::class, 'index'])->name('dealers.index');
        Route::get('dealers/{dealer}', [DealerController::class, 'show'])->name('dealers.show');
        Route::patch('dealers/{dealer}/status', [DealerController::class, 'updateStatus'])->name('dealers.status');

        Route::get('inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::get('inquiries/{inquiry}', [InquiryController::class, 'show'])->name('inquiries.show');
        Route::patch('inquiries/{inquiry}', [InquiryController::class, 'update'])->name('inquiries.update');
        Route::post('inquiries/{inquiry}/reply', [InquiryController::class, 'reply'])->name('inquiries.reply');

        Route::get('contact-messages', [ContactMessageController::class, 'index'])->name('contact.index');
        Route::get('contact-messages/{message}', [ContactMessageController::class, 'show'])->name('contact.show');

        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::patch('settings', [SettingController::class, 'update'])->name('settings.update');
    });
