<?php

use App\Http\Controllers\BudgetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoalContributionController;
use App\Http\Controllers\GoalController;
// use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::resource('transactions', TransactionController::class)->except('show');

    Route::resource('goals', GoalController::class);
    Route::post('goals/{goal}/contributions', [GoalContributionController::class, 'store'])->name('goals.contributions.store');
    Route::delete('goals/{goal}/contributions/{contribution}', [GoalContributionController::class, 'destroy'])->name('goals.contributions.destroy');

    Route::resource('budgets', BudgetController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::get('reports', ReportController::class)->name('reports');

});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
