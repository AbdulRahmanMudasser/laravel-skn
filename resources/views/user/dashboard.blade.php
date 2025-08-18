@extends('layouts.user')

@section('content')
    <div class="sm:px-6 lg:px-8">
        <!-- Dashboard Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Welcome Back, <span
                    class="text-indigo-600">{{ Auth::user()->name }}</span>!</h1>
            <p class="mt-1 text-lg text-gray-600">Here's your financial overview</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Current Income Card -->
            <div
                class="bg-white overflow-hidden shadow-xl rounded-2xl transform transition-all hover:scale-[1.02] duration-300">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-blue-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Current Income</p>
                            <p class="text-2xl font-semibold text-gray-900">
                                {{ number_format(Auth::user()->current_income) }}</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-500 rounded-full" style="width: 0%"></div>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">No recent activity</p>
                    </div>
                </div>
            </div>

            <!-- Reward Income Card -->
            <div
                class="bg-white overflow-hidden shadow-xl rounded-2xl transform transition-all hover:scale-[1.02] duration-300">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-purple-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Reward Income</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ number_format(Auth::user()->reward_income) }}
                            </p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                            <div class="h-full bg-purple-500 rounded-full" style="width: 0%"></div>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">No rewards earned yet</p>
                    </div>
                </div>
            </div>

            <!-- Total Income Card -->
            <div
                class="bg-white overflow-hidden shadow-xl rounded-2xl transform transition-all hover:scale-[1.02] duration-300">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-green-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2zM10 8.5a.5.5 0 11-1 0 .5.5 0 011 0zm5 5a.5.5 0 11-1 0 .5.5 0 011 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Total Income</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ number_format(Auth::user()->total_income) }}
                            </p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                            <div class="h-full bg-green-500 rounded-full" style="width: 60%"></div>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Good progress</p>
                    </div>
                </div>
            </div>

            <!-- Available Pins Card -->
            <div
                class="bg-white overflow-hidden shadow-xl rounded-2xl transform transition-all hover:scale-[1.02] duration-300">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-amber-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-amber-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Available Pins</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $availablePins }}</p>
                        </div>

                    </div>
                    <div class="mt-4">
                        <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                            <div class="h-full bg-amber-500 rounded-full" style="width: 0%"></div>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">No pins available</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity Section -->
        <div class="mt-2">
            <div class="bg-white shadow-xl rounded-2xl overflow-hidden" style="height: 300px">
                <div class="px-6 py-5 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Recent Activity</h3>
                    <p class="mt-1 text-sm text-gray-500">Your latest transactions and actions</p>
                </div>
                <div class="px-6 py-12 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h4 class="mt-4 text-lg font-medium text-gray-900">No recent activity</h4>
                    <p class="mt-1 text-sm text-gray-500">Your activity will appear here</p>
                    <button
                        class="mt-6 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200 transform hover:-translate-y-0.5">
                        Start Earning
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .shadow-xl {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .hover\:scale-\[1\.02\]:hover {
            transform: scale(1.02);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add animation to cards when they come into view
            const cards = document.querySelectorAll('.grid > div, .bg-white.shadow-xl');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, {
                threshold: 0.1
            });

            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = `all 0.5s ease ${index * 0.1}s`;
                observer.observe(card);
            });
        });
    </script>
@endsection
