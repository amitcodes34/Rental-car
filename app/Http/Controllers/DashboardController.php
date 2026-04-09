<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_cars' => Car::count(),
            'total_rentals' => Rental::count(),
            'total_users' => User::count(),
            'pending_rentals' => Rental::where('status', 'PENDING')->count(),
        ];
        
        $recent_rentals = Rental::with(['user', 'car'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_rentals'));
    }

    public function rentals()
    {
        $rentals = Rental::with(['user', 'car'])->latest()->paginate(10);
        return view('admin.rentals.index', compact('rentals'));
    }

    public function updateStatus(Request $request, Rental $rental)
    {
        $request->validate([
            'status' => 'required|in:APPROVED,REJECTED,COMPLETED'
        ]);

        $rental->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Rental status updated successfully.');
    }
}
