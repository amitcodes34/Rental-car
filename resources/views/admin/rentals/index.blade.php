<x-admin-layout>
    <x-slot name="title">All Rentals</x-slot>

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">All Rental Requests</h2>
        <div class="text-sm text-gray-500">Total: {{ $rentals->total() }} rentals</div>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                    <tr>
                        <th class="px-6 py-3 text-left">#</th>
                        <th class="px-6 py-3 text-left">Customer</th>
                        <th class="px-6 py-3 text-left">Car</th>
                        <th class="px-6 py-3 text-left">Duration</th>
                        <th class="px-6 py-3 text-left">Total</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($rentals as $rental)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-800">{{ $rental->user->name }}</div>
                            <div class="text-xs text-gray-500">{{ $rental->user->email }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-800">{{ $rental->car->brand }} {{ $rental->car->name }}</div>
                            <div class="text-xs text-gray-500 font-mono">{{ $rental->car->plate_number }}</div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            <div>{{ $rental->start_date }}</div>
                            <div class="text-xs text-gray-400">→ {{ $rental->end_date }}</div>
                        </td>
                        <td class="px-6 py-4 font-semibold text-gray-800">${{ number_format($rental->total_price, 2) }}</td>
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
                        <td class="px-6 py-4">
                            @if($rental->status == 'PENDING')
                            <div class="flex items-center space-x-2">
                                <form action="{{ route('admin.rentals.status', $rental) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="APPROVED">
                                    <button type="submit" class="text-xs bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg transition">Approve</button>
                                </form>
                                <form action="{{ route('admin.rentals.status', $rental) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="REJECTED">
                                    <button type="submit" class="text-xs bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg transition">Reject</button>
                                </form>
                            </div>
                            @elseif($rental->status == 'APPROVED')
                            <form action="{{ route('admin.rentals.status', $rental) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="COMPLETED">
                                <button type="submit" class="text-xs bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg transition">Mark Complete</button>
                            </form>
                            @else
                            <span class="text-xs text-gray-400">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-6 py-10 text-center text-gray-400">No rental requests yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $rentals->links() }}
        </div>
    </div>
</x-admin-layout>
