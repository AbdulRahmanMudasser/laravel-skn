<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SKN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            height: auto;
            padding-bottom: 350px;
            overflow-x: hidden;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .card-hover {
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.3);
        }

        .btn-primary {
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(102, 126, 234, 0.3);
        }

        .btn-secondary {
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .floating {
            animation: floating 6s ease-in-out infinite;
        }

        @keyframes floating {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-15px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        .wave {
            position: absolute;
            top: 0;
            right: 0;
            width: 80px;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg viewBox="0 0 100 1200" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none"><path d="M0,0H46.29c22.2,47.79,32.17,103.59,28,158,-5.37,70.36-33.31,136.33-37.5,206.8C32.43,438.64,53.67,512.34,72.05,583c18,69.27,24.88,138.3,13.08,209.4,-6,36.15-17.84,69.85-29.34,104.45C25,989.49-14.29,1113,52.47,1200H0Z" fill="%23ffffff" opacity=".25"/><path d="M0,0H15.81C36.92,13,56.86,27.64,72.05,47.69,111.27,99.41,111,165,91.58,224.58c-10.15,31.15-26.07,60.09-39.8,89.67,-19,40.92-46,84.73-49.67,130.83,-2.85,36.26,9.42,70.9,31.56,98.6,25.39,31.77,62,62.32,73,103.63,10.79,40.44-6.69,81.35-24.28,119.13s-39,75.16-43.05,116.92c-5.85,59.73,22.88,113.28,38.84,168.9,8.66,30.2,6.17,59-7.5,87.09-10.89,22.43-26.93,48-49.24,60.65H0Z" fill="%23ffffff" opacity=".5"/><path d="M0,0H5.63C59,149.93,71.32,314.09,42.57,475.83c-7.64,43-20.12,84.23-26.46,127.61,-8.63,59,12.24,112.48,35.4,165.56C77.22,827.93,95.24,886,90,951.2c-7,86.53-45.71,172.46-84.81,248.8H0Z" fill="%23ffffff"/></svg>');
            background-size: cover;
            background-repeat: no-repeat;
            transform: scaleX(-1);
        }

        /* Custom scrollbar for form */
        .form-container {
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #667eea #f1f1f1;
        }

        .form-container::-webkit-scrollbar {
            width: 6px;
        }

        .form-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .form-container::-webkit-scrollbar-thumb {
            background-color: #667eea;
            border-radius: 10px;
        }

         @media (max-width: 1023px) {
        /* body {
            padding-bottom: 160px !important;
        } */
    }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen p-4">
    <!-- Animated Background Elements -->
    <div class="fixed inset-0 bg-[#f8fafc] z-0 overflow-hidden">
        <div
            class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]">
        </div>
        <div class="absolute inset-0 bg-gradient-to-br from-white via-transparent to-transparent opacity-70"></div>
    </div>

    <div class="w-full max-w-4xl bg-white rounded-2xl overflow-hidden flex flex-col md:flex-row z-10 card-hover animate__animated animate__fadeIn"
        style="max-height: 90vh;">
        <!-- Left Section -->
        <div
            class="gradient-bg w-full md:w-1/2 p-8 md:p-10 flex flex-col justify-between text-white relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-white to-transparent opacity-20">
                </div>
            </div>

            <div class="flex items-center mb-6 z-10">
                <div class="bg-white bg-opacity-20 p-2 rounded-lg mr-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" viewBox="0 0 20 20"
                        fill="currentColor">
                        <path d="M13 7H7v6h6V7z" />
                        <path fill-rule="evenodd"
                            d="M7 2a1 1 0 012 0v1h2V2a1 1 0 112 0v1h2a2 2 0 012 2v2h1a1 1 0 110 2h-1v2h1a1 1 0 110 2h-1v2a2 2 0 01-2 2h-2v1a1 1 0 11-2 0v-1H9v1a1 1 0 11-2 0v-1H5a2 2 0 01-2-2v-2H2a1 1 0 010-2h1V9H2a1 1 0 010-2h1V5a2 2 0 012-2h2V2zM5 5h10v10H5V5z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold">SKN</h1>
            </div>

            <div class="flex flex-col items-center text-center z-10">
                <lottie-player src="https://assets5.lottiefiles.com/packages/lf20_vybwn7df.json"
                    background="transparent" speed="1" style="width: 200px; height: 200px;" loop autoplay
                    class="floating"></lottie-player>

                <h2 class="text-2xl font-bold mb-3 mt-4">Join the Future of Collaboration</h2>
                <p class="text-center text-blue-100 max-w-xs text-sm">
                    Spacer connects teams with seamless communication, powerful project tools, and intelligent
                    automation.
                </p>
            </div>

            <div class="wave"></div>
        </div>

        <!-- Right Section -->
        <div class="w-full md:w-1/2 p-8 md:p-10 flex flex-col bg-white relative form-container">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-1">Create your account</h2>
                <p class="text-gray-500 text-sm">Join thousands of teams who collaborate with Spacer</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                <div class="space-y-3">
                    <div class="space-y-2">
                        <!-- Label with Icon -->
                        <label for="email" class="flex items-center text-gray-700 font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-2" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8
                     M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5
                     a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>Email Address</span>
                        </label>

                        <!-- Input -->
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                            autofocus autocomplete="username" placeholder="your@email.com"
                            class="block w-full px-4 py-3 border border-gray-300 rounded-lg
               transition duration-300 ease-in-out
               hover:border-indigo-400
               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200" />

                        <!-- Error -->
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <!-- Label -->
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            Password
                        </label>

                        <!-- Input with icons -->
                        <div class="relative">
                            <!-- Left icon -->
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400"
                                    viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5
                         a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                </svg>
                            </div>

                            <!-- Password Input -->
                            <input id="password" type="password" name="password" required
                                autocomplete="current-password" placeholder="••••••••"
                                class="pl-10 pr-10 w-full border border-gray-300 rounded-lg p-2.5
                   focus:outline-none focus:ring-2 focus:ring-indigo-500
                   transition-all duration-200" />

                            <!-- Toggle button -->
                            <button type="button" onclick="togglePasswordVisibility()"
                                aria-label="Toggle password visibility"
                                class="absolute top-1/2 right-3 transform -translate-y-1/2 flex items-center text-gray-500 hover:text-indigo-600 transition-colors duration-200">
                                <!-- Eye open -->
                                <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5
                         c4.478 0 8.268 2.943 9.542 7
                         -1.274 4.057-5.064 7-9.542 7
                         -4.477 0-8.268-2.943-9.542-7z" />
                                </svg>

                                <!-- Eye closed -->
                                <svg id="eye-off-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19
                         c-4.478 0-8.268-2.943-9.543-7
                         a9.97 9.97 0 011.563-3.029
                         m5.858.908a3 3 0 114.243 4.243
                         M9.878 9.878l4.242 4.242
                         M9.88 9.88l-3.29-3.29
                         m7.532 7.532l3.29 3.29
                         M3 3l3.59 3.59
                         m0 0A9.953 9.953 0 0112 5
                         c4.478 0 8.268 2.943 9.543 7
                         a10.025 10.025 0 01-4.132 5.411
                         m0 0L21 21" />
                                </svg>
                            </button>
                        </div>

                        <!-- Error -->
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="terms" name="terms" type="checkbox"
                            class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded" />
                    </div>
                    <div class="ml-3">
                        <label for="terms" class="text-xs text-gray-600">
                            I agree to the <a href="#"
                                class="text-blue-600 hover:text-blue-500 font-medium">Terms
                                of Service</a> and
                            <a href="#" class="text-blue-600 hover:text-blue-500 font-medium">Privacy Policy</a>
                        </label>
                    </div>
                </div>

                <div>
                    <button type="submit"
                        class="w-full btn-primary text-white font-medium py-2.5 px-4 rounded-lg transition-all duration-300 transform hover:scale-[1.02]">
                        Create Account
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Add some subtle animations to form elements on interaction
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', (e) => {
                e.target.parentElement.classList.add('ring-2', 'ring-blue-300');
            });

            input.addEventListener('blur', (e) => {
                e.target.parentElement.classList.remove('ring-2', 'ring-blue-300');
            });
        });

        // Add a slight delay to the animation of the card for a more dramatic entrance
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                document.querySelector('.animate__fadeIn').classList.add('animate__fadeIn');
            }, 100);
        });

        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            const eyeOffIcon = document.getElementById('eye-off-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.add('hidden');
                eyeOffIcon.classList.remove('hidden');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('hidden');
                eyeOffIcon.classList.add('hidden');
            }
        }

        // Ensure form is scrollable on mobile
        function adjustFormHeight() {
            const formContainer = document.querySelector('.form-container');
            if (window.innerWidth < 768) {
                formContainer.style.maxHeight = 'calc(100vh - 40px)';
            } else {
                formContainer.style.maxHeight = 'none';
            }
        }

        // Run on load and resize
        window.addEventListener('load', adjustFormHeight);
        window.addEventListener('resize', adjustFormHeight);
    </script>

</body>

</html>
