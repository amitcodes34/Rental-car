<x-admin-layout>
    <x-slot name="title">Admin Dashboard</x-slot>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl p-6 shadow-sm flex items-center space-x-4">
            <div class="bg-blue-100 p-3 rounded-full">
                <svg class="h-7 w-7 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </div>
            <div>
                <div class="text-2xl font-bold text-gray-800">{{ $stats['total_cars'] }}</div>
                <div class="text-sm text-gray-500">Total Cars</div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-sm flex items-center space-x-4">
            <div class="bg-green-100 p-3 rounded-full">
                <svg class="h-7 w-7 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div>
                <div class="text-2xl font-bold text-gray-800">{{ $stats['total_rentals'] }}</div>
                <div class="text-sm text-gray-500">Total Rentals</div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-sm flex items-center space-x-4">
            <div class="bg-purple-100 p-3 rounded-full">
                <svg class="h-7 w-7 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/></svg>
            </div>
            <div>
                <div class="text-2xl font-bold text-gray-800">{{ $stats['total_users'] }}</div>
                <div class="text-sm text-gray-500">Total Users</div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-sm flex items-center space-x-4">
            <div class="bg-yellow-100 p-3 rounded-full">
                <svg class="h-7 w-7 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="text-2xl font-bold text-gray-800">{{ $stats['pending_rentals'] }}</div>
                <div class="text-sm text-gray-500">Pending Approval</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <a href="{{ route('admin.cars.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white rounded-xl p-6 shadow-sm flex items-center space-x-4 transition group">
            <svg class="h-8 w-8 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <div>
                <div class="font-bold text-lg">Add New Car</div>
                <div class="text-blue-100 text-sm">Add a vehicle to the fleet</div>
            </div>
        </a>
        <a href="{{ route('admin.rentals.index') }}" class="bg-green-600 hover:bg-green-700 text-white rounded-xl p-6 shadow-sm flex items-center space-x-4 transition group">
            <svg class="h-8 w-8 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/></svg>
            <div>
                <div class="font-bold text-lg">Manage Rentals</div>
                <div class="text-green-100 text-sm">Approve or reject rental requests</div>
            </div>
        </a>
    </div>

    <!-- Recent Rentals Table -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h2 class="font-bold text-gray-800">Recent Rental Requests</h2>
            <a href="{{ route('admin.rentals.index') }}" class="text-blue-600 hover:underline text-sm">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                    <tr>
                        <th class="px-6 py-3 text-left">Customer</th>
                        <th class="px-6 py-3 text-left">Car</th>
                        <th class="px-6 py-3 text-left">Dates</th>
                        <th class="px-6 py-3 text-left">Total</th>
                        <th class="px-6 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recent_rentals as $rental)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $rental->user->name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $rental->car->brand }} {{ $rental->car->name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $rental->start_date }} → {{ $rental->end_date }}</td>
                        <td class="px-6 py-4 font-semibold">${{ number_format($rental->total_price, 2) }}</td>
                        <td class="px-6 py-4">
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
                    @empty
                    <tr><td colspan="5" class="px-6 py-10 text-center text-gray-400">No rentals yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
