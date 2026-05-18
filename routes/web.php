<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\EnquiryController as AdminEnquiryController;
use App\Http\Controllers\Admin\AiController;

Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/property/{property}', [FrontendController::class, 'show'])->name('property.show');
Route::post('/property/{property}/enquiry', [EnquiryController::class, 'store'])->name('enquiries.store');

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::middleware('auth:admin')->prefix('admin')->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('admin.dashboard');

    Route::resource('properties', PropertyController::class)->names('admin.properties');
    Route::get('/properties/create', [PropertyController::class, 'create'])->name('admin.properties.create');
    Route::post('/properties', [PropertyController::class, 'store'])->name('admin.properties.store');
    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('admin.properties.edit');
    Route::put('/properties/{property}', [PropertyController::class, 'update'])->name('admin.properties.update');
    Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])->name('properties.destroy');

    Route::get('/enquiries', [AdminEnquiryController::class, 'index'])->name('admin.enquiries.index');

    Route::get('/ai-generator', [AiController::class, 'index'])->name('admin.ai.index');
    Route::post('/ai-generator', [AiController::class, 'generate'])->name('admin.ai.generate');
});