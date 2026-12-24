<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Warehouse;

class WarehouseController extends Controller
{
    /**
     * Display all warehouses.
     */
    public function index()
    {
        $warehouses = Warehouse::all();

        return view('warehouses.index', [
            'warehouses' => $warehouses
        ]);
    }

    /**
     * Show the form for creating a new warehouse.
     */
    public function create()
    {
        return view('warehouses.create');
    }

    /**
     * Store a newly created warehouse.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:warehouses,name',
            'location' => 'nullable|string',
            'contact_person' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:30',
            'remarks' => 'nullable|string',
        ]);

        Warehouse::create($validatedData);

        return redirect()->route('warehouses.index')
            ->with('success', 'Warehouse created successfully!');
    }

    /**
     * Display the specified warehouse.
     */
    public function show(Warehouse $warehouse)
    {
        return view('warehouses.show', [
            'warehouse' => $warehouse
        ]);
    }

    /**
     * Show the form for editing a warehouse.
     */
    public function edit(Warehouse $warehouse)
    {
        return view('warehouses.edit', [
            'warehouse' => $warehouse
        ]);
    }

    /**
     * Update the specified warehouse.
     */
    public function update(Request $request, Warehouse $warehouse)
    {
        $validatedData = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('warehouses', 'name')
                    ->ignore($warehouse->id),
            ],
            'location' => 'nullable|string',
            'contact_person' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:30',
            'remarks' => 'nullable|string',
        ]);

        $warehouse->update($validatedData);

        return redirect()->route('warehouses.index')
            ->with('success', 'Warehouse updated successfully!');
    }

    /**
     * Remove the specified warehouse.
     */
    public function destroy(Warehouse $warehouse)
    {
        // Prevent deletion if devices are currently assigned to this warehouse.
        if ($warehouse->devices()->exists()) {
            return redirect()->route('warehouses.index')
                ->with(
                    'error',
                    'This warehouse cannot be deleted because devices are currently assigned to it.'
                );
        }

        $warehouse->delete();

        return redirect()->route('warehouses.index')
            ->with('success', 'Warehouse deleted successfully!');
    }
}
