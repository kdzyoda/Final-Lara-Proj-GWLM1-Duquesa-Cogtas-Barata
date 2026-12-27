<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierRequest;
use App\Models\Organization;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->value();
        $isAdmin = $request->user()->isAdmin();
        $query = $isAdmin
            ? Organization::suppliers()->withExists('suppliedTransactions')
            : Organization::activeSuppliers()->select('id', 'code', 'name');

        $suppliers = $query
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereLike('name', "%{$search}%")
                        ->orWhereLike('code', "%{$search}%");
                });
            })
            ->orderBy('name')->orderBy('code')
            ->paginate(10)->withQueryString();

        return view('suppliers.index', compact('suppliers', 'search', 'isAdmin'));
    }

    public function create()
    {
        return view('suppliers.form', ['supplier' => new Organization(['is_active' => true])]);
    }

    public function store(SupplierRequest $request)
    {
        Organization::create(['org_type' => 'supplier'] + $request->validated());

        return redirect()->route('suppliers.index')->with('success', 'Supplier added successfully.');
    }

    public function show(Organization $supplier)
    {
        $supplier->loadCount('suppliedTransactions');

        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Organization $supplier)
    {
        return view('suppliers.form', compact('supplier'));
    }

    public function update(SupplierRequest $request, Organization $supplier)
    {
        $supplier->update($request->validated());

        return redirect()->route('suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Organization $supplier)
    {
        // Keep supplier references intact even if a transaction was added after the page loaded.
        $deleted = Organization::suppliers()->whereKey($supplier->id)
            ->doesntHave('suppliedTransactions')->delete();

        if (! $deleted) {
            return redirect()->route('suppliers.index')
                ->with('error', 'This supplier has transaction history. Edit the supplier to mark it inactive.');
        }

        return redirect()->route('suppliers.index')->with('success', 'Supplier deleted successfully.');
    }
}
