<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ArTransactionController;

Route::redirect('/', '/ar-transactions');
Route::resource('ar-transactions', ArTransactionController::class);
