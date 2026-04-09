<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🚗 Available Cars for Rent
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    {{ session('error') }}
                </div>
            @endif

            @if($cars->isEmpty())
                <div class="text-center py-20">
                    <div class="text-6xl mb-4">🚗</div>
                    <h3 class="text-xl font-bold text-gray-700 mb-2">No Cars Available</h3>
                    <p class="text-gray-500">Please check back soon.</p>
                </div>
            @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($cars as $car)
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition overflow-hidden group">
                    <!-- Car Image Placeholder -->
                    <div class="bg-gradient-to-br from-blue-100 to-blue-50 h-44 flex items-center justify-center">
                        <div class="text-center">
                            <div class="text-6xl mb-1">🚗</div>
                            <div class="text-xs text-blue-400 font-mono">{{ $car->plate_number }}</div>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">{{ $car->brand }} {{ $car->name }}</h3>
                                <p class="text-sm text-gray-500">{{ $car->year }} · {{ $car->color }}</p>
                            </div>
                            <span class="bg-green-100 text-green-700 text-xs font-semibold px-2 py-1 rounded-full">{{ $car->status }}</span>
                        </div>
                        @if($car->description)
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">{{ Str::limit($car->description, 90) }}</p>
                        @else
                        <p class="text-gray-400 text-sm mb-4 italic">No description available.</p>
                        @endif
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-2xl font-extrabold text-blue-700">${{ number_format($car->price_per_day, 0) }}</span>
                                <span class="text-gray-400 text-sm">/day</span>
                            </div>
                            @auth
                            <a href="{{ route('rentals.create', $car) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-5 rounded-lg transition text-sm">Rent Now</a>
                            @else
                            <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-5 rounded-lg transition text-sm">Login to Rent</a>
                            @endauth
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $cars->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
