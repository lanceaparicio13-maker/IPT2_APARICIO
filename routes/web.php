<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\DailyCollectionReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('debtors', DebtorController::class)
    ->only(['index', 'show']);

Route::resource('loans', LoanController::class)
    ->only(['index', 'show']);

Route::get('/reports/daily-collection',
    [DailyCollectionReportController::class, 'index']
)->name('reports.daily-collection');
