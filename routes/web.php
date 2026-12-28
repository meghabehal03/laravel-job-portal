<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\RegistrationController;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');
   Route::get('/employer/register', [RegistrationController::class, 'employer'])
    ->name('employer.register');

Route::post('/employer/register', [RegistrationController::class, 'storeEmployer'])
    ->name('employer.register.store');

Route::get('/jobseeker/register', [RegistrationController::class, 'jobseeker'])
    ->name('jobseeker.register');

Route::post('/jobseeker/register', [RegistrationController::class, 'storeJobseeker'])
    ->name('jobseeker.register.store');