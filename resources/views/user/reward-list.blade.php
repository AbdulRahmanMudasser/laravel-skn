@extends('layouts.user')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 p-4 sm:p-6 lg:p-8 rounded-3xl">
        <!-- Header with breadcrumb - Responsive -->
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center text-xs sm:text-sm text-gray-600 mb-4 sm:mb-6">
                <a href="#" class="hover:text-blue-600 transition-colors flex items-center">
                    <span class="material-icons text-base sm:text-lg mr-1">home</span>
                    <span class="hidden xs:inline">Home</span>
                </a>
                <span class="mx-1 sm:mx-2 text-gray-400">/</span>
                <span class="text-blue-600 font-medium">Reward List</span>
            </div>

            <!-- Main card - Responsive -->
            <div class="bg-white rounded-xl sm:rounded-3xl shadow-md sm:shadow-xl overflow-hidden transition-all duration-300 hover:shadow-lg sm:hover:shadow-2xl">
                <!-- Card header with gradient -->
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-4 sm:px-6 py-4 sm:py-5 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-xl sm:text-2xl font-bold">Ranks & Rewards</h1>
                            <p class="text-blue-100 text-xs sm:text-sm mt-1">Track your progress and unlock amazing benefits</p>
                        </div>
                        <div class="hidden sm:block">
                            <span class="material-icons text-2xl sm:text-3xl opacity-30">military_tech</span>
                        </div>
                    </div>
                </div>

                <!-- Rewards table - Responsive -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-3 sm:px-6 py-2 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition-colors group">
                                    <div class="flex items-center">
                                        <span class="hidden sm:inline">Team</span> Req.
                                        <span class="material-icons text-xs sm:text-sm ml-1 opacity-0 group-hover:opacity-100 transition-opacity">unfold_more</span>
                                    </div>
                                </th>
                                <th scope="col" class="px-3 sm:px-6 py-2 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition-colors group">
                                    <div class="flex items-center">
                                        Rank
                                        <span class="material-icons text-xs sm:text-sm ml-1 opacity-0 group-hover:opacity-100 transition-opacity">unfold_more</span>
                                    </div>
                                </th>
                                <th scope="col" class="px-3 sm:px-6 py-2 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition-colors group">
                                    <div class="flex items-center">
                                        Reward
                                        <span class="material-icons text-xs sm:text-sm ml-1 opacity-0 group-hover:opacity-100 transition-opacity">unfold_more</span>
                                    </div>
                                </th>
                                <th scope="col" class="px-3 sm:px-6 py-2 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition-colors group">
                                    <div class="flex items-center">
                                        Status
                                        <span class="material-icons text-xs sm:text-sm ml-1 opacity-0 group-hover:opacity-100 transition-opacity">unfold_more</span>
                                    </div>
                                </th>
                                <th scope="col" class="px-3 sm:px-6 py-2 sm:py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <!-- Row 1 - Responsive -->
                            <tr class="hover:bg-blue-50 transition-colors">
                                <td class="px-3 sm:px-6 py-3 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-8 w-8 sm:h-10 sm:w-10 bg-blue-100 rounded-full flex items-center justify-center mr-2 sm:mr-3">
                                            <span class="material-icons text-blue-600 text-sm sm:text-base">groups</span>
                                        </div>
                                        <div>
                                            <div class="text-xs sm:text-sm font-medium text-gray-900">30/30</div>
                                            <div class="text-xxs sm:text-xs text-gray-500">Members</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 sm:px-6 py-3 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span class="material-icons text-yellow-400 text-sm sm:text-base mr-0.5 sm:mr-1">star</span>
                                        <span class="text-xs sm:text-sm font-medium">1 Star</span>
                                    </div>
                                </td>
                                <td class="px-3 sm:px-6 py-3 whitespace-nowrap">
                                    <div class="text-xs sm:text-sm font-medium text-gray-900">E-Files</div>
                                </td>
                                <td class="px-3 sm:px-6 py-3 whitespace-nowrap">
                                   <span class="px-2 py-0.5 sm:px-2.5 sm:py-0.5 inline-flex text-xxs sm:text-xs leading-4 sm:leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                        Not Started
                                    </span>
                                </td>
                                <td class="px-3 sm:px-6 py-3 whitespace-nowrap text-right text-xs sm:text-sm font-medium">
                                    <button class="text-gray-400 cursor-not-allowed">Locked</button>
                                </td>
                            </tr>

                            <!-- Row 2 -->
                            <tr class="hover:bg-blue-50 transition-colors">
                                <td class="px-3 sm:px-6 py-3 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-8 w-8 sm:h-10 sm:w-10 bg-blue-100 rounded-full flex items-center justify-center mr-2 sm:mr-3">
                                            <span class="material-icons text-blue-600 text-sm sm:text-base">groups</span>
                                        </div>
                                        <div>
                                            <div class="text-xs sm:text-sm font-medium text-gray-900">100/100</div>
                                            <div class="text-xxs sm:text-xs text-gray-500">Members</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 sm:px-6 py-3 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span class="material-icons text-yellow-400 text-sm sm:text-base mr-0.5 sm:mr-1">star</span>
                                        <span class="material-icons text-yellow-400 text-sm sm:text-base mr-0.5 sm:mr-1">star</span>
                                        <span class="text-xs sm:text-sm font-medium">2 Star</span>
                                    </div>
                                </td>
                                <td class="px-3 sm:px-6 py-3 whitespace-nowrap">
                                    <div class="text-xs sm:text-sm font-medium text-gray-900">2K Points</div>
                                </td>
                                <td class="px-3 sm:px-6 py-3 whitespace-nowrap">
                                    <span class="px-2 py-0.5 sm:px-2.5 sm:py-0.5 inline-flex text-xxs sm:text-xs leading-4 sm:leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                        Not Started
                                    </span>
                                </td>
                                <td class="px-3 sm:px-6 py-3 whitespace-nowrap text-right text-xs sm:text-sm font-medium">
                                    <button class="text-gray-400 cursor-not-allowed">Locked</button>
                                </td>
                            </tr>

                            <!-- Additional rows (3-11) with similar responsive structure -->
                            <!-- Row 3 -->
                            <tr class="hover:bg-blue-50 transition-colors">
                                <td class="px-3 sm:px-6 py-3 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-8 w-8 sm:h-10 sm:w-10 bg-blue-100 rounded-full flex items-center justify-center mr-2 sm:mr-3">
                                            <span class="material-icons text-blue-600 text-sm sm:text-base">groups</span>
                                        </div>
                                        <div>
                                            <div class="text-xs sm:text-sm font-medium text-gray-900">200/200</div>
                                            <div class="text-xxs sm:text-xs text-gray-500">Members</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 sm:px-6 py-3 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span class="material-icons text-yellow-400 text-sm sm:text-base mr-0.5 sm:mr-1">star</span>
                                        <span class="material-icons text-yellow-400 text-sm sm:text-base mr-0.5 sm:mr-1">star</span>
                                        <span class="material-icons text-yellow-400 text-sm sm:text-base mr-0.5 sm:mr-1">star</span>
                                        <span class="text-xs sm:text-sm font-medium">3 Star</span>
                                    </div>
                                </td>
                                <td class="px-3 sm:px-6 py-3 whitespace-nowrap">
                                    <div class="text-xs sm:text-sm font-medium text-gray-900">5K Points</div>
                                </td>
                                <td class="px-3 sm:px-6 py-3 whitespace-nowrap">
                                    <span class="px-2 py-0.5 sm:px-2.5 sm:py-0.5 inline-flex text-xxs sm:text-xs leading-4 sm:leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                        Not Started
                                    </span>
                                </td>
                                <td class="px-3 sm:px-6 py-3 whitespace-nowrap text-right text-xs sm:text-sm font-medium">
                                    <button class="text-gray-400 cursor-not-allowed">Locked</button>
                                </td>
                            </tr>

                            <!-- Continue with rows 4-11 following the same responsive pattern -->
                            <!-- Each row should have the same mobile-optimized structure -->
                            <!-- ... -->

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Custom responsive styles */
        @media (max-width: 640px) {
            .text-xxs {
                font-size: 0.65rem;
                line-height: 0.9rem;
            }

            /* Compact table cells */
            table td, table th {
                padding: 0.5rem 0.25rem;
            }

            /* Hide less important content on smallest screens */
            .hidden-xxs {
                display: none;
            }
        }

        /* Smooth animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.4s ease-out forwards;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animate table rows with staggered delay
            const rows = document.querySelectorAll('tbody tr');

            rows.forEach((row, index) => {
                row.style.opacity = '0';
                row.style.transform = 'translateY(8px)';
                row.style.transition = `all 0.3s ease ${index * 0.05}s`;

                setTimeout(() => {
                    row.style.opacity = '1';
                    row.style.transform = 'translateY(0)';
                }, 100);
            });

            // Make table headers sticky on scroll for mobile
            if (window.innerWidth < 768) {
                const thead = document.querySelector('thead');
                const originalOffset = thead.getBoundingClientRect().top;

                window.addEventListener('scroll', function() {
                    if (window.scrollY > originalOffset) {
                        thead.style.position = 'sticky';
                        thead.style.top = '0';
                        thead.style.zIndex = '10';
                        thead.style.backgroundColor = '#f9fafb'; // bg-gray-50
                    } else {
                        thead.style.position = 'relative';
                    }
                });
            }
        });
    </script>
@endsection
