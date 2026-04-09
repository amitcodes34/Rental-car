<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Rentals') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="w-full whitespace-no-wrap">
                        <thead>
                            <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                                <th class="px-4 py-3">Car</th>
                                <th class="px-4 py-3">Dates</th>
                                <th class="px-4 py-3">Total Price</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y">
                            @foreach ($rentals as $rental)
                                <tr class="text-gray-700">
                                    <td class="px-4 py-3 text-sm">
                                        {{ $rental->car->brand }} {{ $rental->car->name }}
                                        <div class="text-xs text-gray-500">{{ $rental->car->plate_number }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        {{ $rental->start_date }} to {{ $rental->end_date }}
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        ${{ $rental->total_price }}
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="px-2 py-1 font-semibold leading-tight rounded-full 
                                            @if($rental->status == 'PENDING') bg-yellow-100 text-yellow-700 
                                            @elseif($rental->status == 'APPROVED') bg-blue-100 text-blue-700
                                            @elseif($rental->status == 'COMPLETED') bg-green-100 text-green-700
                                            @else bg-red-100 text-red-700 @endif
                                        ">
                                            {{ $rental->status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            {{ $rentals->links() }}
        </div>
    </div>
</x-app-layout>
