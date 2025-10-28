<?php

use Illuminate\Support\Facades\Route;
use Modules\Expense\app\Http\Controllers\ExpenseController;

Route::apiResource('expenses', ExpenseController::class)->names('expense');