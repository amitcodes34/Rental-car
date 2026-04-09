<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>RentCar - Premium Car Rental Service</title>
        <meta name="description" content="Rent premium cars at the best prices. Browse our fleet and book your perfect ride today.">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .hero-gradient { background: linear-gradient(135deg, #1e40af 0%, #1d4ed8 40%, #2563eb 100%); }
            .car-card:hover { transform: translateY(-4px); transition: transform 0.3s ease; }
            .feature-icon { background: linear-gradient(135deg, #dbeafe, #bfdbfe); }
        </style>
    </head>
    <body class="antialiased font-sans">

        <!-- Navbar -->
        <nav class="bg-white shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16">
                <a href="/" class="flex items-center space-x-2">
                    <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    <span class="font-extrabold text-xl text-blue-700">RentCar</span>
                </a>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('cars.index') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">Browse Cars</a>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-5 rounded-lg transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-5 rounded-lg transition">Get Started</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero-gradient text-white py-24 px-4">
            <div class="max-w-5xl mx-auto text-center">
                <div class="inline-block bg-blue-500 bg-opacity-30 text-blue-100 text-sm font-semibold px-4 py-1 rounded-full mb-6">🚗 Premium Car Rental Service</div>
                <h1 class="text-5xl md:text-6xl font-extrabold leading-tight mb-6">
                    Find Your Perfect<br>
                    <span class="text-yellow-300">Ride Today</span>
                </h1>
                <p class="text-xl text-blue-100 mb-10 max-w-2xl mx-auto">Browse our premium fleet of cars and book your perfect vehicle in just a few clicks. Flexible dates, affordable prices.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('cars.index') }}" class="bg-yellow-400 hover:bg-yellow-300 text-gray-900 font-bold py-4 px-8 rounded-xl text-lg transition shadow-lg">Browse All Cars →</a>
                    @guest
                    <a href="{{ route('register') }}" class="bg-white bg-opacity-10 hover:bg-opacity-20 text-white border border-white border-opacity-40 font-bold py-4 px-8 rounded-xl text-lg transition">Sign Up Free</a>
                    @endguest
                </div>
            </div>
        </section>

        <!-- Stats Bar -->
        <div class="bg-blue-900 text-white py-6">
            <div class="max-w-5xl mx-auto grid grid-cols-3 text-center gap-8 px-4">
                <div>
                    <div class="text-3xl font-extrabold text-yellow-400">500+</div>
                    <div class="text-blue-200 text-sm mt-1">Cars Available</div>
                </div>
                <div>
                    <div class="text-3xl font-extrabold text-yellow-400">10K+</div>
                    <div class="text-blue-200 text-sm mt-1">Happy Customers</div>
                </div>
                <div>
                    <div class="text-3xl font-extrabold text-yellow-400">50+</div>
                    <div class="text-blue-200 text-sm mt-1">Car Brands</div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <section class="py-20 bg-gray-50 px-4">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-14">
                    <h2 class="text-3xl font-extrabold text-gray-900 mb-3">Why Choose RentCar?</h2>
                    <p class="text-gray-500">We make car rental simple, affordable, and safe.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @php $features = [
                        ['title' => 'Wide Selection', 'desc' => 'Choose from hundreds of cars across all categories — sedans, SUVs, luxury, and more.', 'icon' => '🚙'],
                        ['title' => 'Easy Booking', 'desc' => 'Book your car in minutes. Our simple process gets you on the road fast.', 'icon' => '📱'],
                        ['title' => 'Flexible Dates', 'desc' => 'Rent for a day, a week, or a month. We adapt to your schedule.', 'icon' => '📅'],
                    ] @endphp
                    @foreach($features as $feature)
                    <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-md transition text-center car-card">
                        <div class="text-5xl mb-4">{{ $feature['icon'] }}</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $feature['title'] }}</h3>
                        <p class="text-gray-500 leading-relaxed">{{ $feature['desc'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section class="py-20 bg-white px-4">
            <div class="max-w-5xl mx-auto text-center">
                <h2 class="text-3xl font-extrabold text-gray-900 mb-3">How It Works</h2>
                <p class="text-gray-500 mb-14">Get your car in 3 simple steps</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @php $steps = [
                        ['num' => '01', 'title' => 'Browse Cars', 'desc' => 'Explore our fleet and filter by type, price, and availability.'],
                        ['num' => '02', 'title' => 'Pick Your Dates', 'desc' => 'Select your rental start and end dates and see the total cost instantly.'],
                        ['num' => '03', 'title' => 'Confirm & Drive', 'desc' => 'Submit your booking request and get approved by our team.'],
                    ] @endphp
                    @foreach($steps as $step)
                    <div class="relative">
                        <div class="bg-blue-600 text-white rounded-full w-14 h-14 flex items-center justify-center text-xl font-extrabold mx-auto mb-4 shadow-md">{{ $step['num'] }}</div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $step['title'] }}</h3>
                        <p class="text-gray-500">{{ $step['desc'] }}</p>
                    </div>
                    @endforeach
                </div>
                <a href="{{ route('cars.index') }}" class="mt-12 inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-10 rounded-xl transition shadow-md">Explore Cars Now</a>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 text-gray-400 py-10 px-4">
            <div class="max-w-5xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center space-x-2">
                    <svg class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    <span class="font-bold text-white">RentCar</span>
                </div>
                <p class="text-sm">© {{ date('Y') }} RentCar. All rights reserved.</p>
                <div class="flex space-x-6 text-sm">
                    <a href="{{ route('cars.index') }}" class="hover:text-white transition">Browse Cars</a>
                    <a href="{{ route('login') }}" class="hover:text-white transition">Login</a>
                    <a href="{{ route('register') }}" class="hover:text-white transition">Register</a>
                </div>
            </div>
        </footer>
    </body>
</html>
