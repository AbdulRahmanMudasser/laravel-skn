@extends('layouts.user')

@section('content')
    <div class="min-h-screen bg-gray-50 p-4 sm:p-6">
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
                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Create Account</span>
                </div>
            </li>
        </ol>
    </nav>

        <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-sm sm:shadow-md overflow-hidden">
            <!-- Card Header -->
            <div class="bg-gradient-to-r from-indigo-600 to-blue-700 px-4 sm:px-6 py-4 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-lg sm:text-xl font-bold">Create New Account</h1>
                        <p class="text-blue-100 text-xs sm:text-sm mt-1" dir="rtl">
                            تمام ڈیٹا تسلی سے لکھ کر چیک کریں اور پھر کرئیٹ اکاؤنٹ پر کلک کریں۔ اکاؤنٹ بننے کے بعد ڈیٹا تبدیل نہیں ہوتا۔
                        </p>
                    </div>
                    <div class="hidden sm:block">
                        <span class="material-icons text-2xl opacity-30">person_add</span>
                    </div>
                </div>
            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="mx-4 sm:mx-6 mt-4 p-3 text-sm text-green-800 bg-green-50 border border-green-200 rounded-lg flex items-center">
                    <span class="material-icons text-green-500 mr-2">check_circle</span>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Form Container -->
            <div class="p-4 sm:p-6">
                <form class="space-y-4" action="{{ route('user.register') }}" method="POST">
                    @csrf

                    <!-- Two Column Grid for Medium+ Screens -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                        <!-- Column 1 -->
                        <div class="space-y-4">
                            <!-- Pin/Token Field -->
                            <div>
                                <label for="pin-token" class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Pin/Token</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
                                        <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M18 8a6 6 0 01-7.743 5.743L10 14l-1 1-1 1H6v2H2v-4l4.257-4.257A6 6 0 1118 8zm-6-4a1 1 0 100 2 2 2 0 012 2 1 1 0 102 0 4 4 0 00-4-4z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <input id="pin-token" name="pin-token" type="text" placeholder="پن کوڈ" required
                                        class="text-xs sm:text-sm block w-full pl-8 pr-2 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                            </div>

                            <!-- Username Field -->
                            <div>
                                <label for="username" class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Username</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
                                        <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <input id="username" name="username" type="text" placeholder="نام" required
                                        class="text-xs sm:text-sm block w-full pl-8 pr-2 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                            </div>

                            <!-- Gmail Field -->
                            <div>
                                <label for="gmail" class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Gmail</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
                                        <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                        </svg>
                                    </div>
                                    <input id="gmail" name="gmail" type="email" placeholder="جی میل" required
                                        class="text-xs sm:text-sm block w-full pl-8 pr-2 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                            </div>

                            <!-- Account Number Field -->
                            <div>
                                <label for="account-number" class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Account Number</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
                                        <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <input id="account-number" name="account-number" type="text" placeholder="اکاؤنٹ نمبر" required
                                        class="text-xs sm:text-sm block w-full pl-8 pr-2 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                            </div>
                        </div>

                        <!-- Column 2 -->
                        <div class="space-y-4">
                            <!-- Payment Method Field -->
                            <div>
                                <label for="payment-method" class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                                <select id="payment-method" name="payment-method" required
                                    class="text-xs sm:text-sm block w-full pl-2 pr-8 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="" disabled selected>Select method</option>
                                    <option>Easypaisa</option>
                                    <option>JazzCash</option>
                                </select>
                            </div>

                            <!-- Account Title Field -->
                            <div>
                                <label for="account-title" class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Account Title</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
                                        <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <input id="account-title" name="account-title" type="text" placeholder="اکاؤنٹ نام" required
                                        class="text-xs sm:text-sm block w-full pl-8 pr-2 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                            </div>

                            <!-- Sponsor Field -->
                            <div>
                                <label for="sponsor_id" class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Sponsor</label>
                                <select id="sponsor_id" name="sponsor_id" required
                                    class="text-xs sm:text-sm block w-full pl-2 pr-2 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">
                                            {{ $user->name }} ({{ $user->email }})
                                            @if ($user->id == Auth::id())
                                                - You
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Position Radio Buttons -->
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Position</label>
                                <div class="flex items-center space-x-4">
                                    <div class="flex items-center">
                                        <input id="left" name="position" type="radio" value="left"
                                            class="h-3 w-3 sm:h-4 sm:w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300">
                                        <label for="left" class="ml-1 block text-xs sm:text-sm text-gray-700">
                                            Left
                                        </label>
                                    </div>
                                    <div class="flex items-center">
                                        <input id="right" name="position" type="radio" value="right" checked
                                            class="h-3 w-3 sm:h-4 sm:w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300">
                                        <label for="right" class="ml-1 block text-xs sm:text-sm text-gray-700">
                                            Right
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Terms and Submit Button -->
                    <div class="pt-2">
                        <!-- Terms Checkbox -->
                        <div class="flex items-start">
                            <div class="flex items-center h-4">
                                <input id="terms" name="terms" type="checkbox" required
                                    class="focus:ring-indigo-500 h-3 w-3 sm:h-4 sm:w-4 text-indigo-600 border-gray-300 rounded">
                            </div>
                            <div class="ml-2 text-xs sm:text-sm">
                                <label for="terms" class="text-gray-700">I accept the Terms and Conditions</label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-4">
                            <button type="submit"
                                class="w-full flex justify-center items-center py-2 px-4 border border-transparent rounded-md shadow-sm text-xs sm:text-sm font-medium text-white bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200">
                                CREATE ACCOUNT
                                <svg class="ml-1 h-3 w-3 sm:h-4 sm:w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 1.414L10.586 9H7a1 1 0 100 2h3.586l-1.293 1.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="fixed z-10 inset-0 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:align-middle sm:max-w-sm sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-10 w-10 rounded-full bg-green-100 sm:mx-0 sm:h-8 sm:w-8">
                            <svg class="h-5 w-5 text-green-600 sm:h-4 sm:w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-sm leading-6 font-medium text-gray-900" id="modal-title">Account Created!</h3>
                            <div class="mt-1">
                                <p class="text-xs text-gray-500">
                                    Your new account has been successfully created.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" id="modalClose"
                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-3 py-1 bg-indigo-600 text-xs font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-1 focus:ring-offset-1 focus:ring-indigo-500 sm:ml-3 sm:w-auto">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const form = document.querySelector('form');
                const successModal = document.getElementById('successModal');
                const modalClose = document.getElementById('modalClose');

                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    successModal.classList.remove('hidden');
                });

                modalClose.addEventListener('click', function() {
                    successModal.classList.add('hidden');
                });

                window.addEventListener('click', function(e) {
                    if (e.target === successModal) {
                        successModal.classList.add('hidden');
                    }
                });
            });
        </script>
    @endpush
@endsection
