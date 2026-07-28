<?php

use App\Http\Controllers\InstructorAuthController;
use App\Livewire\InstructorClassCheckIn;
use Illuminate\Support\Facades\Route;

Route::get('/', [InstructorAuthController::class, 'login'])
    ->name('login');

Route::get('/auth/google/redirect', [InstructorAuthController::class, 'redirect'])
    ->name('instructor.google.redirect');

Route::get('/auth/google/callback', [InstructorAuthController::class, 'callback'])
    ->name('instructor.google.callback');

Route::get('/class-check-in/{classSchedule}', InstructorClassCheckIn::class)
    ->middleware('auth:instructor')
    ->name('instructor.class-check-in');
