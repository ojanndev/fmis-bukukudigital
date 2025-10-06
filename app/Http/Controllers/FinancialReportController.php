<?php

namespace App\Http\Controllers;

use App\Models\FinancialReport;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class FinancialReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $reports = $user->financialReports()->orderBy('created_at', 'desc')->paginate(10);
        
        return view('reports.index', compact('reports'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('reports.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:p&l,cash_flow,balance_sheet',
            'period_type' => 'required|in:daily,weekly,monthly,quarterly,yearly',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $user = Auth::user();
        
        // Calculate report data based on transactions
        $transactions = $user->transactions()
            ->whereBetween('transaction_date', [$request->start_date, $request->end_date])
            ->get();
        
        $totalIncome = $transactions->where('type', 'income')->sum('amount');
        $totalExpenses = $transactions->where('type', 'expense')->sum('amount');
        $netProfit = $totalIncome - $totalExpenses;
        
        // Prepare data for the report
        $reportData = [
            'transactions' => $transactions->toArray(),
            'summary' => [
                'total_income' => $totalIncome,
                'total_expenses' => $totalExpenses,
                'net_profit' => $netProfit,
            ]
        ];

        $report = new FinancialReport();
        $report->user_id = $user->id;
        $report->type = $request->type;
        $report->period_type = $request->period_type;
        $report->start_date = $request->start_date;
        $report->end_date = $request->end_date;
        $report->data = $reportData;
        $report->total_income = $totalIncome;
        $report->total_expenses = $totalExpenses;
        $report->net_profit = $netProfit;
        $report->save();

        return redirect()->route('reports.index')
            ->with('success', 'Laporan keuangan berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $user = Auth::user();
        $report = FinancialReport::findOrFail($id);
        
        // Ensure the user owns this report
        if ($report->user_id !== $user->id) {
            abort(403);
        }
        
        return view('reports.show', compact('report'));
    }

    /**
     * Generate a profit and loss report for the current period.
     */
    public function generatePnL()
    {
        $user = Auth::user();
        
        // Calculate P&L for the current month
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();
        
        $transactions = $user->transactions()
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->get();
        
        $totalIncome = $transactions->where('type', 'income')->sum('amount');
        $totalExpenses = $transactions->where('type', 'expense')->sum('amount');
        $netProfit = $totalIncome - $totalExpenses;
        
        $reportData = [
            'transactions' => $transactions->toArray(),
            'summary' => [
                'total_income' => $totalIncome,
                'total_expenses' => $totalExpenses,
                'net_profit' => $netProfit,
            ]
        ];

        $report = new FinancialReport();
        $report->user_id = $user->id;
        $report->type = 'p&l';
        $report->period_type = 'monthly';
        $report->start_date = $startDate;
        $report->end_date = $endDate;
        $report->data = $reportData;
        $report->total_income = $totalIncome;
        $report->total_expenses = $totalExpenses;
        $report->net_profit = $netProfit;
        $report->save();

        return redirect()->route('reports.show', $report->id)
            ->with('success', 'Laporan laba rugi berhasil dibuat!');
    }
    
    /**
     * Export the specified report as PDF.
     */
    public function exportPdf($id)
    {
        $user = Auth::user();
        $report = FinancialReport::findOrFail($id);
        
        // Ensure the user owns this report
        if ($report->user_id !== $user->id) {
            abort(403);
        }
        
        // Check if user has premium access for export feature
        if (!$user->hasPremiumAccess()) {
            return redirect()->route('premium.upgrade')
                ->with('error', 'Fitur ekspor PDF hanya tersedia untuk pengguna premium.');
        }
        
        // Generate PDF
        $pdf = Pdf::loadView('reports.pdf', compact('report', 'user'));
        
        // Create filename
        $filename = 'laporan_keuangan_' . $report->type . '_' . $report->start_date->format('Y-m-d') . '_' . $report->end_date->format('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }
}
