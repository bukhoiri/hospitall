<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Models\Doctor;

Route::get('/', [UserController::class, 'Index'])->name('index');
Route::get('/alldoctors', [UserController::class, 'allDoctors'])->name('alldoctors');
Route::post('/appointment', [UserController::class, 'MakeAnAppointment'])->name('appointment');


Route::get('/about', function () {
    $doctors = Doctor::all();
    return view('about', compact('doctors'));
})->name('about');


Route::get('/dashboard', [UserController::class, 'Dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/add_doctors', [AdminController::class, 'addDoctors'])
        ->middleware(['auth', 'verified'])->name('add_doctors');
    Route::post('/add_doctors', [AdminController::class, 'postAddDoctors'])
        ->middleware(['auth', 'verified'])->name('post_add_doctor');

    Route::get('/view_doctors', [AdminController::class, 'viewDoctors'])
        ->middleware(['auth', 'verified'])->name('view_doctors');
    Route::get('/delete_doctor/{id}', [AdminController::class, 'deleteDoctor'])
        ->middleware(['auth', 'verified'])->name('delete_doctor');

    Route::get('/update_doctor/{id}', [AdminController::class, 'updateDoctor'])
        ->middleware(['auth', 'verified'])->name('update_doctor');

    Route::post('/post_update_doctor/{id}', [AdminController::class, 'postUpdateDoctor'])
        ->middleware(['auth', 'verified'])->name('post_update_doctor');

    Route::get('/view_appointments', [AdminController::class, 'viewAppointments'])
        ->middleware(['auth', 'verified'])
        ->name('view_appointments');

    Route::post('/changestatus/{id}', [AdminController::class, 'changeStatus'])
        ->middleware(['auth', 'verified'])->name('changestatus');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
