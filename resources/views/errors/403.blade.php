<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied | 403 Forbidden</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }
        .animate-pulse { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen font-sans flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl overflow-hidden transition-all duration-300 transform hover:scale-[1.01]">
        <!-- Decorative elements -->
        <div class="relative h-2 bg-gradient-to-r from-red-500 to-rose-600">
            <div class="absolute top-0 left-0 w-full h-full bg-white opacity-10"></div>
        </div>

        <div class="p-8 text-center">
            <!-- Animated icon -->
            <div class="relative inline-block mb-6">
                <div class="absolute inset-0 bg-red-100 rounded-full opacity-30 animate-pulse"></div>
                <div class="relative z-10 animate-float">
                    <svg class="w-20 h-20 text-red-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01"></path>
                    </svg>
                </div>
            </div>

            <h1 class="text-3xl font-bold text-gray-900 mb-2">403 Forbidden</h1>
            <p class="text-gray-600 mb-6">You don't have permission to access this resource.</p>

            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 text-left rounded-r">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-red-700">
                            {{ session('error') ?? 'Please contact your administrator if you believe this is an error.' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 justify-center">
             
                <a href="{{ route('login') }}" class="px-6 py-3 bg-gradient-to-r from-red-600 to-rose-600 text-white font-medium rounded-lg hover:from-red-700 hover:to-rose-700 shadow-md hover:shadow-lg transition-all duration-300 flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                    </svg>
                    Login Page
                </a>
            </div>
        </div>

        <div class="px-8 py-4 bg-gray-50 text-center text-sm text-gray-500">
            <p>Session ID: {{ session()->getId() }} • {{ now()->format('M j, Y H:i:s') }}</p>
        </div>
    </div>

    <script>
        // Prevent back navigation to the forbidden page
        window.history.pushState(null, '', window.location.href);
        window.addEventListener('popstate', function() {
            window.location.href = "{{ route('login') }}";
        });

        // Add micro-interactions
        document.addEventListener('DOMContentLoaded', function() {
            const card = document.querySelector('.bg-white');

            // Tilt effect on mouse move
            document.addEventListener('mousemove', function(e) {
                const x = e.clientX / window.innerWidth;
                const y = e.clientY / window.innerHeight;
                card.style.transform = `scale(1.01) rotateX(${(y - 0.5) * 5}deg) rotateY(${(x - 0.5) * -5}deg)`;
            });

            // Reset on mouse leave
            card.addEventListener('mouseleave', function() {
                card.style.transform = 'scale(1.01) rotateX(0) rotateY(0)';
            });
        });
    </script>
</body>
</html>
