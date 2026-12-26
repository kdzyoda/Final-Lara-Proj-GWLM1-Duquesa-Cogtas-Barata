<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->value();

        $products = Product::query()
            ->withExists(['branchStocks', 'transactionItems'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereLike('name', "%{$search}%")
                        ->orWhereLike('sku', "%{$search}%")
                        ->orWhereLike('category_name', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(5)
            ->withQueryString();

        return view('products.index', compact('products', 'search'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku'],
            'barcode' => ['required', 'digits_between:8,14', 'unique:products,barcode'],
            'name' => ['required', 'string', 'max:255'],
            'category_name' => ['required', 'string', 'max:100'],
            'selling_price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
        ]);

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Product added successfully.');
    }

    public function show(Request $request, Product $product)
    {
        $branchStocks = $product->branchStocks()
            ->when(! $request->user()->isAdmin(), fn ($query) => $query->where('branch_id', $request->user()->branch_id))
            ->with('branch')
            ->orderBy('branch_id')
            ->get();

        return view('products.show', compact('product', 'branchStocks'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku,'.$product->id],
            'barcode' => ['required', 'digits_between:8,14', 'unique:products,barcode,'.$product->id],
            'name' => ['required', 'string', 'max:255'],
            'category_name' => ['required', 'string', 'max:100'],
            'selling_price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
        ]);

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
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
