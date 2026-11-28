<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;


// Route::get('/', function () {
//    return view('welcome');
//});




Route::get('/students', [StudentController::class, 'index'])
    ->name('students.index');

Route::get('/students/create', [StudentController::class, 'create'])
    ->name('students.create');

Route::post('/students', [StudentController::class, 'store'])
    ->name('students.store');
    
    // edit students
Route::get('/students/{student}/edit', [StudentController::class, 'edit'])
    ->name('students.edit');

Route::put('/students/{student}', [StudentController::class, 'update'])
    ->name('students.update');

    // delete students
Route::delete('/students/{student}', [StudentController::class, 'destroy'])
    ->name('students.destroy');


    //dashbourd creation
    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');
