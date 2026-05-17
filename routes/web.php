<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterationController;
use App\Http\Controllers\RegisterationExportController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/registerations/export/excel', [RegisterationExportController::class, 'exportExcel'])
    ->name('registerations.export.excel');
Route::resource('registerations', RegisterationController::class);
