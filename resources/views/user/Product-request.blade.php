@extends('layouts.user')

@section('content')
    <div class="bg-gradient-to-br from-gray-50 to-blue-50 p-4 rounded-3xl" style="height: 100vm">
        <!-- Header with breadcrumb -->
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center text-sm text-gray-600 mb-6">
                <a href="#" class="hover:text-blue-600 transition-colors flex items-center">
                    <span class="material-icons text-lg mr-1">home</span>
                    Home
                </a>
                <span class="mx-2 text-gray-400">/</span>
                <span class="text-blue-600 font-medium">Product Request</span>
            </div>

            <!-- Main card -->
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden transition-all duration-300 hover:shadow-2xl">
                <div class="flex flex-col items-center justify-center py-24 px-6 text-center">
                    <div class="animate-pulse mb-6">
                        <svg class="w-20 h-20 text-blue-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-3">Coming Soon!</h2>
                    <p class="text-lg text-gray-600 max-w-md mb-8">We're preparing something amazing for you. Stay tuned for exciting updates.</p>
                    <div class="w-full max-w-xs h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full animate-progress"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .animate-progress {
            width: 100%;
            background-size: 200% 100%;
            animation: progress 3s linear infinite;
        }
        @keyframes progress {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
    </style>
@endsection
