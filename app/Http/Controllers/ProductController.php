<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MeasurementUnit;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->value();
        // Inactive categories can still have existing products in the catalog.
        $categories = Category::orderBy('name')->get(['id', 'name']);
        $categoryId = $categories->find($request->integer('category_id'))?->id;

        $products = Product::query()
            ->with(['category', 'unit'])
            ->withExists(['branchStocks', 'transactionItems'])
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereLike('name', "%{$search}%")
                        ->orWhereLike('sku', "%{$search}%")
                        ->orWhereHas('category', fn ($category) => $category->whereLike('name', "%{$search}%"));
                });
            })
            ->orderBy('name')
            ->paginate(5)
            ->withQueryString();

        return view('products.index', compact('products', 'search', 'categories', 'categoryId'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        $units = MeasurementUnit::orderBy('name')->get();

        return view('products.create', compact('categories', 'units'));
    }

    public function store(Request $request)
    {
        $this->saveProduct($request, new Product);

        return redirect()->route('products.index')->with('success', 'Product added successfully.');
    }

    public function show(Request $request, Product $product)
    {
        $branchStocks = $product->branchStocks()
            ->visibleTo($request->user())
            ->with('branch')
            ->orderBy('branch_id')
            ->get();

        return view('products.show', compact('product', 'branchStocks'));
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->orWhere('id', $product->category_id)
            ->orderBy('name')->get();

        $units = MeasurementUnit::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories', 'units'));
    }

    public function update(Request $request, Product $product)
    {
        $this->saveProduct($request, $product);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    private function saveProduct(Request $request, Product $product): void
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:50', Rule::unique('products')->ignore($product)],
            'barcode' => ['required', 'digits_between:8,14', Rule::unique('products')->ignore($product)],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer'],
            'unit_id' => ['required', 'integer'],
            'selling_price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
        ]);

        DB::transaction(function () use ($product, $validated) {
            // Existing products may keep an inactive category, but cannot switch to one.
            $category = Category::lockForUpdate()->find($validated['category_id']);
            if (! $category || (! $category->is_active && $category->id !== $product->category_id)) {
                throw ValidationException::withMessages(['category_id' => 'Choose an active category.']);
            }

            if (! MeasurementUnit::lockForUpdate()->find($validated['unit_id'])) {
                throw ValidationException::withMessages(['unit_id' => 'Choose an available measurement unit.']);
            }

            $product->fill($validated)->save();
        });
    }

    public function destroy(Product $product)
    {
        // Check both links in the delete query because the foreign keys cascade.
        $deleted = Product::whereKey($product->id)
            ->doesntHave('branchStocks')
            ->doesntHave('transactionItems')
            ->delete();

        if (! $deleted) {
            return redirect()->route('products.index')->with('error',
                'Cannot delete a product linked to branch stock or transactions.');
        }

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
