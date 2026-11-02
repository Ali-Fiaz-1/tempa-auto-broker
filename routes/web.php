<?php

use App\Http\Controllers\AjaxController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VehicleBrowseController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public marketplace
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/inventory', [VehicleBrowseController::class, 'index'])->name('inventory.index');
Route::get('/inventory/{vehicle:slug}', [VehicleBrowseController::class, 'show'])->name('inventory.show');
Route::get('/category/{category:slug}', [VehicleBrowseController::class, 'category'])->name('inventory.category');

Route::get('/services', [PageController::class, 'servicesIndex'])->name('services.index');
Route::get('/services/{service}', [PageController::class, 'service'])->name('services.show');
Route::get('/financing', [PageController::class, 'financing'])->name('financing');
Route::get('/how-it-works', [PageController::class, 'howItWorks'])->name('how-it-works');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// The custom vehicle query form (home + /financing) and its automated response.
Route::post('/query', [InquiryController::class, 'store'])->name('query.store');
Route::get('/query/{reference}/received', [InquiryController::class, 'thanks'])->name('query.thanks');

// Chatbot widget + dependent make/model dropdown.
Route::post('/assistant', [ChatbotController::class, 'reply'])->name('assistant.reply');
Route::get('/ajax/models', [AjaxController::class, 'models'])->name('ajax.models');

/*
|--------------------------------------------------------------------------
| Authenticated (shared) — profile
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        return redirect(match ($user->role) {
            'admin' => route('admin.dashboard'),
            'dealer' => route('dealer.dashboard'),
            default => route('home'),
        });
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/dealer.php';
require __DIR__.'/admin.php';
require __DIR__.'/auth.php';
