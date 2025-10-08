<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ContactusController;

Route::get('/', function () {
    return view('index');
});

Route::get('/thank-you', function () {
    return view('thank-you');
});

// Authentication
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::get('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'create']);

// Pages
Route::get('/{name}', [PageController::class, 'index']);
Route::post('/subscribe', [NewsletterController::class, 'store'])->name('subscribe_store');
Route::post('/contact-submit', [ContactusController::class, 'store'])->name('contactus_store');

// Enquiry
Route::post('/enquiry', [App\Http\Controllers\EnquiryController::class, 'store'])->name('enquiry.submit');

Auth::routes();