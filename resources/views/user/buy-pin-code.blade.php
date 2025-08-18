@extends('layouts.user')

@section('content')
    <!-- Minimum Purchase Modal -->
    <div id="minimumPurchaseModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 opacity-0 pointer-events-none transition-opacity duration-300 rounded-2xl">
        <div class="bg-white rounded-xl shadow-2xl transform transition-all duration-300 scale-95 max-w-md w-full mx-4">
            <div class="p-6 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Minimum Purchase Requirement</h3>
                <div class="mt-2">
                    <p class="text-sm text-gray-500">
                        The minimum purchasing amount is <span class="font-bold text-blue-600">900 PKR</span>.
                    </p>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 rounded-b-xl flex justify-center">
                <button id="closeModalBtn" type="button" class="w-full max-w-xs rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-300">
                    I Understand
                </button>
            </div>
        </div>
    </div>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-150 py-8 px-4 sm:px-6 lg:px-8 rounded-3xl">
        <div class="max-w-6xl mx-auto">
            <!-- Breadcrumb Navigation -->
           <nav class="flex mb-4 sm:mb-6 overflow-x-auto pb-2" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3 whitespace-nowrap">
            <li class="inline-flex items-center">
                <a href="{{ route('user.dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-indigo-600">
                    <span class="material-icons text-lg mr-1 sm:mr-2">home</span>
                    <span class="hidden sm:inline">Home</span>
                </a>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <span class="material-icons text-gray-400 mx-1 sm:mx-2">chevron_right</span>
                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Buy Pin Code</span>
                </div>
            </li>
        </ol>
    </nav>

            <!-- Animated Header -->
            <div class="text-center mb-8 sm:mb-12 animate-fade-in-down">
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-gray-900 mb-3 tracking-tight">
                    Request Your <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">Account PIN</span>
                </h1>
                <p class="max-w-2xl mx-auto text-base sm:text-lg text-gray-600" dir="rtl">
                    اپنی پن خریدنے کی ادائیگی یہاں اس نمبر پر بھیجنی ہے۔ یاد رکھیں جعلی ٹرانزیکشن آئی ڈی یا جعلی پن ریکوسٹ لگانے سے آپکی سروس معطل ہو جائے گی۔
                </p>
            </div>

            <div class="flex flex-col lg:flex-row gap-6 items-stretch">
                <!-- Payment Info Card - Left Side -->
                <div class="w-full lg:w-1/2 animate-slide-in-left">
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-xl h-full">
                        <div class="p-6 sm:p-8 h-full">
                            <div class="flex items-center mb-6">
                                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 sm:h-8 sm:w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h2 class="ml-4 text-xl sm:text-2xl font-bold text-gray-800">Payment Information</h2>
                            </div>

                            <div class="space-y-4 sm:space-y-6">
                                <!-- Account Title -->
                                <div class="flex items-start p-3 sm:p-4 rounded-lg border border-gray-200 hover:bg-blue-50 transition-colors duration-300">
                                    <div class="flex items-center justify-center bg-blue-100 rounded-lg p-2 sm:p-3 mr-3 sm:mr-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs sm:text-sm font-medium text-gray-500">Account Title</p>
                                        <p class="text-lg sm:text-xl font-semibold text-gray-900">MK</p>
                                    </div>
                                </div>

                                <!-- Bank -->
                                <div class="flex items-start p-3 sm:p-4 rounded-lg border border-gray-200 hover:bg-blue-50 transition-colors duration-300">
                                    <div class="flex items-center justify-center bg-blue-100 rounded-lg p-2 sm:p-3 mr-3 sm:mr-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs sm:text-sm font-medium text-gray-500">Bank</p>
                                        <p class="text-lg sm:text-xl font-semibold text-gray-900">Easypaisa</p>
                                    </div>
                                </div>

                                <!-- Account Number -->
                                <div class="flex items-start p-3 sm:p-4 rounded-lg border border-gray-200 hover:bg-blue-50 transition-colors duration-300">
                                    <div class="flex items-center justify-center bg-blue-100 rounded-lg p-2 sm:p-3 mr-3 sm:mr-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs sm:text-sm font-medium text-gray-500">Account Number</p>
                                        <p class="text-lg sm:text-xl font-semibold text-gray-900 tracking-wider">1234567890</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Card - Right Side -->
                <div class="w-full lg:w-1/2 animate-slide-in-right">
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden h-full transition-all duration-300 hover:shadow-xl">
                        <div class="p-6 sm:p-8 h-full">
                            <div class="flex items-center mb-6">
                                <div class="p-3 rounded-full bg-indigo-100 text-indigo-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 sm:h-8 sm:w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                                <h2 class="ml-4 text-xl sm:text-2xl font-bold text-gray-800">PIN Request Form</h2>
                            </div>

                            @if (session('success'))
                                <div class="mb-6 p-3 sm:p-4 rounded-lg bg-green-50 border border-green-200 flex items-start">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-sm sm:text-base text-green-800">{{ session('success') }}</span>
                                </div>
                            @endif

                            <form action="{{ route('user.pin.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 sm:space-y-6">
                                @csrf

                                <!-- Account Number Field -->
                                <div class="group">
                                    <label class="block text-sm font-medium text-gray-700 mb-1 transition-all duration-300 group-hover:text-blue-600">
                                        Account number
                                    </label>
                                    <div class="relative rounded-md shadow-sm transition-all duration-300 group-hover:ring-1 group-hover:ring-blue-200">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-hover:text-blue-500 transition-colors duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                        <input class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-3 py-2 sm:py-3 text-sm border-gray-300 rounded-md transition-all duration-300" name="account-number" type="text" placeholder="Enter your account number" />
                                    </div>
                                </div>

                                <!-- TRX ID Field -->
                                <div class="group">
                                    <label class="block text-sm font-medium text-blue-600 mb-1 transition-all duration-300 group-hover:text-blue-700">
                                        Trx ID
                                    </label>
                                    <div class="relative rounded-md shadow-sm transition-all duration-300 group-hover:ring-1 group-hover:ring-blue-200">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500 transition-colors duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                                            </svg>
                                        </div>
                                        <input class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-3 py-2 sm:py-3 text-sm border-2 border-blue-500 rounded-md transition-all duration-300" name="trx-id" type="text" placeholder="Enter transaction ID" />
                                    </div>
                                </div>

                                <!-- Amount Field -->
                                <div class="group">
                                    <label class="block text-sm font-medium text-gray-700 mb-1 transition-all duration-300 group-hover:text-blue-600">
                                        Amount
                                    </label>
                                    <div class="relative rounded-md shadow-sm transition-all duration-300 group-hover:ring-1 group-hover:ring-blue-200">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 group-hover:text-blue-500 transition-colors duration-300">PKR</span>
                                        </div>
                                        <input class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-14 pr-3 py-2 sm:py-3 text-sm border-gray-300 rounded-md transition-all duration-300" name="amount" type="text" placeholder="900" />
                                    </div>
                                </div>

                                <!-- File Upload -->
                                <div class="group">
                                    <label class="block text-sm font-medium text-gray-700 mb-1 transition-all duration-300 group-hover:text-blue-600">
                                        Payment Screenshot
                                    </label>
                                    <div class="mt-1 flex justify-center items-center px-4 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md transition-all duration-300 group-hover:border-blue-500 group-hover:bg-blue-50">
                                        <div class="space-y-1 text-center">
                                            <svg class="mx-auto h-10 w-10 sm:h-12 sm:w-12 text-gray-400 group-hover:text-blue-500 transition-colors duration-300" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <div class="flex flex-col sm:flex-row text-sm text-gray-600 group-hover:text-blue-600 transition-colors duration-300">
                                                <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                                    <span>Upload a file</span>
                                                    <input id="file-upload" name="file-upload" type="file" class="sr-only" />
                                                </label>
                                                <p class="pl-1">or drag and drop</p>
                                            </div>
                                            <p class="text-xs text-gray-500 group-hover:text-blue-500 transition-colors duration-300">
                                                PNG, JPG, GIF up to 10MB
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" class="w-full flex justify-center items-center py-3 px-6 border border-transparent rounded-md shadow-sm text-base sm:text-lg font-bold text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-300 transform hover:scale-[1.02] active:scale-[0.98]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6 mr-2 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                    REQUEST PIN
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom CSS for animations -->
    <style>
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-fade-in-down {
            animation: fadeInDown 0.6s ease-out forwards;
        }

        .animate-slide-in-left {
            animation: slideInLeft 0.6s ease-out forwards;
            animation-delay: 0.2s;
            opacity: 0;
        }

        .animate-slide-in-right {
            animation: slideInRight 0.6s ease-out forwards;
            animation-delay: 0.4s;
            opacity: 0;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('minimumPurchaseModal');
            const closeBtn = document.getElementById('closeModalBtn');

            // Show modal with animation
            setTimeout(() => {
                modal.classList.remove('opacity-0', 'pointer-events-none');
                modal.querySelector('div').classList.remove('scale-95');
            }, 100);

            // Auto-hide after 8 seconds
            const autoHideTimer = setTimeout(() => {
                hideModal();
            }, 8000);

            // Manual close button
            closeBtn.addEventListener('click', hideModal);

            function hideModal() {
                modal.classList.add('opacity-0', 'pointer-events-none');
                modal.querySelector('div').classList.add('scale-95');
                clearTimeout(autoHideTimer);
            }

            // Add ripple effect to buttons
            document.querySelectorAll('button').forEach(button => {
                button.addEventListener('click', function(e) {
                    const rect = button.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;

                    const ripple = document.createElement('span');
                    ripple.className = 'absolute inset-0 bg-white opacity-30 rounded-full animate-ripple';
                    ripple.style.left = `${x}px`;
                    ripple.style.top = `${y}px`;

                    button.appendChild(ripple);

                    setTimeout(() => {
                        ripple.remove();
                    }, 1000);
                });
            });
        });
    </script>
@endsection
