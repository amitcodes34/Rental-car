<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of the resource for Admin.
     */
    public function index()
    {
        $cars = Car::latest()->paginate(10);
        return view('admin.cars.index', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cars.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'year' => 'required|integer',
            'plate_number' => 'required|string|unique:cars',
            'color' => 'required|string|max:50',
            'price_per_day' => 'required|numeric',
            'status' => 'required|in:AVAILABLE,NOT AVAILABLE',
            'description' => 'nullable|string',
        ]);

        Car::create($validated);

        return redirect()->route('admin.cars.index')->with('success', 'Car added successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Car $car)
    {
        return view('admin.cars.edit', compact('car'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'year' => 'required|integer',
            'plate_number' => 'required|string|unique:cars,plate_number,'.$car->id,
            'color' => 'required|string|max:50',
            'price_per_day' => 'required|numeric',
            'status' => 'required|in:AVAILABLE,NOT AVAILABLE',
            'description' => 'nullable|string',
        ]);

        $car->update($validated);

        return redirect()->route('admin.cars.index')->with('success', 'Car updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        $car->delete();
        return redirect()->route('admin.cars.index')->with('success', 'Car deleted successfully.');
    }

    public function publicIndex()
    {
        $cars = Car::where('status', 'AVAILABLE')->latest()->paginate(12);
        return view('cars.index', compact('cars'));
    }

    public function publicShow(Car $car)
    {
        return view('cars.show', compact('car'));
    }
}
