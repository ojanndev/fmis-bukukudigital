<?php

namespace App\Http\Controllers;

use App\Models\Insight;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InsightController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $insights = $user->insights()->orderBy('created_at', 'desc')->paginate(10);
        
        // Count unread insights
        $unreadCount = $user->insights()->where('is_read', false)->count();
        
        return view('insights.index', compact('insights', 'unreadCount'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $user = Auth::user();
        $insight = Insight::findOrFail($id);
        
        // Ensure the user owns this insight
        if ($insight->user_id !== $user->id) {
            abort(403);
        }
        
        // Mark as read if not already
        if (!$insight->is_read) {
            $insight->is_read = true;
            $insight->read_at = now();
            $insight->save();
        }
        
        return view('insights.show', compact('insight'));
    }

    /**
     * Show the generate insights page.
     */
    public function showGenerateForm()
    {
        $user = Auth::user();
        $recentInsights = $user->insights()->orderBy('created_at', 'desc')->paginate(5);
        $unreadCount = $user->insights()->where('is_read', false)->count();
        
        return view('insights.generate', compact('recentInsights', 'unreadCount'));
    }

    /**
     * Generate insights based on user's financial data.
     */
    public function generateInsights()
    {
        $user = Auth::user();
        
        // Get recent transactions
        $recentTransactions = $user->transactions()
            ->where('transaction_date', '>=', now()->subDays(30))
            ->orderBy('transaction_date', 'desc')
            ->get();
            
        // Get recent categories
        $recentCategories = $user->categories()->get();
        
        // Generate insights based on data analysis
        
        // 1. Income vs Expense Ratio Insight
        $totalIncome = $recentTransactions->where('type', 'income')->sum('amount');
        $totalExpenses = $recentTransactions->where('type', 'expense')->sum('amount');
        
        if ($totalIncome > 0) {
            $incomeToExpenseRatio = $totalExpenses / $totalIncome;
            
            $insight = new Insight();
            $insight->user_id = $user->id;
            $insight->title = "Rasio Pemasukan dan Pengeluaran";
            $insight->type = "trend";
            $insight->content = "Pada 30 hari terakhir, rasio pengeluaran terhadap pemasukan Anda adalah " . 
                               number_format($incomeToExpenseRatio * 100, 2) . "% " .
                               ($incomeToExpenseRatio > 0.8 ? 
                                "Pengeluaran Anda cukup tinggi. Pertimbangkan untuk memangkas biaya yang tidak perlu." : 
                                "Rasio ini menunjukkan manajemen keuangan yang cukup baik.");
            $insight->data = [
                'total_income' => $totalIncome,
                'total_expenses' => $totalExpenses,
                'ratio' => $incomeToExpenseRatio
            ];
            $insight->save();
        }
        
        // 2. Top Expense Categories Insight
        $expenseTransactions = $recentTransactions->where('type', 'expense');
        $topExpenseCategories = $expenseTransactions
            ->groupBy('category_id')
            ->map(function ($transactions) {
                return [
                    'category_name' => $transactions->first()->category ? $transactions->first()->category->name : 'Belum dikategorikan',
                    'total_amount' => $transactions->sum('amount')
                ];
            })
            ->sortByDesc('total_amount')
            ->take(3);
            
        if ($topExpenseCategories->count() > 0) {
            $topCategoriesList = $topExpenseCategories
                ->map(function ($item) {
                    return $item['category_name'] . ' (Rp ' . number_format($item['total_amount'], 0, ',', '.') . ')';
                })
                ->join(', ');
                
            $insight = new Insight();
            $insight->user_id = $user->id;
            $insight->title = "Kategori Pengeluaran Terbesar";
            $insight->type = "trend";
            $insight->content = "3 kategori pengeluaran terbesar Anda dalam 30 hari terakhir adalah: " . $topCategoriesList . ". " .
                               "Pertimbangan untuk meninjau kembali anggaran pada kategori-kategori ini.";
            $insight->data = $topExpenseCategories->toArray();
            $insight->save();
        }
        
        // 3. Daily Income Trend Insight
        $dailyIncome = $recentTransactions
            ->where('type', 'income')
            ->groupBy(function ($transaction) {
                return $transaction->transaction_date->format('Y-m-d');
            })
            ->map(function ($transactions) {
                return [
                    'date' => $transactions->first()->transaction_date,
                    'total' => $transactions->sum('amount')
                ];
            })
            ->sortBy('date');
            
        if ($dailyIncome->count() > 0) {
            $firstDayTotal = $dailyIncome->first()['total'];
            $lastDayTotal = $dailyIncome->last()['total'];
            
            $insight = new Insight();
            $insight->user_id = $user->id;
            $insight->title = "Tren Pemasukan Harian";
            $insight->type = "trend";
            $insight->content = "Pemasukan harian Anda menunjukkan " . 
                               ($lastDayTotal > $firstDayTotal ? "peningkatan" : "penurunan") .
                               " dari Rp " . number_format($firstDayTotal, 0, ',', '.') . 
                               " menjadi Rp " . number_format($lastDayTotal, 0, ',', '.') . 
                               " dalam 30 hari terakhir.";
            $insight->data = [
                'first_day' => $firstDayTotal,
                'last_day' => $lastDayTotal,
                'trend' => $lastDayTotal > $firstDayTotal ? 'upward' : 'downward'
            ];
            $insight->save();
        }
        
        // 4. Day of Week with Highest Income Insight
        $dayOfWeekIncome = $recentTransactions
            ->where('type', 'income')
            ->groupBy(function ($transaction) {
                return $transaction->transaction_date->format('w'); // 0 = Sunday, 1 = Monday, etc.
            })
            ->map(function ($transactions) {
                $dayName = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][$transactions->first()->transaction_date->format('w')];
                return [
                    'day' => $dayName,
                    'total' => $transactions->sum('amount')
                ];
            })
            ->sortByDesc('total')
            ->first();
            
        if ($dayOfWeekIncome) {
            $insight = new Insight();
            $insight->user_id = $user->id;
            $insight->title = "Hari dengan Pemasukan Tertinggi";
            $insight->type = "trend";
            $insight->content = "Hari dengan pemasukan tertinggi dalam 30 hari terakhir adalah " . 
                               $dayOfWeekIncome['day'] . " dengan total pemasukan Rp " . 
                               number_format($dayOfWeekIncome['total'], 0, ',', '.') . ". " .
                               "Pertimbangkan untuk memaksimalkan penjualan pada hari tersebut.";
            $insight->data = $dayOfWeekIncome;
            $insight->save();
        }
        
        return redirect()->route('insights.generate.form')
            ->with('success', 'Wawasan keuangan baru telah dihasilkan!');
    }
}
