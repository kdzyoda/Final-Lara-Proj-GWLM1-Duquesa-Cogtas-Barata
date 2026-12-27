<?php

namespace App\Http\Controllers;

use App\Http\Requests\MeasurementUnitRequest;
use App\Models\MeasurementUnit;
use Illuminate\Http\Request;

class MeasurementUnitController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->value();
        $units = MeasurementUnit::withCount('products')
            ->when($search !== '', function ($query) use ($search) {
                $query->whereLike('name', "%{$search}%")->orWhereLike('abbreviation', "%{$search}%");
            })
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('measurement-units.index', compact('units', 'search'));
    }

    public function show(MeasurementUnit $unit)
    {
        $products = $unit->products()->orderBy('name')->orderBy('id')->paginate(10);

        return view('measurement-units.show', compact('unit', 'products'));
    }

    public function create()
    {
        return view('measurement-units.form', ['unit' => new MeasurementUnit]);
    }

    public function store(MeasurementUnitRequest $request)
    {
        MeasurementUnit::create($request->validated());

        return redirect()->route('measurement-units.index')->with('success', 'Measurement unit added successfully.');
    }

    public function edit(MeasurementUnit $unit)
    {
        $unit->loadCount('products');

        return view('measurement-units.form', compact('unit'));
    }

    public function update(MeasurementUnitRequest $request, MeasurementUnit $unit)
    {
        $unit->update($request->validated());

        return redirect()->route('measurement-units.index')->with('success', 'Measurement unit updated successfully.');
    }

    public function destroy(MeasurementUnit $unit)
    {
        $deleted = MeasurementUnit::whereKey($unit->id)->doesntHave('products')->delete();
        if (! $deleted) {
            return redirect()->route('measurement-units.index')
                ->with('error', 'This unit is still assigned to products and cannot be deleted.');
        }

        return redirect()->route('measurement-units.index')->with('success', 'Measurement unit deleted successfully.');
    }
}
