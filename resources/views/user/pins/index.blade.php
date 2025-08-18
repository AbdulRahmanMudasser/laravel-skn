@extends('layouts.user')

@section('content')
<div class="px-4 py-6 sm:px-6 lg:px-8">
    <!-- Breadcrumbs - Responsive -->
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
                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Approved Pins</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Header Section - Responsive -->
    <div class="mb-6 sm:mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 flex items-center">
            <span class="mr-2 sm:mr-3">My Approved Pins</span>
            <span class="material-icons text-indigo-600 animate-bounce" style="animation-duration: 2s">verified</span>
        </h1>
        <p class="mt-1 sm:mt-2 text-base sm:text-lg text-gray-600">Your successfully approved pin codes</p>
    </div>

    <!-- Main Content -->
    @if ($approvedPins->isEmpty())
        <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow-md overflow-hidden p-6 sm:p-8 text-center animate-fade-in">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 sm:h-16 w-12 sm:w-16 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            <h3 class="mt-3 sm:mt-4 text-lg sm:text-xl font-medium text-gray-900">No Approved Pins Yet</h3>
            <p class="mt-1 sm:mt-2 text-sm sm:text-base text-gray-500">Your approved pins will appear here once they're processed</p>
            <button onclick="window.location.href='{{ route('user.buy.pin.code') }}'"
                    class="mt-4 sm:mt-6 inline-flex items-center px-3 sm:px-4 py-1.5 sm:py-2 border border-transparent text-xs sm:text-sm font-medium rounded-md shadow-sm text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200 transform hover:-translate-y-0.5 sm:hover:-translate-y-1">
                Get More Pins
            </button>
        </div>
    @else
        <div class="bg-white shadow-sm sm:shadow-xl rounded-lg sm:rounded-xl overflow-hidden animate-fade-in-up">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-3 sm:px-6 py-2 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                #
                            </th>
                            <th scope="col" class="px-3 sm:px-6 py-2 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Pin Code
                            </th>
                            <th scope="col" class="px-3 sm:px-6 py-2 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell">
                                Approved At
                            </th>
                            <th scope="col" class="px-3 sm:px-6 py-2 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($approvedPins as $index => $pin)
                        <tr class="hover:bg-gray-50 transition-colors duration-150 animate-fade-in" style="animation-delay: {{ $index * 0.05 }}s">
                            <td class="px-3 sm:px-6 py-3 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-3 sm:px-6 py-3 whitespace-nowrap">
                                <div class="flex items-center space-x-2 sm:space-x-3">
                                    <span id="pincode-{{ $pin->id }}" class="font-mono bg-gray-100 px-2 sm:px-3 py-0.5 sm:py-1 rounded-md text-indigo-800 text-xs sm:text-sm">
                                        {{ $pin->pincode }}
                                    </span>
                                    <button
                                        onclick="copyToClipboard('{{ $pin->pincode }}', this)"
                                        class="text-xs sm:text-sm px-1.5 sm:px-2 py-0.5 sm:py-1 rounded-md border border-indigo-500 text-indigo-500 hover:bg-indigo-500 hover:text-white transition-all duration-200"
                                        title="Copy to clipboard"
                                    >
                                        Copy
                                    </button>
                                </div>
                            </td>
                            <td class="px-3 sm:px-6 py-3 whitespace-nowrap text-sm text-gray-500 hidden sm:table-cell">
                                <div class="flex items-center">
                                    <span class="material-icons text-gray-400 mr-1 sm:mr-2 text-sm">schedule</span>
                                    {{ $pin->updated_at->format('d M Y H:i') }}
                                </div>
                            </td>
                            <td class="px-3 sm:px-6 py-3 whitespace-nowrap">
                                <span class="px-2 sm:px-3 py-0.5 sm:py-1 inline-flex text-xs leading-4 sm:leading-5 font-semibold rounded-full bg-green-100 text-green-800 animate-pulse" style="animation-duration: 2s">
                                    Approved
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile view for date information -->
            @foreach ($approvedPins as $pin)
            <div class="sm:hidden bg-gray-50 px-4 py-2 border-t border-gray-200">
                <div class="flex items-center text-xs text-gray-500">
                    <span class="material-icons text-gray-400 mr-2 text-sm">schedule</span>
                    Approved: {{ $pin->updated_at->format('d M Y H:i') }}
                </div>
            </div>
            @endforeach

            <!-- Pagination - Responsive -->
            @if($approvedPins->hasPages())
            <div class="bg-gray-50 px-4 sm:px-6 py-3 border-t border-gray-200 flex items-center justify-between">
                <div class="flex-1 flex justify-between sm:hidden">
                    @if($approvedPins->onFirstPage())
                    <span class="relative inline-flex items-center px-3 py-1.5 border border-gray-300 text-xs font-medium rounded-md text-gray-400 bg-white cursor-not-allowed">
                        Previous
                    </span>
                    @else
                    <a href="{{ $approvedPins->previousPageUrl() }}" class="relative inline-flex items-center px-3 py-1.5 border border-gray-300 text-xs font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Previous
                    </a>
                    @endif

                    @if($approvedPins->hasMorePages())
                    <a href="{{ $approvedPins->nextPageUrl() }}" class="ml-2 relative inline-flex items-center px-3 py-1.5 border border-gray-300 text-xs font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Next
                    </a>
                    @else
                    <span class="ml-2 relative inline-flex items-center px-3 py-1.5 border border-gray-300 text-xs font-medium rounded-md text-gray-400 bg-white cursor-not-allowed">
                        Next
                    </span>
                    @endif
                </div>

                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs sm:text-sm text-gray-700">
                            Showing
                            <span class="font-medium">{{ $approvedPins->firstItem() }}</span>
                            to
                            <span class="font-medium">{{ $approvedPins->lastItem() }}</span>
                            of
                            <span class="font-medium">{{ $approvedPins->total() }}</span>
                            results
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                            @if($approvedPins->onFirstPage())
                            <span class="relative inline-flex items-center px-2 py-1.5 rounded-l-md border border-gray-300 bg-white text-xs font-medium text-gray-400 cursor-not-allowed">
                                <span class="material-icons text-sm">chevron_left</span>
                            </span>
                            @else
                            <a href="{{ $approvedPins->previousPageUrl() }}" class="relative inline-flex items-center px-2 py-1.5 rounded-l-md border border-gray-300 bg-white text-xs font-medium text-gray-700 hover:bg-gray-50">
                                <span class="material-icons text-sm">chevron_left</span>
                            </a>
                            @endif

                            @foreach(range(1, $approvedPins->lastPage()) as $i)
                                @if($i == $approvedPins->currentPage())
                                <span aria-current="page" class="relative inline-flex items-center px-3 py-1.5 border border-indigo-500 bg-indigo-50 text-xs font-medium text-indigo-600">
                                    {{ $i }}
                                </span>
                                @else
                                <a href="{{ $approvedPins->url($i) }}" class="relative inline-flex items-center px-3 py-1.5 border border-gray-300 bg-white text-xs font-medium text-gray-700 hover:bg-gray-50">
                                    {{ $i }}
                                </a>
                                @endif
                            @endforeach

                            @if($approvedPins->hasMorePages())
                            <a href="{{ $approvedPins->nextPageUrl() }}" class="relative inline-flex items-center px-2 py-1.5 rounded-r-md border border-gray-300 bg-white text-xs font-medium text-gray-700 hover:bg-gray-50">
                                <span class="material-icons text-sm">chevron_right</span>
                            </a>
                            @else
                            <span class="relative inline-flex items-center px-2 py-1.5 rounded-r-md border border-gray-300 bg-white text-xs font-medium text-gray-400 cursor-not-allowed">
                                <span class="material-icons text-sm">chevron_right</span>
                            </span>
                            @endif
                        </nav>
                    </div>
                </div>
            </div>
            @endif
        </div>
    @endif
</div>

<style>
    .animate-fade-in {
        animation: fadeIn 0.5s ease-out forwards;
        opacity: 0;
    }

    .animate-fade-in-up {
        animation: fadeInUp 0.6s ease-out forwards;
        opacity: 0;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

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

    .shadow-sm {
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    }

    .shadow-md {
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    /* Responsive table cell padding */
    @media (max-width: 640px) {
        table td, table th {
            padding: 0.5rem 0.25rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add ripple effect to table rows
        const rows = document.querySelectorAll('tbody tr');

        rows.forEach(row => {
            row.addEventListener('click', function(e) {
                // Create ripple effect
                const ripple = document.createElement('span');
                ripple.className = 'absolute inset-0 bg-indigo-100 opacity-0 rounded-md animate-ripple';
                this.style.position = 'relative';
                this.style.overflow = 'hidden';
                this.appendChild(ripple);

                setTimeout(() => {
                    ripple.remove();
                }, 800);
            });
        });
    });

    function copyToClipboard(text, button) {
        navigator.clipboard.writeText(text).then(() => {
            const originalText = button.innerText;
            const originalClass = button.className;

            button.innerText = "Copied!";
            button.className = originalClass.replace('text-indigo-500', 'text-white').replace('border-indigo-500', 'border-green-500') + ' bg-green-500';

            setTimeout(() => {
                button.innerText = originalText;
                button.className = originalClass;
            }, 1500);
        }).catch(err => {
            console.error('Failed to copy:', err);
        });
    }
</script>

<style>
    @keyframes ripple {
        0% {
            transform: scale(0);
            opacity: 0.4;
        }
        100% {
            transform: scale(4);
            opacity: 0;
        }
    }

    .animate-ripple {
        animation: ripple 0.8s ease-out;
    }
</style>
@endsection
