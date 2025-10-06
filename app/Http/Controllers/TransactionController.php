<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $transactions = $user->transactions()->with('category')->latest()->paginate(10);
        $totalIncome = $user->transactions()->where('type', 'income')->sum('amount');
        $totalExpense = $user->transactions()->where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;
        
        return view('transactions.index', compact('transactions', 'totalIncome', 'totalExpense', 'balance'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        $categories = $user->categories()->orderBy('name')->get();
        
        return view('transactions.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'description' => 'required|string|max:500',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $user = Auth::user();
        
        $transaction = new Transaction();
        $transaction->user_id = $user->id;
        $transaction->type = $request->type;
        $transaction->amount = $request->amount;
        $transaction->transaction_date = $request->transaction_date;
        $transaction->description = $request->description;
        $transaction->category_id = $request->category_id;
        
        $transaction->save();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = Auth::user();
        $transaction = Transaction::findOrFail($id);
        
        // Ensure the user owns this transaction
        if ($transaction->user_id !== $user->id) {
            abort(403);
        }
        
        $categories = $user->categories()->orderBy('name')->get();
        
        return view('transactions.edit', compact('transaction', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'description' => 'required|string|max:500',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $user = Auth::user();
        $transaction = Transaction::findOrFail($id);
        
        // Ensure the user owns this transaction
        if ($transaction->user_id !== $user->id) {
            abort(403);
        }

        $transaction->type = $request->type;
        $transaction->amount = $request->amount;
        $transaction->transaction_date = $request->transaction_date;
        $transaction->description = $request->description;
        $transaction->category_id = $request->category_id;
        
        $transaction->save();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $transaction = Transaction::findOrFail($id);
        
        // Ensure the user owns this transaction
        if ($transaction->user_id !== $user->id) {
            abort(403);
        }
        
        // Delete file if exists
        if ($transaction->attachment_path) {
            Storage::disk('public')->delete($transaction->attachment_path);
        }
        
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }
    
    /**
     * Download the attachment file.
     */
    public function downloadAttachment($id)
    {
        $user = Auth::user();
        $transaction = Transaction::findOrFail($id);
        
        // Ensure the user owns this transaction
        if ($transaction->user_id !== $user->id) {
            abort(403);
        }
        
        if (!$transaction->attachment_path) {
            abort(404, 'File tidak ditemukan');
        }
        
        $path = storage_path('app/public/' . $transaction->attachment_path);
        
        if (!file_exists($path)) {
            abort(404, 'File tidak ditemukan');
        }
        
        return response()->download($path);
    }
}
