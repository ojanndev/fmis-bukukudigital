<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $categories = $user->categories()->orderBy('type')->orderBy('name')->paginate(10);
        
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
            'description' => 'nullable|string',
        ]);

        $user = Auth::user();
        
        $category = new Category();
        $category->user_id = $user->id;
        $category->name = $request->name;
        $category->type = $request->type;
        $category->description = $request->description;
        $category->save();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = Auth::user();
        $category = Category::findOrFail($id);
        
        // Ensure the user owns this category
        if ($category->user_id !== $user->id) {
            abort(403);
        }
        
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
            'description' => 'nullable|string',
        ]);

        $user = Auth::user();
        $category = Category::findOrFail($id);
        
        // Ensure the user owns this category
        if ($category->user_id !== $user->id) {
            abort(403);
        }

        $category->name = $request->name;
        $category->type = $request->type;
        $category->description = $request->description;
        $category->save();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $category = Category::findOrFail($id);
        
        // Ensure the user owns this category
        if ($category->user_id !== $user->id) {
            abort(403);
        }
        
        // Check if the category is being used by any transactions
        if($category->transactions()->count() > 0) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena sedang digunakan dalam transaksi.');
        }
        
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
