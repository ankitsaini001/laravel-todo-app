<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'To-Do App') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="min-h-screen bg-gradient-to-br from-indigo-100 via-white to-cyan-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Navigation -->
                <nav class="flex items-center justify-between py-6">
                    <div class="flex items-center">
                        <svg class="h-10 w-10 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        <span class="ml-3 text-2xl font-bold text-gray-900">{{ config('app.name', 'To-Do App') }}</span>
                    </div>

                    @if (Route::has('login'))
                        <div class="flex items-center space-x-4">
                            @auth
                                <a href="{{ route('todos.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Go to My Todos
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600 font-medium transition-colors">
                                    Log in
                                </a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        Get Started
                                    </a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </nav>

                <!-- Hero Section -->
                <div class="py-20 lg:py-32">
                    <div class="text-center">
                        <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                            <span class="block">Organize your life with</span>
                            <span class="block text-indigo-600">{{ config('app.name', 'To-Do App') }}</span>
                        </h1>
                        <p class="mt-6 max-w-md mx-auto text-base text-gray-500 sm:text-lg md:mt-8 md:text-xl md:max-w-3xl">
                            A simple, powerful, and intuitive way to manage your tasks. Stay organized, set priorities, and never miss a deadline again.
                        </p>
                        <div class="mt-10 flex justify-center space-x-4">
                            @auth
                                <a href="{{ route('todos.index') }}" class="inline-flex items-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 md:py-4 md:text-lg md:px-10 transition-colors">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                    View My Todos
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="inline-flex items-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 md:py-4 md:text-lg md:px-10 transition-colors">
                                    Get Started Free
                                </a>
                                <a href="{{ route('login') }}" class="inline-flex items-center px-8 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 md:py-4 md:text-lg md:px-10 transition-colors">
                                    Log in
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- Features Section -->
                <div class="py-16">
                    <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                        <!-- Feature 1 -->
                        <div class="bg-white rounded-xl shadow-lg p-8 transform hover:scale-105 transition-transform">
                            <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-6">
                                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Easy to Use</h3>
                            <p class="text-gray-500">Create, edit, and manage your todos with just a few clicks. Simple and intuitive interface.</p>
                        </div>

                        <!-- Feature 2 -->
                        <div class="bg-white rounded-xl shadow-lg p-8 transform hover:scale-105 transition-transform">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-6">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Track Progress</h3>
                            <p class="text-gray-500">Mark tasks as complete and filter by status. See your productivity at a glance.</p>
                        </div>

                        <!-- Feature 3 -->
                        <div class="bg-white rounded-xl shadow-lg p-8 transform hover:scale-105 transition-transform">
                            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mb-6">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Set Priorities</h3>
                            <p class="text-gray-500">Organize tasks by priority and due dates. Focus on what matters most.</p>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <footer class="py-8 border-t border-gray-200">
                    <div class="text-center text-gray-500 text-sm">
                        <p>&copy; {{ date('Y') }} {{ config('app.name', 'To-Do App') }}. Built with Laravel.</p>
                    </div>
                </footer>
            </div>
        </div>
    </body>
</html>
