<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\BarberProfileController;
use App\Http\Controllers\BusinessHourController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('services', ServiceController::class)->except(['show']);
Route::resource('clients', ClientController::class);
Route::resource('appointments', AppointmentController::class)->except(['show']);

Route::get('business-hours', [BusinessHourController::class, 'index'])->name('business-hours.index');
Route::put('business-hours', [BusinessHourController::class, 'update'])->name('business-hours.update');
Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('barber', [BarberProfileController::class, 'show'])->name('barber.show');
Route::put('barber', [BarberProfileController::class, 'update'])->name('barber.update');

Route::post('appointments/{appointment}/confirm', [AppointmentController::class, 'confirm'])->name('appointments.confirm');
Route::post('appointments/{appointment}/complete', [AppointmentController::class, 'complete'])->name('appointments.complete');
Route::post('appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
Route::post('appointments/{appointment}/no-show', [AppointmentController::class, 'markNoShow'])->name('appointments.no-show');

teste