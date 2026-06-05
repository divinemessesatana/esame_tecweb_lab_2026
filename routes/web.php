<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\EmployeeProjectController;

/*Route::get('/', function () {
    return view('welcome');
});*/

Route::get('/', function () {
    return redirect('/home');
});

Auth::routes([
    'reset'    => false,
    'confirm'  => false,
    'verify'   => false
]);

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::resource('employees', EmployeeController::class)->except('show');

    Route::resource('departments', DepartmentController::class)->except('show');

    Route::resource('projects', ProjectController::class)->except('show');

    // MODIFICATO: Ripristinato except('show') così l'index esiste e la navbar non fallisce più
    Route::resource('employee-project', EmployeeProjectController::class)->except('show');
    
    Route::prefix('employees/{employee}')->group(function () {
        Route::get('projects/{project}/edit', [EmployeeProjectController::class, 'edit'])->name('employee-project.edit');
        Route::put('projects/{project}', [EmployeeProjectController::class, 'update'])->name('employee-project.update');
        Route::delete('projects/{project}', [EmployeeProjectController::class, 'destroy'])->name('employee-project.destroy');
    });
});