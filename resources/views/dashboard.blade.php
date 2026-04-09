<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Welcome Card -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-xl p-6 text-white shadow-lg">
                <h3 class="text-2xl font-bold mb-1">Welcome back, {{ Auth::user()->name }}! 👋</h3>
                <p class="text-blue-100">Ready to find your next ride? Browse our available cars below.</p>
                <a href="{{ route('cars.index') }}" class="mt-4 inline-block bg-white text-blue-700 font-bold py-2 px-6 rounded-lg hover:bg-blue-50 transition">Browse Cars →</a>
            </div>

            <!-- Recent Rentals -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-gray-800">My Recent Rentals</h3>
                        <a href="{{ route('rentals.index') }}" class="text-blue-600 hover:underline text-sm">View All →</a>
                    </div>
                    @php
                        $userRentals = auth()->user()->rentals()->with('car')->latest()->take(5)->get();
                    @endphp
                    @if($userRentals->isEmpty())
                        <div class="text-center py-10 text-gray-400">
                            <svg class="mx-auto h-12 w-12 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <p>No rentals yet. <a href="{{ route('cars.index') }}" class="text-blue-600 hover:underline">Rent your first car!</a></p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="text-left text-xs text-gray-500 uppercase border-b">
                                        <th class="pb-3">Car</th>
                                        <th class="pb-3">Start Date</th>
                                        <th class="pb-3">End Date</th>
                                        <th class="pb-3">Total</th>
                                        <th class="pb-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @foreach($userRentals as $rental)
                                    <tr class="py-3">
                                        <td class="py-3 font-medium">{{ $rental->car->brand }} {{ $rental->car->name }}</td>
                                        <td class="py-3 text-gray-600">{{ $rental->start_date }}</td>
                                        <td class="py-3 text-gray-600">{{ $rental->end_date }}</td>
                                        <td class="py-3 font-semibold">${{ number_format($rental->total_price, 2) }}</td>
                                        <td class="py-3">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                                @if($rental->status == 'PENDING') bg-yellow-100 text-yellow-700
                                                @elseif($rental->status == 'APPROVED') bg-blue-100 text-blue-700
                                                @elseif($rental->status == 'COMPLETED') bg-green-100 text-green-700
                                                @else bg-red-100 text-red-700
                                                @endif">
                                                {{ $rental->status }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
