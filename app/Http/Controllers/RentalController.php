<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Car;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = auth()->user()->rentals()->with('car')->latest()->paginate(10);
        return view('rentals.index', compact('rentals'));
    }

    public function create(Car $car)
    {
        if ($car->status !== 'AVAILABLE') {
            return redirect()->route('cars.index')->with('error', 'This car is not available for rent.');
        }
        return view('rentals.create', compact('car'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $car = Car::findOrFail($request->car_id);

        if ($car->status !== 'AVAILABLE') {
            return redirect()->back()->with('error', 'Car is not available.');
        }

        // Calculate total days
        $start = \Carbon\Carbon::parse($request->start_date);
        $end = \Carbon\Carbon::parse($request->end_date);
        $days = $start->diffInDays($end) + 1; // inclusive

        $total_price = $days * $car->price_per_day;

        Rental::create([
            'user_id' => auth()->id(),
            'car_id' => $car->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_price' => $total_price,
            'status' => 'PENDING',
        ]);

        return redirect()->route('rentals.index')->with('success', 'Booking requested successfully. Please wait for admin approval.');
    }
}
