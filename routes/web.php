<?php

use App\Http\Controllers\DebtorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('debtors', DebtorController::class)->only(['index', 'show']);

Route::resource('loans', LoanController::class)->only(['index', 'show']);


