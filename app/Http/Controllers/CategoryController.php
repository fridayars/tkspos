<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('categories.index', [
            'categories' => Category::withCount('products')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')],
        ], [
            'name.unique' => 'Kategori itu sudah ada.',
        ]);

        Category::create($data);

        return redirect()->route('categories.index')->with('status', 'Kategori ditambahkan.');
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        if ($category->products()->exists()) {
            return redirect()->route('categories.index')
                ->withErrors(['name' => 'Kategori masih punya produk, pindahkan dulu produknya.']);
        }

        $category->delete();

        return redirect()->route('categories.index')->with('status', 'Kategori dihapus.');
    }
}
