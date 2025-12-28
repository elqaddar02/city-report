<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ReportController;

Route::get('/', [ReportController::class, 'index'])->name('home');
Route::get('/report/create', [ReportController::class, 'create'])->name('reports.create');
Route::post('/report', [ReportController::class, 'store'])->name('reports.store');
Route::resource('reports', ReportController::class);


// Route::get('/', function () {
//     return view('welcome');
// });
