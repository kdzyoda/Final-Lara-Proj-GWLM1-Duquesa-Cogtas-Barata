<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $isAdmin = $request->user()->isAdmin();
        $deleted = $isAdmin && $request->boolean('deleted');
        $search = $request->string('search')->trim()->value();
        $categories = Category::query()
            ->when($deleted, fn ($query) => $query->onlyTrashed())
            ->when(! $isAdmin, fn ($query) => $query->where('is_active', true))
            ->when($search !== '', fn ($query) => $query->whereLike('name', "%{$search}%"))
            ->withCount('products')->orderBy('name')->paginate(10)->withQueryString();

        return view('categories.index', compact('categories', 'isAdmin', 'deleted', 'search'));
    }

    public function show(Request $request, Category $category)
    {
        abort_unless($category->is_active || $request->user()->isAdmin(), 404);
        $products = $category->products()->orderBy('name')->orderBy('id')->paginate(10);

        return view('categories.show', compact('category', 'products'));
    }

    public function create()
    {
        return view('categories.form', ['category' => new Category(['is_active' => true])]);
    }

    public function store(CategoryRequest $request)
    {
        Category::create($request->validated());

        return redirect()->route('categories.index')->with('success', 'Category added successfully.');
    }

    public function edit(Category $category)
    {
        return view('categories.form', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        $deleted = Category::whereKey($category->id)->doesntHave('products')->delete();
        if (! $deleted) {
            return redirect()->route('categories.index')
                ->with('error', 'This category still has products. Mark it inactive or reassign the products first.');
        }

        return redirect()->route('categories.index')->with('success', 'Category moved to Deleted categories.');
    }

    public function restore(Category $category)
    {
        abort_unless($category->trashed(), 404);
        $category->restore();

        return redirect()->route('categories.index')->with('success', 'Category restored successfully.');
    }
}
