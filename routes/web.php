<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BusinessProfileController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FinancialReportController;
use App\Http\Controllers\InsightController;
use App\Http\Controllers\PremiumController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Business Profile routes for Step 1: Pisahkan Keuangan
    Route::get('/business-profile/create', [BusinessProfileController::class, 'create'])->name('business-profile.create');
    Route::post('/business-profile', [BusinessProfileController::class, 'store'])->name('business-profile.store');
    Route::get('/business-profile/{id}/edit', [BusinessProfileController::class, 'edit'])->name('business-profile.edit');
    Route::put('/business-profile/{id}', [BusinessProfileController::class, 'update'])->name('business-profile.update');
    
    // Transaction routes for Step 2: Catat Semua Transaksi
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/{id}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
    Route::put('/transactions/{id}', [TransactionController::class, 'update'])->name('transactions.update');
    Route::delete('/transactions/{id}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
    Route::get('/transactions/{id}/download-attachment', [TransactionController::class, 'downloadAttachment'])->name('transactions.download-attachment');
    
    // Category routes for Step 3: Kelompokkan & Kategorikan
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    
    // Financial Report routes for Step 4: Buat Laporan Keuangan
    Route::get('/reports', [FinancialReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/create', [FinancialReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [FinancialReportController::class, 'store'])->name('reports.store');
    Route::get('/reports/{id}', [FinancialReportController::class, 'show'])->name('reports.show');
    Route::get('/reports/pnl/generate', [FinancialReportController::class, 'generatePnL'])->name('reports.generate-pnl');
    Route::get('/reports/{id}/export-pdf', [FinancialReportController::class, 'exportPdf'])->name('reports.export-pdf');
    
    // Insight routes for Step 5: Analisis & Ambil Keputusan
    Route::get('/insights', [InsightController::class, 'index'])->name('insights.index');
    Route::get('/insights/{id}', [InsightController::class, 'show'])->name('insights.show');
    Route::get('/insights/generate', [InsightController::class, 'showGenerateForm'])->name('insights.generate.form');
    Route::post('/insights/generate', [InsightController::class, 'generateInsights'])->name('insights.generate.process');
    
    // Premium routes
    Route::get('/premium/upgrade', [PremiumController::class, 'upgrade'])->name('premium.upgrade');
    Route::post('/premium/upgrade', [PremiumController::class, 'processUpgrade'])->name('premium.process-upgrade');
    Route::get('/premium/features', [PremiumController::class, 'features'])->name('premium.features');
});

require __DIR__.'/auth.php';
