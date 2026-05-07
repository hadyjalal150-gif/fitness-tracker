<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>FitTrack | Simple Fitness Tracking</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Inter', sans-serif; }
        </style>
    </head>
    <body class="antialiased bg-white text-gray-900">
        <div class="min-h-screen flex flex-col">
            <!-- Simple Navigation -->
            <nav class="flex items-center justify-between px-8 py-6 max-w-7xl mx-auto w-full">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="text-xl font-bold tracking-tight">FitTrack</span>
                </div>
                
                <div class="flex items-center gap-6 text-sm font-medium">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-blue-600 hover:text-blue-700">Go to Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 transition">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-full transition shadow-md">Get Started</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </nav>

            <!-- Centered Hero Section -->
            <main class="flex-grow flex items-center justify-center px-6">
                <div class="max-w-3xl text-center space-y-10">
                    <div class="space-y-4">
                        <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight text-gray-900">
                            Fitness tracking <br> 
                            <span class="text-blue-600">made beautiful.</span>
                        </h1>
                        <p class="text-xl text-gray-500 max-w-xl mx-auto leading-relaxed">
                            Log your workouts, monitor your progress, and stay healthy with the most simple and intuitive fitness tracker ever built.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="{{ route('register') }}" class="px-8 py-4 bg-gray-900 hover:bg-black text-white rounded-2xl font-semibold text-lg transition shadow-xl">
                            Start Tracking Now
                        </a>
                        <a href="{{ route('login') }}" class="px-8 py-4 bg-gray-100 hover:bg-gray-200 text-gray-900 rounded-2xl font-semibold text-lg transition">
                            Sign In
                        </a>
                    </div>

                    <!-- Subtle Preview -->
                    <div class="pt-12 relative">
                        <div class="absolute inset-0 bg-blue-100/50 rounded-[2rem] blur-3xl -z-10 transform scale-90"></div>
                        <img src="/fitness_dashboard_mockup_1778161248174.png" alt="App Preview" class="rounded-3xl shadow-2xl border border-gray-100 max-w-2xl mx-auto">
                    </div>
                </div>
            </main>

            <!-- Minimal Footer -->
            <footer class="px-8 py-10 text-center text-gray-400 text-sm border-t border-gray-50 mt-12">
                <p>&copy; {{ date('Y') }} FitTrack. Simple. Beautiful. Effective.</p>
            </footer>
        </div>
    </body>
</html>
