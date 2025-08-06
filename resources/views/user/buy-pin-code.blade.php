@extends('layouts.user')

@section('content')
    <div id="minimumPurchaseModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 opacity-0 pointer-events-none transition-opacity duration-300">
        <div class="bg-white rounded-xl shadow-2xl transform transition-all duration-500 scale-95 max-w-md w-full mx-4">
            <div class="p-6 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Minimum Purchase Requirement</h3>
                <div class="mt-2">
                    <p class="text-sm text-gray-500">
                        The minimum purchasing amount is <span class="font-bold text-red-600">950 PKR</span>.
                    </p>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 rounded-b-xl flex justify-center">
                <button id="closeModalBtn" type="button"
                    class="w-full max-w-xs rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-300">
                    I Understand
                </button>
            </div>
        </div>
    </div>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-12 px-4 sm:px-6 lg:px-8 rounded-2xl">
        <div class="max-w-6xl mx-auto">
            <!-- Animated Header -->
            <div class="text-center mb-12 animate-fade-in-down">
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4 tracking-tight">
                    Request Your <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-pink-600">Account PIN</span>
                </h1>
                <p class="max-w-2xl mx-auto text-lg md:text-xl text-gray-600" dir="rtl">
                    اپنی پن خریدنے کی ادائیگی یہاں اس نمبر پر بھیجنی ہے۔ یاد رکھیں جعلی ٹرانزیکشن آئی ڈی یا جعلی پن ریکوسٹ
                    لگانے سے آپکی سروس معطل ہو جائے گی۔
                </p>
            </div>

            <div class="flex flex-col lg:flex-row gap-8 items-stretch">
                <!-- Payment Info Card - Left Side -->
                <div class="w-full lg:w-1/2 animate-slide-in-left">
                    <div
                        class="bg-white rounded-2xl shadow-xl overflow-hidden transition-all duration-500 hover:shadow-2xl h-full">
                        <div class="p-8 h-full">
                            <div class="flex items-center mb-6">
                                <div class="p-3 rounded-full bg-pink-100 text-pink-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h2 class="ml-4 text-2xl font-bold text-gray-800">Payment Information</h2>
                            </div>

                            <div class="space-y-6">
                                <div
                                    class="flex items-start p-4 rounded-xl border border-gray-200 hover:bg-pink-50 transition-colors duration-300">
                                    <div class="flex items-center justify-center bg-pink-100 rounded-lg p-3 mr-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-pink-600" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Account Title</p>
                                        <p class="text-xl font-semibold text-gray-900">MK</p>
                                    </div>
                                </div>

                                <div
                                    class="flex items-start p-4 rounded-xl border border-gray-200 hover:bg-pink-50 transition-colors duration-300">
                                    <div class="flex items-center justify-center bg-pink-100 rounded-lg p-3 mr-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-pink-600" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Bank</p>
                                        <p class="text-xl font-semibold text-gray-900">Easypaisa</p>
                                    </div>
                                </div>

                                <div
                                    class="flex items-start p-4 rounded-xl border border-gray-200 hover:bg-pink-50 transition-colors duration-300">
                                    <div class="flex items-center justify-center bg-pink-100 rounded-lg p-3 mr-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-pink-600" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Account Number</p>
                                        <p class="text-xl font-semibold text-gray-900 tracking-wider">1234567890</p>
                                    </div>
                                </div>
                            </div>

                            <!-- 3D Card Visualization -->

                        </div>
                    </div>
                </div>

                <!-- Form Card - Right Side -->
                <div class="w-full lg:w-1/2 animate-slide-in-right">
                    <div
                        class="bg-white rounded-2xl shadow-xl overflow-hidden h-full transition-all duration-500 hover:shadow-2xl">
                        <div class="p-8 h-full">
                            <div class="flex items-center mb-6">
                                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                                <h2 class="ml-4 text-2xl font-bold text-gray-800">PIN Request Form</h2>
                            </div>

                            
                            @if (session('success'))
                                <div
                                    class="mb-6 p-4 text-green-800 bg-green-100 border border-green-300 rounded-lg text-center font-semibold">
                                    {{ session('success') }}
                                </div>
                            @endif




                            <form action="{{ route('user.pin.store') }}" method="POST" enctype="multipart/form-data"
                                class="space-y-6">
                                @csrf
                                <!-- Account Number Field -->
                                <div class="group">
                                    <label
                                        class="block text-sm font-medium text-gray-700 mb-1 transition-all duration-300 group-hover:text-blue-600"
                                        for="account-number">
                                        Account number
                                    </label>
                                    <div
                                        class="relative rounded-md shadow-sm transition-all duration-300 group-hover:ring-2 group-hover:ring-blue-200">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="h-5 w-5 text-gray-400 group-hover:text-blue-500 transition-colors duration-300"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                        <input
                                            class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-3 py-3 sm:text-sm border-gray-300 rounded-md transition-all duration-300"
                                            id="account-number" name="account-number" type="text"
                                            placeholder="Enter your account number" />
                                    </div>
                                </div>

                                <!-- TRX ID Field -->
                                <div class="group">
                                    <label
                                        class="block text-sm font-medium text-blue-600 mb-1 transition-all duration-300 group-hover:text-blue-700"
                                        for="trx-id">
                                        Trx ID
                                    </label>
                                    <div
                                        class="relative rounded-md shadow-sm transition-all duration-300 group-hover:ring-2 group-hover:ring-blue-200">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="h-5 w-5 text-blue-500 transition-colors duration-300"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                                            </svg>
                                        </div>
                                        <input
                                            class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-3 py-3 sm:text-sm border-2 border-blue-500 rounded-md transition-all duration-300"
                                            id="trx-id" name="trx-id" type="text"
                                            placeholder="Enter transaction ID" />
                                    </div>
                                </div>

                                <!-- Amount Field -->
                                <div class="group">
                                    <label
                                        class="block text-sm font-medium text-gray-700 mb-1 transition-all duration-300 group-hover:text-blue-600"
                                        for="amount">
                                        Amount
                                    </label>
                                    <div
                                        class="relative rounded-md shadow-sm transition-all duration-300 group-hover:ring-2 group-hover:ring-blue-200">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span
                                                class="text-gray-500 group-hover:text-blue-500 transition-colors duration-300">$</span>
                                        </div>
                                        <input
                                            class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-7 pr-12 py-3 sm:text-sm border-gray-300 rounded-md transition-all duration-300"
                                            id="amount" name="amount" type="text" placeholder="0.00" />
                                        <div class="absolute inset-y-0 right-0 flex items-center">
                                            <select
                                                class="focus:ring-blue-500 focus:border-blue-500 h-full py-0 pl-2 pr-7 border-transparent bg-transparent text-gray-500 sm:text-sm rounded-md">
                                                <option>PKR</option>
                                                <option>USD</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- File Upload -->
                                <div class="group">
                                    <label
                                        class="block text-sm font-medium text-gray-700 mb-1 transition-all duration-300 group-hover:text-blue-600">
                                        Payment Screenshot
                                    </label>
                                    <div
                                        class="mt-1 flex justify-center items-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md transition-all duration-300 group-hover:border-blue-500 group-hover:bg-blue-50">
                                        <div class="space-y-1 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400 group-hover:text-blue-500 transition-colors duration-300"
                                                stroke="currentColor" fill="none" viewBox="0 0 48 48"
                                                aria-hidden="true">
                                                <path
                                                    d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <div
                                                class="flex text-sm text-gray-600 group-hover:text-blue-600 transition-colors duration-300">
                                                <label for="file-upload"
                                                    class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                                    <span>Upload a file</span>
                                                    <input id="file-upload" name="file-upload" type="file"
                                                        class="sr-only" />
                                                </label>
                                                <p class="pl-1">or drag and drop</p>
                                            </div>
                                            <p
                                                class="text-xs text-gray-500 group-hover:text-blue-500 transition-colors duration-300">
                                                PNG, JPG, GIF up to 10MB
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <button type="submit"
                                    class="w-full flex justify-center items-center py-4 px-6 border border-transparent rounded-md shadow-sm text-lg font-bold text-white bg-gradient-to-r from-red-500 to-pink-600 hover:from-red-600 hover:to-pink-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500 transition-all duration-300 transform hover:scale-[1.02] active:scale-[0.98]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 animate-pulse"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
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

        .perspective-1000 {
            perspective: 1000px;
        }

        .transform-style-preserve-3d {
            transform-style: preserve-3d;
        }

        .rotate-y-15 {
            transform: rotateY(15deg);
        }

        .hover\:rotate-y-0:hover {
            transform: rotateY(0deg);
        }

        .transition-transform {
            transition-property: transform;
        }

        .duration-700 {
            transition-duration: 700ms;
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

            // Auto-hide after 4 seconds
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
        });
    </script>
@endsection
