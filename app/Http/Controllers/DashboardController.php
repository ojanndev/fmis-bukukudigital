<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BusinessProfile;
use App\Models\Transaction;
use App\Models\Category;
use App\Models\FinancialReport;
use App\Models\Insight;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the 5-step workflow dashboard.
     */
    public function index()
    {
        $user = auth()->user();
        
        // Get or create business profile
        $businessProfile = $user->businessProfile;
        
        // Calculate progress through the 5 steps
        $stepProgress = $this->calculateStepProgress($user);
        
        // Get data for charts
        $chartData = $this->getChartData($user);
        
        return view('dashboard', compact('user', 'stepProgress', 'businessProfile', 'chartData'));
    }
    
    /**
     * Calculate progress through the 5 steps.
     */
    private function calculateStepProgress($user)
    {
        $progress = [
            'step1' => false, // Pisahkan Keuangan - Business profile setup
            'step2' => false, // Catat Semua Transaksi - At least 1 transaction
            'step3' => false, // Kelompokkan & Kategorikan - At least 1 category and categorized transactions
            'step4' => false, // Buat Laporan Keuangan - At least 1 financial report
            'step5' => false, // Analisis & Ambil Keputusan - At least 1 insight
        ];
        
        // Step 1: Business profile created and setup completed
        $businessProfile = $user->businessProfile;
        if ($businessProfile && $businessProfile->setup_completed_at) {
            $progress['step1'] = true;
        }
        
        // Step 2: At least 1 transaction has been recorded
        if ($user->transactions()->count() > 0) {
            $progress['step2'] = true;
        }
        
        // Step 3: At least 1 category exists and some transactions are categorized
        if ($user->categories()->count() > 0 && $user->transactions()->whereNotNull('category_id')->count() > 0) {
            $progress['step3'] = true;
        }
        
        // Step 4: At least 1 financial report has been generated
        if ($user->financialReports()->count() > 0) {
            $progress['step4'] = true;
        }
        
        // Step 5: At least 1 insight is available for the user
        if ($user->insights()->count() > 0) {
            $progress['step5'] = true;
        }
        
        return $progress;
    }
    
    /**
     * Get data for charts on dashboard
     */
    private function getChartData($user)
    {
        // Data for monthly transaction chart (last 6 months)
        $monthlyData = [];
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $months[] = $month->format('M Y');
            
            $monthlyTransactions = $user->transactions()
                ->whereYear('transaction_date', $month->year)
                ->whereMonth('transaction_date', $month->month)
                ->get();
                
            $income = $monthlyTransactions->where('type', 'income')->sum('amount');
            $expense = $monthlyTransactions->where('type', 'expense')->sum('amount');
            
            $monthlyData[] = [
                'month' => $month->format('M Y'),
                'income' => $income,
                'expense' => $expense,
                'net' => $income - $expense
            ];
        }
        
        // Data for category chart (top 5 categories by amount)
        $categoryData = $user->transactions()
            ->whereNotNull('category_id')
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->selectRaw('categories.name as category_name, sum(transactions.amount) as total_amount, transactions.type')
            ->groupBy('categories.name', 'transactions.type')
            ->orderByRaw('sum(transactions.amount) DESC')
            ->limit(5)
            ->get();
        
        // Prepare data for income vs expense chart
        $incomeVsExpenseData = [
            'income' => $user->transactions()->where('type', 'income')->sum('amount'),
            'expense' => $user->transactions()->where('type', 'expense')->sum('amount')
        ];
        
        return [
            'monthly' => $monthlyData,
            'category' => $categoryData,
            'incomeVsExpense' => $incomeVsExpenseData
        ];
    }
}
