<?php

use App\Http\Controllers\ExpenseController;
use Illuminate\Support\Facades\Route;

Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');

Route::get('/expenses/import', [ExpenseController::class, 'importForm'])->name('expenses.importForm');
Route::post('/expenses/import', [ExpenseController::class, 'import'])->name('expenses.import');

Route::get('/expenses/export/csv', [ExpenseController::class, 'exportCsv'])->name('expenses.export.csv');
Route::get('/expenses/export/excel', [ExpenseController::class, 'exportExcel'])->name('expenses.export.excel');
Route::get('/expenses/export/pdf', [ExpenseController::class, 'exportPdf'])->name('expenses.export.pdf');

Route::get('/expenses/export-form', [ExpenseController::class, 'exportForm'])->name('expenses.exportForm');
Route::post('/expenses/export', [ExpenseController::class, 'export'])->name('expenses.export');