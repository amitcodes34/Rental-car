<x-admin-layout>
    <x-slot name="title">Manage Cars</x-slot>

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">All Cars</h2>
        <a href="{{ route('admin.cars.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-5 rounded-lg transition flex items-center space-x-2">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Add New Car</span>
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                    <tr>
                        <th class="px-6 py-3 text-left">#</th>
                        <th class="px-6 py-3 text-left">Car</th>
                        <th class="px-6 py-3 text-left">Plate Number</th>
                        <th class="px-6 py-3 text-left">Year</th>
                        <th class="px-6 py-3 text-left">Price/Day</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($cars as $car)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-800">{{ $car->brand }} {{ $car->name }}</div>
                            <div class="text-xs text-gray-500">{{ $car->color }}</div>
                        </td>
                        <td class="px-6 py-4 font-mono text-gray-700">{{ $car->plate_number }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $car->year }}</td>
                        <td class="px-6 py-4 font-semibold text-green-700">${{ number_format($car->price_per_day, 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $car->status == 'AVAILABLE' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $car->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('admin.cars.edit', $car) }}" class="text-blue-600 hover:text-blue-800 font-medium">Edit</a>
                                <form action="{{ route('admin.cars.destroy', $car) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this car?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-6 py-10 text-center text-gray-400">No cars found. <a href="{{ route('admin.cars.create') }}" class="text-blue-600 hover:underline">Add one!</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $cars->links() }}
        </div>
    </div>
</x-admin-layout>
